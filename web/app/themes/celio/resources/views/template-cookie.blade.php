{{-- 
  Template Name: Cookies 
--}}

@extends('layouts.app')

@section('content')
    @while(have_posts()) @php(the_post())
        @include('partials.page-header')
    @endwhile

   @include('partials.blocks.content', ['content' => get_field('content')])
   @include('partials.blocks.consent', ['consent' => get_field('texte_consent')])
@endsection
