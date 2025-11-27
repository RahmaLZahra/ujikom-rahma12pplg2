@extends('admin.layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Pengaturan Situs</h1>
                <p class="text-muted mb-0">Atur lokasi/maps yang akan ditampilkan pada halaman utama guest.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-shadow border-0">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-1">Lokasi / Google Maps</h5>
                <p class="text-muted mb-0" style="font-size:.9rem;">Tempelkan kode embed Google Maps (iframe) untuk ditampilkan di halaman guest.</p>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Embed Maps (iframe)</label>
                        <textarea name="maps_embed" rows="5" class="form-control" placeholder="&lt;iframe ...&gt;&lt;/iframe&gt;">{{ old('maps_embed', $maps->isi ?? '') }}</textarea>
                        <small class="text-muted d-block mt-1">
                            Buka Google Maps &gt; pilih lokasi &gt; bagikan &gt; sematkan peta (embed) &gt; salin kode iframe dan tempel di sini.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
