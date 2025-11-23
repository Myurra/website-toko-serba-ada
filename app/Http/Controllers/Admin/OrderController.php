<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        $status = $request->get('status', 'all');
        $search = $request->get('search');
        
        $query = Order::with('user')->latest();
        
        // Filter berdasarkan status
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Filter berdasarkan pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('shipping_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        $orders = $query->paginate(20);
        
        // Stats untuk cards
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        return view('admin.orders.index', compact(
            'orders', 
            'status', 
            'search',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders'
        ));
    }

    public function show($id)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        $order = Order::with(['user', 'items.product', 'payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function completeOrder(Request $request, $orderId)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        try {
            $order = Order::findOrFail($orderId);

            // Validasi: hanya order dengan status processing yang bisa diselesaikan
            if ($order->status !== 'processing') {
                return redirect()->back()->with('error', 'Hanya order yang sedang diproses yang bisa diselesaikan');
            }

            // Update order status dan catat siapa yang menyelesaikan
            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
                'completed_by' => Auth::id(),
                'completion_notes' => $request->completion_notes
            ]);

            return redirect()->back()->with('success', 'Order berhasil diselesaikan!');

        } catch (\Exception $e) {
            \Log::error('Admin complete order error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyelesaikan order.');
        }
    }

    public function updateStatus(Request $request, $orderId)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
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