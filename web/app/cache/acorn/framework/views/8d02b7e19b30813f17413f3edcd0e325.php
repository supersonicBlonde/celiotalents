<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 pt-8 pb-32" id="<?php echo $id; ?>">
    <?php if($timeline): ?>
        <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $location = $date['image_location'];
                $class = $location == 'right' ? 'flex-row-reverse' : '';
                $roundedImage = $location == 'right' ? 'rounded-e-lg' : 'rounded-s-lg';
                $roundedText = $location == 'right' ? 'rounded-s-lg' : 'rounded-e-lg';
                $image = $date['img'];
                $section_text = $date['section_right'];
                $button_group = $section_text['button_group'];
                $url = $button_group['link_type'] == 'external' ? $button_group['link_button'] : '';
                $isLast = $loop->last ? 'mb-0' : 'mb-8';
            ?>
            <div class="container mx-auto max-w-[90%] lg:max-w-[80%] <?php echo $isLast; ?>">
                <div class="lg:flex <?php echo $class; ?>">
                    <div class="flex-1">
                        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"
                            class="w-full h-[228px] lg:h-[460px] object-cover <?php echo $roundedImage; ?>">
                    </div>
                    <div class="bg-white <?php echo $roundedText; ?> flex items-center flex-1">
                        <div class="p-8">
                            <div class="text-[#999999] text-5xl"><?php echo $section_text['date']; ?></div>
                            <h2 class="text-h2 mt-4"><?php echo $section_text['title']; ?></h2>
                            <?php echo $section_text['paragraph']; ?>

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
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/timeline.blade.php ENDPATH**/ ?>