@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16" id="{!! $id !!}">
{{--   <div class="lg:container ml-[5%] lg:mx-auto lg:ml-auto lg:max-w-[61%] relative">
    <h2 class="font-helv-neu-bold text-5xl">{!! get_sub_field('section_title')!!}</h2>
    <p class="mt-2">{!! get_sub_field('section_paragraph')!!}</p>
</div> --}}
  <div class="lg:container lg:mx-auto ml-[5%] lg:ml-auto lg:max-w-[61%] relative" id="slider-images">
    @if ($slider_images)
      <!-- If we need navigation buttons -->
      <!-- If we need navigation buttons -->
      @include('partials.ui.swipenav', ['top' => 'top-1/2'])
      <div class="swiper-slide-images w-full overflow-hidden">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
              <!-- Slides -->
              @foreach ($slider_images as $slide)
              @php
                  $image = $slide['img'];
              @endphp
              <div class="swiper-slide h-[400px]">
                    <img src="{!! $image['url'] !!}" alt="{!! $image['alt'] !!}" class="rounded-lg h-full object-cover">
              </div>
              @endforeach
          </div>
      </div>
      @endif
  </div>
</div>
