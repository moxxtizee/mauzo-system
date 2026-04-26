<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class ProductController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index()
    {
        $products = $this->firebase->getAllProducts();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'opening_stock' => 'required|integer|min:0',
        ]);

        $data = $request->only(['name', 'buying_price', 'selling_price', 'opening_stock']);
        $data['stock'] = (int)$request->opening_stock;
        $data['buying_price'] = (float)$data['buying_price'];
        $data['selling_price'] = (float)$data['selling_price'];

        $this->firebase->createProduct($data);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = $this->firebase->getProduct($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found.');
        }
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'opening_stock' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $data = $request->only(['name', 'buying_price', 'selling_price', 'opening_stock', 'stock']);
        $data['buying_price'] = (float)$data['buying_price'];
        $data['selling_price'] = (float)$data['selling_price'];
        $data['opening_stock'] = (int)$data['opening_stock'];
        $data['stock'] = (int)$data['stock'];

        $this->firebase->updateProduct($id, $data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $this->firebase->deleteProduct($id);
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
