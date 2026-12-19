@extends('layouts.site')
@section('title',__('site.ui_0'))
@section('content')
<section class="hero premium-hero" data-hero-slider aria-roledescription="carousel" aria-label="{{ __('site.ui_19') }}">
<div class="premium-slides">
@foreach([['b-1.webp','ui_20','ui_21','ui_22','ui_23','education','ui_44'],['b-3.webp','ui_41','ui_42','','ui_43','education','ui_44'],['b-5.webp','ui_46','ui_47','','ui_48','admissions','ui_25'],['b-6.webp','ui_62','ui_63','','ui_64','admissions','ui_65']] as $slide)
<article class="premium-slide" data-slide @if(!$loop->first) hidden @endif>
<img class="premium-slide-image" src="{{ asset('images/Home/'.$slide[0]) }}" alt="" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
<div class="premium-slide-shade"></div><div class="container premium-slide-content"><div class="premium-slide-copy"><div class="eyebrow">EST. 2010 <span>·</span> MELUKOTE, KARNATAKA</div>
@if($loop->first)<h1>{{ __('site.'.$slide[1]) }} {{ __('site.'.$slide[2]) }} {{ __('site.'.$slide[3]) }}</h1>@else<h2>{{ __('site.'.$slide[1]) }} {{ __('site.'.$slide[2]) }}</h2>@endif
<p>{{ __('site.'.$slide[4]) }}</p><div class="hero-actions"><a class="btn premium-primary" href="{{ route($slide[5]) }}">{{ __('site.'.$slide[6]) }} ↗</a><a class="btn premium-secondary" href="{{ route('about') }}">{{ __('site.ui_36') }} ↗</a></div></div></div>
</article>
@endforeach
</div><div class="container premium-slider-controls" hidden><div class="premium-slide-dots">@for($i=0;$i<4;$i++)<button type="button" data-slide-to="{{ $i }}" aria-label="Slide {{ $i+1 }}" @if($i===0) aria-current="true" @endif></button>@endfor</div><div class="premium-slider-buttons"><span data-slide-count>01 / 04</span><button type="button" data-slide-prev aria-label="Previous slide">←</button><button type="button" data-slide-next aria-label="Next slide">→</button><button type="button" data-slide-pause aria-label="Pause slideshow">Ⅱ</button></div></div>
</section>
<section class="heritage-marquee" aria-label="{{ __('site.marquee_label') }}">
<div class="heritage-marquee-window"><div class="heritage-marquee-track">
@for($copy=0;$copy<2;$copy++)
<div class="heritage-marquee-group" @if($copy) aria-hidden="true" @endif>
@foreach(['marquee_vedic','marquee_gurukula','marquee_modern','marquee_culture','marquee_service','marquee_values'] as $key)
<span>{{ __('site.'.$key) }}</span><svg viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M16 1C17 10 22 15 31 16C22 17 17 22 16 31C15 22 10 17 1 16C10 15 15 10 16 1Z" fill="none" stroke="currentColor" stroke-width="1.3"/><circle cx="16" cy="16" r="3" fill="currentColor"/></svg>
@endforeach
</div>
@endfor
</div></div>
</section>
<section class="intro section intro-overlay-section"><div class="container intro-grid"><div class="intro-side"><div class="eyebrow">{{ __('site.ui_19') }}</div><h2>{{ __('site.ui_29') }} <em>{{ __('site.ui_30') }}</em></h2><div class="decor-line"></div><p class="quote">{{ __('site.ui_31') }}</p><figure class="stock-figure institution-photo editorial-frame" data-reveal><img class="section-photo" src="{{ asset('images/Gallery/SAP%20At%20A%20Glance/PL011779.jpg') }}" alt="Sri Acharya Patashala gallery" loading="lazy" decoding="async" width="900" height="600"></figure></div><div class="intro-main"><p class="lead">{{ __('site.ui_33') }}</p><p>{{ __('site.ui_34') }}</p><p>{{ __('site.ui_35') }}</p><a class="text-link" href="{{ route('about') }}">{{ __('site.ui_36') }} <span>↗</span></a><div class="fact-row"><div><strong>2010</strong><span>{{ __('site.ui_37') }}</span></div><div><strong>Gurukula</strong><span>{{ __('site.ui_38') }}</span></div><div><strong>Melukote</strong><span>{{ __('site.ui_39') }}</span></div></div></div></div></section>
<section class="section institution-film"><div class="container institution-film-grid"><div class="institution-film-copy"><div class="eyebrow">{{ __('site.film_label') }}</div><h2>{{ __('site.film_title') }}</h2><p>{{ __('site.film_description') }}</p><a class="text-link" href="https://www.youtube.com/watch?v=EdM08WKIeFc" target="_blank" rel="noopener noreferrer">{{ __('site.film_watch') }} ↗</a></div><div class="institution-film-player"><iframe src="https://www.youtube-nocookie.com/embed/EdM08WKIeFc" title="{{ __('site.film_title') }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div></div></section>
<section class="section programme-showcase programme-premium" id="curriculum"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ __('site.ui_40') }}</div><h2>{{ ['en'=>'Choose a programme','kn'=>'ಕಾರ್ಯಕ್ರಮವನ್ನು ಆಯ್ಕೆಮಾಡಿ','hi'=>'कार्यक्रम चुनें'][app()->getLocale()] ?? 'Choose a programme' }}</h2></div><a class="text-link" href="{{ route('education') }}">{{ __('site.ui_44') }} ↗</a></div><div class="programme-showcase-grid">@foreach($programmes as $programme)<article class="programme-showcase-card" data-reveal><div class="programme-visual"><img src="{{ asset('images/Home/'.([1=>'b-3.webp',3=>'b-4.webp',5=>'b-6.webp'][$programme->duration_years] ?? 'b-1.webp')) }}" alt="" loading="lazy"><span class="programme-duration" aria-hidden="true">{{ str_pad($programme->duration_years,2,"0",STR_PAD_LEFT) }}</span></div><div class="programme-card-copy"><h3><a href="{{ route('programme',$programme) }}">{{ $programme->title }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg></a></h3><a class="text-link" href="{{ route('admissions',['programme'=>$programme->id]) }}#application">{{ __('site.ui_25') }} ↗</a></div></article>@endforeach</div></div></section>
<section class="values section gurukula-editorial"><div class="container values-grid"><div><div class="eyebrow">{{ __('site.ui_45') }}</div><h2>{{ __('site.ui_46') }}<br><em>{{ __('site.ui_47') }}</em></h2><p>{{ __('site.ui_48') }}</p><a class="text-link" href="{{ route('education') }}">{{ __('site.ui_49') }} <span>↗</span></a><div class="gurukula-collage" data-reveal>
 <figure class="collage-main"><img src="{{ asset('images/Gallery/Student%20Activities/PL012004.jpg') }}" alt="Students taking part in everyday practical activities at the Patashala" loading="lazy" decoding="async"></figure>
 <figure class="collage-inset"><img src="{{ asset('images/Home/b-1.webp') }}" alt="Traditional group learning at the Patashala" loading="lazy" decoding="async"></figure>
 <div class="collage-seal" aria-hidden="true"><span>श्री</span><small>GURUKULA</small></div>
</div></div><div class="values-list editorial-values" data-reveal><div><span>01</span><div><h3>{{ __('site.ui_50') }}</h3><p>{{ __('site.ui_51') }}</p></div></div><div><span>02</span><div><h3>{{ __('site.ui_52') }}</h3><p>{{ __('site.ui_53') }}</p></div></div><div><span>03</span><div><h3>{{ __('site.ui_54') }}</h3><p>{{ __('site.ui_55') }}</p></div></div></div></div></section>
@if($projects->isNotEmpty())
<section class="section alt"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ __('site.ui_56') }}</div><h2>{{ __('site.ui_57') }} <em>{{ __('site.ui_58') }}</em></h2></div><p>{{ __('site.ui_59') }}</p></div><div class="project-grid">
@foreach($projects as $project)
 @include('site.partials.project-card',['project'=>$project])
@endforeach
</div><div class="centered"><a class="btn btn-outline" href="{{ route('projects') }}">{{ __('site.ui_60') }}</a></div></div></section>
@endif
<section class="section campus-showcase"><div class="container"><div class="section-heading"><div><div class="eyebrow">GURUKULA LIFE</div><h2>{{ ['en'=>'Learning beyond the classroom','kn'=>'ತರಗತಿಯಾಚೆಗಿನ ಕಲಿಕೆ','hi'=>'कक्षा से परे सीखना'][app()->getLocale()] ?? 'Learning beyond the classroom' }}</h2></div><a class="text-link" href="{{ route('gallery') }}">Photo gallery ↗</a></div><div class="programme-showcase-grid">@foreach(['images/Home/b-2.webp'=>'Indoor games','images/Gallery/Student Activities/PL012004.jpg'=>'Practical life skills','images/Home/b-5.webp'=>'Learning together'] as $photo=>$caption)<figure class="campus-card" data-reveal><img src="{{ asset($photo) }}" alt="{{ $caption }}" loading="lazy"><figcaption>{{ $caption }}</figcaption></figure>@endforeach</div></div></section>
<section class="home-support"><div class="container"><div><h2>{{ __('site.ui_14') }}</h2><p>{{ __('site.ui_18') }}</p></div><a class="btn btn-gold" href="{{ route('donate') }}">{{ __('site.ui_6') }} ↗</a></div></section>
<section class="cta photo-cta"><div class="container cta-content"><div class="eyebrow light">{{ __('site.ui_61') }}</div><h2>{{ __('site.ui_62') }}<br><em>{{ __('site.ui_63') }}</em></h2><p>{{ __('site.ui_64') }}</p><a class="btn btn-gold" href="{{ route('admissions') }}">{{ __('site.ui_65') }} <span>↗</span></a></div></section>
@endsection
