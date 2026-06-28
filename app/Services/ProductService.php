<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;
use App\Models\Product;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createProductCacheStore()
    {
        $products = Product::all();
        $productIds = $products->pluck('id')->toArray();
        Redis::hmset("productIds", $productIds);
        foreach ($products as $product) {
            Redis::hmset("product:{$product->id}", [
                'id'            => $product->id,
                'current_stock' => $product->stock,
                'price'         => $product->price,
                'image_url'     => $product->image,
                'total_stock'   => $product->stock,
            ]);
        }
        return true;
    }

    public function getProductFromCacheStore()
    {
        $productIds = Redis::hgetall("productIds");
        $products = Redis::pipeline(function ($pipe) use ($productIds) {
            foreach ($productIds as $id) {
                $pipe->hgetall("product:{$id}");
            }
        });

        return $products;
    }

    private function checkProductStock(int $qty,  array $product): bool
    {
        if ($qty > $product['current_stock'])
            return false;

        return true;
    }

    private function changeProductStock(int $qty, array $selectedProduct)
    {
        Redis::hincrby("product:{$selectedProduct['id']}", 'current_stock', -$qty);
    }

    public function addToCart(int $id, int $qty): bool
    {

        $product = Redis::hgetall("product:{$id}");

        $stockAvailable = $this->checkProductStock($qty, $product);

        if (!$stockAvailable)
            return false;

        $this->changeProductStock($qty, $product);

        Redis::hmset("cart:{auth()->user->id}", [
            'id'            => $product->id,
            'image_url'     => $product->image,
            'qty'           => $qty,
            'price'         => $product['rate'] * $qty
        ]);

        return true;
    }
}
