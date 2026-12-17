<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — SIWIFI</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: "Plus Jakarta Sans", sans-serif; background-color: #f4f7fb; }
  </style>
</head>
<body class="text-slate-800">

  <!-- TOP NAVBAR -->
  <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white flex items-center justify-center shadow-md shadow-blue-600/25">
          <i data-lucide="wifi" class="w-5 h-5"></i>
        </div>
        <div>
          <span class="font-extrabold text-lg tracking-tight text-slate-900">SI<span class="text-blue-600">WIFI</span></span>
          <span class="ml-2 text-[11px] font-bold uppercase tracking-wider bg-blue-50 text-blue-600 px-2.5 py-0.5 rounded-full border border-blue-100">Admin Panel</span>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 px-3.5 py-2 rounded-xl transition">
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Lihat Web
        </a>
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white px-3.5 py-2 rounded-xl transition">
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Keluar
          </button>
        </form>
      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-4 sm:px-8 py-8 space-y-8">

    <!-- HERO BANNER -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-blue-600 to-sky-500 p-6 sm:p-8 text-white shadow-xl shadow-blue-600/15">
      <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-blue-100 mb-1">Selamat Datang Kembali, {{ Auth::user()->name }}</p>
          <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pusat Kendali Pelanggan & Tagihan</h1>
          <p class="text-sm text-blue-100 mt-1 max-w-xl">Kelola persetujuan pemasangan Wi-Fi baru dan verifikasi bukti pembayaran bulanan dalam satu layar.</p>
        </div>
        <div class="flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-2.5 rounded-2xl text-xs font-semibold">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>Sistem Online • {{ now()->format('d M Y') }}</span>
        </div>
      </div>
      <div class="absolute -right-10 -bottom-16 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
    </div>

    <!-- 4 STATISTIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold text-slate-400 uppercase">Pendaftar Baru</span>
          <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="user-plus" class="w-4 h-4"></i></div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $pendingRegCount }} <span class="text-xs font-semibold text-amber-600">Menunggu ACC</span></div>
      </div>

      <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold text-slate-400 uppercase">Pelanggan Aktif</span>
          <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i data-lucide="users" class="w-4 h-4"></i></div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $activeCustomers }} <span class="text-xs font-semibold text-slate-400">Terpasang</span></div>
      </div>

      <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold text-slate-400 uppercase">Verifikasi Bayar</span>
          <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center"><i data-lucide="clock" class="w-4 h-4"></i></div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $pendingBillCount }} <span class="text-xs font-semibold text-sky-600">Antrean</span></div>
      </div>

      <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold text-slate-400 uppercase">Pendapatan Lunas</span>
          <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i data-lucide="wallet" class="w-4 h-4"></i></div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
      </div>
    </div>

    <!-- SECTION 1: ACC PENDAFTARAN CUSTOMER BARU -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
          </div>
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Persetujuan Pendaftaran Customer</h2>
            <p class="text-xs text-slate-500">Klik <strong>ACC Pasang</strong> untuk mengaktifkan pelanggan & menerbitkan tagihan pertama.</p>
          </div>
        </div>
        <span class="text-xs font-bold bg-blue-50 text-blue-600 px-3.5 py-1.5 rounded-full self-start sm:self-auto">
          Total {{ $registrations->count() }} Pendaftar
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50/80 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
            <tr>
              <th class="px-6 py-4">ID & Pelanggan</th>
              <th class="px-6 py-4">Paket Pilihan</th>
              <th class="px-6 py-4">Alamat Pemasangan</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-center">Aksi Admin</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @if($registrations->isEmpty())
              <tr>
                <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-xs">Belum ada pendaftaran pelanggan baru.</td>
              </tr>
            @else
              @foreach($registrations as $reg)
                <tr class="hover:bg-blue-50/30 transition">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-600 to-sky-400 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($reg->name, 0, 1)) }}
                      </div>
                      <div>
                        <p class="font-bold text-slate-900">{{ $reg->name }} <span class="text-[11px] text-slate-400 font-normal">#SW-{{ $reg->id }}</span></p>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $reg->whatsapp)) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 hover:underline mt-0.5">
                          <i data-lucide="phone" class="w-3 h-3"></i> {{ $reg->whatsapp }}
                        </a>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold px-3 py-1 rounded-lg">
                      <i data-lucide="zap" class="w-3 h-3"></i> {{ $reg->package }}
                    </span>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $reg->created_at->format('d M Y, H:i') }}</p>
                  </td>
                  <td class="px-6 py-4 text-xs text-slate-600 max-w-xs">
                    {{ $reg->address }}
                  </td>
                  <td class="px-6 py-4">
                    @if($reg->status === 'APPROVED')
                      <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> DI-ACC
                      </span>
                    @elseif($reg->status === 'REJECTED')
                      <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold px-3 py-1 rounded-full">
                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> DITOLAK
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-3 py-1 rounded-full">
                        <i data-lucide="hourglass" class="w-3.5 h-3.5"></i> MENUNGGU ACC
                      </span>
                    @endif
                  </td>
                  <td class="px-6 py-4 text-center">
                    @if($reg->status === 'PENDING' || !$reg->status)
                      <div class="flex items-center justify-center gap-2">
                        <button onclick="approveReg({{ $reg->id }}, '{{ $reg->name }}')" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm shadow-blue-600/20 transition">
                          <i data-lucide="check" class="w-3.5 h-3.5"></i> ACC Pasang
                        </button>
                        <button onclick="rejectReg({{ $reg->id }}, '{{ $reg->name }}')" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-rose-600 text-slate-600 hover:text-white text-xs font-bold px-3 py-2 rounded-xl transition">
                          <i data-lucide="x" class="w-3.5 h-3.5"></i> Tolak
                        </button>
                      </div>
                    @else
                      <span class="text-xs font-semibold text-slate-400">Terproses</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </section>

    <!-- SECTION 2: VERIFIKASI TAGIHAN BULANAN -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
            <i data-lucide="receipt" class="w-5 h-5"></i>
          </div>
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Verifikasi Pembayaran Tagihan</h2>
            <p class="text-xs text-slate-500">Daftar tagihan aktif & konfirmasi pembayaran masuk dari pelanggan.</p>
          </div>
        </div>
        <span class="text-xs font-bold bg-sky-50 text-sky-600 px-3.5 py-1.5 rounded-full self-start sm:self-auto">
          {{ $bills->count() }} Tagihan Tercatat
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50/80 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
            <tr>
              <th class="px-6 py-4">Pelanggan</th>
              <th class="px-6 py-4">Periode Bulan</th>
              <th class="px-6 py-4">Nominal</th>
              <th class="px-6 py-4">Metode</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-center">Verifikasi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @if($bills->isEmpty())
              <tr>
                <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-xs">Belum ada data tagihan. ACC pendaftaran di atas untuk menerbitkan tagihan pertama.</td>
              </tr>
            @else
              @foreach($bills as $bill)
                <tr class="hover:bg-blue-50/30 transition">
                  <td class="px-6 py-4">
                    <p class="font-bold text-slate-900">{{ $bill->customer->name ?? 'Pelanggan #'.$bill->customer_id }}</p>
                    <p class="text-xs text-slate-400">WA: {{ $bill->customer->whatsapp ?? '-' }}</p>
                  </td>
                  <td class="px-6 py-4 font-semibold text-slate-700">{{ $bill->month }}</td>
                  <td class="px-6 py-4 font-extrabold text-blue-600">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                  <td class="px-6 py-4 text-xs font-bold uppercase text-slate-500">{{ $bill->payment_method ?? '-' }}</td>
                  <td class="px-6 py-4">
                    @if($bill->status === 'PAID')
                      <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full">LUNAS</span>
                    @elseif($bill->status === 'PENDING_VERIFICATION')
                      <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-3 py-1 rounded-full">PENDING VERIFIKASI</span>
                    @else
                      <span class="bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold px-3 py-1 rounded-full">BELUM BAYAR</span>
                    @endif
                  </td>
                  <td class="px-6 py-4 text-center">
                    @if($bill->status === 'PENDING_VERIFICATION' || $bill->status === 'UNPAID')
                      <div class="flex justify-center gap-2">
                        <button onclick="approveBill({{ $bill->id }})" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-xl transition">Konfirmasi Lunas</button>
                        <button onclick="rejectBill({{ $bill->id }})" class="bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold px-3 py-1.5 rounded-xl transition">Tolak</button>
                      </div>
                    @else
                      <span class="text-xs font-semibold text-slate-400">Terverifikasi</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </section>

  </main>

  <script>
    const csrfToken = "{{ csrf_token() }}";

    async function approveReg(id, name) {
      if (!confirm(`ACC pendaftaran atas nama ${name}? Tagihan bulan pertama akan otomatis dibuat.`)) return;
      const res = await fetch(`/admin/registration/${id}/approve`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" }
      });
      const data = await res.json();
      if (res.ok) { alert(data.message); location.reload(); }
    }

    async function rejectReg(id, name) {
      if (!confirm(`Tolak pendaftaran atas nama ${name}?`)) return;
      const res = await fetch(`/admin/registration/${id}/reject`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" }
      });
      const data = await res.json();
      if (res.ok) { alert(data.message); location.reload(); }
    }

    async function approveBill(id) {
      if (!confirm('Konfirmasi pembayaran tagihan ini sebagai LUNAS?')) return;
      const res = await fetch(`/admin/bill/${id}/approve`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" }
      });
      const data = await res.json();
      if (res.ok) { alert(data.message); location.reload(); }
    }

    async function rejectBill(id) {
      if (!confirm('Tolak bukti pembayaran ini?')) return;
      const res = await fetch(`/admin/bill/${id}/reject`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" }
      });
      const data = await res.json();
      if (res.ok) { alert(data.message); location.reload(); }
    }

    document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
  </script>
</body>
</html>