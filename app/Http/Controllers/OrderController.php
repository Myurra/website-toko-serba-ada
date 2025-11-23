<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // Tambahkan ini

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Order::with('items.product')->where('user_id', Auth::id());

        // Filter berdasarkan status
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->get();

        // Hitung jumlah untuk setiap status
        $statusCounts = [
            'all' => Order::where('user_id', Auth::id())->count(),
            'pending' => Order::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'processing' => Order::where('user_id', Auth::id())->where('status', 'processing')->count(),
            'completed' => Order::where('user_id', Auth::id())->where('status', 'completed')->count(),
        ];

        return view('orders.index', compact('orders', 'status', 'statusCounts'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'payment'])->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        // Validasi tanpa batasan minimal karakter
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string'
        ]);

        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong');
        }

        // Check stock availability
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()->back()->with(
                    'error',
                    'Stok produk "' . $item->product->name . '" tidak mencukupi. Stok tersedia: ' . $item->product->stock
                );
            }
        }

        try {
            $totalAmount = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber, // Tambahkan order_number
                'total_amount' => $totalAmount,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'status' => 'pending'
            ]);

            // Create order items dan update stock
            foreach ($cartItems as $item) {
                // Create order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);

                // Update product stock
                Product::where('id', $item->product_id)
                    ->decrement('stock', $item->quantity);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            return redirect()->route('payment.show', $order->id)
                ->with('success', 'Order berhasil dibuat! Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat proses checkout: ' . $e->getMessage());
        }
    }

    public function cancelOrder($orderId)
    {
        try {
            $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($orderId);

            if ($order->status === 'pending') {
                // Restore stock for each item
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }

                // Update order status
                $order->update(['status' => 'cancelled']);

                return redirect()->back()->with('success', 'Order berhasil dibatalkan dan stock telah dikembalikan');
            }

            return redirect()->back()->with('error', 'Tidak dapat membatalkan order yang sudah diproses');
        } catch (\Exception $e) {
            \Log::error('Cancel order error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan order.');
        }
    }

    public function showCheckoutForm()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.form', compact('cartItems', 'total'));
    }

    public function adminCompleteOrder(Request $request, $orderId)
    {
        // Cek apakah user adalah admin - PERBAIKAN: gunakan is_admin bukan isAdmin()
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melakukan aksi ini.');
        }

        \Log::info('Admin complete order started', [
            'order_id' => $orderId,
            'admin_id' => Auth::id(),
            'request_data' => $request->all()
        ]);

        try {
            $order = Order::with('user')->findOrFail($orderId);

            \Log::info('Order found', [
                'order_id' => $order->id,
                'current_status' => $order->status,
                'user_id' => $order->user_id
            ]);

            // Validasi: hanya order dengan status processing yang bisa diselesaikan
            if ($order->status !== 'processing') {
                \Log::warning('Order cannot be completed - wrong status', [
                    'order_id' => $order->id,
                    'current_status' => $order->status
                ]);
                return redirect()->back()->with('error', 'Hanya order yang sedang diproses yang bisa diselesaikan');
            }

            $request->validate([
                'completion_notes' => 'nullable|string|max:500'
            ]);

            \Log::info('Starting order completion update', [
                'order_id' => $order->id,
                'completion_notes' => $request->completion_notes
            ]);

            // Update order status dan catat siapa yang menyelesaikan
            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
                'completed_by' => Auth::id(),
                'completion_notes' => $request->completion_notes
            ]);

            \Log::info('Order successfully completed', [
                'order_id' => $order->id,
                'new_status' => 'completed'
            ]);

            return redirect()->back()->with('success', 'Order berhasil diselesaikan!');

        } catch (\Exception $e) {
            \Log::error('Admin complete order error: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'admin_id' => Auth::id(),
                'exception' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyelesaikan order: ' . $e->getMessage());
        }
    }

    // Method untuk admin melihat semua order
    public function adminIndex(Request $request)
    {
        // PERBAIKAN: gunakan is_admin bukan isAdmin()
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('home')->with('error', 'Akses ditolak.');
        }

        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $query = Order::with(['user', 'items.product', 'completer']);

        // Filter berdasarkan status
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Filter berdasarkan pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('shipping_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest()->paginate(20);

        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'status', 'statusCounts', 'search'));
    }

    // Method untuk admin melihat detail order
    public function adminShow($id)
    {
        // PERBAIKAN: gunakan is_admin bukan isAdmin()
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('home')->with('error', 'Akses ditolak.');
        }

        $order = Order::with(['user', 'items.product', 'payment', 'completer'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Tambahkan method untuk update status order oleh admin
    public function adminUpdateStatus(Request $request, $orderId)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        try {
            $order = Order::findOrFail($orderId);
            $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
            
            if (!in_array($request->status, $validStatuses)) {
                return redirect()->back()->with('error', 'Status tidak valid.');
            }

            $order->update(['status' => $request->status]);

            return redirect()->back()->with('success', 'Status order berhasil diupdate!');

        } catch (\Exception $e) {
            \Log::error('Update order status error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengupdate status order.');
        }
    }
}