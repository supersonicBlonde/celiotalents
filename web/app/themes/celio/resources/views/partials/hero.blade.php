@php
    $align = get_sub_field('align_image');
    switch($align) {
        case 'top':
            $align_class = 'object-top';
            break;
        case 'bottom' :
            $align_class = 'object-bottom';
            break;
        case 'center':
            $align_class = 'object-center';
            break;
        case 'percent':
            $value = get_sub_field('percent_value').'%';
            $align_class = 'object-[center_'.$value.']';
            break;
        default:
            $align_class = 'object-[center]';
    }
@endphp
<section class="relative">
    <div class="relative">
        <div class="relative w-full h-[400px] lg:h-[350px]">
            <img src="{!! esc_url(get_sub_field('bg_img')['url']) !!}" alt="{!! esc_attr(get_sub_field('bg_img')['alt']) !!}}" loading="eager"
                class="object-cover w-full h-[400px] lg:h-[350px] {!! $align_class !!}" width="{!! get_sub_field('bg_img')['width'] !!}"
                height="{!! get_sub_field('bg_img')['height'] !!}">
            <div class="absolute z-10 bg-black/20 w-full h-full top-0 left-0">
                <!-- Overlay content goes here -->
            </div>
        </div>  

        <div class="absolute h-full w-full flex flex-col items-center justify-center top-0 left-0 z-10">
            <div class="container h-full">
                <div class="relative h-full w-4/5 lg:w-full mx-auto">
                    <div class="h-full flex flex-col gap-y-6 justify-center items-center">
                        <h1 class="text-h1-mobile lg:text-h1 text-white text-center">{!! get_sub_field('title') !!}</h1>
                        @if($button_group['link_type'] == 'inernal')
                            @php
                                $permalink = get_the_permalink($button_group['link_post']->ID);
                            @endphp
                                <x-button label="{!! $button_group['button_text'] !!}" url="{!! $permalink !!}"
                            large></x-button>
                            
                        @else

                            @if (!empty($button_group['button_text']) && $button_group['link_button'])
                                <x-button target="_blank" label="{!! $button_group['button_text'] !!}" url="{!! $button_group['link_button'] !!}"
                                    large></x-button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
