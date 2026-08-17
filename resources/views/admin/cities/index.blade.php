@extends('layouts.admin')

@section('title', 'Master Data: Kota')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="font-weight-bold mb-0">Master Data: Kota</h4>
            <p class="text-muted">Kelola daftar kota tempat event lari diselenggarakan.</p>
        </div>
        <a href="{{ route('admin.cities.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add New City
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="cities-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>CITY NAME</th>
                        <th>TOTAL EVENTS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cities as $city)
                        <tr>
                            <td class="font-weight-bold">{{ $city->name }}</td>
                            <td>{{ $city->events_count }}</td>
                            <td>
                                <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () { $('#cities-table').DataTable({ lengthChange: false }); });
</script>
@endpush
