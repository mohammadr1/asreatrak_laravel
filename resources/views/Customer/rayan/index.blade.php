<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>شرکت رایان | طراحی و توسعه وب‌سایت و سامانه</title>
<meta name="description" content="{{ $r['intro'] }}">
<link rel="canonical" href="{{ route('rayan') }}">
<meta property="og:type" content="website"><meta property="og:title" content="شرکت رایان">
<meta property="og:description" content="{{ $r['intro'] }}"><meta property="og:url" content="{{ route('rayan') }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) !!}</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;900&display=swap">
<link rel="stylesheet" href="{{ asset('assets/rayan/rayan.css') }}">
</head>
<body>
@php
 $nav = ['about'=>'درباره ما','services'=>'خدمات','work'=>'نمونه‌کارها','process'=>'همکاری','contact'=>'تماس'];
 $stats = array_filter($r['stats'], fn($v) => filled($v));
 $socials = array_filter($r['socials']);
@endphp
<a class="skip" href="#main">رفتن به محتوا</a>
<header class="navbar navbar-expand-lg navbar-dark sticky-top top">
 <div class="container">
  <a class="logo" href="#main"><b>ر</b> رایان <small>Rayan</small></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="منو"><span class="navbar-toggler-icon"></span></button>
  <nav class="collapse navbar-collapse" id="menu">
   <ul class="navbar-nav mx-auto">@foreach($nav as $id=>$t)<li><a class="nav-link" href="#{{ $id }}">{{ $t }}</a></li>@endforeach</ul>
   <a class="btn btn-mint" href="#contact">تماس با ما</a>
  </nav>
 </div>
</header>
<main id="main">
<section class="hero">
 <div class="container">
  <h1>{{ $r['tagline'] }}</h1>
  <p>{{ $r['intro'] }}</p>
  <a class="btn btn-mint btn-lg" href="#contact">دریافت مشاوره</a>
  <a class="btn btn-outline-light btn-lg" href="#work">مشاهده نمونه‌کارها</a>
  <div class="stack" aria-hidden="true"><i>رابط کاربری</i><i>منطق سامانه</i><i>داده و امنیت</i></div>
 </div>
</section>

<section id="about" class="container narrow"><h2>رایان را بشناسید</h2><p class="lead">{{ $r['about'] }}</p></section>

<section id="services" class="container"><h2>خدمات ما</h2>
 <div class="services">@foreach($r['services'] as $t=>$d)<article><h3>{{ $t }}</h3><p>{{ $d }}</p></article>@endforeach</div>
</section>

<section id="work" class="band"><div class="container"><h2>نمونه پروژه‌ها</h2>
 @if($r['projects'])
  <div class="filters"><button class="on" data-f="*">همه</button>
   @foreach(collect($r['projects'])->pluck('type')->unique() as $type)<button data-f="{{ $type }}">{{ $type }}</button>@endforeach
  </div>
  <div class="row g-4">@foreach($r['projects'] as $p)
   <div class="col-md-6 col-lg-4" data-type="{{ $p['type'] }}"><article class="project">
    <img src="{{ asset($p['image']) }}" alt="تصویر {{ $p['title'] }}" loading="lazy" width="640" height="400">
    <h3>{{ $p['title'] }}</h3><small>{{ $p['client'] }}، {{ $p['type'] }}</small><p>{{ $p['summary'] }}</p>
    <button class="btn btn-sm btn-outline-primary" data-open="p{{ $loop->index }}">جزئیات پروژه</button>
   </article>
   <dialog id="p{{ $loop->index }}" aria-label="{{ $p['title'] }}">
    <form method="dialog"><button class="btn-close" aria-label="بستن"></button></form>
    <h3>{{ $p['title'] }}</h3><p>{{ $p['details'] }}</p><p dir="ltr">{{ implode(' | ', $p['tech']) }}</p>
    @if(!empty($p['url']))<a class="btn btn-mint" href="{{ $p['url'] }}" target="_blank" rel="noopener">مشاهده وب‌سایت</a>@endif
   </dialog></div>
  @endforeach</div>
 @else
  <p>گزیده پروژه‌ها در حال آماده‌سازی است. برای دیدن سوابق کاری <a href="#contact">با ما تماس بگیرید</a>.</p>
 @endif
</div></section>

<section class="container"><h2>چرا رایان؟</h2>
 <dl class="why">@foreach($r['why'] as $t=>$d)<div><dt>{{ $t }}</dt><dd>{{ $d }}</dd></div>@endforeach</dl>
</section>

@if($stats)<section class="container stats">@foreach($stats as $t=>$v)<div><strong>{{ $v }}</strong>{{ $t }}</div>@endforeach</section>@endif

<section id="process" class="container"><h2>مسیر همکاری</h2>
 <ol class="steps">@foreach($r['steps'] as $s)<li>{{ $s }}</li>@endforeach</ol>
</section>

@if($r['testimonials'])<section class="container"><h2>نظر مشتریان</h2><div class="row g-4">
 @foreach($r['testimonials'] as $t)<figure class="col-md-4"><blockquote>{{ $t['text'] }}</blockquote><figcaption><b>{{ $t['name'] }}</b><br>{{ $t['role'] }}، {{ $t['org'] }}</figcaption></figure>@endforeach
</div></section>@endif


<section id="contact" class="band">
 <div class="container text-center">
  <h2>برای شروع پروژه تماس بگیرید</h2>
  <p>درباره‌ی نیازتان تلفنی صحبت کنیم.</p>
  @if($r['phone'])
   <a class="btn btn-mint btn-lg px-5 fs-3" href="tel:{{ $r['phone'] }}" dir="ltr">{{ $r['phone'] }}</a>
  @endif
  @if($r['email'])<p class="mt-3">ایمیل: <a href="mailto:{{ $r['email'] }}">{{ $r['email'] }}</a></p>@endif
  @if($r['address'])<p class="mt-3">نشانی: {{ $r['address'] }}</p>@endif
  @if($socials)
   <div class="mt-3">@foreach($socials as $n=>$u)<a class="mx-2" href="{{ $u }}" target="_blank" rel="noopener">{{ $n }}</a>@endforeach</div>
  @endif
 </div>
</section>


</main>
<footer><div class="container"><a class="logo" href="#main"><b>ر</b> رایان</a><p>طراحی، توسعه و راه‌اندازی راهکارهای دیجیتال.</p>
 @foreach($nav as $id=>$t)<a class="me-3" href="#{{ $id }}">{{ $t }}</a>@endforeach</div></footer>
@if($r['phone'])<a class="quick btn btn-mint" href="tel:{{ $r['phone'] }}">تماس سریع</a>@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('assets/rayan/rayan.js') }}" defer></script>
<!-- <script src="{{ asset('assets/rayan/rayan.js') }}" defer></script> -->
</body></html>
