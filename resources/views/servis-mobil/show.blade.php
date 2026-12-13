<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ url('/servis-mobil') }}" role="button">Back To Servis Mobil</a>

    <div class="card">
        <div class="card-body">
            <p class="mb-2"><strong>Nomor Polisi:</strong> {{ $servisMobil->no_polisi }}</p>
            <p class="mb-2"><strong>Nama Pelanggan:</strong> {{ $servisMobil->nama_pelanggan }}</p>
            <p class="mb-2"><strong>Merek Mobil:</strong> {{ $servisMobil->merek_mobil }}</p>
            <p class="mb-2"><strong>Jenis Servis:</strong> {{ $servisMobil->jenis_servis }}</p>
            <p class="mb-2"><strong>Tanggal Servis:</strong> {{ $servisMobil->tanggal_servis }}</p>
            <p class="mb-2"><strong>Biaya Servis:</strong> Rp
                {{ number_format($servisMobil->biaya_servis, 0, ',', '.') }}</p>
            <p class="mb-2"><strong>Keluhan:</strong> {{ $servisMobil->keluhan ?? '-' }}</p>
            <p class="mb-0"><strong>Status Servis:</strong> {{ $servisMobil->status_servis }}</p>
        </div>
    </div>
</x-app>
