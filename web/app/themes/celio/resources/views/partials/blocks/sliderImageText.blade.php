@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16" id="{!! $id !!}">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <h2 class="font-helv-neu-bold text-3xl md:text-5xl mb-8">{!! get_sub_field('section_title') !!}</h2>
    </div>
    <div class="lg:container lg:mx-auto ml-[5%] lg:ml-auto lg:max-w-[61%] relative" id="slider-images-text">
        @if ($slider_images)
            <!-- If we need navigation buttons -->
            @include('partials.ui.swipenav', ['top' => 'top-[43%]'])
            <div class="swiper-slide-images-text w-full overflow-hidden">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($slider_images as $slide)
                        @php
                            $image = $slide['img'];
                            $button_group = $slide['button_group'];
                            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
                        @endphp
                        <div class="swiper-slide p-4 rounded bg-white h-auto">
                            <div class="flex flex-col">
                                <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}"
                                    class="h-[228px] h-[378px] md:h-[460px] object-cover rounded-lg">
                                <div class="font-helv-neue-bold text-3xl mt-6">{!! $slide['title'] !!}</div>
                                <div class="mt-3 mb-3">{!! $slide['paragraph'] !!}</div>
                                <div class="mb-14">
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
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
