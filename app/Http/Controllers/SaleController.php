<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Exception;

class SaleController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index(Request $request)
    {
        $userId = null;
        if (session('firebase_role') === 'cashier' || session('firebase_role') === 'seller') {
            $userId = session('firebase_uid');
        }

        $sales = $this->firebase->getAllSales($userId);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = $this->firebase->getAllProducts();
        
        // Filter products with stock > 0 manually
        $availableProducts = array_filter($products, function($p) {
            return isset($p['stock']) && $p['stock'] > 0;
        });

        return view('sales.create', ['products' => $availableProducts]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart_data' => 'required|string',
        ]);

        $cartData = json_decode($request->cart_data, true);

        if (!is_array($cartData) || empty($cartData)) {
            return back()->with('error', 'Kikapu kipo wazi au data ina shida.');
        }

        $uid = session('firebase_uid');

        try {
            // Ili kufanya mfumo uwe simple na fast, tutatumia loop ku-record mauzo
            // Lakini ingependeza zaidi kama kungekuwa na batch processing.
            // Kwa POS ndogo, hii inafanya kazi vizuri.
            
            foreach ($cartData as $item) {
                $productId = $item['product']['id'];
                $quantity = (int) $item['quantity'];
                
                // Fetch fresh product data to be safe
                $product = $this->firebase->getProduct($productId);
                
                if (!$product || $product['stock'] < $quantity) {
                    throw new Exception("Bidhaa {$item['product']['name']} haipo au imepungua stock.");
                }

                $totalPrice = $product['selling_price'] * $quantity;
                $profit = ($product['selling_price'] - $product['buying_price']) * $quantity;

                $this->firebase->recordSale([
                    'user_id' => $uid,
                    'product_id' => $productId,
                    'product_name' => $product['name'],
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'profit' => $profit,
                ]);
            }
            
            return redirect()->route('sales.create')->with('success', 'Mauzo yamekamilika kikamilifu!');

        } catch (Exception $e) {
            return back()->with('error', 'Imeshindikana: ' . $e->getMessage());
        }
    }
}
