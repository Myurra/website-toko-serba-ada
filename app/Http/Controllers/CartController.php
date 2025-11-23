<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($productId);
        
        // Check stock availability
        if ($product->stock < $request->quantity) {
            return redirect()->back()->with('error', 
                'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock);
        }

        // Check if product already in cart
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            // Check if total quantity in cart exceeds stock
            if ($newQuantity > $product->stock) {
                return redirect()->back()->with('error', 
                    'Total quantity melebihi stok yang tersedia. Stok tersedia: ' . $product->stock);
            }
            
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::with('product')->where('user_id', Auth::id())->findOrFail($id);
        
        // Check stock availability
        if ($cartItem->product->stock < $request->quantity) {
            return redirect()->back()->with('error', 
                'Stok produk tidak mencukupi. Stok tersedia: ' . $cartItem->product->stock);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Keranjang berhasil diupdate');
    }

    public function destroy($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    public function showCheckout()
{
    $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
    
    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
    }
    
    $total = $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });
    
    return view('checkout.show', compact('cartItems', 'total'));
}
}