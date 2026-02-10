@extends('partials.admin')
@section('title', 'Tambah Armada')
@section('main')
<div class="pc-content">
    <div class="page-header">
        <div class="page-block card mb-0">
            <div class="card-body">
                <h4 class="mb-0">Tambah Armada Baru</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('armada.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nama">Nama Armada</label>
                            <input type="text" name="nama" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label>Kapasitas</label>
                            <input type="text" name="kapasitas" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Fasilitas</label>
                            <input type="text" name="fasilitas" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Trayek</label>
                            <input type="text" name="trayek" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Foto Cover</label>
                            <input type="file" name="foto_cover" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Foto Slider (bisa lebih dari 1)</label>
                            <input type="file" name="foto_slider[]" class="form-control" multiple>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
