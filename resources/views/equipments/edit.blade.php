@extends('layouts.app')

@section('title', 'Edit Peralatan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Edit Peralatan: {{ $equipment->code }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('equipments.update', $equipment->id) }}">
            @csrf
            @method('PUT')
            @include('equipments._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
