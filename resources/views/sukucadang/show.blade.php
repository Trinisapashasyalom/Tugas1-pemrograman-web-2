<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="card border-danger">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">{{ $sukuCadang->nama_suku_cadang }}</h5>
            <p class="mb-2"><strong>Kode Suku Cadang:</strong> {{ $sukuCadang->kode_suku_cadang }}</p>
            <p class="mb-2"><strong>Kategori Sparepart:</strong>
                {{ $sukuCadang->kategoriSparepart ? $sukuCadang->kategoriSparepart->kode_kategori . ' - ' . $sukuCadang->kategoriSparepart->nama_kategori : '-' }}
            </p>
            <p class="mb-2"><strong>Lokasi Rak:</strong> {{ $sukuCadang->kategoriSparepart->lokasi_rak ?? '-' }}</p>
            <p class="mb-2"><strong>Stok:</strong> {{ $sukuCadang->stok }}</p>
            <p class="mb-4"><strong>Harga:</strong> Rp {{ number_format($sukuCadang->harga, 0, ',', '.') }}</p>

            <a class="btn btn-danger" href="{{ route('sukucadang.index') }}" role="button">Back</a>
            <a class="btn btn-secondary" href="{{ route('sukucadang.edit', $sukuCadang) }}" role="button">Edit</a>
        </div>
    </div>
</x-app>
