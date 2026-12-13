<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <form method="POST" action="{{ route('sukucadang.update', $sukuCadang->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kode_part" class="form-label">Kode Suku Cadang</label>
            <input type="text" class="form-control @error('kode_part') is-invalid @enderror" id="kode_part"
                name="kode_part" value="{{ old('kode_part', $sukuCadang->kode_part) }}">
            @error('kode_part')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_part" class="form-label">Nama Suku Cadang</label>
            <input type="text" class="form-control @error('nama_part') is-invalid @enderror" id="nama_part"
                name="nama_part" value="{{ old('nama_part', $sukuCadang->nama_part) }}">
            @error('nama_part')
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
            <label for="merk" class="form-label">Merk</label>
            <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk" name="merk"
                value="{{ old('merk', $sukuCadang->merk) }}">
            @error('merk')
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
            <label for="satuan" class="form-label">Satuan</label>
            <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                name="satuan" value="{{ old('satuan', $sukuCadang->satuan) }}">
            @error('satuan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="harga_beli" class="form-label">Harga Beli</label>
            <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" id="harga_beli"
                name="harga_beli" value="{{ old('harga_beli', $sukuCadang->harga_beli) }}">
            @error('harga_beli')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="harga_jual" class="form-label">Harga Jual</label>
            <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                name="harga_jual" value="{{ old('harga_jual', $sukuCadang->harga_jual) }}">
            @error('harga_jual')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-danger" href="{{ route('sukucadang.index') }}" role="button">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</x-app>
