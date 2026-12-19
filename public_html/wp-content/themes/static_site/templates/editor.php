<?php $editor = get_sub_field('flex_editor'); ?>

<section class="section section_police">
    <div class="container">
            <?= wp_kses_post($editor); ?>
    </div>
</section>