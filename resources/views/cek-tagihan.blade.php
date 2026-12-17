<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Tagihan — Portal Member SIWIFI</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: "DM Sans", sans-serif; background-color: #f8fafc; }
    .display { font-family: "Fraunces", serif; }
    .input-field { width:100%; border:1px solid #cbd5e1; border-radius:12px; padding:.78rem .9rem; background:#fff; outline:none; }
    .input-field:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.16); }
    .modal { opacity:0; pointer-events:none; transition:opacity .22s ease; }
    .modal.is-open { opacity:1; pointer-events:auto; }
  </style>
</head>
<body class="flex flex-col min-h-screen justify-between">

  <!-- NAVBAR -->
  <header class="border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
      <a href="{{ route('home') }}" class="flex items-center gap-2">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-xl"><i data-lucide="wifi"></i></span>
        <span class="display text-2xl font-bold tracking-tight text-slate-900">SIWIFI</span>
      </a>
      <a href="{{ route('home') }}" class="text-sm font-bold text-slate-600 hover:text-blue-600 flex items-center gap-1">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Beranda
      </a>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="mx-auto w-full max-w-3xl px-5 py-12">
    <div class="text-center mb-8">
      <span class="inline-block rounded-full bg-blue-100 px-4 py-1 text-xs font-bold text-blue-700 mb-3">PORTAL PELANGGAN</span>
      <h1 class="display text-3xl font-bold text-slate-900 md:text-4xl">Cek & Bayar Tagihan Wi-Fi</h1>
      <p class="text-slate-600 mt-2">Masukkan No. WhatsApp / ID Pelanggan terdaftar untuk melihat tagihan bulanan.</p>
    </div>

    <!-- FORM PENCARIAN -->
    <div class="rounded-3xl bg-white p-6 shadow-xl border border-slate-200/80 mb-8">
      <form onsubmit="searchBill(event)" class="flex flex-col sm:flex-row gap-3">
        <input id="search-input" type="text" class="input-field text-slate-900 font-bold" placeholder="Contoh: 081234567890 atau SW-1001" required>
        <button type="submit" class="rounded-xl bg-blue-600 px-7 py-3 font-bold text-white hover:bg-blue-700 transition whitespace-nowrap flex items-center justify-center gap-2">
          <i data-lucide="search" class="h-4 w-4"></i> Cek Tagihan
        </button>
      </form>
    </div>

    <!-- HASIL PENCARIAN -->
    <div id="bill-result" class="hidden rounded-3xl bg-white p-6 md:p-8 text-slate-900 shadow-xl border border-slate-200/80">
      <!-- Diisi otomatis oleh JavaScript -->
    </div>
  </main>

  <!-- MODAL BAYAR TAGIHAN -->
  <div id="pay-modal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 md:p-8 shadow-2xl">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-xl text-slate-900">Pembayaran Tagihan</h3>
        <button onclick="closePayModal()" class="rounded-full p-2 bg-slate-100 hover:bg-slate-200"><i data-lucide="x"></i></button>
      </div>

      <form id="pay-bill-form" onsubmit="submitPayBill(event)">
        <input id="modal-bill-id" type="hidden">
        
        <div class="space-y-4">
          <div class="rounded-2xl bg-blue-50 p-4 border border-blue-100 text-center">
            <p class="text-xs text-slate-500 uppercase font-bold">Total Tagihan</p>
            <p id="modal-amount-display" class="text-2xl font-bold text-blue-600 mt-1">Rp 0</p>
          </div>

          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Metode Pembayaran</label>
            <select id="modal-payment-method" class="input-field" onchange="renderModalInstruction()" required>
              <option value="qris">QRIS (GoPay, OVO, Dana, ShopeePay, All Bank)</option>
              <option value="bca">Transfer Bank BCA</option>
              <option value="mandiri">Transfer Bank Mandiri</option>
            </select>
          </div>

          <div id="modal-payment-instruction" class="rounded-2xl bg-slate-50 border p-4 text-center">
            <!-- Instruksi Rekening / QRIS -->
          </div>
        </div>

        <button type="submit" class="mt-6 w-full rounded-xl bg-green-600 py-3 font-bold text-white hover:bg-green-700 transition">Konfirmasi Sudah Bayar</button>
        <p id="modal-msg" class="mt-2 text-sm font-semibold text-center"></p>
      </form>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="bg-slate-950 py-6 text-center text-xs text-slate-500">
    <p>© 2026 SIWIFI Network. Layanan Pembayaran Tagihan Internet Resmi.</p>
  </footer>

  <script>
    async function searchBill(e){
      e.preventDefault();
      const input = document.getElementById('search-input').value.trim();
      const resultDiv = document.getElementById('bill-result');

      resultDiv.classList.remove('hidden');
      resultDiv.innerHTML = '<p class="text-center font-bold text-blue-600 py-4">Mencari data tagihan pelanggan...</p>';

      try {
        const response = await fetch("{{ route('bill.check') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({ search: input })
        });

        const data = await response.json();

        if(response.ok){
          let html = `
            <div class="border-b pb-4 mb-5 flex justify-between items-start">
              <div>
                <h4 class="font-bold text-xl text-slate-900">${data.customer.name}</h4>
                <p class="text-xs text-slate-500 mt-1">ID Pelanggan: <strong class="text-slate-800">SW-${data.customer.id}</strong> • WA: ${data.customer.whatsapp}</p>
                <p class="text-xs text-slate-500">Paket Langganan: <span class="font-semibold text-blue-600">${data.customer.package}</span></p>
              </div>
              <span class="rounded-lg bg-green-100 text-green-700 px-3 py-1 text-xs font-bold">Status Aktif</span>
            </div>
            <h5 class="font-bold text-slate-800 mb-3 text-sm uppercase tracking-wider">Daftar Tagihan Bulanan:</h5>
          `;

          if(data.bills.length === 0){
            html += '<p class="text-sm text-slate-500 bg-slate-50 p-6 rounded-2xl text-center border border-dashed">Tidak ada tagihan aktif yang perlu dibayar saat ini.</p>';
          } else {
            data.bills.forEach(bill => {
              const isPaid = bill.status === 'PAID';
              const isPending = bill.status === 'PENDING_VERIFICATION';
              
              let statusBadge = `<span class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full font-bold">BELUM BAYAR</span>`;
              if(isPaid) statusBadge = `<span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full font-bold">LUNAS</span>`;
              if(isPending) statusBadge = `<span class="bg-yellow-100 text-yellow-700 text-xs px-3 py-1 rounded-full font-bold">MENUNGGU VERIFIKASI</span>`;

              html += `
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-50 border border-slate-200 p-4 rounded-2xl mb-3 gap-3">
                  <div>
                    <p class="font-bold text-slate-800">${bill.month}</p>
                    <p class="text-lg font-bold text-blue-600">Rp ${new Intl.NumberFormat('id-ID').format(bill.amount)}</p>
                  </div>
                  <div class="sm:text-right w-full sm:w-auto flex sm:flex-col justify-between items-center sm:items-end">
                    ${statusBadge}
                    ${!isPaid && !isPending ? `<button onclick="openPayModal(${bill.id},${bill.amount})" class="mt-2 text-xs bg-blue-600 text-white font-bold px-4 py-2 rounded-xl hover:bg-blue-700 shadow-sm transition">Bayar Sekarang</button>` : ''}
                  </div>
                </div>
              `;
            });
          }

          resultDiv.innerHTML = html;
        } else {
          resultDiv.innerHTML = `<p class="text-center font-bold text-red-600 py-4">${data.message}</p>`;
        }
      } catch(err) {
        resultDiv.innerHTML = `<p class="text-center font-bold text-red-600 py-4">Terjadi kesalahan koneksi.</p>`;
      }
    }

    function openPayModal(billId, amount){
      document.getElementById('modal-bill-id').value = billId;
      document.getElementById('modal-amount-display').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
      document.getElementById('modal-msg').textContent = '';
      renderModalInstruction();
      document.getElementById('pay-modal').classList.add('is-open');
    }

    function closePayModal(){
      document.getElementById('pay-modal').classList.remove('is-open');
    }

    function renderModalInstruction(){
      const method = document.getElementById('modal-payment-method').value;
      const target = document.getElementById('modal-payment-instruction');

      if(method === 'qris'){
        target.innerHTML = `
          <p class="text-xs font-bold text-slate-700 mb-2">Scan QRIS SIWIFI:</p>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=SIWIFI-BILL-PAYMENT" class="mx-auto rounded-xl border p-1 bg-white mb-1">
        `;
      } else if(method === 'bca'){
        target.innerHTML = `
          <p class="text-xs text-slate-500 uppercase font-bold">No. Rekening BCA</p>
          <p class="text-xl font-bold text-blue-600 my-1">8830-1928-4712</p>
          <p class="text-xs text-slate-600">a.n. PT SIWIFI NETWORK UTAMA</p>
        `;
      } else if(method === 'mandiri'){
        target.innerHTML = `
          <p class="text-xs text-slate-500 uppercase font-bold">No. Rekening Mandiri</p>
          <p class="text-xl font-bold text-blue-600 my-1">1370-0019-28371</p>
          <p class="text-xs text-slate-600">a.n. PT SIWIFI NETWORK UTAMA</p>
        `;
      }
    }

    async function submitPayBill(e){
      e.preventDefault();
      const msg = document.getElementById('modal-msg');
      msg.className = 'mt-2 text-sm font-semibold text-center text-blue-600';
      msg.textContent = 'Memproses konfirmasi pembayaran...';

      const payload = {
        bill_id: document.getElementById('modal-bill-id').value,
        payment_method: document.getElementById('modal-payment-method').value
      };

      try {
        const response = await fetch("{{ route('bill.pay') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify(payload)
        });

        const result = await response.json();

        if(response.ok){
          msg.className = 'mt-2 text-sm font-semibold text-center text-green-600';
          msg.textContent = result.message;
          setTimeout(() => {
            closePayModal();
            searchBill(new Event('submit'));
          }, 1800);
        } else {
          msg.className = 'mt-2 text-sm font-semibold text-center text-red-600';
          msg.textContent = 'Gagal memproses konfirmasi.';
        }
      } catch(err) {
        msg.className = 'mt-2 text-sm font-semibold text-center text-red-600';
        msg.textContent = 'Terjadi kesalahan sistem.';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
    });
  </script>
</body>
</html>