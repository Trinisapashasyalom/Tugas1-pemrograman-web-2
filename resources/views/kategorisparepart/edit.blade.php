<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <form method="POST" action="{{ route('kategorisparepart.update', $kategoriSparepart->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kode_kategori" class="form-label">Kode Kategori</label>
            <input type="text" class="form-control @error('kode_kategori') is-invalid @enderror" id="kode_kategori"
                name="kode_kategori" value="{{ old('kode_kategori', $kategoriSparepart->kode_kategori) }}">
            @error('kode_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori"
                name="nama_kategori" value="{{ old('nama_kategori', $kategoriSparepart->nama_kategori) }}">
            @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
            <input type="text" class="form-control @error('lokasi_rak') is-invalid @enderror" id="lokasi_rak"
                name="lokasi_rak" value="{{ old('lokasi_rak', $kategoriSparepart->lokasi_rak) }}">
            @error('lokasi_rak')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kategoriSparepart->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                <option value="Aktif" {{ old('status', $kategoriSparepart->status) == 'Aktif' ? 'selected' : '' }}>
                    Aktif</option>
                <option value="Nonaktif"
                    {{ old('status', $kategoriSparepart->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-danger" href="{{ route('kategorisparepart.index') }}" role="button">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</x-app>
