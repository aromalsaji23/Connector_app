<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Http\Request;
use Exception;
use App\Models\Customer;

class ShopifyProductController extends Controller
{
    /**
     * Fetch products and metafields from Shopify, process, and store them in the database.
     */
    public function fetchAndStore()
    {
        try {
            $storeDomain = env('SHOPIFY_STORE_DOMAIN');
            $accessToken = env('SHOPIFY_ACCESS_TOKEN');

            if (!$storeDomain || !$accessToken) {
                return response()->json(['error' => 'Missing Shopify credentials'], 400);
            }

            $url = "https://{$storeDomain}/admin/api/2023-04/graphql.json";
            $hasNextPage = true;
            $afterCursor = null;
            $totalFetched = 0;

            while ($hasNextPage) {
                $query = $this->buildProductQuery($afterCursor);
                $response = $this->runShopifyQuery($url, $accessToken, $query);
                if (!$response->successful()) {
                    Log::error('❌ Shopify GraphQL API Request Failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    return response()->json(['error' => 'Failed to fetch products'], 500);
                }
                $edges = $response->json('data.products.edges') ?? [];
                $hasNextPage = $response->json('data.products.pageInfo.hasNextPage') ?? false;
                $totalFetched += $this->processAndStoreProducts($edges);
                $afterCursor = count($edges) ? end($edges)['cursor'] : null;
            }

            return response()->json([
                'message' => 'All products and metafields fetched successfully.',
                'total_fetched' => $totalFetched,
            ]);
        } catch (Exception $ex) {
            Log::error('❌ Unexpected error during product fetch', ['exception' => $ex->getMessage()]);
            return response()->json(['error' => 'Unexpected server error occurred'], 500);
        }
    }

    /**
     * Build the GraphQL query for fetching products and their metafields from Shopify.
     *
     * @param string|null $afterCursor The pagination cursor for Shopify.
     * @return string The GraphQL query string.
     */
    private function buildProductQuery($afterCursor)
    {
        $afterPart = $afterCursor ? "\"$afterCursor\"" : "null";
        return <<<GRAPHQL
        query {
            products(first: 100, after: $afterPart) {
                pageInfo {
                    hasNextPage
                }
                edges {
                    cursor
                    node {
                        id
                        title
                        variants(first: 1) {
                            edges {
                                node {
                                    price
                                }
                            }
                        }
                        metafields(first: 50) {
                            edges {
                                node {
                                    namespace
                                    key
                                    value
                                    type
                                }
                            }
                        }
                    }
                }
            }
        }
        GRAPHQL;
    }

    /**
     * Execute a GraphQL query against the Shopify API.
     *
     * @param string $url The Shopify API endpoint.
     * @param string $accessToken The Shopify access token.
     * @param string $query The GraphQL query string.
     * @return \Illuminate\Http\Client\Response The HTTP response from Shopify.
     * @throws Exception If the HTTP request fails.
     */
    private function runShopifyQuery($url, $accessToken, $query)
    {
        try {
            return Http::withHeaders([
                'X-Shopify-Access-Token' => $accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, ['query' => $query]);
        } catch (Exception $httpEx) {
            Log::error('❌ HTTP request to Shopify failed', ['exception' => $httpEx->getMessage()]);
            throw $httpEx;
        }
    }

    /**
     * Process the fetched product edges and store them in the database.
     *
     * @param array $edges The array of product edges from Shopify.
     * @return int The number of products successfully stored.
     */
    private function processAndStoreProducts($edges)
    {
        $totalFetched = 0;
        foreach ($edges as $edge) {
            $product = $edge['node'];
            $variant = $product['variants']['edges'][0]['node'] ?? null;
            preg_match('/Product\/(\d+)/', $product['id'], $matches);
            $numericId = $matches[1] ?? null;
            if (!$numericId) {
                Log::warning("⚠️ Skipping product with invalid ID: " . $product['id']);
                continue;
            }
            $metafields = [];
            $resolvedValues = [];
            foreach ($product['metafields']['edges'] as $metaEdge) {
                $node = $metaEdge['node'];
                $metafields[] = [
                    'namespace' => $node['namespace'],
                    'key' => $node['key'],
                    'value' => $node['value'],
                    'type' => $node['type'] ?? null,
                ];
                $resolvedValues[$node['key']] = $this->resolveMetafieldValue($node['value'], $node['type'] ?? null);
            }
            try {
                Product::updateOrCreate(
                    ['shopify_product_id' => $numericId],
                    [
                        'title' => $product['title'],
                        'price' => $variant['price'] ?? null,
                        'metafields' => json_encode($metafields),
                        'resolved_value' => json_encode($resolvedValues),
                    ]
                );
                $totalFetched++;
            } catch (Exception $dbEx) {
                Log::error("❌ Failed to save product ID: {$numericId}", [
                    'exception' => $dbEx->getMessage()
                ]);
            }
        }
        return $totalFetched;
    }

    /**
     * Resolve and format a metafield value for display/storage.
     *
     * @param mixed $value The metafield value.
     * @param string|null $type The metafield type.
     * @return mixed The resolved value.
     */
    private function resolveMetafieldValue($value, $type)
    {
        if (is_string($value) && str_starts_with($value, '[')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $filtered = array_filter($decoded, fn($v) => !str_starts_with($v, 'gid://'));
                return implode(', ', $filtered);
            } else {
                return $value;
            }
        } elseif (is_string($value) && str_starts_with($value, 'gid://')) {
            return null; // Could resolve GID here if needed
        } elseif ($type === 'json') {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['value'], $decoded['unit'])) {
                return $decoded['value'] . ', ' . $decoded['unit'];
            } else {
                return $value;
            }
        } else {
            return $value;
        }
    }

    /**
     * Show all stored products on the frontend.
     *
     * @return View
     */
    public function showAll(): View
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the edit form for a product and its metafields.
     *
     * @param int $id The product ID.
     * @return View
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $metafields = is_string($product->metafields) ? json_decode($product->metafields, true) : $product->metafields;
        $allKeys = [];
        foreach (Product::all() as $p) {
            $fields = is_string($p->metafields) ? json_decode($p->metafields, true) : $p->metafields;
            foreach ($fields as $field) {
                if (!in_array($field['key'], $allKeys)) {
                    $allKeys[] = $field['key'];
                }
            }
        }
        $metaMap = [];
        foreach ($metafields as $field) {
            $metaMap[$field['key']] = $field['value'];
        }
        return view('edit_product', compact('product', 'allKeys', 'metaMap'));
    }

    /**
     * Update the product and its metafields in the database.
     *
     * @param Request $request The HTTP request.
     * @param int $id The product ID.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->title = $request->input('title');
        $metafields = is_string($product->metafields) ? json_decode($product->metafields, true) : $product->metafields;
        $allKeys = [];
        foreach (Product::all() as $p) {
            $fields = is_string($p->metafields) ? json_decode($p->metafields, true) : $p->metafields;
            foreach ($fields as $field) {
                if (!in_array($field['key'], $allKeys)) {
                    $allKeys[] = $field['key'];
                }
            }
        }
        $metaMap = [];
        foreach ($metafields as $field) {
            $metaMap[$field['key']] = $field;
        }
        foreach ($allKeys as $key) {
            $value = $request->input($key, '');
            if (isset($metaMap[$key])) {
                $metaMap[$key]['value'] = $value;
            } else {
                $metaMap[$key] = [
                    'namespace' => 'custom',
                    'key' => $key,
                    'value' => $value,
                    'type' => 'single_line_text_field'
                ];
            }
        }
        $product->metafields = json_encode(array_values($metaMap));
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function fetchLocations()
{
    try {
        $storeDomain = env('SHOPIFY_STORE_DOMAIN');
        $accessToken = env('SHOPIFY_ACCESS_TOKEN');

        $url = "https://{$storeDomain}/admin/api/2023-04/locations.json";

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json',
        ])->get($url);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'Failed to fetch locations',
                'details' => $response->body()
            ], $response->status());
        }

        $locations = $response->json('locations');

        // return JSON or pass to a view
        return view('locations.index', compact('locations'));

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Exception: ' . $e->getMessage()
        ], 500);
    }
}

public function dashboard()
{
    $products = Product::all();
    $customers = Customer::all();
    $totalCustomers = $customers->count();

    // 📌 Card 1: Low Inventory Products
    $lowInventoryCount = $products->filter(function ($product) {
        $resolved = json_decode($product->resolved_value, true);
        return isset($resolved['inventory_quantity']) && $resolved['inventory_quantity'] < 5;
    })->count();

    // 📌 Card 2: Gross Profit Margin (N/A if no cost data)
    $grossProfitMargin = 'N/A';

    // 📌 Card 3: Net Sales (mockup: price × 1 unit sold per product)
    $netSales = $products->sum(function ($product) {
        return $product->price ?? 0;
    });

    // 📌 Card 4: Products Sold
    $productsSold = $products->count();

    // 📌 Card 5: Product Type Breakdown
    $typeCounts = [
        'Snowboard' => 0,
        'Shoes' => 0,
        'Jewelry' => 0,
        'Clothing' => 0,
        'Others' => 0,
    ];

    foreach ($products as $product) {
        $title = strtolower($product->title);

        if (str_contains($title, 'snowboard')) {
            $typeCounts['Snowboard']++;
        } elseif (str_contains($title, 'shoe') || str_contains($title, 'sneaker')) {
            $typeCounts['Shoes']++;
        } elseif (
            str_contains($title, 'bracelet') || str_contains($title, 'necklace') ||
            str_contains($title, 'earring') || str_contains($title, 'jewelry') ||
            str_contains($title, 'chain') || str_contains($title, 'hoop')
        ) {
            $typeCounts['Jewelry']++;
        } elseif (
            str_contains($title, 'shirt') || str_contains($title, 'hoodie') || str_contains($title, 't-shirt')
        ) {
            $typeCounts['Clothing']++;
        } else {
            $typeCounts['Others']++;
        }
    }

    // 📌 Warehouse Data via Shopify API
    $locations = [];
    $warehouseCount = 0;

    try {
        $shop = 'your-store.myshopify.com'; // 🔄 replace with actual shop
        $accessToken = 'your-shopify-access-token'; // 🔄 replace with actual token

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
        ])->get("https://$shop/admin/api/2023-04/locations.json");

        if ($response->successful()) {
            $locations = $response->json('locations') ?? [];
            $warehouseCount = count($locations);
        }
    } catch (\Exception $e) {
        // 🛑 Avoid crashing, optionally log:
        // Log::error('Shopify API Error: ' . $e->getMessage());
        $locations = [];
        $warehouseCount = 0;
    }

    return view('dashboard', compact(
        'lowInventoryCount',
        'grossProfitMargin',
        'netSales',
        'productsSold',
        'warehouseCount',
        'typeCounts',
        'locations',
        'totalCustomers'
    ));
}


public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('products.view')->with('success', 'Product deleted successfully!');
}



}
