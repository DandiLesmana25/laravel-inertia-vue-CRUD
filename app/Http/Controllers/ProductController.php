<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create() 
    {
        return view('products.create');
    }

     public function store(Request $request)
    {
        $request->validate([
            'InvId' => 'required|string|max:255|unique:products',
            'PartName' => 'required|string|max:255',
            'PartNo' => 'required|string|max:255',
            'TypeName' => 'nullable|string|max:255',
            'Status' => 'required|string|max:255',
            'Level' => 'required|in:1,2,3',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'InvId' => 'required|string|max:255|unique:products,InvId,' . $product->id,
            'PartName' => 'required|string|max:255',
            'PartNo' => 'required|string|max:255',
            'TypeName' => 'nullable|string|max:255',
            'Status' => 'required|string|max:255',
            'Level' => 'required|in:1,2,3',
        ]);

        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
