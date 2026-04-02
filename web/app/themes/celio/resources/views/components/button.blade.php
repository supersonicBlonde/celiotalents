<div {{ $attributes->merge(['class' => "inline-flex rounded-full overflow-hidden mt-5 " . $type]) }}>
    <a href="{!! $url !!}" target="{!! $target !!}" @class([
        'px-[32px] py-[11px] flex items-center justify-center text-body-xs font-helv-neue-bold',
        'pl-7 pr-1' => $enabledIcon,
        'px-[32px] py-[19px]' => $large,
        '' => $readMore,
        'lg:!pl-12 lg:pr-4 lg:h-24 lg:text-3xl xl:text-h1 lg:gap-x-5' => $extralarge
    ])>
        <span>{!! $label !!}</span>
        @if($enabledIcon)
            <span @class([
                'rounded-full bg-white flex items-center justify-center',
                '!w-12 !h-12 bg-white' => $large,
                'lg:!w-[72px] lg:!h-[72px] bg-white' => $extralarge,
                '!bg-white-900' => $typeLabel === 'default'
            ])>
                <svg @class(['block w-3 h-auto fill-white-500', '!fill-blue-500' => $large || $extralarge || $typeLabel === 'default', 'lg:!w-5' => $extralarge]) fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 13"><path d="M.64 6.976v-.944l9.488-.016-4.816-4.48.72-.72 5.536 5.248v.88l-5.536 5.248-.72-.72 4.832-4.496H.64Z"/></svg>
            </span>
        @endif
    </a>
</div>
