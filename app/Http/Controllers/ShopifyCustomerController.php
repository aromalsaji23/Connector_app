<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ShopifyCustomerController extends Controller
{
    public function fetchCustomers()
    {
        $accessToken = env('SHOPIFY_ACCESS_TOKEN');
        $shop = env('SHOPIFY_STORE_DOMAIN');

        if (!$accessToken || !$shop) {
            return redirect()->back()->with('error', 'Missing Shopify credentials.');
        }

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $accessToken,
            ])->get("https://{$shop}/admin/api/2023-07/customers.json", [
                'limit' => 50,
            ]);

            if ($response->successful()) {
                $customers = $response->json('customers') ?? [];
                return view('customers.index', compact('customers'));
            }

            Log::error('Shopify customer API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return redirect()->back()->with('error', 'Failed to fetch customers from Shopify.');

        } catch (\Exception $e) {
            Log::error('Error fetching customers: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while fetching customers.');
        }
    }
}
