<?php

$title = $args["title"] ?? ''; //передан ли ключ 'title' Если нет — присваивает пустую строку '', чтобы избежать ошибки PHP 

// если заголовок пустой, выполнение файла немедленно  прерывается (return).
//  Это защищает верстку от вывода пустых тегов вроде
if (!$title) {
    return;
}

$tag = $args['tag'] ?? 'h2';  // Если при вызове шаблона не указать конкретный HTML-тег, по умолчанию используется h2.
$class = $args['class'] ?? 'section-title';  // Если не передать свой CSS-класс, по умолчанию подставится section-title.

// если класс будет массивом  
if (is_array($class)) {
    $class = implode(' ', $class);
}

$allowed_tags = ['h1', 'h2', "h3", 'h4'];

if (!in_array($tag, $allowed_tags, true)) {
    $tag = 'h2';
} ?>

<<?= $tag ?> class="<?= esc_attr($class) ?>">
    <?= wp_kses_post($title); ?>
</<?= $tag ?>>

