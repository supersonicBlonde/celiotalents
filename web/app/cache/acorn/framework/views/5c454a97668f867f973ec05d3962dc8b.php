<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-16" id="<?php echo $id; ?>">
    <?php if($posts): ?>
        <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $id = $post['featured_post']->ID;
                        $thumb = get_the_post_thumbnail_url($id);
                    ?>
                    <div class="flex flex-col p-4 rounded bg-white">
                        <a href="<?php echo get_the_permalink($id); ?>" class="relative w-full" style="padding-top: 125%;">
                            <img src="<?php echo $thumb; ?>" alt="Post 1"
                                class="absolute top-0 left-0 w-full h-full object-cover rounded">
                        </a>
                        <div>
                            <a href="<?php echo get_the_permalink($id); ?>" class="block mt-4 text-3xl font-helv-neue-bold"><?php echo get_the_title($id); ?></a>
                        </div>
                        <div class="mt-3"><?php echo get_the_excerpt($id); ?></div>
                        <div class="mt-6">
                            <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['label' => 'En savoir plus','url' => ''.get_the_permalink($id).'','type' => 'readMore'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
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
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div><?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/featuredPosts.blade.php ENDPATH**/ ?>