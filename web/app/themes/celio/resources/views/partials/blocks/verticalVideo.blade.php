@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16" id="{!! $id !!}">
    <div class="lg:container ml-[5%] lg:mx-auto lg:ml-auto lg:max-w-[61%] relative">
        @php
            $location = get_sub_field('location_video');
            $class = $location == 'right' ? 'flex-row-reverse' : '';
            $roundedImage =
                $location == 'right'
                    ? 'lg:rounded-tr-lg lg:rounded-br-lg lg:rounded-tl-none'
                    : 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none';
            $roundedText =
                $location == 'right'
                    ? 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none'
                    : 'lg:rounded-tr-lg lg:rounded-br-lg lg-rounded-tl-none';
            
            $video = get_sub_field('video_link');
            $section_text = get_sub_field('section_right');
            $button_group = $section_text['button_group'];
            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
        @endphp
        <div class="lg:flex {!! $class !!}">
            <div>
                <div class="video-container">
                    <iframe width="315" height="560" class="{!! $roundedImage !!} mx-auto mb-4 lg:mb-0 "
                    src="https://www.youtube.com/embed/{!! $video !!}" 
                    title="YouTube video player" frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media;
                    gyroscope; picture-in-picture;
                    web-share"
                    allowfullscreen></iframe>                    
                </div>
            </div>
            <div class="basis-2/3 bg-white rounded-b-lg {!! $roundedText !!} flex items-center w-[315px] mx-auto lg:mx-0 lg:w-auto">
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
