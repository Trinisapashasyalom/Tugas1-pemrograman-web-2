<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="card border-danger">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">{{ $sukuCadang->nama_part }}</h5>
            <p class="mb-2"><strong>Kode Suku Cadang:</strong> {{ $sukuCadang->kode_part }}</p>
            <p class="mb-2"><strong>Kategori Sparepart:</strong>
                {{ $sukuCadang->kategoriSparepart->nama_kategori ?? '-' }}</p>
            <p class="mb-2"><strong>Lokasi Rak:</strong> {{ $sukuCadang->kategoriSparepart->lokasi_rak ?? '-' }}</p>
            <p class="mb-2"><strong>Merk:</strong> {{ $sukuCadang->merk ?? '-' }}</p>
            <p class="mb-2"><strong>Stok:</strong> {{ $sukuCadang->stok }} {{ $sukuCadang->satuan ?? '' }}</p>
            <p class="mb-2"><strong>Harga Beli:</strong> Rp
                {{ number_format($sukuCadang->harga_beli ?? 0, 0, ',', '.') }}</p>
            <p class="mb-4"><strong>Harga Jual:</strong> Rp
                {{ number_format($sukuCadang->harga_jual ?? 0, 0, ',', '.') }}</p>

            <a class="btn btn-danger" href="{{ route('sukucadang.index') }}" role="button">Back</a>
            <a class="btn btn-secondary" href="{{ route('sukucadang.edit', $sukuCadang->id) }}" role="button">Edit</a>
        </div>
    </div>
</x-app>
