<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Bill;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'address' => 'required|string',
            'package' => 'required|string',
            'payment_method' => 'required|string',
            'proof_of_payment' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('proofs', 'public');
            $validated['proof_of_payment'] = $path;
        }

        Registration::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran & pembayaran Anda berhasil dikirim! Tim SIWIFI akan segera melakukan verifikasi.'
        ]);
    }

    // --- CEK TAGIHAN MEMBER ---
    public function checkBill(Request $request)
    {
        $request->validate([
            'search' => 'required|string'
        ]);

        $search = $request->search;

        // Cari pelanggan berdasarkan WhatsApp atau ID
        $customer = Registration::where('whatsapp', $search)
            ->orWhere('id', $search)
            ->first();

        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pelanggan / No. WhatsApp tidak ditemukan. Pastikan Anda sudah terdaftar sebagai member.'
            ], 404);
        }

        // Cari tagihan pelanggan tersebut
        $bills = Bill::where('customer_id', $customer->id)->get();

        return response()->json([
            'status' => 'success',
            'customer' => $customer,
            'bills' => $bills
        ]);
    }

    // --- BAYAR TAGIHAN BULANAN ---
    // --- BAYAR TAGIHAN BULANAN (TANPA UPLOAD BUKTI) ---
    public function payBill(Request $request)
    {
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'payment_method' => 'required|string',
        ]);

        $bill = Bill::findOrFail($request->bill_id);

        $bill->update([
            'payment_method' => $request->payment_method,
            'status' => 'PENDING_VERIFICATION' // Menunggu konfirmasi admin
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Konfirmasi pembayaran berhasil dikirim! Menunggu verifikasi admin.'
        ]);
    }
    // Method untuk menampilkan halaman khusus Cek Tagihan
public function billPage()
{
    return view('cek-tagihan');
}
}