<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $flipbook->title ?? 'Flipbook' }}</title>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link href="{{ asset('vendor/flipbook/css/style.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body style="overflow: hidden !important;">

    <div id="flipbook"></div>

    <script src="{{ asset('vendor/flipbook/js/flipbook.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#flipbook').flipBook({
                pdfUrl: '{{ $url }}',
                
                // --- Start of Added Code ---
                soundEnable: true,
                pageFlipSound: '/sounds/page-flip-47177.mp3',                // --- End of Added Code ---
                
            });
        });
    </script>

</body>
</html>