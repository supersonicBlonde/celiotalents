<header class="banner px-3 lg:px-12 bg-white w-full fixed lg:relative top-0 z-20" data-component="header" id="header">
  <div class="container mx-auto flex items-center">
        <div class="block lg:hidden relative text-grey-700 menu-mobile text-[0px] w-[24px] h-[24px] mr-4 cursor-pointer" data-ref="btnOpen">Menu</div>
        <a class="brand mt-[3px] lg:mt-0 w-[80px] md:w-[92px]" href="<?php echo e(home_url('/')); ?>">
            <img src="<?= \Roots\asset('images/LogoCelioTalent2.png'); ?>" alt="Logo Celio">
        </a>
        <div class="flex-grow flex justify-center hidden lg:flex">
          <?php if(has_nav_menu('primary_navigation')): ?>
              <?php echo wp_nav_menu([
                  'theme_location' => 'primary_navigation',
                  'menu_class' => 'flex',
                  'echo' => false,
              ]); ?>

          <?php endif; ?>
      </div>
      <div class="ml-auto menu-btn">
        <a href="<?php echo e(get_field('lien_bouton', 'option')); ?>"><?php echo e(get_field('texte_bouton' , 'option')); ?></a>
      </div>
</header>

<?php echo $__env->make('partials.ui.menu-mobile', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/sections/header.blade.php ENDPATH**/ ?>