
@if ($content)    
    <div class="container mx-auto max-w-[90%] lg:max-w-[61%] relative">
        @foreach ($content as $block)
        @php
        $paragraph = $block['paragraph'];
        @endphp
        <div class="mb-8 paragraph">
            {!! $paragraph !!}
        </div>
        @endforeach
    @endif
</div>
