<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $products = $farm->products()->orderBy('name')->get();
        return view('products.index', compact('farm', 'products'));
    }

    public function create(Request $request)
    {
        return view('products.create', ['farm' => $request->get('current_farm')]);
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:tree,wreath,garland,stand,ornament,food,delivery,parking,hayride,other',
            'unit_price' => 'required|numeric|min:0',
            'quantity_on_hand' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);
        $data['farm_id'] = $farm->id;
        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function show(Product $product) { return redirect()->route('products.index'); }

    public function edit(Request $request, Product $product)
    {
        return view('products.edit', ['farm' => $request->get('current_farm'), 'product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required',
            'unit_price' => 'required|numeric|min:0',
            'quantity_on_hand' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
