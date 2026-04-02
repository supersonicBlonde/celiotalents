<?php $__env->startSection('content'); ?>
    <div>
        <?php
            if (have_rows('flexible_content')): 
              while (have_rows('flexible_content')): the_row();
                if( get_row_layout() == 'hero' ):
                  $button_group = get_sub_field('button_group');
                  ?>
                  <?php echo $__env->make('partials.hero', ['button_group' => $button_group], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                elseif( get_row_layout() == 'counter' ):
                  $rows = get_sub_field('block_counter');
                  ?>
                  <?php echo $__env->make('partials.blocks.counter', ['rows' => $rows], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                elseif( get_row_layout() == 'slider' ):
                  $slider = get_sub_field('block_slider');
                  ?>
                  <?php echo $__env->make('partials.blocks.slider', ['slider' => $slider], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                elseif( get_row_layout() == 'testimonials' ):
                  $rows = get_sub_field('testimonial');
                  ?>
                  <?php echo $__env->make('partials.blocks.testimonials', [
                    'title' => get_sub_field('title'),
                    'rows' => $rows
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                 elseif( get_row_layout() == 'block_title_paragraph' ):
                  ?>
                   <?php echo $__env->make('partials.blocks.title_paragraph', [
                    'title' => get_sub_field('title'),
                    'paragraph' =>  get_sub_field('paragraph'),
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                   elseif( get_row_layout() == 'slider_images' ):
                   $slider_images = get_sub_field('block_slider');
                  ?>
                   <?php echo $__env->make('partials.blocks.sliderImages', ['slider_images' => $slider_images], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                  elseif( get_row_layout() == 'featured_posts'):
                  $posts = get_sub_field('posts');
                  ?>
                   <?php echo $__env->make('partials.blocks.featuredPosts', [
                    'posts' => $posts,
                   ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                  elseif( get_row_layout() == 'block_image_text'):
                  ?>
                   <?php echo $__env->make('partials.blocks.imgText', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                   elseif( get_row_layout() == 'slider_images_text' ):
                   $slider_images = get_sub_field('block_slider');
                  ?>
                   <?php echo $__env->make('partials.blocks.sliderImageText', ['slider_images' => $slider_images], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                   elseif( get_row_layout() == 'timeline' ):
                   $timeline = get_sub_field('timeline');
                  ?>
                   <?php echo $__env->make('partials.blocks.timeline', ['timeline' => $timeline], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                   elseif( get_row_layout() == 'row_images' ):
                   $rows = get_sub_field('block_images');
                  ?>
                   <?php echo $__env->make('partials.blocks.rowImages', ['rows' => $rows], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                   elseif( get_row_layout() == 'vertical_video' ):
                  ?>
                   <?php echo $__env->make('partials.blocks.verticalVideo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php
                endif;
              endwhile;
            endif;
        ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/template-flexible.blade.php ENDPATH**/ ?>