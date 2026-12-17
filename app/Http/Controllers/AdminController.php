<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Bill;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($credentials['email'] === 'admin@siwifi.com' && Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email atau Password Admin salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function index()
    {
        $registrations = Registration::latest()->get();
        $bills = Bill::with('customer')->latest()->get();

        $totalRevenue = Bill::where('status', 'PAID')->sum('amount');
        $pendingRegCount = Registration::where('status', 'PENDING')->count();
        $pendingBillCount = Bill::where('status', 'PENDING_VERIFICATION')->count();
        $activeCustomers = Registration::where('status', 'APPROVED')->count();

        return view('dashboard', compact(
            'registrations',
            'bills',
            'totalRevenue',
            'pendingRegCount',
            'pendingBillCount',
            'activeCustomers'
        ));
    }

    public function approveRegistration($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => 'APPROVED']);

        $amount = 150000;
        if (str_contains($reg->package, '30')) {
            $amount = 250000;
        } elseif (str_contains($reg->package, '50') || str_contains($reg->package, '100')) {
            $amount = 350000;
        }

        Bill::create([
            'customer_id' => $reg->id,
            'month' => now()->translatedFormat('F Y'),
            'amount' => $amount,
            'status' => 'UNPAID',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Pendaftaran {$reg->name} di-ACC! Tagihan bulan pertama otomatis dibuat."
        ]);
    }

    public function rejectRegistration($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => 'REJECTED']);

        return response()->json([
            'status' => 'success',
            'message' => "Pendaftaran {$reg->name} telah ditolak."
        ]);
    }

    public function approveBill($id)
    {
        $bill = Bill::findOrFail($id);
        $bill->update(['status' => 'PAID']);
        return response()->json(['status' => 'success', 'message' => 'Pembayaran tagihan dikonfirmasi LUNAS!']);
    }

    public function rejectBill($id)
    {
        $bill = Bill::findOrFail($id);
        $bill->update(['status' => 'UNPAID']);
        return response()->json(['status' => 'success', 'message' => 'Pembayaran ditolak dan dikembalikan ke BELUM BAYAR.']);
    }
}