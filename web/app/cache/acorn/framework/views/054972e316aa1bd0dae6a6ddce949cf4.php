<?php
    $align = get_sub_field('align_image');
    switch($align) {
        case 'top':
            $align_class = 'object-top';
            break;
        case 'bottom' :
            $align_class = 'object-bottom';
            break;
        case 'center':
            $align_class = 'object-center';
            break;
        case 'percent':
            $value = get_sub_field('percent_value').'%';
            $align_class = 'object-[center_'.$value.']';
            break;
        default:
            $align_class = 'object-[center]';
    }
?>
<section class="relative">
    <div class="relative">
        <div class="relative w-full h-[400px] lg:h-[350px]">
            <img src="<?php echo esc_url(get_sub_field('bg_img')['url']); ?>" alt="<?php echo esc_attr(get_sub_field('bg_img')['alt']); ?>}" loading="eager"
                class="object-cover w-full h-[400px] lg:h-[350px] <?php echo $align_class; ?>" width="<?php echo get_sub_field('bg_img')['width']; ?>"
                height="<?php echo get_sub_field('bg_img')['height']; ?>">
            <div class="absolute z-10 bg-black/20 w-full h-full top-0 left-0">
                <!-- Overlay content goes here -->
            </div>
        </div>  

        <div class="absolute h-full w-full flex flex-col items-center justify-center top-0 left-0 z-10">
            <div class="container h-full">
                <div class="relative h-full w-4/5 lg:w-full mx-auto">
                    <div class="h-full flex flex-col gap-y-6 justify-center items-center">
                        <h1 class="text-h1-mobile lg:text-h1 text-white text-center"><?php echo get_sub_field('title'); ?></h1>
                        <?php if($button_group['link_type'] == 'inernal'): ?>
                            <?php
                                $permalink = get_the_permalink($button_group['link_post']->ID);
                            ?>
                                <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['label' => ''.$button_group['button_text'].'','url' => ''.$permalink.'','large' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\Button::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $attributes = $__attributesOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $component = $__componentOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__componentOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
                            
                        <?php else: ?>

                            <?php if(!empty($button_group['button_text']) && $button_group['link_button']): ?>
                                <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['target' => '_blank','label' => ''.$button_group['button_text'].'','url' => ''.$button_group['link_button'].'','large' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\Button::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $attributes = $__attributesOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $component = $__componentOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__componentOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/hero.blade.php ENDPATH**/ ?>