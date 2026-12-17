<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — SIWIFI</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: "Plus Jakarta Sans", sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50/60 to-sky-100/70 min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-blue-100 p-8 sm:p-10">
    <div class="flex flex-col items-center text-center mb-8">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white flex items-center justify-center shadow-lg shadow-blue-600/30 mb-4">
        <i data-lucide="wifi" class="w-7 h-7"></i>
      </div>
      <span class="text-xs font-extrabold uppercase tracking-widest text-blue-600 bg-blue-50 px-3 py-1 rounded-full mb-2">SIWIFI Management</span>
      <h1 class="text-2xl font-extrabold text-slate-900">Portal Login Admin</h1>
      <p class="text-xs text-slate-500 mt-1">Akses khusus administrator jaringan & verifikasi pelanggan</p>
    </div>

    @if(session('error'))
      <div class="flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold p-3.5 rounded-xl mb-6">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Administrator</label>
        <div class="relative">
          <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
          <input type="email" name="email" value="admin@siwifi.com" required
            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
        <div class="relative">
          <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
          <input type="password" name="password" placeholder="••••••••" required
            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition">
        </div>
      </div>

      <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-blue-600/25 transition flex items-center justify-center gap-2">
        <span>Masuk ke Dashboard</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
      <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-400 hover:text-blue-600 transition inline-flex items-center gap-1">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Beranda SIWIFI
      </a>
    </div>
  </div>

  <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
</body>
</html>