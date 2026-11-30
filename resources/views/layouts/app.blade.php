<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($title) ? $title . ' · ' : '' }}FrameRent</title>
<script>document.documentElement.classList.add('js')</script>
@vite(['resources/css/app.css','resources/js/app.js'])
@include('partials.style')
</head>
<body>
@include('partials.topbar')
<main>
@isset($header)<div class="wrap ph">{{ $header }}</div>@endisset
{{ $slot }}
</main>
@include('partials.footer')
@include('partials.toasts')
@include('partials.scripts')
</body>
</html>
