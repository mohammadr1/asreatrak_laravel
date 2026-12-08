<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
@hasSection('news-seo-title')
<title>@yield('news-seo-title')</title>
@else
<title>عصراترک | Asreatrak.ir</title>
@endif

<script>
    (() => {
        const savedTheme = localStorage.getItem('theme');
        document.documentElement.classList.toggle('dark', savedTheme !== 'light');
    })();
</script>

<!-- Bootstrap 5 RTL -->
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.min.css') }}">
<!-- <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}"> -->

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" /> -->
<!-- Bootstrap Icons -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" /> -->

<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
<!-- Vazirmatn Font -->
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('assets/fonts/vazirmatn/Vazirmatn[wght].woff2') }}">

<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}">
