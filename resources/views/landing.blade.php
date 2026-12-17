<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIWIFI — Internet Cepat, Stabil & Tanpa Batas</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
  <style>
    :root { --sage:#4f709c; --deep:#1d2a44; --cream:#f4f6f9; --terracotta:#2196f3; --ink:#1e293b; }
    * { box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { margin:0; font-family:"DM Sans",sans-serif; color:var(--ink); background:#f4f6f9; }
    .display { font-family:"Fraunces",serif; }
    .site-shell { width:100%; overflow:hidden; }
    .nav-link { color:#334155; font-size:.9rem; font-weight:600; transition:.2s; }
    .nav-link:hover { color:#2563eb; }
    .hero-wash { background:linear-gradient(90deg,rgba(15,23,42,.92) 0%,rgba(15,23,42,.75) 50%,rgba(15,23,42,.2) 100%); }
    .property-card { transition:transform .25s ease,box-shadow .25s ease; }
    .property-card:hover { transform:translateY(-6px); box-shadow:0 20px 42px rgba(30,41,59,.12); }
    .modal { opacity:0; pointer-events:none; transition:opacity .22s ease; }
    .modal.is-open { opacity:1; pointer-events:auto; }
    .modal-panel { transform:translateY(20px); transition:transform .22s ease; }
    .modal.is-open .modal-panel { transform:translateY(0); }
    .input-field { width:100%; border:1px solid #cbd5e1; border-radius:12px; padding:.78rem .9rem; background:#fff; outline:none; }
    .input-field:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.16); }
    .step-indicator { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; position:relative; }
    .step-dot { width:32px; height:32px; border-radius:50%; background:#e2e8f0; color:#64748b; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:0.875rem; z-index:1; }
    .step-dot.active { background:#2563eb; color:#fff; }
    .step-dot.completed { background:#16a34a; color:#fff; }
  </style>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
</head>
<body>
  <div class="site-shell">
    <!-- NAVBAR -->
    <header class="fixed top-0 z-40 w-full border-b border-slate-200/80 bg-white/90 backdrop-blur">
      <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
        <a href="#beranda" class="flex items-center gap-2">
          <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-xl shadow-md shadow-blue-500/20"><i data-lucide="wifi"></i></span>
          <span class="display text-2xl font-bold tracking-tight text-slate-900">SIWIFI</span>
        </a>
        <div class="desktop-nav hidden md:flex items-center gap-7">
          <a class="nav-link" href="#beranda">Beranda</a>
          <a class="nav-link" href="#paket">Paket Internet</a>
          <button class="rounded-full bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-md hover:bg-blue-700 transition" type="button" onclick="openMultiStepModal('Home Basic 10 Mbps')">Pasang Sekarang</button>
          <a class="nav-link font-bold text-blue-600" href="{{ route('bill.page') }}">
  <i data-lucide="receipt" class="inline h-4 w-4"></i> Cek Tagihan
</a>
        </div>
      </nav>
    </header>

    <main>
      <!-- HERO SECTION -->
      <section id="beranda" class="relative min-h-[85vh] overflow-hidden flex items-center pt-20">
        <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1600&q=80" alt="WiFi Router">
        <div class="hero-wash absolute inset-0"></div>
        <div class="relative mx-auto flex max-w-7xl items-center px-5 lg:px-8">
          <div class="max-w-2xl py-20 text-white">
            <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-500/20 px-4 py-1.5 text-sm font-semibold text-blue-200 backdrop-blur">
              <i data-lucide="zap" class="h-4 w-4"></i> Fiber Optic 100% Cepat & Stabil
            </span>
            <h1 class="display mb-6 text-4xl font-bold leading-tight md:text-6xl">Nikmati Internet Tanpa Batas Bersama SIWIFI</h1>
            <p class="mb-9 max-w-xl text-lg text-slate-300">Solusi internet rumah & usaha super kencang, kuota unlimited tanpa FUP, latency rendah, dan harga ramah kantong.</p>
            <div class="flex flex-wrap gap-4">
              <a class="rounded-full bg-blue-600 px-7 py-3.5 font-bold text-white shadow-lg shadow-blue-600/30 hover:bg-blue-700 transition" href="#paket">Pilih Paket</a>
              <div class="flex flex-wrap gap-4">
      
            </div>
            </div>
          </div>
        </div>
      </section>

      <!-- KATALOG PAKET INTERNET -->
      <section id="paket" class="bg-slate-50 px-5 py-20 lg:px-8">
        <div class="mx-auto max-w-7xl">
          <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
              <p class="mb-2 text-sm font-bold uppercase tracking-wider text-blue-600">Pilihan Berlangganan</p>
              <h2 class="display text-3xl font-bold text-slate-900 md:text-4xl">Paket Internet Rumah & Bisnis</h2>
            </div>
          </div>

          <div class="grid gap-6 md:grid-cols-3">
            <!-- Paket 1 -->
            <article class="property-card overflow-hidden rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col justify-between p-8">
              <div>
                <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600 mb-4">Starter</span>
                <h3 class="display mb-1 text-2xl font-bold text-slate-900">Home Basic 10 Mbps</h3>
                <p class="mb-4 text-2xl font-bold text-blue-600">Rp150.000 <span class="text-xs font-normal text-slate-500">/bulan</span></p>
                <ul class="mb-6 space-y-3 text-sm text-slate-600">
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Speed up to 10 Mbps</li>
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Unlimited (Tanpa FUP)</li>
                </ul>
              </div>
              <button class="w-full rounded-xl bg-slate-900 py-3 font-bold text-white hover:bg-blue-600 transition" onclick="openMultiStepModal('Home Basic 10 Mbps')">Pilih Paket</button>
            </article>

            <!-- Paket 2 -->
            <article class="property-card relative overflow-hidden rounded-3xl bg-white border-2 border-blue-600 shadow-lg flex flex-col justify-between p-8">
              <span class="absolute top-0 right-0 bg-blue-600 text-white text-xs font-bold px-4 py-1.5 rounded-bl-xl">POPULER</span>
              <div>
                <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600 mb-4">Keluarga</span>
                <h3 class="display mb-1 text-2xl font-bold text-slate-900">Family Stream 30 Mbps</h3>
                <p class="mb-4 text-2xl font-bold text-blue-600">Rp250.000 <span class="text-xs font-normal text-slate-500">/bulan</span></p>
                <ul class="mb-6 space-y-3 text-sm text-slate-600">
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Speed up to 30 Mbps</li>
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Ideal untuk 4-7 Perangkat</li>
                </ul>
              </div>
              <button class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700 transition" onclick="openMultiStepModal('Family Stream 30 Mbps')">Pilih Paket</button>
            </article>

            <!-- Paket 3 -->
            <article class="property-card overflow-hidden rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col justify-between p-8">
              <div>
                <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600 mb-4">Gamer & Pro</span>
                <h3 class="display mb-1 text-2xl font-bold text-slate-900">Ultimate Pro 100 Mbps</h3>
                <p class="mb-4 text-2xl font-bold text-blue-600">Rp450.000 <span class="text-xs font-normal text-slate-500">/bulan</span></p>
                <ul class="mb-6 space-y-3 text-sm text-slate-600">
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Speed up to 100 Mbps</li>
                  <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-blue-600"></i> Low Latency Gaming</li>
                </ul>
              </div>
              <button class="w-full rounded-xl bg-slate-900 py-3 font-bold text-white hover:bg-blue-600 transition" onclick="openMultiStepModal('Ultimate Pro 100 Mbps')">Pilih Paket</button>
            </article>
          </div>
        </div>
      </section>


    <!-- FOOTER -->
    <footer class="bg-slate-950 px-5 py-12 text-slate-400 lg:px-8">
      <div class="mx-auto max-w-7xl flex justify-between items-center text-sm">
        <span class="display text-xl font-bold text-white">SIWIFI</span>
        <p>© 2026 SIWIFI Network. All rights reserved.</p>
      </div>
    </footer>
  </div>

  <!-- MODAL MULTI-STEP PENDAFTARAN & PEMBAYARAN -->
  <div id="registration-modal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="modal-panel max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 md:p-8">
      <div class="flex justify-between items-center mb-4">
        <h3 class="display text-2xl font-bold text-slate-900">Pendaftaran SIWIFI</h3>
        <button class="rounded-full p-2 bg-slate-100 hover:bg-slate-200" onclick="closeModal()"><i data-lucide="x"></i></button>
      </div>

      <!-- STEP INDICATOR -->
      <div class="step-indicator">
        <div id="dot-1" class="step-dot active">1</div>
        <div class="h-1 flex-1 bg-slate-200 mx-2"></div>
        <div id="dot-2" class="step-dot">2</div>
        <div class="h-1 flex-1 bg-slate-200 mx-2"></div>
        <div id="dot-3" class="step-dot">3</div>
      </div>

      <form id="multi-step-form" onsubmit="submitFinalForm(event)">
        <!-- FORM 1: DATA DIRI & ALAMAT -->
        <div id="step-1" class="step-content space-y-4">
          <h4 class="font-bold text-slate-800 text-lg border-b pb-2">Langkah 1: Data Pemohon</h4>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <input id="form-name" class="input-field" required placeholder="Contoh: Budi Santoso">
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
            <input id="form-wa" class="input-field" inputmode="tel" required placeholder="081234567890">
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap Pemasangan</label>
            <textarea id="form-address" class="input-field" rows="3" required placeholder="Nama Jalan, RT/RW, Kecamatan, Kota"></textarea>
          </div>
          <button type="button" class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700 transition mt-4" onclick="goToStep(2)">Lanjut ke Pilih Pembayaran →</button>
        </div>

        <!-- FORM 2: PILIH PAKET & METODE PEMBAYARAN -->
        <div id="step-2" class="step-content space-y-4 hidden">
          <h4 class="font-bold text-slate-800 text-lg border-b pb-2">Langkah 2: Paket & Metode Bayar</h4>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Paket Yang Dipilih</label>
            <select id="form-package" class="input-field" required>
              <option value="Home Basic 10 Mbps">Home Basic 10 Mbps — Rp150.000/bln</option>
              <option value="Family Stream 30 Mbps">Family Stream 30 Mbps — Rp250.000/bln</option>
              <option value="Ultimate Pro 100 Mbps">Ultimate Pro 100 Mbps — Rp450.000/bln</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Metode Pembayaran</label>
            <select id="form-payment" class="input-field" onchange="renderPaymentDetails()" required>
              <option value="qris">QRIS (GoPay, OVO, Dana, ShopeePay, All Bank)</option>
              <option value="bca">Transfer Bank BCA</option>
              <option value="mandiri">Transfer Bank Mandiri</option>
              <option value="dana">E-Wallet DANA / GoPay</option>
              <option value="cash">Bayar Tunai di Tempat (Saat Pemasangan)</option>
            </select>
          </div>
          <div class="flex gap-3 pt-2">
            <button type="button" class="w-1/3 rounded-xl bg-slate-200 py-3 font-bold text-slate-700 hover:bg-slate-300" onclick="goToStep(1)">← Kembali</button>
            <button type="button" class="w-2/3 rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700" onclick="goToStep(3)">Lanjut ke Bayar →</button>
          </div>
        </div>

        <!-- FORM 3: INSTRUKSI BAYAR & UPLOAD BUKTI -->
        <div id="step-3" class="step-content space-y-4 hidden">
          <h4 class="font-bold text-slate-800 text-lg border-b pb-2">Langkah 3: Rincian & Bukti Pembayaran</h4>
          
          <!-- AREA RINCIAN OTOMATIS BERDASARKAN METODE -->
          <div id="payment-instruction" class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-center">
            <!-- Akan diisi otomatis oleh JavaScript -->
          </div>

          <!-- UPLOAD BUKTI TRANSFER -->
          <div id="upload-proof-container">
            <label class="block text-sm font-bold text-slate-700 mb-1">Upload Bukti Transfer / Resi (Opsional)</label>
            <input id="form-proof" type="file" accept="image/*" class="input-field text-sm">
            <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG (Maks 2MB)</p>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="button" class="w-1/3 rounded-xl bg-slate-200 py-3 font-bold text-slate-700 hover:bg-slate-300" onclick="goToStep(2)">← Kembali</button>
            <button type="submit" class="w-2/3 rounded-xl bg-green-600 py-3 font-bold text-white hover:bg-green-700 shadow-md">Selesaikan Pendaftaran</button>
          </div>
          <p id="form-message" class="mt-2 text-sm font-semibold text-center"></p>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openMultiStepModal(packageName){
      if(packageName) document.getElementById('form-package').value = packageName;
      goToStep(1);
      document.getElementById('form-message').textContent = '';
      document.getElementById('registration-modal').classList.add('is-open');
    }

    function closeModal(){
      document.getElementById('registration-modal').classList.remove('is-open');
    }

    function goToStep(stepNumber){
      // Validasi Step 1 sebelum ke Step 2
      if(stepNumber === 2){
        const name = document.getElementById('form-name').value.trim();
        const wa = document.getElementById('form-wa').value.trim();
        const addr = document.getElementById('form-address').value.trim();
        if(!name || !wa || !addr){
          alert('Mohon lengkapi Nama, WhatsApp, dan Alamat Anda terlebih dahulu.');
          return;
        }
      }

      // Sembunyikan semua step
      document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));
      document.getElementById('step-' + stepNumber).classList.remove('hidden');

      // Update indicator dots
      for(let i = 1; i <= 3; i++){
        const dot = document.getElementById('dot-' + i);
        if(i === stepNumber){
          dot.className = 'step-dot active';
        } else if(i < stepNumber){
          dot.className = 'step-dot completed';
        } else {
          dot.className = 'step-dot';
        }
      }

      if(stepNumber === 3){
        renderPaymentDetails();
      }
    }

    function renderPaymentDetails(){
      const method = document.getElementById('form-payment').value;
      const instructionDiv = document.getElementById('payment-instruction');
      const uploadDiv = document.getElementById('upload-proof-container');

      if(method === 'qris'){
        uploadDiv.classList.remove('hidden');
        instructionDiv.innerHTML = `
          <p class="text-sm font-bold text-slate-700 mb-2">Scan QRIS SIWIFI di bawah ini:</p>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=SIWIFI-PAYMENT-OFFICIAL" alt="QRIS SIWIFI" class="mx-auto rounded-xl border border-slate-300 p-2 bg-white shadow-sm mb-2">
          <p class="text-xs text-slate-500">Mendukung GoPay, OVO, Dana, ShopeePay, BCA Mobile, dll.</p>
        `;
      } else if(method === 'bca'){
        uploadDiv.classList.remove('hidden');
        instructionDiv.innerHTML = `
          <p class="text-xs text-slate-500 uppercase font-bold">Transfer Bank BCA</p>
          <p class="text-2xl font-bold text-blue-600 my-1 tracking-wider">8830-1928-4712</p>
          <p class="text-xs text-slate-600">a.n. <strong>PT SIWIFI NETWORK UTAMA</strong></p>
        `;
      } else if(method === 'mandiri'){
        uploadDiv.classList.remove('hidden');
        instructionDiv.innerHTML = `
          <p class="text-xs text-slate-500 uppercase font-bold">Transfer Bank Mandiri</p>
          <p class="text-2xl font-bold text-blue-600 my-1 tracking-wider">1370-0019-28371</p>
          <p class="text-xs text-slate-600">a.n. <strong>PT SIWIFI NETWORK UTAMA</strong></p>
        `;
      } else if(method === 'dana'){
        uploadDiv.classList.remove('hidden');
        instructionDiv.innerHTML = `
          <p class="text-xs text-slate-500 uppercase font-bold">E-Wallet DANA / GoPay</p>
          <p class="text-2xl font-bold text-blue-600 my-1 tracking-wider">0812-3456-7890</p>
          <p class="text-xs text-slate-600">a.n. <strong>SIWIFI Official</strong></p>
        `;
      } else if(method === 'cash'){
        uploadDiv.classList.add('hidden');
        instructionDiv.innerHTML = `
          <i data-lucide="wallet" class="mx-auto h-10 w-10 text-green-600 mb-2"></i>
          <p class="text-sm font-bold text-slate-800">Pembayaran Tunai (COD)</p>
          <p class="text-xs text-slate-600 mt-1">Pembayaran dilakukan secara tunai langsung kepada teknisi SIWIFI setelah pemasangan modem selesai.</p>
        `;
        lucide.createIcons();
      }
    }

    async function submitFinalForm(e){
      e.preventDefault();
      const msg = document.getElementById('form-message');
      msg.className = 'mt-2 text-sm font-semibold text-center text-blue-600';
      msg.textContent = 'Mengirim data pendaftaran...';

      const formData = new FormData();
      formData.append('name', document.getElementById('form-name').value.trim());
      formData.append('whatsapp', document.getElementById('form-wa').value.trim());
      formData.append('address', document.getElementById('form-address').value.trim());
      formData.append('package', document.getElementById('form-package').value);
      formData.append('payment_method', document.getElementById('form-payment').value);
      
      const proofFile = document.getElementById('form-proof').files[0];
      if(proofFile){
        formData.append('proof_of_payment', proofFile);
      }

      try {
        const response = await fetch("{{ route('register.store') }}", {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: formData
        });

        const result = await response.json();

        if(response.ok){
          msg.className = 'mt-2 text-sm font-semibold text-center text-green-600';
          msg.textContent = result.message;
          e.target.reset();
          setTimeout(closeModal, 3500);
        } else {
          msg.className = 'mt-2 text-sm font-semibold text-center text-red-600';
          msg.textContent = 'Gagal mengirim pendaftaran. Periksa kembali isian Anda.';
        }
      } catch(err) {
        msg.className = 'mt-2 text-sm font-semibold text-center text-red-600';
        msg.textContent = 'Terjadi kesalahan sistem/jaringan.';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
    });

    async function searchBill(e){
  e.preventDefault();
  const input = document.getElementById('search-input').value.trim();
  const resultDiv = document.getElementById('bill-result');

  resultDiv.classList.remove('hidden');
  resultDiv.innerHTML = '<p class="text-center font-bold text-blue-600">Mencari data tagihan...</p>';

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
        <div class="border-b pb-4 mb-4">
          <h4 class="font-bold text-lg text-slate-900">${data.customer.name}</h4>
          <p class="text-xs text-slate-500">ID Pelanggan: SW-${data.customer.id} • WA: ${data.customer.whatsapp}</p>
          <p class="text-xs text-slate-500">Paket: ${data.customer.package}</p>
        </div>
        <h5 class="font-bold text-slate-800 mb-3">Daftar Tagihan:</h5>
      `;

      if(data.bills.length === 0){
        html += '<p class="text-sm text-slate-500 bg-slate-100 p-4 rounded-xl text-center">Belum ada tagihan aktif untuk Anda.</p>';
      } else {
        data.bills.forEach(bill => {
          const isPaid = bill.status === 'PAID';
          const isPending = bill.status === 'PENDING_VERIFICATION';

          let statusBadge = `<span class="bg-red-100 text-red-600 text-xs px-2.5 py-1 rounded-full font-bold">BELUM BAYAR</span>`;
          if(isPaid) statusBadge = `<span class="bg-green-100 text-green-600 text-xs px-2.5 py-1 rounded-full font-bold">LUNAS</span>`;
          if(isPending) statusBadge = `<span class="bg-yellow-100 text-yellow-600 text-xs px-2.5 py-1 rounded-full font-bold">MENUNGGU VERIFIKASI</span>`;

          html += `
            <div class="flex justify-between items-center bg-slate-50 border border-slate-200 p-4 rounded-2xl mb-3">
              <div>
                <p class="font-bold text-slate-800">${bill.month}</p>
                <p class="text-sm font-bold text-blue-600">Rp ${new Intl.NumberFormat('id-ID').format(bill.amount)}</p>
              </div>
              <div class="text-right">
                ${statusBadge}
                ${!isPaid && !isPending ? `<button onclick="openPayBillModal(${bill.id},${bill.amount})" class="block mt-2 text-xs bg-blue-600 text-white font-bold px-3 py-1.5 rounded-lg hover:bg-blue-700">Bayar Sekarang</button>` : ''}
              </div>
            </div>
          `;
        });
      }

      resultDiv.innerHTML = html;
    } else {
      resultDiv.innerHTML = `<p class="text-center font-bold text-red-600">${data.message}</p>`;
    }
  } catch(err) {
    resultDiv.innerHTML = `<p class="text-center font-bold text-red-600">Terjadi kesalahan koneksi.</p>`;
  }
}
  </script>
</body>
</html>