<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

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
                'id'             => $product->id,
                'name'           => $product->name,
                'current_stock'  => $product->stock,
                'price'          => $product->price,
                'original_price' => $product->original_price,
                'image_url'      => $product->image,
                'total_stock'    => $product->stock,
                'expiry_at'      => $product->expiry_at
            ]);
        }

        return true;
    }

    public function getProductFromCacheStore($clear = false)
    {
        if ($clear) {
            $ids = array_values(Redis::hgetall('productIds'));

            Redis::del('productIds');

            if (!empty($ids)) {
                $keys = array_map(fn($id) => "product:{$id}", $ids);
                Redis::del(...$keys);
            }
        }

        $productIds = Redis::hgetall("productIds");

        if (empty($productIds)) {
            $this->createProductCacheStore();
            return $this->getProductFromCacheStore();
        }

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

    private function changeProductStock(int $qty, int $id)
    {
        Redis::hincrby("product:{$id}", 'current_stock', -$qty);
    }

    public function addToCart(int $id, int $qty, $clear = false): bool
    {
        $userId = auth()->id();

        if ($clear)
            Redis::del(...Redis::keys("cart:{$userId}:product:*"));

        $lock = Cache::lock("product:{$id}:stock", 5);
        $lock->block(10);

        try {
            $product = Redis::hgetall("product:{$id}");

            if (!$this->checkProductStock($qty, $product))
                return false;

            $this->changeProductStock($qty, $id);
        } finally {
            $lock->release();
        }

        $cartKey = "cart:{$userId}:product:{$id}";
        $exists  = Redis::exists($cartKey);

        if ($exists) {
            $newQty = Redis::hincrby($cartKey, 'qty', $qty);
            Redis::hset($cartKey, 'price', $product['price'] * $newQty);
        } else {
            Redis::hmset($cartKey, [
                'id'        => $product['id'],
                'name'     => $product['name'],
                'image_url' => $product['image_url'],
                'qty'       => $qty,
                'price'     => $product['price'] * $qty,
            ]);
        }

        return true;
    }
}
