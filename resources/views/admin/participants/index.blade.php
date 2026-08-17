@extends('layouts.admin')

@section('title', $selectedEvent ? 'Peserta — ' . $selectedEvent->name : 'Manajemen Peserta')
@section('header_title', $selectedEvent ? $selectedEvent->name : 'Manajemen Peserta')

@push('styles')
<style>
    .event-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        color: #6b7280;
        background-color: #f3f4f6;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .event-tab:hover {
        background-color: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
        text-decoration: none;
        transform: translateY(-1px);
    }
    .event-tab.active {
        background-color: #14532d;
        color: #ffffff;
        border-color: #14532d;
    }
    .event-tab .badge-count {
        background-color: rgba(255,255,255,0.2);
        color: inherit;
        font-size: 10px;
        padding: 1px 6px;
        border-radius: 10px;
        font-weight: 800;
    }
    .event-tab:not(.active) .badge-count {
        background-color: #e5e7eb;
        color: #374151;
    }

    .metric-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px 24px;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                    border-color 0.3s ease;
    }
    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px -8px rgba(0,0,0,0.08);
        border-color: rgba(20, 83, 45, 0.25);
    }
    .metric-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #9ca3af;
        margin-bottom: 4px;
    }
    .metric-value {
        font-size: 26px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }
    .metric-sub {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
        margin-top: 2px;
    }
    .metric-accent {
        display: inline-block;
        width: 3px;
        border-radius: 2px;
        height: 36px;
        margin-right: 14px;
        flex-shrink: 0;
    }

    .jersey-chip {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        background: #f3f4f6;
        border-radius: 10px;
        padding: 8px 12px;
        min-width: 52px;
        transition: background 0.2s;
    }
    .jersey-chip:hover { background: #e9faf0; }
    .jersey-chip .j-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #6b7280;
    }
    .jersey-chip .j-count {
        font-size: 18px;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .bib-chip {
        display: inline-block;
        background: #0f172a;
        color: #a3e635;
        font-size: 11px;
        font-weight: 900;
        padding: 3px 10px;
        border-radius: 6px;
        letter-spacing: 0.5px;
        font-style: italic;
        border: 1px solid #374151;
        white-space: nowrap;
    }
    .bib-chip-empty {
        background: #f3f4f6;
        color: #9ca3af;
        font-style: normal;
        font-weight: 700;
        border-color: #e5e7eb;
    }
    #participants-table thead th {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #9ca3af;
        border-bottom: 2px solid #f3f4f6;
        padding: 12px 14px;
        background: #fff;
    }
    #participants-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 13px;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
    }
    #participants-table tbody tr:hover td {
        background-color: #f9fafb;
    }
    .status-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }
    .pill-paid    { background: #dcfce7; color: #15803d; }
    .pill-pending { background: #fef9c3; color: #854d0e; }
    .pill-failed  { background: #fee2e2; color: #991b1b; }

    .stagger-item {
        animation: staggerFadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        animation-delay: calc(var(--stagger-index, 0) * 80ms);
    }
    @keyframes staggerFadeIn {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')

{{-- Flash Messages --}}
@if (session('success'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2" role="alert"
         style="background:#dcfce7; color:#15803d; border-radius:10px; font-size:13px; font-weight:600;">
        <i class="fas fa-check-circle" style="font-size:15px;"></i>
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2" role="alert"
         style="background:#fee2e2; color:#991b1b; border-radius:10px; font-size:13px; font-weight:600;">
        <i class="fas fa-exclamation-circle" style="font-size:15px;"></i>
        {{ session('error') }}
    </div>
@endif
@if (session('info'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2" role="alert"
         style="background:#fef9c3; color:#854d0e; border-radius:10px; font-size:13px; font-weight:600;">
        <i class="fas fa-info-circle" style="font-size:15px;"></i>
        {{ session('info') }}
    </div>
@endif


<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        @if ($selectedEvent)
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('admin.participants.index') }}"
                   class="text-muted small font-weight-bold text-decoration-none"
                   style="font-size: 12px;">
                    <i class="fas fa-arrow-left mr-1" style="font-size: 10px;"></i> Semua Peserta
                </a>
            </div>
            <h2 class="font-weight-bold text-dark mb-0" style="letter-spacing: -0.5px;">
                Daftar Peserta:
                <span style="color: #14532d;">{{ $selectedEvent->name }}</span>
            </h2>
            <p class="text-muted small mb-0 mt-1">
                {{ $selectedEvent->category->name }}
                &bull; {{ $selectedEvent->event_date->format('d M Y') }}
                &bull; {{ $selectedEvent->city->name }}
            </p>
        @else
            <h2 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.5px;">Manajemen Peserta</h2>
            <p class="text-muted small mb-0">Lihat dan kelola seluruh peserta terdaftar di semua event.</p>
        @endif
    </div>

    <div class="d-flex gap-2">
        {{-- Hapus Pending --}}
        @php $pendingInScope = $registrations->where('payment_status','pending')->count(); @endphp
        @if ($pendingInScope > 0)
        <form method="POST" action="{{ route('admin.participants.purge-unpaid') }}" id="form-purge-event">
            @csrf @method('DELETE')
            @if($selectedEvent)
                <input type="hidden" name="event_id" value="{{ $selectedEvent->id }}">
            @endif
            <button type="button"
                    onclick="confirmPurgeEvent({{ $pendingInScope }}, {{ $selectedEvent ? 'true' : 'false' }})"
                    class="btn btn-sm font-weight-bold px-3 py-2 d-flex align-items-center gap-2"
                    style="background:#fef3c7; color:#d97706; border:1px solid #fcd34d; border-radius:8px; font-size:12px; transition: all 0.2s ease;"
                    onmouseover="this.style.background='#fde68a'" onmouseout="this.style.background='#fef3c7'">
                <i class="fas fa-trash-alt" style="font-size:10px;"></i>
                Hapus Pending ({{ $pendingInScope }})
            </button>
        </form>
        @endif

        <a href="{{ route('admin.participants.export', $selectedEvent ? ['event_id' => $selectedEvent->id] : []) }}"
           id="btn-export-csv"
           class="btn btn-sm font-weight-bold px-3 py-2 d-flex align-items-center gap-2"
           style="background:#14532d; color:#ffffff; border:1px solid #14532d; border-radius:8px; font-size:12px; text-decoration:none; transition: all 0.2s ease;"
           title="{{ $selectedEvent ? 'Export peserta event: ' . $selectedEvent->name : 'Export semua peserta' }}"
           onmouseover="this.style.background='#166534'"
           onmouseout="this.style.background='#14532d'"
           onclick="
               var btn = this;
               btn.innerHTML = '<i class=\'fas fa-spinner fa-spin mr-1\' style=\'font-size:11px;\'></i> Mengekspor...';
               btn.style.pointerEvents = 'none'; btn.style.opacity = '0.75';
               setTimeout(function(){ btn.innerHTML = '<i class=\'fas fa-download mr-1\' style=\'font-size:11px;\'></i> Export CSV'; btn.style.pointerEvents=''; btn.style.opacity=''; }, 3000);
           ">
            <i class="fas fa-download mr-1" style="font-size: 11px;"></i> Export CSV
        </a>
    </div>
</div>

<div class="mb-4" style="overflow-x: auto; padding-bottom: 4px;">
    <div class="d-flex gap-2" style="flex-wrap: nowrap; min-width: max-content;">

        <a href="{{ route('admin.participants.index') }}"
           class="event-tab {{ !$selectedEvent ? 'active' : '' }}">
            <i class="fas fa-layer-group" style="font-size: 10px;"></i>
            Semua Event
            <span class="badge-count">{{ $events->sum('registrations_count') }}</span>
        </a>

        @foreach ($events as $evt)
            <a href="{{ route('admin.events.participants', $evt) }}"
               class="event-tab {{ $selectedEvent && $selectedEvent->id === $evt->id ? 'active' : '' }}">
                {{ $evt->name }}
                <span class="badge-count">{{ $evt->registrations_count }}</span>
            </a>
        @endforeach

    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: 0;">
        <div class="metric-card d-flex align-items-center">
            <div class="metric-accent" style="background: #14532d;"></div>
            <div>
                <div class="metric-label">Total Terdaftar / Kuota Maksimal</div>
                <div class="metric-value">
                    {{ number_format($registeredCount) }}
                    <span style="font-size: 16px; color: #9ca3af; font-weight: 600;">/ {{ number_format($maxQuota) }}</span>
                </div>
                <div class="metric-sub">Peserta &bull; Kuota Maksimal</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: 1;">
        <div class="metric-card d-flex align-items-center">
            <div class="metric-accent" style="background: #0891b2;"></div>
            <div>
                <div class="metric-label">Total Pendapatan</div>
                <div class="metric-value" style="font-size: 22px;">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="metric-sub">Dari transaksi berstatus Paid</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 stagger-item" style="--stagger-index: 2;">
        <div class="metric-card">
            <div class="metric-label mb-3">Distribusi Ukuran Jersey</div>
            <div class="d-flex gap-2 flex-wrap">
                @foreach ($jerseyBreakdown as $size => $count)
                    <div class="jersey-chip">
                        <span class="j-label">{{ $size }}</span>
                        <span class="j-count">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<div class="card border-0" style="border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb !important;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="participants-table" class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NAMA LENGKAP</th>
                        <th>NIK</th>
                        <th>NOMOR BIB</th>
                        @if (!$selectedEvent)
                            <th>EVENT</th>
                        @endif
                        <th>EMAIL</th>
                        <th>NO. WHATSAPP / HP</th>
                        <th>JENIS KELAMIN</th>
                        <th>UKURAN JERSEY</th>
                        <th>KODE KUPON</th>
                        <th>TOTAL BAYAR</th>
                        <th>STATUS PEMBAYARAN</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $reg)
                        <tr class="stagger-item" style="--stagger-index: {{ $loop->index }};">
                            <td class="text-muted" style="font-size: 11px; font-weight: 700;">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark" style="font-size: 13px;">
                                    {{ $reg->full_name }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    ID: #GORUN-{{ str_pad($reg->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                            </td>
                            <td>
                                <span class="text-dark font-weight-bold" style="font-size: 12px; font-family: monospace;">
                                    {{ $reg->nik ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @if ($reg->bib_number)
                                    <span class="bib-chip">{{ $reg->bib_number }}</span>
                                @else
                                    <span class="bib-chip bib-chip-empty">—</span>
                                @endif
                            </td>
                            @if (!$selectedEvent)
                                <td>
                                    <a href="{{ route('admin.events.participants', $reg->event) }}"
                                       class="text-decoration-none"
                                       style="font-size: 12px; font-weight: 700; color: #0f766e;">
                                        {{ $reg->event->name }}
                                    </a>
                                    <div class="text-muted" style="font-size: 10px;">
                                        {{ $reg->event->category->name }}
                                    </div>
                                </td>
                            @endif
                            <td class="text-muted" style="font-size: 12px;">{{ $reg->email }}</td>
                            <td class="text-muted" style="font-size: 12px;">{{ $reg->phone }}</td>
                            <td>
                                @php $genderLabel = $reg->gender === 'male' ? 'Laki-laki' : ($reg->gender === 'female' ? 'Perempuan' : ucfirst($reg->gender ?? '-')); @endphp
                                <span style="font-size: 12px; font-weight: 600; color: #374151;">{{ $genderLabel }}</span>
                            </td>
                            <td>
                                <span style="display:inline-block; background:#f3f4f6; color:#14532d; font-size:11px; font-weight:800; padding: 2px 10px; border-radius: 6px; letter-spacing: 0.5px;">
                                    {{ strtoupper($reg->jersey_size ?? '-') }}
                                </span>
                            </td>
                            <td>
                                @if ($reg->coupon_code)
                                    <span style="font-size: 11px; font-weight: 700; color: #0f766e; background:#ccfbf1; padding: 2px 8px; border-radius: 4px;">
                                        {{ $reg->coupon_code }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size: 11px;">—</span>
                                @endif
                            </td>
                            <td class="font-weight-bold text-dark" style="font-size: 13px;">
                                Rp {{ number_format($reg->final_price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($reg->isPaid())
                                    <span class="status-pill pill-paid">Lunas</span>
                                @elseif ($reg->isPending())
                                    <span class="status-pill pill-pending">Menunggu Pembayaran</span>
                                @else
                                    <span class="status-pill pill-failed">Hangus / Batal</span>
                                @endif
                            </td>
                            <td class="text-muted" style="font-size: 12px;">
                                {{ $reg->created_at->format('d M Y') }}
                            </td>
                            <td>
                                @if (!$reg->isPaid())
                                    <form method="POST" action="{{ route('admin.participants.destroy', $reg) }}"
                                          id="del-{{ $reg->id }}" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDelete({{ $reg->id }}, '{{ addslashes($reg->full_name) }}')"
                                                class="btn btn-sm px-2"
                                                style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; border-radius:6px; font-size:11px; font-weight:700;"
                                                title="Hapus registrasi pending ini">
                                            <i class="fas fa-trash" style="font-size:10px;"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted" style="font-size:11px;">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $selectedEvent ? 12 : 13 }}" class="text-center py-5">
                                <i class="fas fa-users text-muted" style="font-size: 32px;"></i>
                                <p class="text-muted mt-3 font-weight-bold mb-1">Belum ada peserta terdaftar</p>
                                <p class="text-muted small mb-0">
                                    {{ $selectedEvent ? 'Belum ada peserta yang mendaftar ke event ini.' : 'Belum ada peserta yang mendaftar ke event manapun.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function () {
        $('#participants-table').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            searching: true,
            pageLength: 25,
            order: [],
            dom: '<"px-3 pt-3 d-flex justify-content-between align-items-center"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>t<"px-3 pb-3 d-flex justify-content-between align-items-center"ip>',
            language: {
                search: '',
                searchPlaceholder: 'Cari peserta...',
                lengthMenu: 'Tampilkan _MENU_ peserta',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ peserta',
                infoEmpty: 'Tidak ada peserta',
                paginate: {
                    next: '<i class="fas fa-chevron-right"></i>',
                    previous: '<i class="fas fa-chevron-left"></i>'
                }
            },
            initComplete: function () {
                $('#participants-table_filter input').css({
                    'border': '1px solid #e5e7eb',
                    'border-radius': '8px',
                    'padding': '6px 14px',
                    'font-size': '13px',
                    'outline': 'none',
                    'width': '240px'
                });
            }
        });
    });

    function confirmDelete(id, name) {
        if (confirm('Hapus registrasi milik "' + name + '"?\n\nStatus pembayaran: Pending (belum bayar).\nKuota slot akan dikembalikan ke event.\nTindakan ini tidak dapat dibatalkan!')) {
            document.getElementById('del-' + id).submit();
        }
    }

    function confirmPurgeEvent(count, isEventScope) {
        var scope = isEventScope ? 'event ini' : 'SEMUA event';
        if (confirm('⚠️ Hapus ' + count + ' registrasi pending di ' + scope + '?\n\nKuota slot akan dikembalikan.\nTindakan ini tidak dapat dibatalkan!')) {
            document.getElementById('form-purge-event').submit();
        }
    }
</script>
@endpush
