<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-16" id="<?php echo $id; ?>">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <h2 class="font-helv-neu-bold text-3xl md:text-5xl mb-8"><?php echo get_sub_field('section_title'); ?></h2>
    </div>
    <div class="lg:container lg:mx-auto ml-[5%] lg:ml-auto lg:max-w-[61%] relative" id="slider-images-text">
        <?php if($slider_images): ?>
            <!-- If we need navigation buttons -->
            <?php echo $__env->make('partials.ui.swipenav', ['top' => 'top-[43%]'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="swiper-slide-images-text w-full overflow-hidden">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <?php $__currentLoopData = $slider_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $image = $slide['img'];
                            $button_group = $slide['button_group'];
                            $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
                        ?>
                        <div class="swiper-slide p-4 rounded bg-white h-auto">
                            <div class="flex flex-col">
                                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"
                                    class="h-[228px] h-[378px] md:h-[460px] object-cover rounded-lg">
                                <div class="font-helv-neue-bold text-3xl mt-6"><?php echo $slide['title']; ?></div>
                                <div class="mt-3 mb-3"><?php echo $slide['paragraph']; ?></div>
                                <div class="mb-14">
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
<?php $component = App\View\Components\Button::resolve(['type' => 'black','target' => '_blank','label' => ''.$button_group['button_text'].'','url' => ''.$button_group['link_button'].''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/sliderImageText.blade.php ENDPATH**/ ?>