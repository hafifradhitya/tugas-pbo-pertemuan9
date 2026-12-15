@extends('layouts.app')

@section('title', 'Tambah Peralatan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Tambah Peralatan Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('equipments.store') }}">
            @csrf
            @include('equipments._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
