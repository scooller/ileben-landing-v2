<?php

/**
 * Starter Block Patterns and default block template for posts.
 *
 * @package ileben-landing
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return theme block pattern definitions.
 *
 * @return array<string, array<string, mixed>>
 */
function ileben_get_block_patterns()
{
    return [
        'ileben/page-landing-full' => [
            'title'       => __('Landing Full-Width', 'ileben-landing'),
            'description' => __('Lienzo de ancho completo dentro de Bootstrap Container fluid.', 'ileben-landing'),
            'categories'  => ['ileben-layouts'],
            'blockTypes'  => ['core/post-content'],
            'postTypes'   => ['page'],
            'content'     => implode("\n", [
                '<!-- wp:bootstrap-theme/bs-container {"fluid":true,"className":"g-0"} -->',
                '<!-- wp:paragraph {"placeholder":"' . esc_attr__('Agrega tus bloques de landing aquí...', 'ileben-landing') . '"} -->',
                '<p></p>',
                '<!-- /wp:paragraph -->',
                '<!-- /wp:bootstrap-theme/bs-container -->',
            ]),
        ],
        'ileben/page-container' => [
            'title'       => __('Página en Container', 'ileben-landing'),
            'description' => __('Página centrada con imagen destacada, título y contenido.', 'ileben-landing'),
            'categories'  => ['ileben-layouts'],
            'blockTypes'  => ['core/post-content'],
            'postTypes'   => ['page'],
            'content'     => implode("\n", [
                '<!-- wp:bootstrap-theme/bs-container {"padding":"py-5"} -->',
                '<!-- wp:post-featured-image {"className":"mb-4 rounded overflow-hidden"} /-->',
                '<!-- wp:post-title {"level":1,"className":"mb-3"} /-->',
                '<!-- wp:paragraph {"placeholder":"' . esc_attr__('Escribe el contenido de la página...', 'ileben-landing') . '"} -->',
                '<p></p>',
                '<!-- /wp:paragraph -->',
                '<!-- /wp:bootstrap-theme/bs-container -->',
            ]),
        ],
        'ileben/page-hero' => [
            'title'       => __('Página con Hero', 'ileben-landing'),
            'description' => __('Cabecera Hero con imagen destacada y título centrado seguida de contenido en container.', 'ileben-landing'),
            'categories'  => ['ileben-layouts'],
            'blockTypes'  => ['core/post-content'],
            'postTypes'   => ['page'],
            'content'     => implode("\n", [
                '<!-- wp:bootstrap-theme/bs-hero {"containerType":"container-fluid","height":"420px","titleSize":"l"} /-->',
                '<!-- wp:bootstrap-theme/bs-container {"padding":"py-5"} -->',
                '<!-- wp:paragraph {"placeholder":"' . esc_attr__('Escribe el contenido principal aquí...', 'ileben-landing') . '"} -->',
                '<p></p>',
                '<!-- /wp:paragraph -->',
                '<!-- /wp:bootstrap-theme/bs-container -->',
            ]),
        ],
        'ileben/post-standard' => [
            'title'       => __('Post Estándar', 'ileben-landing'),
            'description' => __('Entrada en container con imagen destacada, título, fecha y contenido.', 'ileben-landing'),
            'categories'  => ['ileben-layouts'],
            'blockTypes'  => ['core/post-content'],
            'postTypes'   => ['post'],
            'content'     => implode("\n", [
                '<!-- wp:bootstrap-theme/bs-container {"padding":"py-5"} -->',
                '<!-- wp:post-featured-image {"className":"mb-4 rounded overflow-hidden"} /-->',
                '<!-- wp:post-title {"level":1,"className":"mb-2"} /-->',
                '<!-- wp:post-date {"className":"text-muted small mb-4"} /-->',
                '<!-- wp:paragraph {"placeholder":"' . esc_attr__('Escribe el contenido de la entrada...', 'ileben-landing') . '"} -->',
                '<p></p>',
                '<!-- /wp:paragraph -->',
                '<!-- /wp:bootstrap-theme/bs-container -->',
            ]),
        ],
        'ileben/post-no-image' => [
            'title'       => __('Post sin Imagen Destacada', 'ileben-landing'),
            'description' => __('Entrada en container con título, fecha y contenido.', 'ileben-landing'),
            'categories'  => ['ileben-layouts'],
            'blockTypes'  => ['core/post-content'],
            'postTypes'   => ['post'],
            'content'     => implode("\n", [
                '<!-- wp:bootstrap-theme/bs-container {"padding":"py-5"} -->',
                '<!-- wp:post-title {"level":1,"className":"mb-2"} /-->',
                '<!-- wp:post-date {"className":"text-muted small mb-4"} /-->',
                '<!-- wp:paragraph {"placeholder":"' . esc_attr__('Escribe el contenido de la entrada...', 'ileben-landing') . '"} -->',
                '<p></p>',
                '<!-- /wp:paragraph -->',
                '<!-- /wp:bootstrap-theme/bs-container -->',
            ]),
        ],
    ];
}

/**
 * Register pattern category and starter patterns.
 */
function ileben_register_block_patterns()
{
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('ileben-layouts', [
            'label' => __('Layouts Leben', 'ileben-landing'),
        ]);
    }

    if (!function_exists('register_block_pattern')) {
        return;
    }

    foreach (ileben_get_block_patterns() as $name => $properties) {
        register_block_pattern($name, $properties);
    }
}
add_action('init', 'ileben_register_block_patterns');

/**
 * Set default editable block template for new posts.
 *
 * @param array<string, mixed> $args
 * @param string               $post_type
 * @return array<string, mixed>
 */
function ileben_default_post_block_template($args, $post_type)
{
    if ($post_type !== 'post' || !empty($args['template'])) {
        return $args;
    }

    $args['template'] = [
        ['bootstrap-theme/bs-container', ['padding' => 'py-5'], [
            ['core/post-featured-image', ['className' => 'mb-4 rounded overflow-hidden']],
            ['core/post-title', ['level' => 1, 'className' => 'mb-2']],
            ['core/post-date', ['className' => 'text-muted small mb-4']],
            ['core/paragraph', ['placeholder' => __('Escribe el contenido de la entrada...', 'ileben-landing')]],
        ]],
    ];

    return $args;
}
add_filter('register_post_type_args', 'ileben_default_post_block_template', 10, 2);

/**
 * Add Bootstrap object-fit-cover and h-100 classes to <img> inside core/post-featured-image.
 *
 * @param string $block_content
 * @return string
 */
function ileben_post_featured_image_classes($block_content)
{
    if (!$block_content || !class_exists('WP_HTML_Tag_Processor')) {
        return $block_content;
    }

    $tags = new WP_HTML_Tag_Processor($block_content);
    if ($tags->next_tag('IMG')) {
        $tags->add_class('object-fit-cover');
        $tags->add_class('h-100');
        return $tags->get_updated_html();
    }

    return $block_content;
}
add_filter('render_block_core/post-featured-image', 'ileben_post_featured_image_classes');

/**
 * Move custom CSS classes (className) from outer .wp-block-group to .wp-block-group__inner-container.
 *
 * @param string               $block_content
 * @param array<string, mixed> $block
 * @return string
 */
function ileben_group_move_custom_classes_to_inner($block_content, $block)
{
    $custom_classes = trim((string) ($block['attrs']['className'] ?? ''));
    if (!$block_content || $custom_classes === '' || !class_exists('WP_HTML_Tag_Processor')) {
        return $block_content;
    }

    if (strpos($block_content, 'wp-block-group__inner-container') === false) {
        return $block_content;
    }

    $classes = preg_split('/\s+/', $custom_classes, -1, PREG_SPLIT_NO_EMPTY);
    if (empty($classes)) {
        return $block_content;
    }

    $tags = new WP_HTML_Tag_Processor($block_content);

    if ($tags->next_tag(['class_name' => 'wp-block-group'])) {
        foreach ($classes as $cls) {
            $tags->remove_class($cls);
        }
    }

    if ($tags->next_tag(['class_name' => 'wp-block-group__inner-container'])) {
        foreach ($classes as $cls) {
            $tags->add_class($cls);
        }
        return $tags->get_updated_html();
    }

    return $block_content;
}
add_filter('render_block_core/group', 'ileben_group_move_custom_classes_to_inner', 10, 2);
