@extends('layouts.admin')

@section('title', 'Buat Event Baru')

@section('content')
    <h4 class="font-weight-bold mb-3">Buat Event Baru</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.events.store') }}" method="POST">
                @csrf
                @include('admin.events._form')

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan Event
                </button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
