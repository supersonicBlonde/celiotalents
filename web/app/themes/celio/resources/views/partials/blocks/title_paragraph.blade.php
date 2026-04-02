@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-8" id="{!! $id !!}">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%] bg-white rounded-xl p-8">
        <h2 class="text-h2-mobile lg:text-h2 mb-4">{!! $title !!}</h2>
        <p>{!! $paragraph !!}</p>
        <div class="my-4">
            @php
                $button_group = get_sub_field('button_group');
                $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
            @endphp
            @if ($button_group['link_type'] == 'inernal')
                @php
                    $permalink = get_the_permalink($button_group['link_post']->ID);
                @endphp
                @if (!empty($button_group['button_text']))
                    <x-button type="black" label="{!! $button_group['button_text'] !!}" url="{!! $permalink !!}" large></x-button>
                @endif
            @else
                @if (!empty($button_group['button_text']) && $button_group['link_button'])
                    <x-button type="black" target="_blank" label="{!! $button_group['button_text'] !!}" url="{!! $button_group['link_button'] !!}"
                        ></x-button>
                @endif
            @endif
        </div>
    </div>
</div>
