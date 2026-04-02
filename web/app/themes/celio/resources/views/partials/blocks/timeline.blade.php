@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 pt-8 pb-32" id="{!! $id !!}">
    @if ($timeline)
        @foreach ($timeline as $date)
            @php
                $location = $date['image_location'];
                $class = $location == 'right' ? 'flex-row-reverse' : '';
                $roundedImage = $location == 'right' ? 'rounded-e-lg' : 'rounded-s-lg';
                $roundedText = $location == 'right' ? 'rounded-s-lg' : 'rounded-e-lg';
                $image = $date['img'];
                $section_text = $date['section_right'];
                $button_group = $section_text['button_group'];
                $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
                $isLast = $loop->last ? 'mb-0' : 'mb-8';
            @endphp
            <div class="container mx-auto max-w-[90%] lg:max-w-[80%] {!! $isLast !!}">
                <div class="lg:flex {!! $class !!}">
                    <div class="flex-1">
                        <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}"
                            class="w-full h-[228px] lg:h-[460px] object-cover {!! $roundedImage !!}">
                    </div>
                    <div class="bg-white {!! $roundedText !!} flex items-center flex-1">
                        <div class="p-8">
                            <div class="text-[#999999] text-5xl">{!! $section_text['date'] !!}</div>
                            <h2 class="text-h2-mobile lg:text-h2 mt-4">{!! $section_text['title'] !!}</h2>
                            {!! $section_text['paragraph'] !!}
                            @if ($button_group['link_type'] == 'inernal')
                                @php
                                    $permalink = get_the_permalink($button_group['link_post']->ID);
                                @endphp
                                @if (!empty($button_group['button_text']))
                                    <x-button type="black" label="{!! $button_group['button_text'] !!}"
                                        url="{!! $permalink !!}" large></x-button>
                                @endif
                            @else
                                @if (!empty($button_group['button_text']) && $button_group['link_button'])
                                    <x-button type="black" target="_blank" label="{!! $button_group['button_text'] !!}"
                                        url="{!! $button_group['link_button'] !!}"></x-button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
