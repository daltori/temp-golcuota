<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $title }} · cuota.bet</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=Literata:opsz,wght@7..72,400;7..72,600&display=swap">
@hasSection('css-full')
@yield('css-full')
@else
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@yield('css')
@endif
</head>
<body>
<div class="v-m v-solo">
<div class="pg root" style="width:100%;max-width:430px;margin:0 auto;min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column;position:relative;overflow:hidden">
@hasSection('header')
@yield('header')
@else
@include('partials.header')
@endif
@include('partials.header-desktop')
@include('partials.search')
@include('partials.menu')
@yield('content')
@include('partials.footer-desktop')
@hasSection('footer')
@yield('footer')
@else
@include('partials.footer')
@endif
@hasSection('bottom-nav')
@yield('bottom-nav')
@else
@include('partials.bottom-nav')
@endif
</div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
