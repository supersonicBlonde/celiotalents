<?php $id = get_sub_field('id'); ?>
<div class="w-full py-16" id="<?php echo $id; ?>">
    <div class="container lg:mx-auto md:max-w-[80%] ml-[5%] lg:ml-auto">
        <h2 class="text-h2-mobile lg:text-h3 mb-16"><?php echo $title; ?></h2>
        <?php if($rows): ?>
            <div class="swiper-testimonials overflow-x-hidden">
                <div class="swiper-wrapper">
                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="flex-1 text-center lg:mx-[48px] justify-center">
                            <div>
                                <div class="flex justify-center mb-4">
                                    <img src="<?php echo $row['portrait']['url']; ?>" alt="<?php echo $row['portrait']['alt']; ?>" width="140"
                                        height="140" class="w-[140px] h-[140px] rounded-full object-cover">
                                </div>
                                <div class="text-body-l font-helv-neue-bold"><?php echo $row['name']; ?></div>
                                <div class="w-1/2 border border-black my-4 mx-auto"></div>
                                <div class="text-body-s md:text-body-s">"<?php echo $row['quote']; ?>"</div>
                                <div class="w-1/2 border border-black my-4 mx-auto"></div>
                                <div class="font-helv-neue-bold"><?php echo $row['job_title']; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
    </div>
    <?php endif; ?>
</div>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/testimonials.blade.php ENDPATH**/ ?>