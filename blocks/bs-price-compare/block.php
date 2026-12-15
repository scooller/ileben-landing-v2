<?php

/**
 * Block: Precio Antes y Después (bs-price-compare)
 *
 * @package Bootstrap_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

function bootstrap_theme_render_bs_price_compare_block($attributes, $content, $block)
{
    $before_label   = (string) ($attributes['beforeLabel'] ?? 'PRECIO ANTES');
    $before_price   = (string) ($attributes['beforePrice'] ?? 'UF <strong>9.000</strong>');
    $after_label    = (string) ($attributes['afterLabel'] ?? 'PRECIO SIN IVA');
    $after_price    = (string) ($attributes['afterPrice'] ?? 'UF <strong>7.191</strong><sup>*</sup>');
    $layout_desktop = ($attributes['layoutDesktop'] ?? 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';
    $layout_mobile  = ($attributes['layoutMobile'] ?? 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';

    $sanitize_fs = static function ($val) {
        $val = trim((string) $val);
        if ($val !== '' && preg_match('/^(\d+(\.\d+)?(px|rem|em|vw|vh|%)|var\(--wp--preset--font-size--[a-z0-9-]+\))$/i', $val)) {
            return $val;
        }
        return '';
    };

    $fs_desktop   = $sanitize_fs($attributes['fontSizeDesktop'] ?? '');
    $fs_mobile    = $sanitize_fs($attributes['fontSizeMobile'] ?? '');
    $strike_color = sanitize_hex_color((string) ($attributes['strikeColor'] ?? '#e51937')) ?: '#e51937';

    $classes = [
        'bs-price-compare',
        'bs-price-desktop-' . $layout_desktop,
        'bs-price-mobile-' . $layout_mobile,
    ];
    if (function_exists('bootstrap_theme_add_custom_classes')) {
        $classes = bootstrap_theme_add_custom_classes($classes, $attributes, $block);
    }

    $style_vars = ['--bs-price-strike: ' . $strike_color];
    if ($fs_desktop !== '') {
        $style_vars[] = '--bs-price-fs: ' . $fs_desktop;
    }
    if ($fs_mobile !== '') {
        $style_vars[] = '--bs-price-fs-mobile: ' . $fs_mobile;
    }

    $animation_attrs = function_exists('bootstrap_theme_get_animation_attributes')
        ? bootstrap_theme_get_animation_attributes($attributes, $block)
        : '';

    ob_start();
?>
    <div class="<?php echo esc_attr(implode(' ', array_unique($classes))); ?>" style="<?php echo esc_attr(implode('; ', $style_vars)); ?>" <?php echo $animation_attrs; ?>>
        <div class="bs-price-item bs-price-before">
            <?php if (trim($before_label) !== '') : ?>
                <span class="bs-price-label"><?php echo wp_kses_post($before_label); ?></span>
            <?php endif; ?>
            <span class="bs-price-value bs-price-striked"><?php echo wp_kses_post($before_price); ?></span>
        </div>
        <span class="bs-price-divider" aria-hidden="true"></span>
        <div class="bs-price-item bs-price-after">
            <?php if (trim($after_label) !== '') : ?>
                <span class="bs-price-label"><?php echo wp_kses_post($after_label); ?></span>
            <?php endif; ?>
            <span class="bs-price-value"><?php echo wp_kses_post($after_price); ?></span>
        </div>
    </div>
<?php
    return ob_get_clean();
}

function bootstrap_theme_register_bs_price_compare_block()
{
    register_block_type('bootstrap-theme/bs-price-compare', [
        'api_version'     => 3,
        'render_callback' => 'bootstrap_theme_render_bs_price_compare_block',
        'attributes'      => [
            'beforeLabel'     => ['type' => 'string', 'default' => 'PRECIO ANTES'],
            'beforePrice'     => ['type' => 'string', 'default' => 'UF <strong>9.000</strong>'],
            'afterLabel'      => ['type' => 'string', 'default' => 'PRECIO SIN IVA'],
            'afterPrice'      => ['type' => 'string', 'default' => 'UF <strong>7.191</strong><sup>*</sup>'],
            'layoutDesktop'   => ['type' => 'string', 'default' => 'horizontal'],
            'layoutMobile'    => ['type' => 'string', 'default' => 'horizontal'],
            'fontSizeDesktop' => ['type' => 'string', 'default' => ''],
            'fontSizeMobile'  => ['type' => 'string', 'default' => ''],
            'strikeColor'     => ['type' => 'string', 'default' => '#e51937'],
            'className'       => ['type' => 'string', 'default' => ''],
        ],
    ]);
}
add_action('init', 'bootstrap_theme_register_bs_price_compare_block');
