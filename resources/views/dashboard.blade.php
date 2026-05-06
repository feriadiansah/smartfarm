<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight text-center">
            {{ __('🌱 Smart Garden Control') }}
        </h2>
    </x-slot>

    <!-- Pastikan Controller kamu mengirimkan variabel $moisture, $mode, dan $pump_status -->
    <div class="py-8 max-w-md mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- 1. KARTU KELEMBAPAN -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border-t-4 border-emerald-500 text-center p-6">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-4">Kelembapan Tanah</h3>

            <!-- Style background dinamis berdasarkan data terakhir dari database -->
            <div id="gauge-circle"
                class="relative w-48 h-48 mx-auto rounded-full flex items-center justify-center shadow-inner"
                style="background: conic-gradient({{ $moisture < 40 ? '#ef4444' : '#10b981' }} {{ $moisture }}%, #e5e7eb 0);">

                <div class="absolute w-40 h-40 bg-white rounded-full"></div>

                <!-- Menampilkan angka dari database -->
                <span class="relative text-5xl font-black {{ $moisture < 40 ? 'text-red-500' : 'text-emerald-500' }}" id="moisture-text">
                    {{ $moisture }}%
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-4">Status:
                <span id="status-text" class="font-bold {{ $moisture < 40 ? 'text-red-500' : 'text-emerald-500' }}">
                    {{ $moisture < 40 ? 'Tanah Kering (Butuh Air)' : 'Kondisi Ideal' }}
                </span>
            </p>
        </div>

        <!-- 2. MODE OPERASI -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-6 text-center">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-4">Mode Operasi</h3>

            <div class="flex justify-center items-center space-x-4">
                <span class="font-bold {{ $mode == 'otomatis' ? 'text-gray-700' : 'text-gray-400' }}">Otomatis</span>

                <label class="relative inline-flex items-center cursor-pointer">
                    <!-- Checkbox otomatis tercentang jika mode adalah manual -->
                    <input type="checkbox" {{ $mode == 'manual' ? 'checked' : '' }} class="sr-only peer" id="mode-toggle">
                    <div class="w-14 h-7 bg-emerald-500 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gray-400">
                    </div>
                </label>

                <span class="font-bold {{ $mode == 'manual' ? 'text-gray-700' : 'text-gray-400' }}">Manual</span>
            </div>
        </div>

        <!-- 3. KONTROL POMPA -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-6 text-center transition-all duration-300">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-4">Kontrol Pompa</h3>

            <!-- Tombol berubah warna dan status berdasarkan mode dan status_pompa dari database -->
            <button id="pump-btn"
                class="w-full py-4 rounded-2xl text-white font-bold text-xl shadow-lg transition-all duration-300
                {{ $mode == 'otomatis' ? 'bg-gray-300 cursor-not-allowed' : ($pump_status ? 'bg-blue-500 hover:bg-blue-600' : 'bg-gray-500 hover:bg-gray-600') }}"
                {{ $mode == 'otomatis' ? 'disabled' : '' }}>
                {{ $mode == 'otomatis' ? 'POMPA OTOMATIS' : ($pump_status ? 'POMPA NYALA' : 'POMPA MATI') }}
            </button>
            <p class="text-xs text-gray-400 mt-3">*Tombol hanya aktif dalam Mode Manual</p>
        </div>

    </div>

    <script>
        // Menggunakan konstanta untuk elemen agar tidak perlu ditarik berulang kali
        const moistureText = document.getElementById('moisture-text');
        const statusText = document.getElementById('status-text');
        const gaugeCircle = document.getElementById('gauge-circle');
        const modeToggle = document.getElementById('mode-toggle');
        const pumpBtn = document.getElementById('pump-btn');

        // Fungsi polling tiap 2 detik untuk update data tanpa refresh halaman
        setInterval(function() {
            fetch('/api/web/data')
                .then(response => response.json())
                .then(data => {
                    // 1. UPDATE ANGKA & WARNA GAUGE
                    moistureText.innerText = data.moisture + '%';
                    const color = data.moisture < 40 ? '#ef4444' : '#10b981';
                    const textColor = data.moisture < 40 ? 'relative text-5xl font-black text-red-500' : 'relative text-5xl font-black text-emerald-500';
                    const statusLabel = data.moisture < 40 ? 'Tanah Kering (Butuh Air)' : 'Kondisi Ideal';
                    const statusClass = data.moisture < 40 ? 'font-bold text-red-500' : 'font-bold text-emerald-500';

                    gaugeCircle.style.background = `conic-gradient(${color} ${data.moisture}%, #e5e7eb 0)`;
                    moistureText.className = textColor;
                    statusText.innerText = statusLabel;
                    statusText.className = statusClass;

                    // 2. UPDATE POSISI TOGGLE
                    modeToggle.checked = (data.mode === 'manual');

                    // 3. UPDATE TOMBOL POMPA
                    if (data.mode === 'otomatis') {
                        pumpBtn.disabled = true;
                        pumpBtn.innerText = "POMPA OTOMATIS";
                        pumpBtn.className = "w-full py-4 rounded-2xl text-white font-bold text-xl shadow-lg bg-gray-300 cursor-not-allowed";
                    } else {
                        pumpBtn.disabled = false;
                        if (data.pump_status == 1 || data.pump_status == true) {
                            pumpBtn.innerText = "POMPA NYALA";
                            pumpBtn.className = "w-full py-4 rounded-2xl text-white font-bold text-xl shadow-lg bg-blue-500 hover:bg-blue-600";
                        } else {
                            pumpBtn.innerText = "POMPA MATI";
                            pumpBtn.className = "w-full py-4 rounded-2xl text-white font-bold text-xl shadow-lg bg-gray-500 hover:bg-gray-600";
                        }
                    }
                });
        }, 2000);

        // Event listener untuk perubahan Mode
        modeToggle.addEventListener('change', function() {
            let newMode = this.checked ? 'manual' : 'otomatis';
            fetch('/api/web/set-mode', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ mode: newMode })
            });
        });

        // Event listener untuk kontrol Pompa (Manual)
        pumpBtn.addEventListener('click', function() {
            let isCurrentlyOn = pumpBtn.innerText.includes('NYALA');
            let newPumpStatus = !isCurrentlyOn;
            fetch('/api/web/set-pump', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ pump_status: newPumpStatus })
            });
        });
    </script>
</x-app-layout>
