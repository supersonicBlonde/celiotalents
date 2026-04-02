<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-16" id="<?php echo $id; ?>">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <?php
            $location = get_sub_field('image_location');
            $class = $location == 'right' ? 'flex-row-reverse' : '';
            $roundedImage =
                $location == 'right'
                    ? 'lg:rounded-tr-lg lg:rounded-br-lg lg:rounded-tl-none'
                    : 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none';
            $roundedText =
                $location == 'right'
                    ? 'lg:rounded-tl-lg lg:rounded-bl-lg lg:rounded-tr-none'
                    : 'lg:rounded-tr-lg lg:rounded-br-lg lg-rounded-tl-none';
            $image = get_sub_field('img');
            $section_text = get_sub_field('section_right');
            $button_group = $section_text['button_group'];
            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
        ?>
        <div class="lg:flex <?php echo $class; ?>">
            <div class="flex-1">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"
                    class="w-full h-[228px] lg:h-[460px] object-cover rounded-t-lg <?php echo $roundedImage; ?>">
            </div>
            <div class="bg-white rounded-b-lg <?php echo $roundedText; ?> flex items-center flex-1">
                <div class="p-8">
                    <h2 class="text-h2-mobile lg:text-h2"><?php echo $section_text['title']; ?></h2>
                    <p class="mt-2 mb-4"><?php echo $section_text['paragraph']; ?></p>
                    <?php if($button_group['link_type'] == 'inernal'): ?>
                        <?php
                            $permalink = get_the_permalink($button_group['link_post']->ID);
                        ?>
                        <?php if(!empty($button_group['button_text'])): ?>
                            <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['type' => 'black','label' => ''.$button_group['button_text'].'','url' => ''.$permalink.'','large' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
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
                    <?php else: ?>
                        <?php if(!empty($button_group['button_text']) && $button_group['link_button']): ?>
                            <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['type' => 'black','target' => '_blank','label' => ''.$button_group['button_text'].'','url' => ''.$button_group['link_button'].'','large' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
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
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/imgText.blade.php ENDPATH**/ ?>