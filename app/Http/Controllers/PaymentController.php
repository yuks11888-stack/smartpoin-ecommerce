<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // Membuat Pembayaran Midtrans
    public function generate(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        try {
            $order = Order::findOrFail($request->order_id);
            abort_if($order->user_id != auth()->id(), 403);

            $payment = $this->createSnap($order);

            return response()->json([
                'success' => true,
                'data' => $payment,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Menampilkan Halaman Pembayaran
    public function show(Order $order)
    {
        // pesanan hanya boleh dibuka oleh pemiliknya
        abort_if($order->user_id != auth()->id(), 403);

        try {
            $payment = Payment::where('order_id', $order->id)
                ->latest()
                ->first();

            // token pembayaran baru hanya dibuat untuk pesanan yang masih menunggu bayar.
            // pesanan yang sudah kedaluwarsa/dibatalkan tidak dibuatkan token lagi karena
            // Midtrans menolak nomor pesanan yang sama dipakai dua kali, jadi pembeli
            // diarahkan checkout ulang (lihat pesan di halaman pembayaran).
            if ($order->status_pembayaran == 'Pending' && (!$payment || empty($payment->snap_token))) {
                $payment = $this->createSnap($order);
            }

            if (!$payment) {
                return redirect()->route('RiwayatOrder')
                    ->with('error', 'Data pembayaran untuk pesanan ini tidak ditemukan.');
            }

            $order->load('orderItems.product');

            session()->forget('keranjang');

            return view('landing.payment', compact('order', 'payment'));
        } catch (\Exception $e) {
            Log::error('Gagal membuat pembayaran Midtrans: ' . $e->getMessage());

            return redirect()->route('Checkout')
                ->with('error', 'Gagal membuat pembayaran: ' . $e->getMessage());
        }
    }

    // Membuat Transaksi Snap
    private function createSnap(Order $order)
    {
        $payment = Payment::where('order_id', $order->id)
            ->where('status', 'Pending')
            ->whereNotNull('snap_token')
            ->latest()
            ->first();

        if ($payment) {
            return $payment;
        }

        $metodePembayaran = $order->metode_pembayaran;

        $params = [
            'transaction_details' => [
                'order_id' => $order->nomor_pesanan,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->nama_depan,
                'last_name' => $order->nama_belakang,
                'email' => $order->email,
                'phone' => $order->nomor_telepon,
            ],
            'enabled_payments' => [$metodePembayaran],
        ];

        $snapToken = Snap::getSnapToken($params);

        return Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => $metodePembayaran,
            'jumlah' => $order->total,
            'status' => 'Pending',
            'snap_token' => $snapToken,
        ]);
    }

    // Memeriksa Status Pembayaran
    public function checkStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        try {
            $order = Order::findOrFail($request->order_id);
            abort_if($order->user_id != auth()->id(), 403);

            $data = (array) Transaction::status($order->nomor_pesanan);

            $this->updatePaymentStatus($order, $data);

            return response()->json([
                'success' => true,
                'status' => $data['transaction_status'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Menerima Notifikasi Pembayaran
    public function notifikasiPembayaran(Request $request)
    {
        $data = $request->all();
        $secret = config('services.midtrans.server_key');

        if (
            empty($secret) ||
            empty($data['signature_key']) ||
            empty($data['order_id']) ||
            empty($data['status_code']) ||
            !isset($data['gross_amount'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Data notifikasi tidak lengkap.',
            ], 401);
        }

        $signature = hash(
            'sha512',
            $data['order_id'] .
                $data['status_code'] .
                $data['gross_amount'] .
                $secret
        );

        if (!hash_equals($signature, $data['signature_key'])) {
            return response()->json([
                'success' => false,
                'message' => 'Signature tidak valid.',
            ], 401);
        }

        try {
            $order = Order::where(
                'nomor_pesanan',
                $data['order_id']
            )->firstOrFail();

            $this->updatePaymentStatus($order, $data);

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil diproses.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Memperbarui Status Pembayaran
    private function updatePaymentStatus(Order $order, array $data)
    {
        $status = $data['transaction_status'];

        $statusPembayaran = match ($status) {
            'settlement' => 'Berhasil',
            'capture' => ($data['fraud_status'] ?? '') == 'accept'
                ? 'Berhasil'
                : 'Pending',
            'pending' => 'Pending',
            'deny' => 'Ditolak',
            'cancel' => 'Dibatalkan',
            'expire' => 'Kedaluwarsa',
            default => 'Pending',
        };

        DB::transaction(function () use ($order, $data, $statusPembayaran) {
            $payment = Payment::where('order_id', $order->id)
                ->latest()
                ->firstOrFail();

            if (
                isset($data['gross_amount']) &&
                abs((float) $payment->jumlah - (float) $data['gross_amount']) > 0.01
            ) {
                throw new \RuntimeException('Nominal pembayaran tidak cocok.');
            }

            $payment->update([
                'transaction_id' => $data['transaction_id'] ?? $payment->transaction_id,
                'status' => $statusPembayaran,
                'paid_at' => $statusPembayaran == 'Berhasil'
                    ? ($payment->paid_at ?? now())
                    : $payment->paid_at,
            ]);

            // kunci baris pesanan supaya notifikasi dan cek status yang datang bersamaan
            // tidak sama-sama mengurangi stok
            $orderTerkunci = Order::with('orderItems')->lockForUpdate()->find($order->id);
            $sudahLunas = $orderTerkunci->status_pembayaran == 'Berhasil';

            if ($statusPembayaran == 'Berhasil' && !$sudahLunas) {
                $orderTerkunci->kurangiStok();
            }

            $order->update([
                'status_pembayaran' => $statusPembayaran,
                'status_pesanan' => $statusPembayaran == 'Berhasil'
                    ? 'Diproses'
                    : $order->status_pesanan,
            ]);
        });
    }
}
