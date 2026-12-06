@extends('Frontend::layouts.master')

@section('title', __('Contact Us'))
@section('class_body', 'page contact-us')

@section('content')
    @php
        $banner_title = get_translate(get_option('contact_banner_title'));
        if (empty($banner_title)) {
            $banner_title = __('Contact Us');
        }
        $banner_subtitle = get_translate(get_option('contact_banner_subtitle'));
        $feature_image = get_attachment_url(get_option('contact_feature_image'), [1920, 768], false);

        $heading = get_translate(get_option('contact_heading'));
        $description = get_translate(get_option('contact_description'));

        // Maps: one per office (Google Maps embed, no API key needed).
        $maps = [];
        foreach ((array)get_option('contact_offices', []) as $office) {
            $query = trim((string)($office['map_query'] ?? ''));
            if ($query === '') {
                $query = trim(preg_replace('/\s+/', ' ', (string)get_translate($office['address'] ?? '')));
            }
            if ($query !== '') {
                $maps[] = ['name' => get_translate($office['name'] ?? ''), 'query' => $query];
            }
        }
        if (empty($maps) && get_option('contact_map_lat') !== '' && get_option('contact_map_lng') !== '') {
            $maps[] = ['name' => '', 'query' => floatval(get_option('contact_map_lat')) . ',' . floatval(get_option('contact_map_lng'))];
        }
        $main_color = get_option('main_color', '#1ea69a') ?: '#1ea69a';
    @endphp

    <style>
        .cgt-contact { --cgt-primary: {{ $main_color }}; --cgt-dark: #12343b; --cgt-muted: #5f6b7a; }
        .cgt-contact .cgt-contact-wrap { margin-top: -70px; position: relative; z-index: 2; padding-bottom: 60px; }
        .cgt-contact .cgt-box { height: 100%; background: #fff; border-radius: 20px; padding: clamp(24px, 3vw, 40px); box-shadow: 0 20px 50px rgba(18, 52, 59, .12); }
        .cgt-contact .cgt-box h2 { font-size: clamp(22px, 2.4vw, 28px); font-weight: 700; color: var(--cgt-dark); margin-bottom: 8px; }
        .cgt-contact .cgt-box .cgt-lead { color: var(--cgt-muted); line-height: 1.7; margin-bottom: 22px; }
        .cgt-contact .cgt-box-info { background: linear-gradient(150deg, var(--cgt-dark) 0%, #1b4d55 100%); color: #fff; }
        .cgt-contact .cgt-box-info h2 { color: #fff; }
        .cgt-contact .cgt-box-info .cgt-lead { color: rgba(255, 255, 255, .8); }
        .cgt-contact .cgt-box-info .cgt-contact-list .cgt-ci-icon { background: rgba(255, 255, 255, .14); }
        .cgt-contact .form-control { border-radius: 10px; min-height: 46px; }
        .cgt-contact textarea.form-control { min-height: 120px; }
        .cgt-contact .btn-primary { border-radius: 50px; padding: 12px 30px; font-weight: 600; }
        .cgt-maps { padding: 10px 0 70px; }
        .cgt-maps h2 { font-size: clamp(22px, 2.4vw, 28px); font-weight: 700; color: var(--cgt-dark); margin-bottom: 24px; }
        .cgt-map-card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 30px rgba(18, 52, 59, .1); height: 100%; }
        .cgt-map-card iframe { display: block; width: 100%; height: 340px; border: 0; }
        .cgt-map-card .cgt-map-name { padding: 14px 20px; font-weight: 700; color: var(--cgt-dark); display: flex; align-items: center; gap: 10px; }
        .cgt-map-card .cgt-map-name i { color: var(--cgt-primary); }
        @media (max-width: 991.98px) {
            .cgt-contact .cgt-contact-wrap { margin-top: -50px; }
            .cgt-contact .cgt-box-form { margin-bottom: 24px; }
            .cgt-map-card iframe { height: 280px; }
        }
    </style>

    <div class="cgt-contact">
        @include('Frontend::components.page-hero', ['hero_title' => $banner_title, 'hero_subtitle' => $banner_subtitle, 'hero_image' => $feature_image])

        <section class="cgt-contact-wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="cgt-box cgt-box-form">
                            <h2>{{ __('Send Us a Message') }}</h2>
                            <form class="gmz-form-action" action="{{ url('contact-us') }}" method="POST">
                                @include('Frontend::components.loader')
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="full-name">{{ __('Full Name') }}<span class="required">*</span></label>
                                        <input type="text" name="full_name" class="form-control gmz-validation" data-validation="required" id="full-name"/>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email">{{ __('Email') }}<span class="required">*</span></label>
                                        <input type="email" name="email" class="form-control gmz-validation" data-validation="required" id="email"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="subject">{{ __('Subject') }}<span class="required">*</span></label>
                                    <input type="text" name="subject" class="form-control gmz-validation" data-validation="required" id="subject"/>
                                </div>
                                <div class="form-group">
                                    <label for="content">{{ __('Content') }}<span class="required">*</span></label>
                                    <textarea name="content" rows="4" class="form-control" id="content"></textarea>
                                </div>
                                <div class="gmz-message"></div>
                                <button type="submit" class="btn btn-primary">{{ __('SUBMIT REQUEST') }}</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cgt-box cgt-box-info cgt-contact-info">
                            <h2>{{ $heading ?: __('Contact Information') }}</h2>
                            @if(!empty($description))
                                <p class="cgt-lead">{{ $description }}</p>
                            @endif
                            @include('Frontend::components.contact-details')
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if(!empty($maps))
            <section class="cgt-maps">
                <div class="container">
                    <h2>{{ __('Our Location') }}</h2>
                    <div class="row">
                        @foreach($maps as $map)
                            <div class="{{ count($maps) > 1 ? 'col-lg-6' : 'col-12' }} mb-4">
                                <div class="cgt-map-card">
                                    <iframe src="https://maps.google.com/maps?q={{ urlencode($map['query']) }}&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ esc_attr($map['name'] ?: __('Map')) }}" allowfullscreen></iframe>
                                    @if(!empty($map['name']))
                                        <div class="cgt-map-name"><i class="fal fa-map-marker-alt"></i>{{ $map['name'] }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
@stop
