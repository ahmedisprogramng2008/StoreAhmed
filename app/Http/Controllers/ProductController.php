<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // عرض المنتجات
    public function index()
    {
        $products = Product::all();
        return view('product.index', compact('products'));
    }

    // إضافة منتج من الفورم
    public function store(Request $request)
    {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Product::create([
            'name' => $request->name,
            'content' => $request->content,
            'price' => $request->price,
            'image' => $imageName,
        ]);

        return redirect()->back();
    }

    // إضافة منتج ديناميكي للسلة
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        $cart[$id] = [
            "name" => $product->name,
            "price" => $product->price,
            "image" => $product->image,
            "quantity" => 1
        ];

        session()->put('cart', $cart);
        return redirect()->route('cart');
    }

    // إضافة كارد استاتيك للسلة
    public function addStaticCart($id)
    {
        $cart = session()->get('cart', []);

        if ($id == 1) {
            $cart[$id] = [
                "name" => "iphone 16",
                "price" => 65350,
                "image" => "1.jfif",
                "quantity" => 1
            ];
        }

        if ($id == 2) {
            $cart[$id] = [
                "name" => "iphone 17 Pro Max",
                "price" => 100000,
                "image" => "2.jfif",
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart');
    }

    // عرض السلة
    public function cart()
    {
        return view('cart.index');
    }

    // حذف منتج من السلة
    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    // Checkout
    public function checkout()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Order Completed');
    }
}