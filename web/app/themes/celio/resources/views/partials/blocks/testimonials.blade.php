@php $id = get_sub_field('id'); @endphp
<div class="w-full py-16" id="{!! $id !!}">
    <div class="container lg:mx-auto md:max-w-[80%] ml-[5%] lg:ml-auto">
        <h2 class="text-h2-mobile lg:text-h3 mb-16">{!! $title !!}</h2>
        @if ($rows)
            <div class="swiper-testimonials overflow-x-hidden">
                <div class="swiper-wrapper">
                    @foreach ($rows as $row)
                    <div class="swiper-slide">
                        <div class="flex-1 text-center lg:mx-[48px] justify-center">
                            <div>
                                <div class="flex justify-center mb-4">
                                    <img src="{!! $row['portrait']['url'] !!}" alt="{!! $row['portrait']['alt'] !!}" width="140"
                                        height="140" class="w-[140px] h-[140px] rounded-full object-cover">
                                </div>
                                <div class="text-body-l font-helv-neue-bold">{!! $row['name'] !!}</div>
                                <div class="w-1/2 border border-black my-4 mx-auto"></div>
                                <div class="text-body-s md:text-body-s">"{!! $row['quote'] !!}"</div>
                                <div class="w-1/2 border border-black my-4 mx-auto"></div>
                                <div class="font-helv-neue-bold">{!! $row['job_title'] !!}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
    </div>
    @endif
</div>
</div>
