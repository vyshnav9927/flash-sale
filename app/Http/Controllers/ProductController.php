<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    public function storeProductInCacheStore()
    {
        $status = $this->productService->createProductCacheStore();

        return response()->json([
            'status' => $status,
            'message' => 'Product cache store created.'
        ]);
    }

    public function getProductCatalog(Request $req, $clear = false)
    {
        $products = $this->productService->getProductFromCacheStore($clear);

        return response()->json([
            'status' => true,
            'products' => $products
        ]);
    }

    public function addProductToCart(int $id, int $qty = 1)
    {
        $isAdded = $this->productService->addToCart($id, $qty);
        return response()->json([
            'status' => true,
            'message' => "Product Added to Cart!"
        ]);
    }

    public function viewCartItems($clear = false)
    {
        $userId = auth()->id();

        if ($clear) {
            $keys = Redis::keys("cart:{$userId}:product:*");
            if (!empty($keys)) {
                Redis::del(...$keys);
            }
            return response()->json(['status' => true, 'cart_items' => []]);
        }

        $keys  = Redis::keys("cart:{$userId}:product:*");
        $items = [];
        foreach ($keys as $key) {
            $items[] = Redis::hgetall($key);
        }

        return response()->json(['status' => true, 'cart_items' => $items]);
    }
}
