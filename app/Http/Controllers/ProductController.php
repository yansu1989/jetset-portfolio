<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products', ['products' => $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create($this->validateProduct($request));

        return redirect('/products');
    }

    public function edit(Product $product)
    {
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validateProduct($request));

        return redirect('/products');
    }
        public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ], [
            'required' => ':attributeを入力してください。',
            'integer' => ':attributeは整数で入力してください。',
            'min' => ':attributeは:min以上で入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
        ], [
            'title' => 'タイトル',
            'artist' => 'アーティスト',
            'price' => '価格',
            'stock' => '在庫',
        ]);
    }
}