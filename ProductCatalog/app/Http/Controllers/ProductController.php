<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->category) {
            $query->where('category_id', $request->category);
        }
        if ($request->min_price && $request->max_price) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        $products = $query->paginate(8);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $products = Product::with('category')->latest()->get();
        return view('products.create', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'category_id' => 'required|exists:categories,id',
        'description' => 'required',
        'price' => 'required|numeric',
        'image' => 'required|image|max:2048'
    ]);

    $imagePath = $request->file('image')->store('products', 'public');

    Product::create([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'description' => $request->description,
        'price' => $request->price,
        'image' => $imagePath
    ]);

    return redirect()->route('products.create')->with('success', 'Product added successfully!');
    }



    // Removed duplicate show method to fix redeclaration error.

    public function edit($id)
    {
    $product = Product::findOrFail($id);
    $categories = Category::all();
    return view('products.edit', compact('product', 'categories'));
    }

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only(['name', 'description', 'price', 'category_id']);

    if ($request->hasFile('image')) {
        // delete old image if exists
        if ($product->image && \Storage::exists('public/' . $product->image)) {
            \Storage::delete('public/' . $product->image);
        }
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    $product->update($data);

    return redirect()->route('products.index')->with('success', 'Product updated successfully.');
}


    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }
    public function show($id)
    {
    $product = Product::with('category')->findOrFail($id);
    return view('products.show', compact('product'));
    }
}