@extends('layouts.master')
@section('title') Buat Flipbook Baru @endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Flipbooks @endslot
        @slot('title') Buat Flipbook Baru @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Formulir Upload PDF</h4>
                </div>
                <div class="card-body">
                    {{-- PENTING: tambahkan enctype untuk file upload --}}
                    <form action="{{ route('flipbooks.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Flipbook</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PDF File --}}
                        <div class="mb-3">
                            <label for="pdf_file" class="form-label">File PDF</label>
                            <input type="file" class="form-control @error('pdf_file') is-invalid @enderror"
                                   id="pdf_file" name="pdf_file" required accept=".pdf">
                            @error('pdf_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan & Generate</button>
                            <a href="{{ route('flipbooks.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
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