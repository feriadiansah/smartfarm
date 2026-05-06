<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Kelembapan & Pompa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-bold text-gray-700 mb-4">Grafik 24 Jam Terakhir</h3>

                <!-- Tempat Grafik -->
                <canvas id="kelembapanChart" height="100"></canvas>

            </div>
        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Tangkap data dari Controller Laravel (diubah jadi format JSON)
        const rawData = @json($grafikData);

        // 2. Pisahkan data untuk sumbu X (Jam/Waktu) dan Sumbu Y (Nilai Persentase)
        const labelWaktu = rawData.map(data => {
            // Potong format waktu, ambil jam dan menitnya saja (misal: "14:30")
            let date = new Date(data.created_at);
            return date.getHours() + ':' + (date.getMinutes() < 10 ? '0' : '') + date.getMinutes();
        });

        const nilaiKelembapan = rawData.map(data => data.moisture);

        // 3. Konfigurasi dan Gambar Grafiknya
        const ctx = document.getElementById('kelembapanChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelWaktu,
                datasets: [{
                    label: 'Kelembapan Tanah (%)',
                    data: nilaiKelembapan,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            // Ini kodingan ajaib untuk mengubah isi kotak keterangan
                            label: function(context) {
                                let index = context.dataIndex; // Ambil urutan data ke-berapa
                                let dataAsli = rawData[index]; // Tarik semua data dari database di titik itu

                                // Susun pesan yang mau ditampilkan
                                return [
                                    'Kelembapan: ' + context.parsed.y + '%',
                                    'Pompa: ' + dataAsli
                                    .status_pompa, // Pastikan nama kolom database-mu benar
                                    'Mode: ' + dataAsli.mode // Pastikan nama kolom database-mu benar
                                ];
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
