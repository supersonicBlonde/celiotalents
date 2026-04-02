<header class="banner px-3 lg:px-12 bg-white w-full fixed lg:relative top-0 z-20" data-component="header" id="header">
  <div class="container mx-auto flex items-center">
        <div class="block lg:hidden relative text-grey-700 menu-mobile text-[0px] w-[24px] h-[24px] mr-4 cursor-pointer" data-ref="btnOpen">Menu</div>
        <a class="brand mt-[3px] lg:mt-0 w-[80px] md:w-[92px]" href="{{ home_url('/') }}">
            <img src="@asset('images/LogoCelioTalent2.png')" alt="Logo Celio">
        </a>
        <div class="flex-grow flex justify-center hidden lg:flex">
          @if (has_nav_menu('primary_navigation'))
              {!! wp_nav_menu([
                  'theme_location' => 'primary_navigation',
                  'menu_class' => 'flex',
                  'echo' => false,
              ]) !!}
          @endif
      </div>
      <div class="ml-auto menu-btn">
        <a href="{{ get_field('lien_bouton', 'option') }}">{{ get_field('texte_bouton' , 'option') }}</a>
      </div>
</header>

@include('partials.ui.menu-mobile') 
