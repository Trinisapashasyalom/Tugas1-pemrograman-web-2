<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <a class="btn btn-danger mb-3" href="{{ route('sukucadang.create') }}" role="button">Tambah Suku Cadang</a>

    <table id="example" class="table table-bordered border-danger table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Kode Suku Cadang</th>
                <th scope="col">Nama Suku Cadang</th>
                <th scope="col">Kategori</th>
                <th scope="col">Stok</th>
                <th scope="col">Harga</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sukuCadangs as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $item->kode_part }}</td>
                    <td>{{ $item->nama_part }}</td>
                    <td>{{ $item->kategoriSparepart->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>
                        <a class="btn btn-info text-white" href="{{ route('sukucadang.show', $item) }}"
                            role="button">Detail</a>
                        <a class="btn btn-secondary" href="{{ route('sukucadang.edit', $item) }}"
                            role="button">Edit</a>
                        <form method="POST" action="{{ route('sukucadang.destroy', $item) }}" class="d-inline">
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
