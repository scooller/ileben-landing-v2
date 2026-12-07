<?php

/**
 * Bootstrap Carousel Block
 * 
 * @package Bootstrap_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render Bootstrap Carousel Block
 */
function bootstrap_theme_render_bs_carousel_block($attributes, $content, $block)
{
    $carouselId = $attributes['carouselId'] ?? 'carousel-' . uniqid();

    // Helper para convertir atributos booleanos correctamente
    $to_bool = function ($value, $default) {
        if (!isset($value)) return $default;
        if ($value === 'false' || $value === false || $value === 0 || $value === '0') return false;
        if ($value === 'true' || $value === true || $value === 1 || $value === '1') return true;
        return $default;
    };

    $controls = $to_bool($attributes['controls'] ?? null, true);
    $indicators = $to_bool($attributes['indicators'] ?? null, true);
    $ride = $attributes['ride'] ?? 'carousel';
    $interval = $attributes['interval'] ?? '5000';
    $wrap = $to_bool($attributes['wrap'] ?? null, true);
    $fade = $to_bool($attributes['fade'] ?? null, false);
    $touch = $to_bool($attributes['touch'] ?? null, true);
    $fancybox = $to_bool($attributes['fancybox'] ?? null, false);

    // Build carousel classes
    $classes = array('carousel', 'slide');

    if ($fade) {
        $classes[] = 'carousel-fade';
    }

    if ($fancybox) {
        $classes[] = 'has-fancybox';
    }

    // Add custom CSS classes from Advanced panel
    $classes = bootstrap_theme_add_custom_classes($classes, $attributes, $block);

    $class_string = implode(' ', array_unique($classes));

    $carousel_data = array(
        'data-bs-ride'     => $ride,
        'data-bs-interval' => $interval,
        'data-bs-wrap'     => $wrap ? 'true' : 'false',
        'data-bs-touch'    => $touch ? 'true' : 'false',
    );
    if ($fancybox) {
        $carousel_data['data-carousel-fancybox'] = 'true';
        $carousel_data['data-fancybox-gallery'] = $carouselId;
    }

    $data_attrs = '';
    foreach ($carousel_data as $key => $value) {
        $data_attrs .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
    }

    // Count carousel items and enforce exactly one active slide
    $item_count = 0;
    if (!empty($content)) {
        $found_active = false;
        $content = preg_replace_callback('/class="([^"]*(?<![\w-])carousel-item(?![\w-])[^"]*)"/', function ($matches) use (&$item_count, &$found_active) {
            $item_count++;
            $tokens = preg_split('/\s+/', trim($matches[1]), -1, PREG_SPLIT_NO_EMPTY);
            if (in_array('active', $tokens, true)) {
                if ($found_active) {
                    $tokens = array_values(array_diff($tokens, array('active')));
                } else {
                    $found_active = true;
                }
            }
            return 'class="' . implode(' ', array_unique($tokens)) . '"';
        }, $content);

        if (!$found_active && $item_count > 0) {
            $content = preg_replace('/class="([^"]*(?<![\w-])carousel-item(?![\w-])[^"]*)"/', 'class="$1 active"', $content, 1);
        }
    }

    ob_start();
?>
    <div class="<?php echo esc_attr($class_string); ?>" id="<?php echo esc_attr($carouselId); ?>" <?php echo $data_attrs; ?>>

        <?php if ($indicators && $item_count > 0) : ?>
            <div class="carousel-indicators">
                <?php for ($i = 0; $i < $item_count; $i++) : ?>
                    <button type="button" data-bs-target="#<?php echo esc_attr($carouselId); ?>" data-bs-slide-to="<?php echo $i; ?>" <?php echo $i === 0 ? ' class="active" aria-current="true"' : ''; ?> aria-label="Slide <?php echo $i + 1; ?>"></button>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <div class="carousel-inner h-100">
            <?php if (!empty($content)) : ?>
                <?php echo $content; ?>
            <?php else : ?>
                <div class="carousel-item active">
                    <div class="carousel-placeholder d-block w-100" style="min-height: 400px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                        <span class="text-muted"><?php echo __('Add carousel items...', 'ileben-landing'); ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($controls) : ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr($carouselId); ?>" data-bs-slide="prev">
                <i class="fa-solid fa-chevron-left"></i>
                <span class="visually-hidden"><?php echo __('Previous', 'ileben-landing'); ?></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr($carouselId); ?>" data-bs-slide="next">
                <i class="fa-solid fa-chevron-right"></i>
                <span class="visually-hidden"><?php echo __('Next', 'ileben-landing'); ?></span>
            </button>
        <?php endif; ?>

    </div>
<?php
    return ob_get_clean();
}

/**
 * Register Bootstrap Carousel Block
 */
function bootstrap_theme_register_bs_carousel_block()
{
    register_block_type('bootstrap-theme/bs-carousel', array(
        'api_version' => 3,
        'render_callback' => 'bootstrap_theme_render_bs_carousel_block',
        'supports' => array(
            'html' => true,
        ),
        'attributes' => array(
            'fancybox' => array(
                'type' => 'boolean',
                'default' => false
            ),
            'carouselId' => array(
                'type' => 'string',
                'default' => ''
            ),
            'controls' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'indicators' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'ride' => array(
                'type' => 'string',
                'default' => 'carousel'
            ),
            'interval' => array(
                'type' => 'string',
                'default' => '5000'
            ),
            'wrap' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'fade' => array(
                'type' => 'boolean',
                'default' => false
            ),
            'touch' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'className' => array(
                'type' => 'string',
                'default' => ''
            )
        )
    ));
}
add_action('init', 'bootstrap_theme_register_bs_carousel_block');
