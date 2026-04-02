<footer class="content-info mt-8">
    <div class="border-y border-grey-100">
        <div class="container mx-auto w-[80%] py-4">
            <div class="flex flex-col md:flex-row justify-center md:justify-between items-center">
                <div class="text-[20px] font-helv-neue-bold">Prêts à nous rejoindre ?</div>
                <div class="menu-btn">
                    <a href="<?php echo e(get_field('lien_bouton', 'option')); ?>" class="text-center"><?php echo e(get_field('texte_bouton' , 'option')); ?></a>
                </div>
            </div>
        </div>
    </div>
    <div class="border-y border-grey-100">
        <div class="container mx-auto w-[80%] py-8">
            <?php
                $group = get_field('social_section', 'option');
                $icons = $group['icons'];
            ?>
            <div class="lg:flex items-center text-center lg:text-left">
                <div class="mr-8 lg:w-2/5">
                    <div class="text-[20px] font-helv-neue-bold mb-4"><?php echo $group['title']; ?></div>
                    <p class="mx-auto lg:mx-0 md:max-w-[70%] lg-max-w-none"><?php echo $group['paragraph']; ?></p>
                </div>
                <div>
                    <?php if($icons): ?>
                        <div class="flex justify-center lg:justify-between gap-8 mt-7 lg:mt-0">
                            <?php $__currentLoopData = $icons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="social-icons"><a href="<?php echo $icon['url']; ?>" target="_blank"><img src="<?php echo $icon['icon']; ?>"
                                            alt="" w="24" h="24" class="w-[24px] h-[24px]"><?php echo $icon['name']; ?></a></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    </div>
    
    <div class="container mx-auto w-[80%] py-8 mb-8">
        <div class="lg:flex items-center justify-between">
            <div class="w-[80px] md:w-[92px]">
                <a class="brand" href="<?php echo e(home_url('/')); ?>">
                    <img src="<?= \Roots\asset('images/LogoCelioTalent2.png'); ?>" alt="Logo Celio">
                </a>
            </div>
            <div class="mt-5 lg:mt-0">
                <?php
                    $menu_slug = 'footer-bas';
                ?>
                <?php echo wp_nav_menu([
                    'menu' => $menu_slug,
                    'menu_class' => 'footer-bottom lg:flex md:gap-8',
                    'echo' => false,
                ]); ?>

            </div>
        </div>
    </div>
</footer>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/sections/footer.blade.php ENDPATH**/ ?>