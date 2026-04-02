<div class="fixed z-[1001] top-[61px] left-0 w-screen h-screen bg-white text-grey-700 flex flex-col px-7 py-8 overflow-y-auto overflow-x-hidden invisible opacity-0"
    data-component="MenuMobile">
    <div class="flex items-center lg:items-end relative">
        <div class="relative z-10 pt-2 ml-auto" data-ref="btnClose[]">Fermer</div>
    </div>
    <div class="flex flex-col gap-y-12 pt-20" id="items">
        <?php if(has_nav_menu('primary_navigation')): ?>
            <?php echo wp_nav_menu([
                'theme_location' => 'primary_navigation',
                'menu_class' => 'text-[2.5rem] leading-10 flex flex-col gap-y-8 menu-mobile-ul',
                'echo' => false,
            ]); ?>

        <?php endif; ?>
    </div>
    <div id="side-panel" class="absolute w-screen top-0 left-0 z-10 bg-white-500 px-7 py-12 hidden">
        <div class="flex items-center pb-8 border-b-[1px] border-blue-500/10">
            <div class="flex items-center gap-x-4" id="close-side-panel">
                <svg class="block w-[26px] h-[22px] rotate-180" width="23" height="24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M.28 12.632v-1.248H20.6L10.168 1.56l.896-.928 11.328 10.752v1.248L11.064 23.384l-.896-.928L20.6 12.632H.28Z"
                        fill="#002849" />
                </svg>
                <span>Retour</span>
            </div>
            <div class="ml-auto" data-ref="btnClose[]">Fermer</div>
        </div>
    </div>
</div>
<?php /**PATH /home/ninapres/celiotalents/web/app/themes/celio/resources/views/partials/ui/menu-mobile.blade.php ENDPATH**/ ?>