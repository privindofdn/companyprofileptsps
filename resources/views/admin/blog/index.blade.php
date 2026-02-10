@extends('partials.admin')
@section('title', 'Blog')
@section('main')
    <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block card mb-0">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title border-bottom pb-2 mb-2">
                                <h4 class="mb-0">Konten Blog</h4>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="ph ph-house"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Blog</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('blog.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="white-space: nowrap;">No</th>
                                        <th style="white-space: nowrap;">Tanggal</th>
                                        <th style="white-space: nowrap;">Judul</th>
                                        <th style="white-space: nowrap;">Penulis</th>
                                        <th style="white-space: nowrap;">Konten</th>
                                        <th style="white-space: nowrap;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->tanggal }}</td>
                                            <td style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $item->judul }}
                                            </td>
                                            <td>{{ $item->penulis }}</td>
                                            <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {!! Str::limit(strip_tags($item['konten']), 50, '...') !!}
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <!-- Tombol Read -->
                                                <button 
                                                    class="btn btn-info btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#show{{ $item->id }}" 
                                                    title="Lihat Detail">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>

                                                <!-- Tombol Edit -->
                                                <a href="{{ route('blog.edit', $item->id) }}" 
                                                    class="btn btn-primary btn-sm" 
                                                    title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                <!-- Tombol Hapus -->
                                                <form action="{{ route('blog.destroy', $item->id) }}" 
                                                    method="post" 
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm" type="submit" title="Hapus">
                                                        <i class="fa-solid fa-delete-left"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table responsive -->
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>

    <!-- MODAL SHOW -->
    @foreach ($data as $item)
        <div class="modal fade" id="show{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Detail Blog</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <article class="entry entry-single">
                            <h2 class="entry-title">
                                {{ $item->judul }}
                            </h2>

                            <div class="entry-meta mb-2">
                                @php
                                    $tanggal = \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y');
                                @endphp
                                <div class="d-flex gap-3">
                                    <span><i class="fa-solid fa-user me-2"></i>{{ $item->penulis }}</span>
                                    <span><i class="fa-solid fa-calendar-days me-2"></i>{{ $tanggal }}</span>
                                </div>
                            </div>

                            <div class="entry-content">
                                @if ($item->file)
                                    <img src="{{ asset('images/blog/' . $item->file) }}" class="img-fluid rounded mb-3" alt="Gambar Blog">
                                @endif
                                <p>{!! $item->konten !!}</p>
                            </div>
                        </article>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
    <script>
        $(document).ready(function () {
            $('#example').DataTable({
                scrollX: true
            });
        });
    </script>
    @endpush
@endsection
