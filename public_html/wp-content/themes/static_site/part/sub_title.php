<?php

$sub_title = $args["sub_title"] ?? ''; //передан ли ключ 'title' Если нет — присваивает пустую строку '', чтобы избежать ошибки PHP 

// если заголовок пустой, выполнение файла немедленно  прерывается (return).
//  Это защищает верстку от вывода пустых тегов вроде
if (!$sub_title) {
    return;
}

$tag = $args['tag'] ?? 'p';  // Если при вызове шаблона не указать конкретный HTML-тег, по умолчанию используется h2.
$class = $args['class'] ?? 'about__description';  // Если не передать свой CSS-класс, по умолчанию подставится section-title.

// если класс будет массивом  
if ( is_array( $class ) ) { $class = implode(' ', $class); }

$allowed_tags = ['p', "span", 'button', 'strong'];

if (!in_array($tag, $allowed_tags, true)) {
    $tag = 'p';
}
?>

<<?= $tag ?> class="<?= esc_attr($class) ?>">
    <?= wp_kses_post($sub_title); ?>
</<?= $tag ?>>