@php
    // Shared contact block (Contact Us page + footer). Data comes from Settings > Pages > Contact.
    $cd_variant = $variant ?? 'page';
    $cd_offices = get_option('contact_offices', []);
    if (empty($cd_offices)) {
        $cd_single = get_translate(get_option('contact_address'));
        $cd_offices = !empty($cd_single) ? [['name' => '', 'address' => $cd_single]] : [];
    }
    $cd_phone = trim((string)get_option('contact_phone'));
    $cd_email = trim((string)get_option('contact_email'));
    $cd_tel = preg_replace('/[^0-9+]/', '', $cd_phone);
    $cd_wa = ltrim(preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $cd_phone)), '+');
@endphp
@once
    <style>
        .cgt-contact-list { list-style: none; padding: 0; margin: 0; }
        .cgt-contact-list li { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 18px; }
        .cgt-contact-list .cgt-ci-icon { flex: 0 0 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff; background: var(--cgt-primary, #1ea69a); }
        .cgt-contact-list .cgt-ci-label { display: block; font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; opacity: .7; margin-bottom: 2px; }
        .cgt-contact-list .cgt-ci-value { line-height: 1.6; word-break: break-word; }
        .cgt-contact-list .cgt-ci-value a { color: inherit; }
        .cgt-contact-list .cgt-ci-office + .cgt-ci-office { margin-top: 8px; }
        .cgt-contact-list .cgt-ci-office strong { display: block; }
        .cgt-contact-list.is-footer li { gap: 12px; margin-bottom: 14px; }
        .cgt-contact-list.is-footer .cgt-ci-icon { flex-basis: 34px; height: 34px; border-radius: 10px; font-size: 14px; }
        .cgt-contact-list.is-footer .cgt-ci-value { font-size: 14px; }
        .cgt-contact-info .cgt-contact-list { margin-top: 24px; }
        .cgt-contact-list li, .cgt-contact-list .cgt-ci-value a { padding-left: 0 !important; }
        .cgt-contact-list li::before, .cgt-contact-list li::after, .cgt-contact-list .cgt-ci-value a::before { content: none !important; display: none !important; }
        .cgt-contact-list .cgt-ci-value a { display: inline !important; padding: 0 !important; margin: 0 !important; }
    </style>
@endonce
@if(!empty($cd_offices) || !empty($cd_phone) || !empty($cd_email))
    <ul class="cgt-contact-list {{ $cd_variant === 'footer' ? 'is-footer' : '' }}">
        @if(!empty($cd_offices))
            <li>
                <span class="cgt-ci-icon"><i class="fal fa-map-marker-alt"></i></span>
                <div class="cgt-ci-value">
                    <span class="cgt-ci-label">{{ __('Address') }}</span>
                    @foreach($cd_offices as $office)
                        @php
                            $office_name = get_translate($office['name'] ?? '');
                            $office_address = get_translate($office['address'] ?? '');
                        @endphp
                        <div class="cgt-ci-office">
                            @if(!empty($office_name))<strong>{{ $office_name }}</strong>@endif
                            {!! nl2br(e($office_address)) !!}
                        </div>
                    @endforeach
                </div>
            </li>
        @endif
        @if(!empty($cd_phone))
            <li>
                <span class="cgt-ci-icon"><i class="fal fa-phone-alt"></i></span>
                <div class="cgt-ci-value">
                    <span class="cgt-ci-label">{{ __('Phone No') }}</span>
                    <a href="tel:{{ $cd_tel }}">{{ $cd_phone }}</a>
                    @if(!empty($cd_wa))
                        <br><a href="https://wa.me/{{ $cd_wa }}" target="_blank" rel="noopener">{{ __('Chat on WhatsApp') }}</a>
                    @endif
                </div>
            </li>
        @endif
        @if(!empty($cd_email))
            <li>
                <span class="cgt-ci-icon"><i class="fal fa-envelope"></i></span>
                <div class="cgt-ci-value">
                    <span class="cgt-ci-label">{{ __('Email') }}</span>
                    <a href="mailto:{{ $cd_email }}">{{ $cd_email }}</a>
                </div>
            </li>
        @endif
    </ul>
@endif
