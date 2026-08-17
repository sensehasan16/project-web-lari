@extends('layouts.admin')

@section('title', 'Ringkasan Dasbor')
@section('header_title', 'Ringkasan')

@section('content')
    <div class="mb-4">
        <h5 class="text-muted small font-weight-bold uppercase mb-1" style="letter-spacing: 0.5px;">Logistik MAU RUN</h5>
        <h2 class="font-weight-bold text-dark mb-0" style="letter-spacing: -0.5px;">Ringkasan Dasbor</h2>
    </div>

    {{-- ================= 4 INFO BOX / WIDGET ================= --}}
    <div class="row">
        <!-- Total Events Card -->
        <div class="col-lg-3 col-md-6 col-sm-12 stagger-item" style="--stagger-index: 0;">
            <div class="info-box bg-white">
                <span class="info-box-icon" style="background-color: rgba(22, 163, 74, 0.1) !important; color: #16a34a !important;">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Event</span>
                    <span class="info-box-number">{{ number_format($totalEvents) }}</span>
                    <span class="info-box-sub positive">
                        <i class="fas fa-arrow-up mr-1" style="font-size: 10px;"></i> +12% dari bulan lalu
                    </span>
                </div>
            </div>
        </div>

        <!-- Total Participants Card -->
        <div class="col-lg-3 col-md-6 col-sm-12 stagger-item" style="--stagger-index: 1;">
            <div class="info-box bg-white">
                <span class="info-box-icon" style="background-color: rgba(34, 211, 238, 0.1) !important; color: #0891b2 !important;">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Peserta</span>
                    <span class="info-box-number">
                        @if($totalParticipants >= 1000)
                            {{ number_format($totalParticipants / 1000, 1) }}k
                        @else
                            {{ number_format($totalParticipants) }}
                        @endif
                    </span>
                    @if($participantGrowth !== null)
                        <span class="info-box-sub {{ $participantGrowthPositive ? 'positive' : 'negative' }}">
                            <i class="fas fa-arrow-{{ $participantGrowthPositive ? 'up' : 'down' }} mr-1" style="font-size: 10px;"></i>
                            {{ $participantGrowthPositive ? '+' : '-' }}{{ $participantGrowth }}% dari bulan lalu
                        </span>
                    @else
                        <span class="info-box-sub forecast">
                            <i class="fas fa-info-circle mr-1" style="font-size: 10px;"></i>
                            {{ $totalParticipants > 0 ? 'Total terdaftar' : 'Belum ada data bulan lalu' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Total Revenue Card -->
        <div class="col-lg-3 col-md-6 col-sm-12 stagger-item" style="--stagger-index: 2;">
            <div class="info-box bg-white">
                <span class="info-box-icon" style="background-color: rgba(244, 63, 94, 0.1) !important; color: #e11d48 !important;">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pendapatan</span>
                    <span class="info-box-number">
                        @if($totalRevenue >= 1000000000)
                            Rp {{ number_format($totalRevenue / 1000000000, 1) }}M
                        @elseif($totalRevenue >= 1000000)
                            Rp {{ number_format($totalRevenue / 1000000, 1) }}Jt
                        @elseif($totalRevenue >= 1000)
                            Rp {{ number_format($totalRevenue / 1000, 1) }}K
                        @else
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        @endif
                    </span>
                    @if($revenueGrowth !== null)
                        <span class="info-box-sub {{ $revenueGrowthPositive ? 'positive' : 'negative' }}">
                            <i class="fas fa-arrow-{{ $revenueGrowthPositive ? 'up' : 'down' }} mr-1" style="font-size: 10px;"></i>
                            {{ $revenueGrowthPositive ? '+' : '-' }}{{ $revenueGrowth }}% dari bulan lalu
                        </span>
                    @else
                        <span class="info-box-sub forecast">
                            <i class="far fa-chart-bar mr-1" style="font-size: 10px;"></i>
                            {{ $totalRevenue > 0 ? 'Total pendapatan terkonfirmasi' : 'Belum ada pendapatan' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Active Coupons Card -->
        <div class="col-lg-3 col-md-6 col-sm-12 stagger-item" style="--stagger-index: 3;">
            <div class="info-box bg-white">
                <span class="info-box-icon" style="background-color: rgba(245, 158, 11, 0.1) !important; color: #d97706 !important;">
                    <i class="fas fa-ticket-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Kupon Aktif</span>
                    <span class="info-box-number">{{ number_format($activeCoupons) }}</span>
                    <span class="info-box-sub forecast">
                        <i class="fas fa-tag mr-1" style="font-size: 10px;"></i> Sistem DB Dinamis
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- ================= KOLOM KIRI (8) - CHART ================= --}}
        <div class="col-lg-8">
            <div class="card border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="card-title font-weight-bold mb-0">Kecepatan Pendaftaran</h5>
                    <span class="badge badge-light px-2.5 py-1" style="border-radius: 20px; font-weight: 600; font-size: 11px;">12 Bulan Terakhir</span>
                </div>
                <div class="card-body">
                    <canvas id="eventActivityChart" style="min-height: 310px;"></canvas>
                </div>
            </div>
        </div>

        {{-- ================= KOLOM KANAN (4) - UPCOMING EVENTS ================= --}}
        <div class="col-lg-4">
            <div class="card border-0 mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title font-weight-bold mb-0">Event Mendatang</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($upcomingEvents as $event)
                            <li class="list-group-item px-4 py-3 border-bottom border-light stagger-item" style="--stagger-index: {{ $loop->index }};">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted font-weight-bold">{{ $event->event_date->format('M d, Y') }}</small>
                                    @if ($event->quota_percentage >= 90)
                                        <span class="badge badge-danger text-uppercase font-weight-bold px-2 py-0.5" style="font-size: 9px; border-radius: 4px;">Hampir Penuh</span>
                                    @else
                                        <span class="badge badge-success text-uppercase font-weight-bold px-2 py-0.5" style="font-size: 9px; border-radius: 4px;">Dibuka</span>
                                    @endif
                                </div>
                                <div class="font-weight-bold text-dark mb-1">{{ $event->name }}</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        {{ $event->city->name }} &bull; {{ $event->quota_percentage }}% Terisi
                                    </small>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="small font-weight-bold text-success">
                                        Edit Detail <i class="fas fa-chevron-right ml-1" style="font-size: 9px;"></i>
                                    </a>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted p-4 text-center">Belum ada event mendatang.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer text-center bg-white border-top-0 py-3">
                    <a href="{{ route('admin.events.index') }}" class="small font-weight-bold text-success text-uppercase" style="letter-spacing: 0.5px;">
                        Lihat Semua Event Terjadwal <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Premium Insight Card -->
            <div class="card text-white border-0 shadow-sm" style="background-color: #0f172a; border-radius: 12px;">
                <div class="card-body p-4">
                    <span class="badge text-uppercase font-weight-black px-2.5 py-1 mb-3" style="background-color: #1e293b; color: #a3e635; font-size: 10px; font-weight: 800; letter-spacing: 0.5px;">Wawasan Premium</span>
                    <h5 class="font-weight-bold text-white mb-2" style="font-size: 16px; line-height: 1.3;">Puncak musim maraton dalam 12 hari.</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.5; color: #9ca3af !important;">Sistem memprediksi lonjakan pendaftaran peserta sebesar 25%. Optimalkan kuota dan kupon untuk memaksimalkan aliran pendapatan.</p>
                </div>
            </div>
        </div>
    </div>

   
    @if ($pendingCount > 0)
    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #f59e0b !important; background: #fffbeb;">
                <div class="card-body py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px; height:40px; border-radius:10px; background:rgba(245,158,11,0.12); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="fas fa-clock" style="color:#d97706; font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-dark mb-0" style="font-size:14px;">
                                <span style="color:#d97706;">{{ number_format($pendingCount) }}</span> Registrasi Belum Bayar
                            </div>
                            <div class="text-muted" style="font-size:12px;">
                                Peserta ini menduduki kuota slot namun belum menyelesaikan pembayaran. Hapus untuk membebaskan kuota.
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.participants.index') }}" class="btn btn-sm font-weight-bold px-3"
                           style="background:#fff; color:#374151; border:1px solid #e5e7eb; border-radius:8px; font-size:12px; text-decoration:none;">
                            <i class="fas fa-eye mr-1" style="font-size:10px;"></i> Lihat Peserta
                        </a>
                        <form method="POST" action="{{ route('admin.participants.purge-unpaid') }}" id="form-purge-all">
                            @csrf @method('DELETE')
                            <button type="button" onclick="confirmPurgeAll()"
                                    class="btn btn-sm font-weight-bold px-3"
                                    style="background:#d97706; color:#fff; border:1px solid #d97706; border-radius:8px; font-size:12px;">
                                <i class="fas fa-trash-alt mr-1" style="font-size:10px;"></i> Hapus Semua ({{ $pendingCount }})
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('eventActivityChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Pendaftaran Baru',
                data: {!! json_encode($chartData) !!},
                backgroundColor: '#16a34a', // Soft green color
                hoverBackgroundColor: '#14532d',
                borderRadius: 6,
                borderSkipped: false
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
                    grid: { display: false }
                },
                y: { 
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' }
                } 
            }
        }
    });
    function confirmPurgeAll() {
        if (confirm('⚠️ Hapus SEMUA {{ $pendingCount }} registrasi belum bayar?\n\nKuota slot akan dikembalikan ke masing-masing event.\nTindakan ini tidak dapat dibatalkan!')) {
            document.getElementById('form-purge-all').submit();
        }
    }
</script>
@endpush
