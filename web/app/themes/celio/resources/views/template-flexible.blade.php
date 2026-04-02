{{--
  Template Name: Flexible
--}}

@extends('layouts.app')

@section('content')
    <div>
        @php
            if (have_rows('flexible_content')): 
              while (have_rows('flexible_content')): the_row();
                if( get_row_layout() == 'hero' ):
                  $button_group = get_sub_field('button_group');
                  @endphp
                  @include('partials.hero', ['button_group' => $button_group])
                  @php
                elseif( get_row_layout() == 'counter' ):
                  $rows = get_sub_field('block_counter');
                  @endphp
                  @include('partials.blocks.counter', ['rows' => $rows])
                  @php
                elseif( get_row_layout() == 'slider' ):
                  $slider = get_sub_field('block_slider');
                  @endphp
                  @include('partials.blocks.slider', ['slider' => $slider])
                  @php
                elseif( get_row_layout() == 'testimonials' ):
                  $rows = get_sub_field('testimonial');
                  @endphp
                  @include('partials.blocks.testimonials', [
                    'title' => get_sub_field('title'),
                    'rows' => $rows
                    ])
                  @php
                 elseif( get_row_layout() == 'block_title_paragraph' ):
                  @endphp
                   @include('partials.blocks.title_paragraph', [
                    'title' => get_sub_field('title'),
                    'paragraph' =>  get_sub_field('paragraph'),
                    ])
                  @php
                   elseif( get_row_layout() == 'slider_images' ):
                   $slider_images = get_sub_field('block_slider');
                  @endphp
                   @include('partials.blocks.sliderImages', ['slider_images' => $slider_images])
                  @php
                  elseif( get_row_layout() == 'featured_posts'):
                  $posts = get_sub_field('posts');
                  @endphp
                   @include('partials.blocks.featuredPosts', [
                    'posts' => $posts,
                   ])
                  @php
                  elseif( get_row_layout() == 'block_image_text'):
                  @endphp
                   @include('partials.blocks.imgText')
                  @php
                   elseif( get_row_layout() == 'slider_images_text' ):
                   $slider_images = get_sub_field('block_slider');
                  @endphp
                   @include('partials.blocks.sliderImageText', ['slider_images' => $slider_images])
                  @php
                   elseif( get_row_layout() == 'timeline' ):
                   $timeline = get_sub_field('timeline');
                  @endphp
                   @include('partials.blocks.timeline', ['timeline' => $timeline])
                  @php
                   elseif( get_row_layout() == 'row_images' ):
                   $rows = get_sub_field('block_images');
                  @endphp
                   @include('partials.blocks.rowImages', ['rows' => $rows])
                  @php
                   elseif( get_row_layout() == 'vertical_video' ):
                  @endphp
                   @include('partials.blocks.verticalVideo')
                  @php
                endif;
              endwhile;
            endif;
        @endphp
    </div>
@endsection
