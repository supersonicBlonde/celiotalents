<?php $id = get_sub_field('id'); ?>
<div class="w-full bg-grey-300 py-16" id="<?php echo $id; ?>">

  <div class="lg:container lg:mx-auto ml-[5%] lg:ml-auto lg:max-w-[61%] relative" id="slider-images">
    <?php if($slider_images): ?>
      <!-- If we need navigation buttons -->
      <!-- If we need navigation buttons -->
      <?php echo $__env->make('partials.ui.swipenav', ['top' => 'top-1/2'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <div class="swiper-slide-images w-full overflow-hidden">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
              <!-- Slides -->
              <?php $__currentLoopData = $slider_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                  $image = $slide['img'];
              ?>
              <div class="swiper-slide h-[400px]">
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" class="rounded-lg h-full object-cover">
              </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
      </div>
      <?php endif; ?>
  </div>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/blocks/sliderImages.blade.php ENDPATH**/ ?>