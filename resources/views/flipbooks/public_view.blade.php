<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $flipbook->title }}</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/flipbooklaravel/css/flipbook.style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/flipbooklaravel/css/font-awesome.css') }}">
</head>
<body>

<div id="container"></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script src="{{ asset('vendor/flipbooklaravel/js/flipbook.min.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function () {
        // Inisialisasi Flipbook
        $("#container").flipBook({
            // Path ke file PDF yang di-generate oleh Laravel Storage
            pdfUrl: "{{ Storage::url($flipbook->file_path) }}",
            lightBox:true, // Opsi agar tampil fullscreen
            // Opsi lain bisa ditambahkan di sini sesuai dokumentasi package
        });
    });
</script>

</body>
</html>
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