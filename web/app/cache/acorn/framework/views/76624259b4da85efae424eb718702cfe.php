<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-16 hidden lg:block" id="<?php echo $id; ?>">
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%] mb-8">
        <h2 class="font-helv-neu-bold text-5xl"><?php echo get_sub_field('section_title'); ?></h2>
        <p class="mt-2"><?php echo get_sub_field('section_paragraph'); ?></p>
    </div>
    <div class="container mx-auto max-w-[90%] lg:max-w-[80%]">
        <?php if($rows): ?>
            <div class="lg:flex justify-between gap-8">
                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $image = $slide['img'];
                    ?>
                    <div class="flex-1">
                        <div class="relative">
                            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"
                                class="h-[228px] lg:h-[540px] object-cover rounded-lg w-full">
                            <div class="absolute left-1/2 top-1/2 z-10 -translate-y-1/2 -translate-x-1/2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="88" height="88"
                                    viewBox="0 0 88 88" fill="none">
                                    <g filter="url(#filter0_b_6_669)">
                                        <circle cx="44" cy="44" r="44" fill="#16191D"
                                            fill-opacity="0.4" />
                                    </g>
                                    <path d="M66 44L33 63.0526L33 24.9474L66 44Z" fill="white" />
                                    <defs>
                                        <filter id="filter0_b_6_669" x="-20" y="-20" width="128" height="128"
                                            filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                            <feGaussianBlur in="BackgroundImageFix" stdDeviation="10" />
                                            <feComposite in2="SourceAlpha" operator="in"
                                                result="effect1_backgroundBlur_6_669" />
                                            <feBlend mode="normal" in="SourceGraphic"
                                                in2="effect1_backgroundBlur_6_669" result="shape" />
                                        </filter>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/rowImages.blade.php ENDPATH**/ ?>