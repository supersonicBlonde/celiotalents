<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-4 md:py-8" id="<?php echo $id; ?>">
    <?php if($rows): ?>
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <div class="lg:flex justify-between lg:space-x-8">
            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white flex-1 text-center py-4 font-helv-neue-bold mb-3 lg:mb-0 w-full">
                    <div class="flex justify-center mb-1">
                        <img src="<?php echo $row['icon']; ?>" alt="" width="48" height="48" class="w-[48px] h-[48px]">
                    </div>
                    <div class="text-body-xl"><?php echo $row['prefix']; ?> <?php echo $row['number']; ?></div>
                    <div class="text-body-s md:text-body-xs"><?php echo $row['text']; ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/counter.blade.php ENDPATH**/ ?>