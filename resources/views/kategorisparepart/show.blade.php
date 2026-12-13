<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        $idKategori = $kategoriSparepart->id ?? request()->route('kategorisparepart');
    @endphp

    <div class="card border-danger">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">{{ $kategoriSparepart->nama_kategori ?? '-' }}</h5>
            <p class="mb-2"><strong>Kode Kategori:</strong> {{ $kategoriSparepart->kode_kategori ?? '-' }}</p>
            <p class="mb-2"><strong>Lokasi Rak:</strong> {{ $kategoriSparepart->lokasi_rak ?? '-' }}</p>
            <p class="mb-2"><strong>Status:</strong> {{ $kategoriSparepart->status ?? '-' }}</p>
            <p class="mb-4"><strong>Deskripsi:</strong> {{ $kategoriSparepart->deskripsi ?? '-' }}</p>

            <a class="btn btn-danger" href="{{ route('kategorisparepart.index') }}" role="button">Back</a>
            <a class="btn btn-secondary"
                href="{{ route('kategorisparepart.edit', ['kategorisparepart' => $idKategori]) }}"
                role="button">Edit</a>
        </div>
    </div>
</x-app>
