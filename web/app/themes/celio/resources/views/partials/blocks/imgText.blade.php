@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16" id="{!! $id !!}">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        @php
            $location = get_sub_field('image_location');
            $class = $location == 'right' ? 'flex-row-reverse' : '';
            $roundedImage =
                $location == 'right'
                    ? 'lg:rounded-tr-lg lg:rounded-br-lg lg:rounded-tl-none'
                    : 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none';
            $roundedText =
                $location == 'right'
                    ? 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none'
                    : 'lg:rounded-tr-lg lg:rounded-br-lg lg-rounded-tl-none';
            $image = get_sub_field('img');
            $section_text = get_sub_field('section_right');
            $button_group = $section_text['button_group'];
            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
        @endphp
        <div class="lg:flex {!! $class !!}">
            <div class="flex-1">
                <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}"
                    class="w-full h-[228px] lg:h-[460px] object-cover rounded-t-lg {!! $roundedImage !!}">
            </div>
            <div class="bg-white rounded-b-lg {!! $roundedText !!} flex items-center flex-1">
                <div class="p-8">
                    <h2 class="text-h2-mobile lg:text-h2">{!! $section_text['title'] !!}</h2>
                    <p class="mt-2 mb-4">{!! $section_text['paragraph'] !!}</p>
                    @if ($button_group['link_type'] == 'inernal')
                        @php
                            $permalink = get_the_permalink($button_group['link_post']->ID);
                        @endphp
                        @if (!empty($button_group['button_text']))
                            <x-button type="black" label="{!! $button_group['button_text'] !!}" url="{!! $permalink !!}"
                                large></x-button>
                        @endif
                    @else
                        @if (!empty($button_group['button_text']) && $button_group['link_button'])
                            <x-button type="black" target="_blank" label="{!! $button_group['button_text'] !!}"
                                url="{!! $button_group['link_button'] !!}" large></x-button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
