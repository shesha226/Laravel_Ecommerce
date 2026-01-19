<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCart;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->role == 'user') {
            $products = Product::all(); // Add this line
            return view('dashboard', compact('products'));
        } else if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }
    }

    public function home()
    {
        $products = Product::all();
        return view('index', compact('products'));
    }

    public function produt_deatail($id)
    {
        $product = Product::findOrFail($id);
        return view('product_detail', compact('product'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $product_cart = new ProductCart();
        $product_cart->user_id = Auth::id();
        $product_cart->product_id = $product->id;
        $product_cart->save();
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
}
