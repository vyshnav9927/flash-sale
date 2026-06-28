<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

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

    public function getProductCatalog(Request $req)
    {
        $products = $this->productService->getProductFromCacheStore();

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

    public function viewCartItems() {
        
    }
}
