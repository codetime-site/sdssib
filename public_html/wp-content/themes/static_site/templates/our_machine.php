<?php $title = esc_html(get_sub_field("title") ?? " Заголовок не добавлен.");
?>
<section class="equipment section bg-dark" id="equipment">
    <div class="container">
        <?php if ($title): ?>
            <h2 class="section-title text-white"> <?= $title; ?> </h2>
        <?php endif; ?>
        <div class="equipment__grid">
            <?php if (have_rows("win")): ?>
                <?php get_template_part('/part/repeater', null, 'win'); ?>
            <?php endif; ?>
        </div>
    </div>
</section>