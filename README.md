

git clone https://github.com/aromalemvigo/Laravel-.git
cd shopify-app

composer install

Update file .env

APP_NAME=ShopifyApp
APP_URL=http://localhost:8000

DB_DATABASE=laravel

DB_USERNAME=root

DB_PASSWORD=password

SHOPIFY_STORE_DOMAIN=store.myshopify.com

SHOPIFY_ACCESS_TOKEN=access_token

php artisan key:generate

php artisan migrate

php artisan serve


