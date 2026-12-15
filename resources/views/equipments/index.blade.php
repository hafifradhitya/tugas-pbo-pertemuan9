@extends('layouts.app')

@section('title', 'Daftar Peralatan Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 mb-0">Daftar Peralatan Laboratorium</h2>
        <p class="text-muted small mb-0">Cari, saring, dan kelola data inventaris laboratorium.</p>
    </div>
    <a href="{{ route('equipments.create') }}" class="btn btn-primary">+ Tambah Peralatan</a>
</div>

<form method="GET" action="{{ route('equipments.index') }}" class="card card-body mb-3 shadow-sm">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search }}"
                   class="form-control" placeholder="Cari kode, nama, atau merek...">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="condition" class="form-select">
                <option value="">-- Semua Kondisi --</option>
                @foreach (['baik', 'perlu servis', 'rusak'] as $cond)
                    <option value="{{ $cond }}" @selected($condition === $cond)>
                        {{ ucfirst($cond) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">Cari</button>
            <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th>Merek</th>
                    <th>Kondisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($equipments as $item)
                    @php
                        $badgeClass = match ($item->condition) {
                            'baik' => 'bg-success',
                            'perlu servis' => 'bg-warning text-dark',
                            'rusak' => 'bg-danger',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td><code>{{ $item->code }}</code></td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->brand ?? '-' }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ ucfirst($item->condition) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('equipments.edit', $item->id) }}"
                               class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('equipments.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus peralatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada data peralatan yang sesuai dengan kriteria pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $equipments->links() }}
</div>
@endsection
