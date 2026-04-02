@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16 hidden lg:block" id="{!! $id !!}">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%] mb-8">
        <h2 class="font-helv-neu-bold text-3xl md:text-5xl">{!! get_sub_field('section_title') !!}</h2>
        <p class="mt-2">{!! get_sub_field('section_paragraph') !!}</p>
    </div>
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        @if ($rows)
            <div class="lg:flex justify-between gap-8">
                @foreach ($rows as $slide)
                    @php
                        $image = $slide['img'];
                    @endphp
                    <div class="flex-1">
                        <div class="relative">
                            <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}"
                                class="h-[228px] lg:h-[540px] object-cover rounded-lg w-full">
                            <div class="absolute left-1/2 top-1/2 z-10 -translate-y-1/2 -translate-x-1/2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="88" height="88"
                                    viewBox="0 0 88 88" fill="none">
                                    <g filter="url(#filter0_b_6_669)">
                                        <circle cx="44" cy="44" r="44" fill="#16191D"
                                            fill-opacity="0.4" />
                                    </g>
                                    <path d="M66 44L33 63.0526L33 24.9474L66 44Z" fill="white" />
                                    <defs>
                                        <filter id="filter0_b_6_669" x="-20" y="-20" width="128" height="128"
                                            filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                            <feGaussianBlur in="BackgroundImageFix" stdDeviation="10" />
                                            <feComposite in2="SourceAlpha" operator="in"
                                                result="effect1_backgroundBlur_6_669" />
                                            <feBlend mode="normal" in="SourceGraphic"
                                                in2="effect1_backgroundBlur_6_669" result="shape" />
                                        </filter>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
