@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-4 md:py-8" id="{!! $id !!}">
    <div class="lg:container ml-[5%] lg:mx-auto lg:ml-auto lg:max-w-[61%] relative">
        @if ($slider)
            <!-- If we need navigation buttons -->
            @include('partials.ui.swipenav', ['top' => 'top-1/2'])
            <div class="swiper">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($slider as $slide)
                        @php
                            $location = $slide['image_location'];
                            $class = $location == 'right' ? 'flex-row-reverse' : '';
                            $roundedImage =
                                $location == 'right'
                                    ? 'lg:rounded-tr-lg lg:rounded-br-lg lg:rounded-tl-none'
                                    : 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none';
                            $roundedText =
                                $location == 'right'
                                    ? 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none'
                                    : 'lg:rounded-tr-lg lg:rounded-br-lg lg-rounded-tl-none';
                            $image = $slide['img'];
                            $button_group = $slide['section_right']['button_group'];
                            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
                        @endphp
                        <div class="swiper-slide flex self-stretch bg-white h-auto rounded-b-lg {!! $roundedText !!}">
                            <div class="lg:flex {!! $class !!}">
                                <div class="flex-1">
                                    <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}"
                                        class="w-full h-[228px] md:h-[300px] lg:min-h-[460px] lg:h-full object-cover rounded-t-lg {!! $roundedImage !!}">
                                </div>
                                <div class="flex items-center flex-1">
                                    <div class="p-8">
                                        <h2 class="text-h2-mobile lg:text-h2">{!! $slide['section_right']['title'] !!}</h2>
                                        <p class="mt-2 mb-4">{!! $slide['section_right']['paragraph'] !!}</p>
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
                                                    url="{!! $button_group['link_button'] !!}" large></x-button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
