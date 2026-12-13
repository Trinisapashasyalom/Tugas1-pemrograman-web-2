<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <a class="btn btn-danger mb-3" href="{{ route('kategorisparepart.create') }}" role="button">Tambah Kategori
        Sparepart</a>

    <table id="example" class="table table-bordered border-danger table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Kode Kategori</th>
                <th scope="col">Nama Kategori</th>
                <th scope="col">Lokasi Rak</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoriSpareparts as $kategori)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $kategori->kode_kategori }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>{{ $kategori->lokasi_rak }}</td>
                    <td>{{ $kategori->deskripsi ?? '-' }}</td>
                    <td>{{ $kategori->status }}</td>
                    <td>
                        <a class="btn btn-info text-white" href="{{ route('kategorisparepart.show', $kategori) }}"
                            role="button">Detail</a>
                        <a class="btn btn-secondary" href="{{ route('kategorisparepart.edit', $kategori) }}"
                            role="button">Edit</a>
                        <form method="POST" action="{{ route('kategorisparepart.destroy', $kategori) }}"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app>
