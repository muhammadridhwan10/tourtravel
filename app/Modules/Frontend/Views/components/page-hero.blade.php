@php
    // Shared page banner. Params: $hero_title, $hero_subtitle (optional), $hero_image (url, optional)
    $hero_subtitle = $hero_subtitle ?? '';
    $hero_image = $hero_image ?? '';
@endphp
@once
    <style>
        .cgt-hero { position: relative; min-height: clamp(300px, 48vh, 500px); display: flex; align-items: center; color: #fff; background: #12343b center/cover no-repeat; overflow: hidden; }
        .cgt-hero::before { content: ''; position: absolute; inset: 0; background: linear-gradient(100deg, rgba(10, 30, 35, .88) 0%, rgba(10, 30, 35, .55) 55%, rgba(10, 30, 35, .25) 100%); }
        .cgt-hero .container { position: relative; z-index: 1; }
        .cgt-hero h1 { font-size: clamp(34px, 5vw, 58px); font-weight: 800; color: #fff; margin-bottom: 14px; line-height: 1.1; }
        .cgt-hero p { font-size: clamp(16px, 1.6vw, 20px); max-width: 640px; color: rgba(255, 255, 255, .9); margin-bottom: 0; }
        .cgt-hero .cgt-crumb { font-size: 14px; margin-bottom: 18px; color: rgba(255, 255, 255, .75); }
        .cgt-hero .cgt-crumb a { color: #fff; }
        .cgt-hero .cgt-line { width: 64px; height: 4px; border-radius: 4px; background: {{ get_option('main_color', '#1ea69a') ?: '#1ea69a' }}; margin: 22px 0 0; }
    </style>
@endonce
<section class="cgt-hero" @if(!empty($hero_image)) style="background-image: url('{{ esc_url($hero_image) }}')" @endif>
    <div class="container">
        <div class="cgt-crumb"><a href="{{ url('/') }}">{{ __('Home') }}</a> &nbsp;/&nbsp; {{ $hero_title }}</div>
        <h1>{{ $hero_title }}</h1>
        @if(!empty($hero_subtitle))
            <p>{{ $hero_subtitle }}</p>
        @endif
        <div class="cgt-line"></div>
    </div>
</section>
