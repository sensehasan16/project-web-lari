@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
    <h4 class="font-weight-bold mb-3">Edit Event: {{ $event->name }}</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.events.update', $event) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.events._form')

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Perbarui Event
                </button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
