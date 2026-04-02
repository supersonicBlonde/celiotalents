<footer class="content-info mt-8">
    <div class="border-y border-grey-100">
        <div class="container mx-auto w-[80%] py-4">
            <div class="flex flex-col md:flex-row justify-center md:justify-between items-center">
                <div class="text-[20px] font-helv-neue-bold">Prêts à nous rejoindre ?</div>
                <div class="menu-btn">
                    <a href="{{ get_field('lien_bouton', 'option') }}" class="text-center">{{ get_field('texte_bouton' , 'option') }}</a>
                </div>
            </div>
        </div>
    </div>
    <div class="border-y border-grey-100">
        <div class="container mx-auto w-[80%] py-8">
            @php
                $group = get_field('social_section', 'option');
                $icons = $group['icons'];
            @endphp
            <div class="lg:flex items-center text-center lg:text-left">
                <div class="mr-8 lg:w-2/5">
                    <div class="text-[20px] font-helv-neue-bold mb-4">{!! $group['title'] !!}</div>
                    <p class="mx-auto lg:mx-0 md:max-w-[70%] lg-max-w-none">{!! $group['paragraph'] !!}</p>
                </div>
                <div>
                    @if ($icons)
                        <div class="flex justify-center lg:justify-between gap-8 mt-7 lg:mt-0">
                            @foreach ($icons as $icon)
                                <div class="social-icons"><a href="{!! $icon['url'] !!}" target="_blank"><img src="{!! $icon['icon'] !!}"
                                            alt="" w="24" h="24" class="w-[24px] h-[24px]">{!! $icon['name'] !!}</a></div>
                            @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
    {{-- <div class="container mx-auto w-[80%] py-8 border-b border-grey-100">
        <div class="lg:flex justify-between">
            <div class="flex-1 mt-8 md:mt-0">
                @php
                    $menu_slug = 'a-propos';
                    $menu_object = wp_get_nav_menu_object($menu_slug);
                @endphp
                @if ($menu_object)
                    <h2 class="mb-5 text-[20px]">{{ $menu_object->name }}</h2>
                @endif

                {!! wp_nav_menu([
                    'menu' => $menu_slug,
                    'menu_class' => 'footer-menu',
                    'echo' => false,
                ]) !!}
            </div>
            <div class="flex-1 justify-center mt-10 md:mt-0">
                @php
                    $menu_slug = 'magasins-et-services';
                    $menu_object = wp_get_nav_menu_object($menu_slug);
                @endphp
                @if ($menu_object)
                    <h2 class="mb-5 text-[20px]">{{ $menu_object->name }}</h2>
                @endif

                {!! wp_nav_menu([
                    'menu' => $menu_slug,
                    'menu_class' => 'footer-menu',
                    'echo' => false,
                ]) !!}
            </div>
            <div class="flex-1 justify-center mt-10 md:mt-0">
                @php
                    $menu_slug = 'aide';
                    $menu_object = wp_get_nav_menu_object($menu_slug);
                @endphp
                @if ($menu_object)
                    <h2 class="mb-5 text-[20px]">{{ $menu_object->name }}</h2>
                @endif

                {!! wp_nav_menu([
                    'menu' => $menu_slug,
                    'menu_class' => 'footer-menu',
                    'echo' => false,
                ]) !!}
            </div>
            <div class="flex-1 justify-center mt-10 md:mt-0">
                @php
                    $contact_section = get_field('contact_section', 'option');
                @endphp
                <div class="font-helv-neue-bold text-[20px] mb-4">{!! $contact_section['title'] !!}</div>
                <div class="phone">
                  <x-button label="{!! $contact_section['tel'] !!}" url="{!! $contact_section['tel'] !!}" type="black"></x-button>
                </div>
                <p class="mt-4 md:pr-16">{!! $contact_section['paragraph'] !!}</p>
            </div>
        </div>
    </div> --}}
    <div class="container mx-auto w-[80%] py-8 mb-8">
        <div class="lg:flex items-center justify-between">
            <div class="w-[80px] md:w-[92px]">
                <a class="brand" href="{{ home_url('/') }}">
                    <img src="@asset('images/LogoCelioTalent2.png')" alt="Logo Celio">
                </a>
            </div>
            <div class="mt-5 lg:mt-0">
                @php
                    $menu_slug = 'footer-bas';
                @endphp
                {!! wp_nav_menu([
                    'menu' => $menu_slug,
                    'menu_class' => 'footer-bottom lg:flex md:gap-8',
                    'echo' => false,
                ]) !!}
            </div>
        </div>
    </div>
</footer>
