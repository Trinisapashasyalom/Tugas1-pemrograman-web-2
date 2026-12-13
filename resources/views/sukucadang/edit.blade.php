<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <form method="POST" action="{{ route('sukucadang.update', $sukuCadang->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kode_suku_cadang" class="form-label">Kode Suku Cadang</label>
            <input type="text" class="form-control @error('kode_suku_cadang') is-invalid @enderror"
                id="kode_suku_cadang" name="kode_suku_cadang"
                value="{{ old('kode_suku_cadang', $sukuCadang->kode_suku_cadang) }}">
            @error('kode_suku_cadang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_suku_cadang" class="form-label">Nama Suku Cadang</label>
            <input type="text" class="form-control @error('nama_suku_cadang') is-invalid @enderror"
                id="nama_suku_cadang" name="nama_suku_cadang"
                value="{{ old('nama_suku_cadang', $sukuCadang->nama_suku_cadang) }}">
            @error('nama_suku_cadang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="kategori_sparepart_id" class="form-label">Kategori Sparepart</label>
            <select class="form-select @error('kategori_sparepart_id') is-invalid @enderror" id="kategori_sparepart_id"
                name="kategori_sparepart_id">
                <option value="">-- Pilih Kategori Sparepart --</option>
                @foreach ($kategoriSpareparts as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_sparepart_id', $sukuCadang->kategori_sparepart_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->kode_kategori }} - {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_sparepart_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok"
                value="{{ old('stok', $sukuCadang->stok) }}">
            @error('stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga"
                name="harga" value="{{ old('harga', $sukuCadang->harga) }}">
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-danger" href="{{ route('sukucadang.index') }}" role="button">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</x-app>
