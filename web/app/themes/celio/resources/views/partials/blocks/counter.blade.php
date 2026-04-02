@php $id = get_sub_field('id'); @endphp
<div class="w-full bg-grey-300 py-4 md:py-8" id="{!! $id !!}">
    @if ($rows)
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <div class="lg:flex justify-between lg:space-x-8">
            @foreach ($rows as $row)
                <div class="bg-white flex-1 text-center py-4 font-helv-neue-bold mb-3 lg:mb-0 w-full">
                    <div class="flex justify-center mb-1">
                        <img src="{!! $row['icon'] !!}" alt="" width="48" height="48" class="w-[48px] h-[48px]">
                    </div>
                    <div class="text-body-xl">{!! $row['prefix'] !!} {!! $row['number'] !!}</div>
                    <div class="text-body-s md:text-body-xs">{!! $row['text'] !!}</div>
                </div>
            @endforeach
            </div>
        </div>
    @endif
</div>
