@extends('partials.admin')

@section('title', 'Armada')

@section('main')
<div class="pc-content">
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block card mb-0">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title border-bottom pb-2 mb-2">
                            <h4 class="mb-0">Konten Armada</h4>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ph ph-house"></i></a></li>
                            <li class="breadcrumb-item" aria-current="page">Armada</li>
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
                    <a href="{{ route('armada.create') }}" class="btn btn-primary btn-sm">Tambah Armada</a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Armada</th>
                                    <th>Kapasitas</th>
                                    <th>Trayek</th>
                                    <th>Fasilitas</th>
                                    <th>Cover</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($armadas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->kapasitas }}</td>
                                        <td>{{ $item->trayek }}</td>

                                        <td style="max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                            {{ $item->fasilitas }}
                                        </td>

                                        <td>
                                            @php
                                                $cover = $item->foto_cover ?? null;
                                            @endphp

                                            @if(!empty($cover))
                                                <img src="{{ asset('storage/'.$cover) }}" width="80" class="rounded" alt="cover">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#show{{ $item->id }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            <a href="{{ route('armada.edit', $item->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="{{ route('armada.destroy', $item->id) }}" method="post" style="display:inline;">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Hapus Armada ini?')">
                                                    <i class="fa-solid fa-delete-left"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data armada.</td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div> <!-- end table responsive -->
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
</div>

<!-- MODAL DETAIL ARMADA -->
@foreach ($armadas as $item)
    @php
        /**
         * foto_slider bisa berupa:
         * - array (sudah cast)
         * - string JSON: '["a.jpg","b.jpg"]'
         * - null / kosong
         */
        $slider = $item->foto_slider;

        if (is_string($slider)) {
            $decoded = json_decode($slider, true);
            $slider = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($slider)) {
            $slider = [];
        }

        // buang item kosong biar aman
        $slider = array_values(array_filter($slider, fn($v) => is_string($v) && trim($v) !== ''));
    @endphp

    <div class="modal fade" id="show{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Detail Armada - {{ $item->nama }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p><strong>Kapasitas:</strong> {{ $item->kapasitas }}</p>
                    <p><strong>Fasilitas:</strong> {{ $item->fasilitas }}</p>
                    <p><strong>Trayek:</strong> {{ $item->trayek }}</p>
                    <p>{{ $item->deskripsi }}</p>

                    @if(!empty($slider))
                        <div id="carouselArmada{{ $item->id }}" class="carousel slide mb-3" data-bs-ride="carousel" data-bs-interval="3000">
                            <div class="carousel-inner">
                                @foreach($slider as $i => $foto)
                                    <div class="carousel-item @if($i==0) active @endif">
                                        <img src="{{ asset('storage/'.$foto) }}" class="d-block w-100 rounded" alt="slider">
                                    </div>
                                @endforeach
                            </div>

                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselArmada{{ $item->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselArmada{{ $item->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    @else
                        <div class="text-muted">Tidak ada foto slider.</div>
                    @endif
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
