@extends('Frontend::layouts.master')

@php
    $about_heading = get_translate(get_option('about_heading'));
    if (empty($about_heading)) {
        $about_heading = __('About Us');
    }
    $about_subheading = get_translate(get_option('about_subheading'));
    $intro_title = get_translate(get_option('about_intro_title'));
    $about_content = get_translate(get_option('about_content'));

    $banner = get_attachment_url(get_option('about_feature_image'), [1920, 768], false);
    if (empty($banner)) {
        $slider = explode(',', (string)get_option('home_slider'));
        $banner = !empty($slider[0]) ? get_attachment_url($slider[0], [1920, 768], false) : '';
    }
    $intro_image = get_attachment_url(get_option('about_intro_image'), [800, 600], false);

    $stats = get_option('about_stats', []);
    $vision_title = get_translate(get_option('about_vision_title'));
    $vision = get_translate(get_option('about_vision'));
    $mission_title = get_translate(get_option('about_mission_title'));
    $missions = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)get_translate(get_option('about_mission')))));
    $services_title = get_translate(get_option('about_services_title'));
    $services = get_option('about_services', []);
    $why_title = get_translate(get_option('about_why_title'));
    $whys = get_option('about_why', []);
    $cta_text = get_translate(get_option('about_cta_text'));
    $phone = get_option('contact_phone');
    $main_color = get_option('main_color', '#1ea69a');
@endphp

@section('title', $about_heading)
@section('class_body', 'page about-us')

@section('content')
    <style>
        .cgt-about { --cgt-primary: {{ $main_color ?: '#1ea69a' }}; --cgt-dark: #12343b; --cgt-muted: #5f6b7a; --cgt-soft: #f4f8f8; color: #2b3440; }
        .cgt-about section { position: relative; }
        .cgt-about .cgt-eyebrow { display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--cgt-primary); margin-bottom: 12px; }
        .cgt-about .cgt-title { font-size: clamp(26px, 3.2vw, 38px); font-weight: 700; color: var(--cgt-dark); line-height: 1.25; margin-bottom: 18px; }
        .cgt-about .cgt-section { padding: clamp(56px, 7vw, 96px) 0; }

        /* Intro */
        .cgt-intro-media { position: relative; padding: 0 24px 24px 0; }
        .cgt-intro-media::before { content: ''; position: absolute; right: 0; bottom: 0; width: 75%; height: 80%; border-radius: 24px; background: var(--cgt-primary); opacity: .15; }
        .cgt-intro-media img { position: relative; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 20px; box-shadow: 0 24px 48px rgba(18, 52, 59, .18); }
        .cgt-badge { position: absolute; left: -12px; bottom: 44px; background: #fff; border-radius: 16px; padding: 16px 22px; box-shadow: 0 16px 40px rgba(18, 52, 59, .18); }
        .cgt-badge strong { display: block; font-size: 30px; line-height: 1; color: var(--cgt-primary); }
        .cgt-badge span { font-size: 13px; color: var(--cgt-muted); }
        .cgt-content { font-size: 16px; line-height: 1.8; color: var(--cgt-muted); }
        .cgt-content p { margin-bottom: 14px; }
        .cgt-content strong, .cgt-content b { color: var(--cgt-dark); }

        /* Stats */
        .cgt-stats { background: var(--cgt-primary); border-radius: 24px; padding: 34px 20px; color: #fff; box-shadow: 0 24px 50px rgba(30, 166, 154, .28); }
        .cgt-stat { text-align: center; padding: 10px; }
        .cgt-stat strong { display: block; font-size: clamp(30px, 4vw, 44px); font-weight: 800; line-height: 1.1; }
        .cgt-stat span { font-size: 14px; opacity: .9; }
        @media (min-width: 768px) { .cgt-stat + .cgt-stat { border-left: 1px solid rgba(255, 255, 255, .25); } }

        /* Vision & mission */
        .cgt-soft { background: var(--cgt-soft); }
        .cgt-card { height: 100%; background: #fff; border-radius: 20px; padding: 34px 30px; box-shadow: 0 10px 30px rgba(18, 52, 59, .06); border: 1px solid rgba(18, 52, 59, .06); }
        .cgt-card .cgt-card-icon { width: 56px; height: 56px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; color: var(--cgt-primary); background: rgba(30, 166, 154, .12); margin-bottom: 18px; }
        .cgt-card h3 { font-size: 22px; font-weight: 700; color: var(--cgt-dark); margin-bottom: 12px; }
        .cgt-card p { color: var(--cgt-muted); line-height: 1.75; margin: 0; }
        .cgt-mission { list-style: none; padding: 0; margin: 0; }
        .cgt-mission li { position: relative; padding-left: 34px; margin-bottom: 12px; color: var(--cgt-muted); line-height: 1.65; }
        .cgt-mission li::before { content: '\2713'; position: absolute; left: 0; top: 1px; width: 22px; height: 22px; border-radius: 50%; background: var(--cgt-primary); color: #fff; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; }

        /* Services */
        .cgt-service { height: 100%; background: #fff; border-radius: 20px; padding: 30px 26px; border: 1px solid rgba(18, 52, 59, .08); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .cgt-service:hover { transform: translateY(-6px); box-shadow: 0 22px 44px rgba(18, 52, 59, .12); border-color: transparent; }
        .cgt-service .cgt-service-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fff; background: var(--cgt-primary); margin-bottom: 20px; box-shadow: 0 10px 22px rgba(30, 166, 154, .35); }
        .cgt-service h4 { font-size: 19px; font-weight: 700; color: var(--cgt-dark); margin-bottom: 10px; }
        .cgt-service p { color: var(--cgt-muted); line-height: 1.7; margin: 0; font-size: 15px; }

        /* Why us */
        .cgt-why { display: flex; gap: 18px; align-items: flex-start; height: 100%; }
        .cgt-why .cgt-num { flex: 0 0 48px; height: 48px; border-radius: 14px; background: var(--cgt-dark); color: #fff; font-weight: 700; font-size: 17px; display: flex; align-items: center; justify-content: center; }
        .cgt-why h4 { font-size: 18px; font-weight: 700; color: var(--cgt-dark); margin-bottom: 6px; }
        .cgt-why p { color: var(--cgt-muted); margin: 0; line-height: 1.7; font-size: 15px; }

        /* CTA */
        .cgt-cta { background: linear-gradient(120deg, var(--cgt-dark) 0%, #1b4d55 60%, var(--cgt-primary) 140%); border-radius: 28px; padding: clamp(34px, 5vw, 56px); color: #fff; overflow: hidden; }
        .cgt-cta h3 { color: #fff; font-size: clamp(22px, 2.6vw, 32px); font-weight: 700; margin-bottom: 8px; }
        .cgt-cta p { color: rgba(255, 255, 255, .85); margin: 0; }
        .cgt-cta .btn { border-radius: 50px; padding: 12px 26px; font-weight: 600; margin: 6px 0 6px 10px; }
        .cgt-cta .btn-light { color: var(--cgt-dark); }
        .cgt-cta .btn-outline-light:hover { color: var(--cgt-dark); }
        @media (max-width: 991.98px) {
            .cgt-cta .btn { margin: 14px 10px 0 0; }
            .cgt-intro-media { margin-bottom: 40px; }
        }
        @media (max-width: 575.98px) {
            .cgt-badge { left: 12px; bottom: 36px; padding: 12px 16px; }
            .cgt-badge strong { font-size: 24px; }
            .cgt-card, .cgt-service { padding: 26px 22px; }
            .cgt-cta .btn { display: block; width: 100%; margin: 12px 0 0; }
        }
    </style>

    <div class="cgt-about">
        {{-- Hero --}}
        @include('Frontend::components.page-hero', ['hero_title' => $about_heading, 'hero_subtitle' => $about_subheading, 'hero_image' => $banner])

        {{-- Introduction --}}
        @if(!empty($about_content) || !empty($intro_title))
            <section class="cgt-section">
                <div class="container">
                    <div class="row align-items-center">
                        @if(!empty($intro_image))
                            <div class="col-lg-6">
                                <div class="cgt-intro-media">
                                    <img src="{{ esc_url($intro_image) }}" alt="{{ esc_attr($intro_title ?: $about_heading) }}" loading="lazy">
                                    @if(!empty($stats))
                                        @php $first_stat = reset($stats); @endphp
                                        <div class="cgt-badge">
                                            <strong>{{ $first_stat['number'] ?? '' }}</strong>
                                            <span>{{ get_translate($first_stat['label'] ?? '') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="{{ !empty($intro_image) ? 'col-lg-6 pl-lg-5' : 'col-lg-10 offset-lg-1' }}">
                            <span class="cgt-eyebrow">{{ $about_heading }}</span>
                            @if(!empty($intro_title))
                                <h2 class="cgt-title">{{ $intro_title }}</h2>
                            @endif
                            <div class="cgt-content">{!! balance_tags($about_content) !!}</div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Highlight numbers --}}
        @if(!empty($stats))
            <section class="pb-5">
                <div class="container">
                    <div class="cgt-stats">
                        <div class="row no-gutters">
                            @foreach($stats as $stat)
                                <div class="col-6 col-md">
                                    <div class="cgt-stat">
                                        <strong>{{ $stat['number'] ?? '' }}</strong>
                                        <span>{{ get_translate($stat['label'] ?? '') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Vision & mission --}}
        @if(!empty($vision) || !empty($missions))
            <section class="cgt-section cgt-soft">
                <div class="container">
                    <div class="row">
                        @if(!empty($vision))
                            <div class="col-lg-5 mb-4 mb-lg-0">
                                <div class="cgt-card">
                                    <div class="cgt-card-icon"><i class="fal fa-eye"></i></div>
                                    <h3>{{ $vision_title ?: __('Vision') }}</h3>
                                    <p>{{ $vision }}</p>
                                </div>
                            </div>
                        @endif
                        @if(!empty($missions))
                            <div class="{{ !empty($vision) ? 'col-lg-7' : 'col-lg-12' }}">
                                <div class="cgt-card">
                                    <div class="cgt-card-icon"><i class="fal fa-bullseye-arrow"></i></div>
                                    <h3>{{ $mission_title ?: __('Mission') }}</h3>
                                    <ul class="cgt-mission">
                                        @foreach($missions as $mission)
                                            <li>{{ $mission }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- Services --}}
        @if(!empty($services))
            <section class="cgt-section">
                <div class="container">
                    <div class="text-center mb-5">
                        <span class="cgt-eyebrow">{{ $about_heading }}</span>
                        <h2 class="cgt-title mb-0">{{ $services_title ?: __('Our Services') }}</h2>
                    </div>
                    <div class="row">
                        @foreach($services as $service)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="cgt-service">
                                    <div class="cgt-service-icon"><i class="{{ esc_attr(!empty($service['icon']) ? $service['icon'] : 'fal fa-suitcase-rolling') }}"></i></div>
                                    <h4>{{ get_translate($service['title'] ?? '') }}</h4>
                                    <p>{{ get_translate($service['description'] ?? '') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Why choose us --}}
        @if(!empty($whys))
            <section class="cgt-section cgt-soft">
                <div class="container">
                    <div class="text-center mb-5">
                        <span class="cgt-eyebrow">{{ $about_heading }}</span>
                        <h2 class="cgt-title mb-0">{{ $why_title ?: __('Why Choose Us') }}</h2>
                    </div>
                    <div class="row">
                        @php $why_index = 0; @endphp
                        @foreach($whys as $why)
                            @php $why_index++; @endphp
                            <div class="col-md-6 mb-4 mb-md-5">
                                <div class="cgt-why">
                                    <div class="cgt-num">{{ str_pad($why_index, 2, '0', STR_PAD_LEFT) }}</div>
                                    <div>
                                        <h4>{{ get_translate($why['title'] ?? '') }}</h4>
                                        <p>{{ get_translate($why['description'] ?? '') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Call to action --}}
        <section class="cgt-section">
            <div class="container">
                <div class="cgt-cta">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <h3>{{ $cta_text ?: __('Ready for your next journey?') }}</h3>
                            @if(!empty($phone))
                                <p><i class="fal fa-phone-alt mr-2"></i>{{ $phone }}</p>
                            @endif
                        </div>
                        <div class="col-lg-5 text-lg-right">
                            <a href="{{ url('tour-search') }}" class="btn btn-light">{{ __('View Tour Packages') }}</a>
                            <a href="{{ url('contact-us') }}" class="btn btn-outline-light">{{ __('Contact Us') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop
