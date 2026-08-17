@extends('layouts.admin')

@section('title', 'Master Data: Kupon')
@section('header_title', 'Kupon')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.5px;">Master Data: Kupon</h2>
            <p class="text-muted small mb-0">Konfigurasi dan kelola kupon diskon untuk event.</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-brand">
            <i class="fas fa-plus mr-1.5" style="font-size: 11px;"></i> Tambah Kupon Baru
        </a>
    </div>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="coupons-table" class="table mb-0">
                    <thead>
                        <tr>
                            <th>KODE KUPON</th>
                            <th>DESKRIPSI</th>
                            <th>DISKON</th>
                            <th>STATUS</th>
                            <th>PERIODE BERLAKU</th>
                            <th>TOTAL EVENT</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td class="font-weight-bold">
                                    <code class="text-success" style="font-size: 15px; font-weight: 700;">{{ $coupon->code }}</code>
                                </td>
                                <td class="text-muted" style="font-weight: 500;">
                                    {{ $coupon->description ?? '-' }}
                                </td>
                                <td>
                                    @if ($coupon->discount_type === 'percent')
                                        <span class="badge font-weight-bold" style="background-color: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px;">{{ number_format($coupon->discount_value, 0) }}%</span>
                                    @else
                                        <span class="font-weight-bold text-dark">Rp {{ number_format($coupon->discount_value, 0, ',', '.') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($coupon->is_active && $coupon->isValid())
                                        <span class="badge text-uppercase font-weight-bold px-2 py-0.5" style="background-color: #dcfce7; color: #15803d; font-size: 9px; border-radius: 4px;">Aktif</span>
                                    @elseif ($coupon->is_active)
                                        <span class="badge text-uppercase font-weight-bold px-2 py-0.5" style="background-color: #fef3c7; color: #b45309; font-size: 9px; border-radius: 4px;">Kedaluwarsa/Tertunda</span>
                                    @else
                                        <span class="badge text-uppercase font-weight-bold px-2 py-0.5" style="background-color: #fee2e2; color: #b91c1c; font-size: 9px; border-radius: 4px;">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-muted" style="font-weight: 500;">
                                    @if ($coupon->valid_from && $coupon->valid_until)
                                        {{ $coupon->valid_from->format('d M Y') }} - {{ $coupon->valid_until->format('d M Y') }}
                                    @elseif ($coupon->valid_from)
                                        Dari {{ $coupon->valid_from->format('d M Y') }}
                                    @elseif ($coupon->valid_until)
                                        Sampai {{ $coupon->valid_until->format('d M Y') }}
                                    @else
                                        Selalu Berlaku
                                    @endif
                                </td>
                                <td class="font-weight-bold text-dark">{{ $coupon->events_count }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-link text-muted p-1" style="font-size: 16px;">
                                            <i class="far fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus kupon ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-muted p-1" style="font-size: 16px;">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </form>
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
        $('#coupons-table').DataTable({
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            searching: true,
            info: true,
            dom: '<"p-3 d-flex justify-content-between align-items-center"<"d-none"f>>t<"p-3 d-flex justify-content-between align-items-center"ip>',
            language: {
                search: 'Cari Kupon:',
                info: 'Menampilkan _START_ hingga _END_ dari _TOTAL_ kupon',
                infoEmpty: 'Menampilkan 0 hingga 0 dari 0 kupon',
                zeroRecords: 'Belum ada data kupon',
                paginate: {
                    next: '<i class="fas fa-chevron-right"></i>',
                    previous: '<i class="fas fa-chevron-left"></i>'
                }
            }
        });
    });
</script>
@endpush
