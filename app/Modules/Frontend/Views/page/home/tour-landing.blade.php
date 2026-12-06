@php
    // Tour focused home page sections. Texts: Settings > Pages > Home Page (why-us items: Settings > Pages > About Us).
    $main_color = get_option('main_color', '#1ea69a') ?: '#1ea69a';
    $search_url = url('tour-search');

    $tour_query = function ($term_id = null) {
        $q = \App\Models\Tour::query()->where('status', 'publish');
        if ($term_id) {
            $q->whereRaw('FIND_IN_SET(?, tour_type)', [$term_id]);
        }
        return $q;
    };

    $categories = get_terms('name', 'tour-type', 'full')->sortBy('id')->values();
    $features = get_option('home_features', []);
    $destinations = get_option('list_destination', []);
    $whys = array_slice((array)get_option('about_why', []), 0, 4);
    $stats = get_option('about_stats', []);
    $why_image = get_attachment_url(get_option('about_intro_image'), [800, 600], false);
    $phone = trim((string)get_option('contact_phone'));
    $wa = ltrim(preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $phone)), '+');

    $t = function ($key, $fallback) {
        $v = get_translate(get_option($key));
        return $v !== '' && $v !== null ? $v : $fallback;
    };
@endphp

<style>
    .cgt-home { --cgt-primary: {{ $main_color }}; --cgt-dark: #12343b; --cgt-muted: #5f6b7a; --cgt-soft: #f4f8f8; }
    .cgt-home .cgt-sec { padding: clamp(56px, 7vw, 90px) 0; }
    .cgt-home .cgt-soft { background: var(--cgt-soft); }
    .cgt-home .cgt-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 32px; }
    .cgt-home .cgt-eyebrow { display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--cgt-primary); margin-bottom: 8px; }
    .cgt-home .cgt-h2 { font-size: clamp(26px, 3vw, 36px); font-weight: 700; color: var(--cgt-dark); margin: 0; line-height: 1.25; }
    .cgt-home .cgt-sub { color: var(--cgt-muted); margin: 10px 0 0; max-width: 620px; }
    .cgt-home .cgt-link { font-weight: 600; color: var(--cgt-primary); white-space: nowrap; }
    .cgt-home .cgt-link i { transition: transform .2s ease; }
    .cgt-home .cgt-link:hover i { transform: translateX(4px); }

    /* Features strip */
    .cgt-features { position: relative; z-index: 3; margin-top: -48px; }
    .cgt-features .cgt-features-box { background: #fff; border-radius: 20px; box-shadow: 0 20px 50px rgba(18, 52, 59, .12); padding: 10px; }
    .cgt-feature { display: flex; gap: 14px; align-items: center; padding: 18px 16px; height: 100%; }
    .cgt-feature .cgt-f-icon { flex: 0 0 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 21px; color: var(--cgt-primary); background: rgba(30, 166, 154, .12); }
    .cgt-feature h4 { font-size: 16px; font-weight: 700; color: var(--cgt-dark); margin: 0 0 2px; }
    .cgt-feature p { font-size: 13.5px; color: var(--cgt-muted); margin: 0; line-height: 1.5; }
    @media (min-width: 992px) { .cgt-features .col-lg + .col-lg .cgt-feature { border-left: 1px solid rgba(18, 52, 59, .08); } }

    /* Categories */
    .cgt-cat { position: relative; display: block; border-radius: 24px; overflow: hidden; min-height: clamp(260px, 30vw, 360px); color: #fff; background: var(--cgt-dark) center/cover no-repeat; box-shadow: 0 18px 40px rgba(18, 52, 59, .15); }
    .cgt-cat::before { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10, 30, 35, .1) 0%, rgba(10, 30, 35, .45) 40%, rgba(10, 30, 35, .92) 100%); z-index: 1; transition: background .3s ease; }
    .cgt-cat .cgt-cat-bg { position: absolute; inset: 0; background: inherit; transition: transform .6s ease; }
    .cgt-cat:hover .cgt-cat-bg { transform: scale(1.06); }
    .cgt-cat .cgt-cat-body { position: absolute; left: 0; right: 0; bottom: 0; padding: clamp(22px, 3vw, 34px); z-index: 2; text-shadow: 0 2px 10px rgba(0, 0, 0, .35); }
    .cgt-cat .cgt-cat-count { display: inline-block; background: var(--cgt-primary); color: #fff; font-size: 13px; font-weight: 600; border-radius: 50px; padding: 5px 14px; margin-bottom: 12px; }
    .cgt-cat h3 { color: #fff; font-size: clamp(26px, 3vw, 34px); font-weight: 800; margin: 0 0 6px; }
    .cgt-cat p { color: rgba(255, 255, 255, .88); margin: 0 0 14px; max-width: 440px; }
    .cgt-cat .cgt-cat-btn { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; color: #fff; border-bottom: 2px solid rgba(255, 255, 255, .6); padding-bottom: 2px; }
    .cgt-cat:hover { color: #fff; text-decoration: none; }

    /* Tour cards (existing grid item, refreshed) */
    .cgt-home .tour-item--grid { border-radius: 18px; border: 1px solid rgba(18, 52, 59, .08); box-shadow: 0 8px 24px rgba(18, 52, 59, .06); transition: transform .25s ease, box-shadow .25s ease; overflow: hidden; }
    .cgt-home .tour-item--grid:hover { transform: translateY(-6px); box-shadow: 0 22px 44px rgba(18, 52, 59, .14); }
    .cgt-home .tour-item--grid .tour-item__thumbnail img { border-radius: 14px; transition: transform .5s ease; }
    .cgt-home .tour-item--grid:hover .tour-item__thumbnail img { transform: scale(1.04); }
    .cgt-home .tour-item--grid .tour-item__thumbnail { overflow: hidden; border-radius: 14px; }
    .cgt-home .tour-item--grid .tour-item__title a { color: var(--cgt-dark); }
    .cgt-home .tour-item--grid .tour-item__view-detail { border-radius: 50px; }

    /* Destinations */
    .cgt-dest-grid { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 200px; gap: 18px; }
    .cgt-dest { position: relative; display: block; border-radius: 18px; overflow: hidden; color: #fff; }
    .cgt-dest img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
    .cgt-dest::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 40%, rgba(10, 30, 35, .8) 100%); }
    .cgt-dest:hover img { transform: scale(1.08); }
    .cgt-dest .cgt-dest-info { position: absolute; left: 18px; right: 18px; bottom: 16px; z-index: 1; }
    .cgt-dest h4 { color: #fff; font-size: 20px; font-weight: 700; margin: 0; }
    .cgt-dest span { font-size: 13px; color: rgba(255, 255, 255, .85); }
    .cgt-dest:hover { color: #fff; text-decoration: none; }
    .cgt-dest-grid .cgt-dest:first-child { grid-column: span 2; grid-row: span 2; }
    .cgt-dest-grid .cgt-dest:first-child h4 { font-size: 30px; }
    @media (max-width: 991.98px) { .cgt-dest-grid { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 170px; } }
    @media (max-width: 575.98px) { .cgt-dest-grid { gap: 12px; grid-auto-rows: 140px; } .cgt-dest h4 { font-size: 17px; } .cgt-dest-grid .cgt-dest:first-child h4 { font-size: 24px; } }

    /* Why us */
    .cgt-why-img { position: relative; }
    .cgt-why-img img { width: 100%; aspect-ratio: 4 / 5; object-fit: cover; border-radius: 24px; box-shadow: 0 24px 48px rgba(18, 52, 59, .16); }
    .cgt-why-img .cgt-why-stat { position: absolute; right: -10px; bottom: 30px; background: var(--cgt-primary); color: #fff; border-radius: 18px; padding: 18px 22px; box-shadow: 0 16px 36px rgba(30, 166, 154, .35); }
    .cgt-why-img .cgt-why-stat strong { display: block; font-size: 34px; line-height: 1; }
    .cgt-why-item { display: flex; gap: 16px; margin-top: 26px; }
    .cgt-why-item .cgt-check { flex: 0 0 46px; height: 46px; border-radius: 14px; background: rgba(30, 166, 154, .12); color: var(--cgt-primary); display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .cgt-why-item h4 { font-size: 18px; font-weight: 700; color: var(--cgt-dark); margin: 0 0 4px; }
    .cgt-why-item p { color: var(--cgt-muted); margin: 0; line-height: 1.65; }
    .cgt-stats-row { margin-top: 34px; padding-top: 26px; border-top: 1px solid rgba(18, 52, 59, .1); }
    .cgt-stats-row strong { display: block; font-size: 30px; font-weight: 800; color: var(--cgt-dark); line-height: 1.1; }
    .cgt-stats-row span { font-size: 13px; color: var(--cgt-muted); }
    @media (max-width: 991.98px) { .cgt-why-img { margin-bottom: 36px; } .cgt-why-img img { aspect-ratio: 16 / 10; } .cgt-why-img .cgt-why-stat { right: 14px; } }

    /* CTA */
    .cgt-cta { background: linear-gradient(120deg, var(--cgt-dark) 0%, #1b4d55 60%, var(--cgt-primary) 140%); border-radius: 28px; padding: clamp(34px, 5vw, 56px); color: #fff; }
    .cgt-cta h3 { color: #fff; font-size: clamp(22px, 2.6vw, 32px); font-weight: 700; margin-bottom: 8px; }
    .cgt-cta p { color: rgba(255, 255, 255, .85); margin: 0; }
    .cgt-cta .btn { border-radius: 50px; padding: 12px 26px; font-weight: 600; margin: 6px 0 6px 10px; }
    .cgt-cta .btn-light { color: var(--cgt-dark); }
    @media (max-width: 991.98px) { .cgt-cta .btn { margin: 14px 10px 0 0; } }
    @media (max-width: 575.98px) { .cgt-cta .btn { display: block; width: 100%; margin: 12px 0 0; } }
</style>

<div class="cgt-home">
    {{-- Highlights strip --}}
    @if(!empty($features))
        <section class="cgt-features">
            <div class="container">
                <div class="cgt-features-box">
                    <div class="row no-gutters">
                        @foreach($features as $f)
                            <div class="col-sm-6 col-lg">
                                <div class="cgt-feature">
                                    <div class="cgt-f-icon"><i class="{{ esc_attr(!empty($f['icon']) ? $f['icon'] : 'fal fa-check') }}"></i></div>
                                    <div>
                                        <h4>{{ get_translate($f['title'] ?? '') }}</h4>
                                        <p>{{ get_translate($f['description'] ?? '') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Tour categories --}}
    @if(!$categories->isEmpty())
        <section class="cgt-sec">
            <div class="container">
                <div class="cgt-head">
                    <div>
                        <span class="cgt-eyebrow">{{ __('Tour Packages') }}</span>
                        <h2 class="cgt-h2">{{ $t('home_categories_title', __('Choose Your Journey')) }}</h2>
                        @if($sub = get_translate(get_option('home_categories_subtitle')))
                            <p class="cgt-sub">{{ $sub }}</p>
                        @endif
                    </div>
                    <a class="cgt-link" href="{{ $search_url }}">{{ __('View all tours') }} <i class="fal fa-arrow-right ml-1"></i></a>
                </div>
                <div class="row">
                    @foreach($categories as $cat)
                        @php
                            $cat_count = $tour_query($cat->id)->count();
                            $cat_img = get_attachment_url($cat->term_image, [800, 600], false);
                            $cat_url = add_query_arg(['tour_type' => $cat->id], $search_url);
                        @endphp
                        <div class="col-md-6 mb-4">
                            <a class="cgt-cat" href="{{ $cat_url }}" @if($cat_img) style="background-image: url('{{ esc_url($cat_img) }}')" @endif>
                                <div class="cgt-cat-bg"></div>
                                <div class="cgt-cat-body">
                                    <span class="cgt-cat-count">{{ sprintf(_n(__('%s Package'), __('%s Packages'), $cat_count), $cat_count) }}</span>
                                    <h3>{{ get_translate($cat->term_title) }}</h3>
                                    @if($desc = get_translate($cat->term_description))
                                        <p>{{ $desc }}</p>
                                    @endif
                                    <span class="cgt-cat-btn">{{ __('Explore packages') }} <i class="fal fa-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Tours per category --}}
        @foreach($categories as $index => $cat)
            @php
                $slug = $cat->term_name;
                $title_key = $slug === 'domestik' ? 'home_domestic_title' : ($slug === 'international' ? 'home_international_title' : '');
                $sec_title = $title_key ? $t($title_key, get_translate($cat->term_title)) : get_translate($cat->term_title);
                $list_tours = $tour_query($cat->id)->orderByRaw("is_featured = 'on' DESC")->orderByDesc('id')->limit(6)->get();
            @endphp
            @if(!$list_tours->isEmpty())
                <section class="cgt-sec {{ $index % 2 === 0 ? 'cgt-soft' : '' }} list-tour list-tour--grid">
                    <div class="container">
                        <div class="cgt-head">
                            <div>
                                <span class="cgt-eyebrow">{{ get_translate($cat->term_title) }}</span>
                                <h2 class="cgt-h2">{{ $sec_title }}</h2>
                            </div>
                            <a class="cgt-link" href="{{ add_query_arg(['tour_type' => $cat->id], $search_url) }}">{{ __('See all') }} <i class="fal fa-arrow-right ml-1"></i></a>
                        </div>
                        <div class="row">
                            @foreach($list_tours as $item)
                                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                    @include('Frontend::services.tour.items.grid-item')
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endforeach
    @endif

    {{-- Destinations --}}
    @if(!empty($destinations))
        <section class="cgt-sec">
            <div class="container">
                <div class="cgt-head">
                    <div>
                        <span class="cgt-eyebrow">{{ __('Destinations') }}</span>
                        <h2 class="cgt-h2">{{ $t('home_destination_title', __('Popular Destinations')) }}</h2>
                    </div>
                </div>
                <div class="cgt-dest-grid">
                    @foreach(array_slice($destinations, 0, 9) as $i => $d)
                        @php
                            $d_name = get_translate($d['name']);
                            $d_img = get_attachment_url($d['image'], $i === 0 ? [800, 800] : [400, 300]);
                            $d_count = count_service_by_location(GMZ_SERVICE_TOUR, floatval($d['lat']), floatval($d['lng']));
                            $d_url = add_query_arg(['lat' => floatval($d['lat']), 'lng' => floatval($d['lng']), 'address' => $d_name], $search_url);
                        @endphp
                        <a class="cgt-dest" href="{{ esc_url($d_url) }}">
                            <img src="{{ esc_url($d_img) }}" alt="{{ esc_attr($d_name) }}" loading="lazy">
                            <div class="cgt-dest-info">
                                <h4>{{ $d_name }}</h4>
                                <span>{{ sprintf(_n(__('%s Tour'), __('%s Tours'), $d_count), $d_count) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Why choose us --}}
    @if(!empty($whys))
        <section class="cgt-sec cgt-soft">
            <div class="container">
                <div class="row align-items-center">
                    @if(!empty($why_image))
                        <div class="col-lg-5">
                            <div class="cgt-why-img">
                                <img src="{{ esc_url($why_image) }}" alt="{{ esc_attr(get_translate(get_option('site_name'))) }}" loading="lazy">
                                @if(!empty($stats))
                                    @php $s0 = reset($stats); @endphp
                                    <div class="cgt-why-stat"><strong>{{ $s0['number'] ?? '' }}</strong>{{ get_translate($s0['label'] ?? '') }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                    <div class="{{ !empty($why_image) ? 'col-lg-6 offset-lg-1' : 'col-lg-12' }}">
                        <span class="cgt-eyebrow">{{ __('Why Us') }}</span>
                        <h2 class="cgt-h2">{{ $t('home_why_title', $t('about_why_title', __('Why Choose Us'))) }}</h2>
                        @foreach($whys as $w)
                            <div class="cgt-why-item">
                                <div class="cgt-check"><i class="fal fa-check"></i></div>
                                <div>
                                    <h4>{{ get_translate($w['title'] ?? '') }}</h4>
                                    <p>{{ get_translate($w['description'] ?? '') }}</p>
                                </div>
                            </div>
                        @endforeach
                        @if(count($stats) > 1)
                            <div class="row cgt-stats-row">
                                @foreach(array_slice($stats, 1, 3) as $st)
                                    <div class="col-4">
                                        <strong>{{ $st['number'] ?? '' }}</strong>
                                        <span>{{ get_translate($st['label'] ?? '') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <a href="{{ url('about-us') }}" class="btn btn-primary mt-4" style="border-radius:50px;padding:12px 28px;font-weight:600">{{ __('About Us') }}</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Call to action --}}
    <section class="cgt-sec">
        <div class="container">
            <div class="cgt-cta">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <h3>{{ $t('home_cta_text', $t('about_cta_text', __('Ready for your next journey?'))) }}</h3>
                        @if(!empty($phone))
                            <p><i class="fal fa-phone-alt mr-2"></i>{{ $phone }}</p>
                        @endif
                    </div>
                    <div class="col-lg-5 text-lg-right">
                        @if(!empty($wa))
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fab fa-whatsapp mr-2"></i>{{ __('Chat on WhatsApp') }}</a>
                        @endif
                        <a href="{{ url('contact-us') }}" class="btn btn-outline-light">{{ __('Contact Us') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
