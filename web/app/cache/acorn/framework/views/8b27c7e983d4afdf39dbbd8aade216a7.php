<!doctype html>
<html <?php (language_attributes()); ?>>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-KWRSM5');
    </script>
    <!-- End Google Tag Manager -->
    <?php (do_action('get_header')); ?>
    <?php (wp_head()); ?>
</head>

<body <?php (body_class()); ?>>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KWRSM5" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php (wp_body_open()); ?>

    <div id="app">
        <a class="sr-only focus:not-sr-only" href="#main">
            <?php echo e(__('Skip to content')); ?>

        </a>

        <?php echo $__env->make('sections.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <main id="main" class="main">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php if (! empty(trim($__env->yieldContent('sidebar')))): ?>
            <aside class="sidebar">
                <?php echo $__env->yieldContent('sidebar'); ?>
            </aside>
        <?php endif; ?>

        <?php echo $__env->make('sections.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <?php (do_action('get_footer')); ?>
    <?php (wp_footer()); ?>
</body>

</html>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/layouts/app.blade.php ENDPATH**/ ?>