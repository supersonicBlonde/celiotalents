@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-16" id="{!! $id !!}">
    @if ($posts)
        <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($posts as $post)
                    @php
                        $id = $post['featured_post']->ID;
                        $thumb = get_the_post_thumbnail_url($id);
                    @endphp
                    <div class="flex flex-col p-4 rounded bg-white">
                        <a href="{!! get_the_permalink($id) !!}" class="relative w-full" style="padding-top: 125%;">
                            <img src="{!! $thumb !!}" alt="Post 1"
                                class="absolute top-0 left-0 w-full h-full object-cover rounded">
                        </a>
                        <div>
                            <a href="{!! get_the_permalink($id) !!}" class="block mt-4 text-3xl font-helv-neue-bold">{!! get_the_title($id) !!}</a>
                        </div>
                        <div class="mt-3">{!! get_the_excerpt($id) !!}</div>
                        <div class="mt-6">
                            <x-button label="En savoir plus" url="{!! get_the_permalink($id) !!}" type="readMore"></x-button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>