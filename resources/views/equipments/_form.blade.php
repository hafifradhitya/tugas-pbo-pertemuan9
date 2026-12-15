@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input Anda:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select id="category_id" name="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}"
                @selected(old('category_id', $equipment->category_id ?? '') == $cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="code" class="form-label">Kode Alat</label>
    <input type="text" id="code" name="code"
           value="{{ old('code', $equipment->code ?? '') }}"
           class="form-control @error('code') is-invalid @enderror"
           placeholder="Contoh: LAB-016">
    @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Peralatan</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $equipment->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="brand" class="form-label">Merek (Opsional)</label>
    <input type="text" id="brand" name="brand"
           value="{{ old('brand', $equipment->brand ?? '') }}"
           class="form-control @error('brand') is-invalid @enderror">
    @error('brand')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="condition" class="form-label">Kondisi</label>
    <select id="condition" name="condition"
            class="form-select @error('condition') is-invalid @enderror">
        @foreach (['baik', 'perlu servis', 'rusak'] as $cond)
            <option value="{{ $cond }}"
                @selected(old('condition', $equipment->condition ?? 'baik') === $cond)>
                {{ ucfirst($cond) }}
            </option>
        @endforeach
    </select>
    @error('condition')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
