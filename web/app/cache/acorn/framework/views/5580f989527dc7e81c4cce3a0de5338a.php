
<?php if($content): ?>    
    <div class="container mx-auto max-w-[90%] lg:max-w-[61%] relative">
        <?php $__currentLoopData = $content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
        $paragraph = $block['paragraph'];
        ?>
        <div class="mb-8 paragraph">
            <?php echo $paragraph; ?>

        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/content.blade.php ENDPATH**/ ?>