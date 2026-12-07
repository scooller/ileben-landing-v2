<?php

/**
 * Block: Plug & Play Interactive Diagram (SVG)
 *
 * Interactive apartment equipment icons + architectural SVG diagram.
 * Hover (desktop) or tap/click (mobile) highlights the matching section.
 *
 * @package Bootstrap_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default items matching Baum Plug & Play configuration.
 */
function bootstrap_theme_plug_and_play_default_items()
{
    return array(
        array('key' => 'cocina', 'label' => 'Cocina Equipada', 'sublabel' => 'Encimera - Horno - Campana', 'enabled' => true),
        array('key' => 'microondas', 'label' => 'Microondas empotrado', 'sublabel' => '', 'enabled' => true),
        array('key' => 'lavadora', 'label' => 'Lavadora*', 'sublabel' => '', 'enabled' => true),
        array('key' => 'refri', 'label' => 'Refrigerador', 'sublabel' => '', 'enabled' => true),
        array('key' => 'focos', 'label' => 'Focos', 'sublabel' => '', 'enabled' => true),
        array('key' => 'cortina', 'label' => 'Cortinas Roller', 'sublabel' => '', 'enabled' => true),
        array('key' => 'puerta', 'label' => 'Cerradura digital', 'sublabel' => '', 'enabled' => true),
    );
}

/**
 * Inline SVG icons per accessory key (uses currentColor for dynamic accent).
 */
function bootstrap_theme_plug_and_play_icon_svg($key)
{
    $icons = array(
        'cocina' => '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M25 10h14l2 8H23l2-8zM20 18h24v4H20zM10 34h44v22H10zM32 34v22M16 34v-7a3 3 0 0 1 6 0v2M37 38h12M37 42h12v10H37zM39 36h2M45 36h2"/></svg>',
        'microondas' => '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="8" y="16" width="48" height="32" rx="3"/><rect x="13" y="21" width="28" height="22" rx="1"/><path d="M18 30c2-2 4-2 6 0s4 2 6 0M18 35c2-2 4-2 6 0s4 2 6 0"/><circle cx="48" cy="27" r="2.5"/><circle cx="48" cy="36" r="2.5"/></svg>',
        'lavadora' => '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="14" y="8" width="36" height="48" rx="3"/><path d="M14 19h36M19 13h8"/><circle cx="38" cy="13.5" r="2"/><circle cx="44" cy="13.5" r="2"/><circle cx="32" cy="37" r="11"/><path d="M35 33a6 6 0 0 1 0 8"/></svg>',
        'refri' => '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="18" y="8" width="28" height="48" rx="4"/><path d="M18 28h28M23 18v5M23 34v8"/></svg>',
        'focos' => '<svg viewBox="0 0 64 64" aria-hidden="true"><ellipse cx="32" cy="24" rx="18" ry="6"/><path d="M14 24v6c0 3.3 8 6 18 6s18-2.7 18-6v-6M22 43l-4 7M32 45v8M42 43l4 7"/></svg>',
        'cortina' => '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="12" y="12" width="40" height="6" rx="1"/><rect x="16" y="18" width="32" height="30"/><path d="M48 18v18"/><circle cx="48" cy="38" r="2.5"/></svg>',
        'puerta' => '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="18" y="8" width="24" height="48" rx="5"/><path d="M23 16h3M29 16h3M35 16h3M23 22h3M29 22h3M35 22h3M23 28h3M29 28h3M35 28h3"/><circle cx="30" cy="41" r="6"/><path d="M30 38h19a3 3 0 0 1 0 6H30"/></svg>',
    );

    return $icons[$key] ?? '<svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="18"/></svg>';
}

/**
 * Render Plug & Play Block
 */
function bootstrap_theme_render_bs_plug_and_play_block($attributes, $content, $block)
{
    $title = trim((string)($attributes['title'] ?? ''));
    $description = trim((string)($attributes['description'] ?? ''));
    $accent_color = sanitize_hex_color($attributes['accentColor'] ?? '') ?: '';
    $stroke_color = sanitize_hex_color($attributes['strokeColor'] ?? '') ?: '';
    $show_box_border = !isset($attributes['showBoxBorder']) || !empty($attributes['showBoxBorder']);

    $raw_items = isset($attributes['items']) && is_array($attributes['items']) && !empty($attributes['items'])
        ? $attributes['items']
        : bootstrap_theme_plug_and_play_default_items();

    $items = array();
    foreach ($raw_items as $item) {
        if (!is_array($item) || (isset($item['enabled']) && !$item['enabled'])) {
            continue;
        }
        $key = sanitize_key($item['key'] ?? '');
        if ($key === '') {
            continue;
        }
        $items[] = array(
            'key' => $key,
            'label' => sanitize_text_field($item['label'] ?? ''),
            'sublabel' => sanitize_text_field($item['sublabel'] ?? ''),
        );
    }

    $classes = array('bs-plug-and-play', 'plug-and-play');
    if ($show_box_border) {
        $classes[] = 'has-box-border';
    }
    $classes = bootstrap_theme_add_custom_classes($classes, $attributes, $block);

    $style_vars = array();
    if ($accent_color !== '') {
        $style_vars[] = '--pnp-accent:' . $accent_color;
    }
    if ($stroke_color !== '') {
        $style_vars[] = '--pnp-stroke:' . $stroke_color;
    }
    $style_attr = !empty($style_vars) ? ' style="' . esc_attr(implode(';', $style_vars)) . '"' : '';
    $animation_attrs = function_exists('bootstrap_theme_get_animation_attributes')
        ? bootstrap_theme_get_animation_attributes($attributes, $block)
        : '';

    ob_start();
?>
    <div class="<?php echo esc_attr(implode(' ', array_unique($classes))); ?>"<?php echo $style_attr . $animation_attrs; ?>>
        <?php if ($title !== '' || $description !== '') : ?>
            <div class="pnp-header text-center mb-4">
                <?php if ($title !== '') : ?>
                    <h2 class="pnp-title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($description !== '') : ?>
                    <p class="pnp-description mb-0"><?php echo wp_kses_post(nl2br(esc_html($description))); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($items)) : ?>
            <div class="pnp-icons-box" role="list">
                <?php foreach ($items as $item) : ?>
                    <button type="button"
                        class="pnp-item"
                        data-accesorio="<?php echo esc_attr($item['key']); ?>"
                        aria-pressed="false">
                        <span class="pnp-icon">
                            <?php echo bootstrap_theme_plug_and_play_icon_svg($item['key']); ?>
                        </span>
                        <span class="pnp-label"><?php echo esc_html($item['label']); ?></span>
                        <?php if ($item['sublabel'] !== '') : ?>
                            <span class="pnp-sublabel"><?php echo esc_html($item['sublabel']); ?></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="pnp-diagram">
            <svg class="pnp-svg" viewBox="0 0 960 440" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="<?php echo esc_attr($title !== '' ? $title : __('Equipamiento Plug and Play', 'ileben-landing')); ?>">
                <!-- Base architectural lines: floor, wall, cabinetry, backsplash, decor -->
                <g class="pnp-base">
                    <!-- Floor & wall divider -->
                    <line x1="90" y1="420" x2="870" y2="420" />
                    <line x1="382" y1="36" x2="382" y2="420" />

                    <!-- Decor jars & plant on upper cabinets -->
                    <path d="M394 110v-18a4 4 0 0 1 4-4h28a4 4 0 0 1 4 4v18M406 88v-6a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v6M396 98h32" />
                    <path d="M446 110v-18a4 4 0 0 1 4-4h28a4 4 0 0 1 4 4v18M458 88v-6a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v6M448 98h32" />
                    <path d="M622 110l-3-18h36l-3 18zM621 98h32M637 92c-8-6-12-14-10-18 6 1 10 6 11 12M637 92c0-10 3-18 8-20 4 4 3 12-4 18M640 92c7-5 15-8 18-5-2 6-8 10-15 10" />

                    <!-- Upper cabinets frame (left & right of microwave) -->
                    <rect x="382" y="110" width="363" height="12" />
                    <rect x="382" y="122" width="83" height="68" />
                    <rect x="577" y="122" width="168" height="68" />
                    <rect x="382" y="190" width="363" height="12" />
                    <!-- Glass reflections on upper cabinets -->
                    <line x1="406" y1="168" x2="438" y2="148" />
                    <line x1="416" y1="172" x2="444" y2="155" />
                    <line x1="636" y1="170" x2="682" y2="144" />
                    <line x1="650" y1="174" x2="692" y2="150" />

                    <!-- Subway tile backsplash -->
                    <line x1="382" y1="234" x2="745" y2="234" />
                    <line x1="382" y1="266" x2="745" y2="266" />
                    <line x1="465" y1="202" x2="465" y2="234" />
                    <line x1="577" y1="202" x2="577" y2="234" />
                    <line x1="668" y1="202" x2="668" y2="234" />
                    <line x1="424" y1="234" x2="424" y2="266" />
                    <line x1="521" y1="234" x2="521" y2="266" />
                    <line x1="622" y1="234" x2="622" y2="266" />
                    <line x1="706" y1="234" x2="706" y2="266" />
                    <line x1="465" y1="266" x2="465" y2="298" />
                    <line x1="577" y1="266" x2="577" y2="298" />
                    <line x1="668" y1="266" x2="668" y2="298" />
                    <line x1="745" y1="202" x2="745" y2="298" />

                    <!-- Countertop items: small canisters, kettle, sink faucet -->
                    <rect x="390" y="280" width="14" height="18" rx="1" />
                    <path d="M393 280v-4h8v4" />
                    <rect x="418" y="282" width="14" height="16" rx="1" />
                    <path d="M421 282v-4h8v4" />
                    <!-- Kettle -->
                    <path d="M524 294c2-16 12-24 24-24s22 8 24 24z" />
                    <path d="M532 273c2-10 10-16 20-14 6 1 10 6 10 12" />
                    <path d="M566 280l10-6-2 10" />
                    <!-- Faucet & sink -->
                    <path d="M686 298v-28a4 4 0 0 1 8 0v28" />
                    <path d="M690 282l-10-12M690 286l12-8" />
                    <line x1="666" y1="298" x2="718" y2="298" />

                    <!-- Countertop slab & lower cabinets -->
                    <rect x="380" y="298" width="368" height="6" />
                    <rect x="382" y="304" width="83" height="102" />
                    <circle cx="452" cy="322" r="3" />
                    <rect x="577" y="304" width="84" height="102" />
                    <circle cx="648" cy="322" r="3" />
                    <rect x="661" y="304" width="84" height="102" />
                    <circle cx="674" cy="322" r="3" />
                    <rect x="382" y="406" width="363" height="14" />
                </g>

                <!-- 1. Cerradura digital / Puerta -->
                <g class="pnp-part" data-accesorio="puerta">
                    <rect x="96" y="118" width="114" height="302" />
                    <circle cx="153" cy="186" r="4" />
                    <rect x="174" y="252" width="22" height="38" rx="2" />
                    <circle cx="185" cy="271" r="4" />
                    <path d="M185 269h22a2 2 0 0 1 0 4h-22" />
                </g>

                <!-- 2. Refrigerador -->
                <g class="pnp-part" data-accesorio="refri">
                    <rect x="240" y="118" width="116" height="302" rx="2" />
                    <line x1="240" y1="296" x2="356" y2="296" />
                    <rect x="250" y="291" width="96" height="5" rx="1" />
                </g>

                <!-- 3. Cocina Equipada (Campana + Encimera + Horno) -->
                <g class="pnp-part" data-accesorio="cocina">
                    <!-- Campana -->
                    <rect x="466" y="202" width="110" height="8" />
                    <!-- Encimera -->
                    <rect x="466" y="294" width="110" height="4" />
                    <!-- Horno -->
                    <rect x="465" y="304" width="112" height="102" />
                    <line x1="465" y1="330" x2="577" y2="330" />
                    <circle cx="486" cy="317" r="6" />
                    <circle cx="486" cy="317" r="2" />
                    <rect x="506" y="313" width="30" height="8" rx="1" />
                    <circle cx="556" cy="317" r="6" />
                    <circle cx="556" cy="317" r="2" />
                    <rect x="476" y="340" width="90" height="54" rx="2" />
                    <line x1="502" y1="382" x2="536" y2="352" />
                    <line x1="516" y1="386" x2="546" y2="360" />
                </g>

                <!-- 4. Microondas empotrado -->
                <g class="pnp-part" data-accesorio="microondas">
                    <rect x="474" y="126" width="94" height="58" rx="2" />
                    <rect x="480" y="132" width="66" height="46" rx="1" />
                    <line x1="500" y1="164" x2="526" y2="146" />
                    <line x1="508" y1="168" x2="530" y2="153" />
                    <rect x="550" y="132" width="13" height="10" rx="1" />
                    <line x1="552" y1="148" x2="561" y2="148" />
                    <line x1="552" y1="154" x2="561" y2="154" />
                    <circle cx="556.5" cy="171" r="5" />
                </g>

                <!-- 5. Focos -->
                <g class="pnp-part" data-accesorio="focos">
                    <rect x="526" y="46" width="36" height="6" rx="1" />
                    <line x1="536" y1="58" x2="532" y2="66" />
                    <line x1="544" y1="59" x2="544" y2="68" />
                    <line x1="552" y1="58" x2="556" y2="66" />

                    <rect x="752" y="46" width="36" height="6" rx="1" />
                    <line x1="762" y1="58" x2="758" y2="66" />
                    <line x1="770" y1="59" x2="770" y2="68" />
                    <line x1="778" y1="58" x2="782" y2="66" />
                </g>

                <!-- 6. Cortinas Roller -->
                <g class="pnp-part" data-accesorio="cortina">
                    <rect x="756" y="108" width="104" height="10" rx="1" />
                    <rect x="760" y="118" width="92" height="108" />
                    <line x1="856" y1="118" x2="856" y2="218" />
                    <rect x="853" y="218" width="6" height="10" rx="1" />
                </g>

                <!-- 7. Lavadora -->
                <g class="pnp-part" data-accesorio="lavadora">
                    <rect x="758" y="304" width="102" height="110" rx="2" />
                    <line x1="758" y1="328" x2="860" y2="328" />
                    <rect x="765" y="311" width="24" height="10" rx="1" />
                    <rect x="798" y="312" width="18" height="8" rx="1" />
                    <circle cx="844" cy="316" r="6" />
                    <circle cx="809" cy="370" r="30" />
                    <circle cx="809" cy="370" r="22" />
                    <path d="M817 358a14 14 0 0 1 0 24" />
                    <line x1="758" y1="404" x2="860" y2="404" />
                    <line x1="792" y1="404" x2="792" y2="414" />
                    <rect x="766" y="414" width="14" height="6" />
                    <rect x="838" y="414" width="14" height="6" />
                </g>
            </svg>
        </div>
    </div>
<?php
    return ob_get_clean();
}

/**
 * Register Plug & Play Block
 */
function bootstrap_theme_register_bs_plug_and_play_block()
{
    register_block_type('bootstrap-theme/bs-plug-and-play', array(
        'api_version' => 3,
        'render_callback' => 'bootstrap_theme_render_bs_plug_and_play_block',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => '',
            ),
            'description' => array(
                'type' => 'string',
                'default' => '',
            ),
            'accentColor' => array(
                'type' => 'string',
                'default' => '',
            ),
            'strokeColor' => array(
                'type' => 'string',
                'default' => '',
            ),
            'showBoxBorder' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'items' => array(
                'type' => 'array',
                'default' => bootstrap_theme_plug_and_play_default_items(),
            ),
            'className' => array(
                'type' => 'string',
                'default' => '',
            ),
        ),
    ));
}
add_action('init', 'bootstrap_theme_register_bs_plug_and_play_block');
