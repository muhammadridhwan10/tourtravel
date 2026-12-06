@php
    // Sidebar for static pages: list of published pages (Q&A, T&C, Privacy, Refund, ...) + contact details.
    $sidebar_pages = \App\Models\Page::query()
        ->where('status', 'publish')
        ->whereNull('deleted_at')
        ->orderBy('id')
        ->get(['id', 'post_title', 'post_slug']);
    $current_slug = isset($post['post_slug']) ? $post['post_slug'] : '';
@endphp
<style>
    .page-info-nav { list-style: none; padding: 0; margin: 0; }
    .page-info-nav li { padding-left: 0 !important; }
    .page-info-nav li::before, .page-info-nav li a::before { content: none !important; display: none !important; }
    .page-info-nav li a { display: block; padding: 11px 14px; border-radius: 10px; color: inherit; transition: background .2s ease, color .2s ease; }
    .page-info-nav li a:hover { background: rgba(30, 166, 154, .08); }
    .page-info-nav li.active a { background: {{ get_option('main_color', '#1ea69a') ?: '#1ea69a' }}; color: #fff; font-weight: 600; }
    .single-page .section-content h2, .single-page .section-content h3 { margin-top: 28px; margin-bottom: 12px; }
    .single-page .section-content p, .single-page .section-content li { line-height: 1.8; }
    .single-page .section-content ul, .single-page .section-content ol { padding-left: 22px; margin-bottom: 16px; }
    .single-page .faq-item { border: 1px solid rgba(18, 52, 59, .1); border-radius: 12px; padding: 18px 20px; margin-bottom: 14px; }
    .single-page .faq-item h3 { margin-top: 0; font-size: 18px; }
    .single-page .faq-item p:last-child { margin-bottom: 0; }
</style>
@if(!$sidebar_pages->isEmpty())
    <div class="widget-item">
        <h4 class="widget-title">{{ __('Information') }}</h4>
        <div class="widget-content">
            <ul class="page-info-nav">
                @foreach($sidebar_pages as $item)
                    <li class="{{ $item->post_slug === $current_slug ? 'active' : '' }}">
                        <a href="{{ get_page_permalink($item->post_slug) }}">{{ get_translate($item->post_title) }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
<div class="widget-item">
    <h4 class="widget-title">{{ __('Contact Us') }}</h4>
    <div class="widget-content">
        @include('Frontend::components.contact-details', ['variant' => 'footer'])
    </div>
</div>
