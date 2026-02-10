@extends('partials.admin')
@section('title', 'Edit Armada')
@section('main')
<div class="pc-content">
    <div class="page-header">
        <div class="page-block card mb-0">
            <div class="card-body">
                <h4 class="mb-0">Edit Armada</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('armada.update', $armada->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="nama">Nama Armada</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $armada->nama) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $armada->deskripsi) }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label>Kapasitas</label>
                            <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas', $armada->kapasitas) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Fasilitas</label>
                            <input type="text" name="fasilitas" class="form-control" value="{{ old('fasilitas', $armada->fasilitas) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Trayek</label>
                            <input type="text" name="trayek" class="form-control" value="{{ old('trayek', $armada->trayek) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Foto Cover (opsional, upload baru untuk mengganti)</label>
                            <input type="file" name="foto_cover" class="form-control">
                            @if($armada->foto_cover)
                                <div class="mt-2">
                                    <p>Cover saat ini:</p>
                                    <img src="{{ asset('storage/'.$armada->foto_cover) }}" alt="cover" width="150" class="rounded shadow-sm">
                                </div>
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            <label>Foto Slider (bisa lebih dari 1, upload baru untuk menambah)</label>
                            <input type="file" name="foto_slider[]" class="form-control" multiple>
                            @if(is_array($armada->foto_slider))
                                <div class="mt-2">
                                    <p>Slider saat ini:</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($armada->foto_slider as $foto)
                                            <img src="{{ asset('storage/'.$foto) }}" alt="slider" width="100" class="rounded shadow-sm">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button class="btn btn-primary btn-sm" type="submit">Simpan Perubahan</button>
                        <a href="{{ route('armada.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
