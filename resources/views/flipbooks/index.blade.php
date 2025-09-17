@extends('layouts.master')
@section('title') Flipbooks @endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Flipbooks @endslot
        @slot('title') Data Flipbook @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Manajemen Flipbook</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('flipbooks.create') }}" class="btn btn-success add-btn">
                            <i class="ri-add-line align-bottom me-1"></i> Buat Flipbook Baru
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Link Publik</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($flipbooks as $flipbook)
                                <tr>
                                    <td>{{ ($flipbooks->currentPage() - 1) * $flipbooks->perPage() + $loop->iteration }}</td>
                                    <td>{{ $flipbook->title }}</td>
                                    <td>
                                        <input type="text" class="form-control" value="{{ route('flipbook.public.view', $flipbook->hash) }}" readonly>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('flipbook.public.view', $flipbook->hash) }}" target="_blank" class="btn btn-sm btn-primary" title="View">
                                                <i class="ri-eye-line"></i> Lihat
                                            </a>
                                            <form action="{{ route('flipbooks.destroy', $flipbook->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus flipbook ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger remove-item-btn" title="Delete">
                                                    <i class="ri-delete-bin-line"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada data flipbook ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $flipbooks->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<!-- apexcharts -->
<script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ URL::asset('build/libs/swiper/swiper-bundle.min.js')}}"></script>
<!-- dashboard init -->
<script src="{{ URL::asset('build/js/pages/dashboard-ecommerce.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection