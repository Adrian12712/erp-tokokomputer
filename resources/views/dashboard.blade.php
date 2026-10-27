@extends('layouts.app')

@section('title', 'Dashboard Eksekutif')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-emerald-600"></i>
                <span>Selamat Datang, {{ Auth::user()->full_name }}!</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Ringkasan statistik operasional toko komputer & tren penjualan real-time</p>
        </div>
        <div class="flex items-center space-x-2 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl text-emerald-700 text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Real-time Update Active</span>
        </div>
    </div>

    <!-- Metrics Card (Statistik 4 Kolom) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Omset Harian -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Omset Hari Ini</span>
                <span id="widgetOmset" class="text-xl font-extrabold text-emerald-600 mt-1 block font-mono">
                    Rp {{ number_format($todayOmset, 0, ',', '.') }}
                </span>
            </div>
            <div class="w-11 h-11 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <!-- Card 2: Transaksi POS -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Transaksi POS Hari Ini</span>
                <span id="widgetSalesCount" class="text-xl font-extrabold text-slate-800 mt-1 block font-mono">
                    {{ $todaySalesCount }} Transaksi
                </span>
            </div>
            <div class="w-11 h-11 bg-blue-50 border border-blue-200 text-blue-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-cash-register"></i>
            </div>
        </div>

        <!-- Card 3: Servis Aktif -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Servis Aktif</span>
                <span class="text-xl font-extrabold text-purple-600 mt-1 block font-mono">
                    {{ $activeServicesCount }} Unit
                </span>
            </div>
            <div class="w-11 h-11 bg-purple-50 border border-purple-200 text-purple-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
        </div>

        <!-- Card 4: Stok Kritis -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Stok Kritis</span>
                <span class="text-xl font-extrabold text-rose-600 mt-1 block font-mono">
                    {{ $criticalStockCount }} Produk
                </span>
            </div>
            <div class="w-11 h-11 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Section Grafik & Tabel Antrean Servis -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Grafik Penjualan Real-time (8 Kolom) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm flex items-center space-x-2">
                        <i class="fa-solid fa-chart-line text-emerald-600"></i>
                        <span>Tren Omset Penjualan (7 Hari Terakhir)</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Grafik memperbarui data penjualan secara otomatis setiap 10 detik</p>
                </div>
                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-2 py-1 rounded">Live Sync</span>
            </div>
            <div class="h-64">
                <canvas id="realtimeChart"></canvas>
            </div>
        </div>

        <!-- Antrean Servis Terkini (4 Kolom) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                <span>Antrean Servis Terkini</span>
            </h3>

            <div class="space-y-3">
                @forelse($recentServices as $srv)
                <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 flex justify-between items-center text-xs">
                    <div>
                        <span class="font-bold text-slate-800 block">{{ $srv->unit_description }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $srv->sttp_number }} • {{ $srv->customer_name }}</span>
                    </div>
                    @php
                        $statusBadge = match($srv->status) {
                            'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Proses_Perbaikan' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Menunggu_Part' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold border {{ $statusBadge }}">
                        {{ str_replace('_', ' ', $srv->status) }}
                    </span>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-slate-400">
                    Belum ada antrean servis masuk.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let salesChart;

    function initChart() {
        const ctx = document.getElementById('realtimeChart').getContext('2d');
        
        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Omset Penjualan (Rp)',
                    data: [],
                    borderColor: '#059669', // Emerald 600
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#059669'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    },
                    y: {
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            font: { size: 10 },
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Load data pertama kali
        fetchChartData();

        // Interval refresh data otomatis setiap 10 detik
        setInterval(fetchChartData, 10000);
    }

    function fetchChartData() {
        fetch("{{ route('dashboard.chartApi') }}")
            .then(response => response.json())
            .then(data => {
                salesChart.data.labels = data.labels;
                salesChart.data.datasets[0].data = data.data;
                salesChart.update();

                // Update angka widget omset & transaksi POS secara realtime
                if(data.today_omset) {
                    document.getElementById('widgetOmset').innerText = data.today_omset;
                }
                if(data.today_sales_count !== undefined) {
                    document.getElementById('widgetSalesCount').innerText = data.today_sales_count + ' Transaksi';
                }
            })
            .catch(error => console.error('Error fetching realtime chart data:', error));
    }

    document.addEventListener('DOMContentLoaded', initChart);
</script>
@endsection