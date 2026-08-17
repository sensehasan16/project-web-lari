@extends('layouts.admin')

@section('title', 'Master Data: Event Categories')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="font-weight-bold mb-0">Master Data: Event Categories</h4>
            <p class="text-muted">Configure and manage standard race distances and event classifications.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add New Category
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="categories-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>CATEGORY NAME</th>
                        <th>TOTAL EVENTS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="font-weight-bold">{{ $category->name }}</td>
                            <td>{{ $category->events_count }}</td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?');">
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
    $(function () { $('#categories-table').DataTable({ lengthChange: false }); });
</script>
@endpush
