<section class="hero-slider" style="min-height: 350px">
    @php
        $slider = get_option('home_slider');
        $galleries = [];
        if(!empty($slider)){
            $slider = explode(',', $slider);
            if(!empty($slider)){
                foreach($slider as $item){
                    $url = get_attachment_url($item, [1920, 768]);
                    if(!empty($url)){
                        array_push($galleries, $url);
                    }
                }
            }
        }
        $text_slider = get_translate(get_option('home_slider_text'));
        $subtext_slider = get_translate(get_option('home_slider_subtext'));
    @endphp
    <style>
        .hero-slider { position: relative; }
        .hero-slider .slider .item { position: relative; }
        .hero-slider .slider .item::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10, 30, 35, .35) 0%, rgba(10, 30, 35, .55) 60%, rgba(10, 30, 35, .7) 100%); pointer-events: none; }
        .hero-slider .search-center { z-index: 2; }
        .hero-slider .search-center__title { font-size: clamp(30px, 4.4vw, 56px) !important; font-weight: 800 !important; line-height: 1.15 !important; text-shadow: 0 4px 24px rgba(0, 0, 0, .35); margin-bottom: 10px !important; }
        .hero-slider .search-center__subtitle { color: rgba(255, 255, 255, .92); font-size: clamp(15px, 1.5vw, 19px); text-align: center; max-width: 720px; margin: 0 auto 26px; text-shadow: 0 2px 12px rgba(0, 0, 0, .35); }
        .hero-slider .search-form-wrapper { border-radius: 16px; overflow: hidden; box-shadow: 0 24px 50px rgba(0, 0, 0, .25); }
    </style>
    <div class="container-fluid no-gutters p-0">
        @if(!empty($galleries))
            <div class="slider" data-plugin="slick">
                @foreach($galleries as $item)
                    <div class="item">
                        <img src="{{$item}}" alt="home slider">
                    </div>
                @endforeach
            </div>
        @endif

        <div class="search-center">
            <div class="container">
                @if(!empty($text_slider))
                    <p class="search-center__title">{{$text_slider}}</p>
                @endif
                @if(!empty($subtext_slider))
                    <p class="search-center__subtitle">{{$subtext_slider}}</p>
                @endif
                @include('Frontend::services.search-form')
            </div>
        </div>
    </div>
</section>