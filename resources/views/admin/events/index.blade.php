@extends('layouts.admin')

@section('title', 'Manajemen Event')
@section('header_title', 'Manajemen Event')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.5px;">Semua Event yang Berjalan</h2>
            <p class="text-muted small mb-0">Kelola jadwal perlombaan dan kuota mendatang.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-brand">
            <i class="fas fa-plus mr-1.5" style="font-size: 11px;"></i> Buat Event Baru
        </a>
    </div>

    <div class="row mb-2">
        <div class="col-lg-3 col-6 stagger-item" style="--stagger-index: 0;">
            <div class="info-box bg-white p-3 min-height-90">
                <div class="info-box-content">
                    <span class="info-box-text text-uppercase small" style="color: #9ca3af; font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Total Event</span>
                    <span class="info-box-number" style="font-size: 24px;">{{ $totalEvents }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6 stagger-item" style="--stagger-index: 1;">
            <div class="info-box bg-white p-3 min-height-90">
                <div class="info-box-content">
                    <span class="info-box-text text-uppercase small" style="color: #9ca3af; font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Event Aktif</span>
                    <span class="info-box-number" style="font-size: 24px;">{{ $activeCount }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6 stagger-item" style="--stagger-index: 2;">
            <div class="info-box bg-white p-3 min-height-90">
                <div class="info-box-content">
                    <span class="info-box-text text-uppercase small" style="color: #9ca3af; font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Total Peserta</span>
                    <span class="info-box-number text-success" style="font-size: 24px;">{{ $totalPaidParticipants }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6 stagger-item" style="--stagger-index: 3;">
            <div class="info-box bg-white p-3 min-height-90">
                <div class="info-box-content">
                    <span class="info-box-text text-uppercase small" style="color: #9ca3af; font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Kuota Penuh</span>
                    <span class="info-box-number" style="font-size: 24px;">{{ $waitlistedCount }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="events-table" class="table mb-0">
                    <thead>
                        <tr>
                            <th>NAMA EVENT</th>
                            <th>KATEGORI</th>
                            <th>TANGGAL PELAKSANAAN</th>
                            <th>LOKASI</th>
                            <th>HARGA TIKET</th>
                            <th>PESERTA</th>
                            <th>KUOTA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr class="stagger-item" style="--stagger-index: {{ $loop->index }};">
                                <td class="font-weight-bold">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="text-success" style="font-weight: 700; font-size: 15px; text-decoration: none;">
                                        {{ $event->name }}
                                    </a>
                                </td>
                                <td>
                                    @php
                                        $catColor = '#0f766e';
                                        $catBg = '#ccfbf1';
                                        if (str_contains(strtolower($event->category->name), '42k') || str_contains(strtolower($event->category->name), 'maraton')) {
                                            $catColor = '#1e3a8a';
                                            $catBg = '#dbeafe';
                                        } elseif (str_contains(strtolower($event->category->name), '5k')) {
                                            $catColor = '#701a75';
                                            $catBg = '#fdf4ff';
                                        } elseif (str_contains(strtolower($event->category->name), '10k')) {
                                            $catColor = '#0369a1';
                                            $catBg = '#e0f2fe';
                                        }
                                    @endphp
                                    <span class="category-badge" style="background-color: {{ $catBg }}; color: {{ $catColor }}; font-weight: 700; font-size: 10px; padding: 4px 8px; border-radius: 4px;">
                                        {{ $event->category->name }}
                                    </span>
                                </td>
                                <td class="text-muted" style="font-weight: 500;">
                                    {{ $event->event_date->format('d M Y') }}
                                </td>
                                <td class="text-muted" style="font-weight: 500;">
                                    {{ $event->city->name }}
                                </td>
                                <td class="font-weight-bold text-dark">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.events.participants', $event) }}"
                                       class="d-inline-flex align-items-center gap-1 text-decoration-none"
                                       style="font-size: 12px; font-weight: 700; color: #0f766e;">
                                        <i class="fas fa-users" style="font-size: 11px;"></i>
                                        {{ $event->registrations_count }}
                                        <span class="text-muted" style="font-weight: 500;">peserta</span>
                                    </a>
                                </td>
                                <td style="min-width: 180px;">
                                    @php
                                        $filledQuota = $event->max_quota - $event->remaining_quota;
                                        $pct = $event->max_quota > 0 ? ($filledQuota / $event->max_quota) * 100 : 0;
                                        $isAlmostFull = $event->remaining_quota <= 5 && $event->remaining_quota > 0;
                                        $isSoldOut = $event->remaining_quota == 0;
                                    @endphp

                                    @if($isSoldOut)
                                        <div class="progress mb-1" style="height: 5px; border-radius: 10px;">
                                            <div class="progress-bar bg-danger" style="width: 100%; border-radius: 10px;"></div>
                                        </div>
                                        <span class="badge badge-danger text-uppercase font-weight-bold" style="font-size: 9px; border-radius: 4px;">Habis</span>
                                    @elseif($isAlmostFull)
                                        <div class="progress mb-1" style="height: 5px; border-radius: 10px;">
                                            <div class="progress-bar bg-warning" style="width: {{ $pct }}%; border-radius: 10px;"></div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted font-weight-bold" style="font-size: 11px;">{{ $filledQuota }}/{{ $event->max_quota }}</small>
                                            <small class="text-danger font-weight-bold" style="font-size: 10px; text-transform: uppercase;">Segera Habis</small>
                                        </div>
                                    @else
                                        <div class="progress mb-1" style="height: 5px; border-radius: 10px; background-color: #e5e7eb;">
                                            <div class="progress-bar bg-success" style="width: {{ $pct }}%; border-radius: 10px; background-color: #16a34a !important;"></div>
                                        </div>
                                        <small class="text-muted font-weight-bold" style="font-size: 11px;">
                                            {{ $filledQuota }}/{{ $event->max_quota }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-2" style="min-width: 140px;">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-link text-muted p-1" style="font-size: 16px;" title="Edit Event">
                                                <i class="far fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus event ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-muted p-1" style="font-size: 16px;" title="Hapus Event">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <a href="{{ route('admin.events.participants', $event) }}"
                                           class="btn btn-sm font-weight-bold px-2 py-1"
                                           style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 11px; white-space: nowrap;">
                                            <i class="fas fa-users mr-1" style="font-size: 10px;"></i>
                                            Lihat Peserta ({{ $event->registrations_count }})
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#events-table').DataTable({
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            searching: true,
            info: true,
            dom: '<"p-3 d-flex justify-content-between align-items-center"<"d-none"f>>t<"p-3 d-flex justify-content-between align-items-center"ip>',
            language: {
                search: 'Cari Event:',
                info: 'Menampilkan _START_ hingga _END_ dari _TOTAL_ event',
                infoEmpty: 'Menampilkan 0 hingga 0 dari 0 event',
                zeroRecords: 'Belum ada data event',
                paginate: {
                    next: '<i class="fas fa-chevron-right"></i>',
                    previous: '<i class="fas fa-chevron-left"></i>'
                }
            }
        });
    });
</script>
@endpush
