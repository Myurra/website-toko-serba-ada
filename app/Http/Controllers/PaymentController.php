<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show($orderId)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($orderId);
        
        // Create or get payment record
        $payment = Payment::where('order_id', $orderId)->first();
        
        if (!$payment) {
            $payment = Payment::create([
                'order_id' => $orderId,
                'payment_method' => 'qris',
                'amount' => $order->total_amount,
                'status' => 'pending',
                'qris_reference' => 'QRIS' . date('YmdHis') . $orderId,
                'expired_at' => now()->addHours(2) // QRIS expired dalam 2 jam
            ]);
        }

        // Check if payment expired
        if ($payment->status === 'pending' && $payment->expired_at && $payment->expired_at->isPast()) {
            $payment->update(['status' => 'expired']);
            $order->update(['status' => 'cancelled']);
        }

        // Generate QRIS URL (simulasi)
        if (!$payment->qris_url) {
            $payment->update([
                'qris_url' => $this->generateQrisUrl($payment)
            ]);
        }

        return view('payments.show', compact('order', 'payment'));
    }

    public function process(Request $request, $orderId)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $payment = Payment::where('order_id', $orderId)->firstOrFail();
        
        // Check if payment is still valid
        if ($payment->status === 'expired') {
            return redirect()->back()->with('error', 'Pembayaran telah kedaluwarsa. Silakan buat order baru.');
        }

        // Upload payment proof
        if ($request->hasFile('payment_proof')) {
            $imagePath = $request->file('payment_proof')->store('payment-proofs', 'public');
            $payment->update([
                'payment_proof' => $imagePath,
                'status' => 'paid'
            ]);
        }

        // Update order status dari pending ke processing
        Order::find($orderId)->update(['status' => 'processing']);

        return redirect()->route('orders.show', $orderId)->with('success', 'Bukti pembayaran berhasil diupload. Pesanan sedang diproses.');
    }

    public function checkStatus($orderId)
    {
        $payment = Payment::where('order_id', $orderId)->firstOrFail();
        
        // Check if payment expired
        if ($payment->status === 'pending' && $payment->expired_at && $payment->expired_at->isPast()) {
            $payment->update(['status' => 'expired']);
            Order::find($orderId)->update(['status' => 'cancelled']);
        }

        return response()->json([
            'status' => $payment->status,
            'order_status' => Order::find($orderId)->status,
            'message' => $this->getStatusMessage($payment->status),
            'expired_at' => $payment->expired_at ? $payment->expired_at->format('Y-m-d H:i:s') : null
        ]);
    }

    private function generateQrisUrl(Payment $payment)
    {
        // Simulasi generate QRIS URL
        $amount = number_format($payment->amount, 0, '', '');
        $reference = $payment->qris_reference;
        $merchantName = "Toko Serba Ada";
        
        // Format QRIS standard (simplified untuk demo)
        $qrisData = "00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215{$merchantName}0303UME5204581253033605406{$amount}5802ID5913{$merchantName}6005Jakarta61051024062070703A016304";
        
        // Generate QR code URL menggunakan service external
        return "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrisData);
    }

    private function getStatusMessage($status)
    {
        $messages = [
            'pending' => 'Menunggu pembayaran',
            'paid' => 'Pembayaran berhasil',
            'failed' => 'Pembayaran gagal',
            'expired' => 'Pembayaran telah kedaluwarsa'
        ];

        return $messages[$status] ?? 'Status tidak diketahui';
    }
}