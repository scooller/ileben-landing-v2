<?php

/**
 * Bootstrap Tabs Block
 *
 * @package Bootstrap_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render Bootstrap Tabs Block
 *
 * The editor (editor.js) uses InnerBlocks with bs-tab-pane children.
 * The save() returns InnerBlocks.Content, so $content contains the tab panes.
 * We parse the tab pane titles from block attributes to build the nav links.
 */
function bootstrap_theme_render_bs_tabs_block($attributes, $content, $block)
{
    $variant    = $attributes['variant'] ?? 'tabs';
    $justified  = $attributes['justified'] ?? false;
    $vertical   = $attributes['vertical'] ?? false;
    $showArrows = !empty($attributes['showArrows']);
    $loop       = !isset($attributes['loop']) || !empty($attributes['loop']);
    $tabsId     = $attributes['tabsId'] ?? 'tabs-' . uniqid();

    // Build nav classes
    $nav_classes = array('nav', "nav-{$variant}");
    if ($justified) {
        $nav_classes[] = 'nav-justified';
    }
    $nav_classes = bootstrap_theme_add_custom_classes($nav_classes, $attributes, $block);
    $nav_class_string = implode(' ', array_unique($nav_classes));

    // Extract tab pane titles and IDs from inner blocks
    $tabs = array();
    if (!empty($block->inner_blocks)) {
        foreach ($block->inner_blocks as $inner_block) {
            if ($inner_block->name === 'bootstrap-theme/bs-tab-pane') {
                $attrs      = $inner_block->attributes;
                $tabs[] = array(
                    'title'        => $attrs['title'] ?? __('Tab', 'ileben-landing'),
                    'paneId'       => $attrs['paneId'] ?? '',
                    'active'       => $attrs['active'] ?? false,
                    'linkUrl'      => trim((string) ($attrs['linkUrl'] ?? '')),
                    'openInNewTab' => !empty($attrs['openInNewTab']),
                    'icon'         => (string) ($attrs['icon'] ?? ''),
                    'iconPosition' => ($attrs['iconPosition'] ?? 'left') === 'right' ? 'right' : 'left',
                );
            }
        }
    }

    // Fallback: try to parse from content HTML
    if (empty($tabs)) {
        preg_match_all('/id="([^"]*tab[^"]*)"/i', $content, $id_matches);
        if (!empty($id_matches[1])) {
            foreach ($id_matches[1] as $i => $pid) {
                $tabs[] = array(
                    'title'  => sprintf(__('Tab %d', 'ileben-landing'), $i + 1),
                    'paneId' => $pid,
                    'active' => $i === 0,
                );
            }
        }
    }

    $render_tab_label = static function ($tab) {
        $title = esc_html($tab['title']);
        $icon  = trim((string) ($tab['icon'] ?? ''));
        if ($icon === '') {
            return $title;
        }
        $tokens = array_filter(
            preg_split('/\s+/', $icon, -1, PREG_SPLIT_NO_EMPTY),
            static fn($t) => (bool) preg_match('/^fa[\-a-z0-9]+$/i', $t)
        );
        if (empty($tokens)) {
            return $title;
        }
        $pos = ($tab['iconPosition'] ?? 'left') === 'right' ? 'right' : 'left';
        $space = ($tab['title'] !== '') ? ($pos === 'left' ? ' me-2' : ' ms-2') : '';
        $icon_html = '<i class="' . esc_attr(implode(' ', $tokens) . $space) . '" aria-hidden="true"></i>';
        return $pos === 'left' ? $icon_html . $title : $title . $icon_html;
    };

    $real_tabs_count = count(array_filter($tabs, static fn($t) => empty($t['linkUrl'])));
    $render_arrows = $showArrows && $real_tabs_count > 1;
    $wrapper_classes = 'bs-tabs-wrapper' . ($vertical ? ' d-flex align-items-start' : '');
    $arrows_attrs = $render_arrows
        ? ' data-tabs-arrows="true" data-tabs-loop="' . ($loop ? 'true' : 'false') . '"'
        : '';

    ob_start();
?>
    <div class="<?php echo esc_attr($wrapper_classes); ?>"<?php echo $arrows_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
        <?php if ($vertical) : ?>
            <div class="<?php echo esc_attr($nav_class_string); ?> flex-column me-3" id="<?php echo esc_attr($tabsId); ?>" role="tablist" aria-orientation="vertical">
                <?php foreach ($tabs as $tab) : ?>
                    <?php if (!empty($tab['linkUrl'])) : ?>
                        <a class="nav-link" href="<?php echo esc_url($tab['linkUrl']); ?>"<?php echo !empty($tab['openInNewTab']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $render_tab_label($tab); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                    <?php else : ?>
                        <button class="nav-link<?php echo $tab['active'] ? ' active' : ''; ?>" type="button" data-bs-toggle="tab" data-bs-target="#<?php echo esc_attr($tab['paneId']); ?>" role="tab" aria-selected="<?php echo $tab['active'] ? 'true' : 'false'; ?>"><?php echo $render_tab_label($tab); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="bs-tabs-stage position-relative flex-grow-1">
                <?php if ($render_arrows) : ?>
                    <button type="button" class="bs-tabs-arrow bs-tabs-prev" aria-label="<?php esc_attr_e('Anterior', 'ileben-landing'); ?>"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <button type="button" class="bs-tabs-arrow bs-tabs-next" aria-label="<?php esc_attr_e('Siguiente', 'ileben-landing'); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                <?php endif; ?>
                <div class="tab-content" id="<?php echo esc_attr($tabsId); ?>-content">
                    <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                    ?>
                </div>
            </div>
        <?php else : ?>
            <ul class="<?php echo esc_attr($nav_class_string); ?>" id="<?php echo esc_attr($tabsId); ?>" role="tablist">
                <?php foreach ($tabs as $tab) : ?>
                    <li class="nav-item" role="presentation">
                        <?php if (!empty($tab['linkUrl'])) : ?>
                            <a class="nav-link" href="<?php echo esc_url($tab['linkUrl']); ?>"<?php echo !empty($tab['openInNewTab']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $render_tab_label($tab); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                        <?php else : ?>
                            <button class="nav-link<?php echo $tab['active'] ? ' active' : ''; ?>" type="button" data-bs-toggle="tab" data-bs-target="#<?php echo esc_attr($tab['paneId']); ?>" role="tab" aria-selected="<?php echo $tab['active'] ? 'true' : 'false'; ?>"><?php echo $render_tab_label($tab); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="bs-tabs-stage position-relative">
                <?php if ($render_arrows) : ?>
                    <button type="button" class="bs-tabs-arrow bs-tabs-prev" aria-label="<?php esc_attr_e('Anterior', 'ileben-landing'); ?>"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <button type="button" class="bs-tabs-arrow bs-tabs-next" aria-label="<?php esc_attr_e('Siguiente', 'ileben-landing'); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                <?php endif; ?>
                <div class="tab-content" id="<?php echo esc_attr($tabsId); ?>-content">
                    <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php
    return ob_get_clean();
}

/**
 * Register Bootstrap Tabs Block
 */
function bootstrap_theme_register_bs_tabs_block()
{
    register_block_type('bootstrap-theme/bs-tabs', array(
        'api_version'     => 3,
        'render_callback' => 'bootstrap_theme_render_bs_tabs_block',
        'supports'        => array(
            'html' => true,
        ),
        'attributes' => array(
            'tabsId' => array(
                'type'    => 'string',
                'default' => '',
            ),
            'variant' => array(
                'type'    => 'string',
                'default' => 'tabs',
            ),
            'justified' => array(
                'type'    => 'boolean',
                'default' => false,
            ),
            'vertical' => array(
                'type'    => 'boolean',
                'default' => false,
            ),
            'showArrows' => array(
                'type'    => 'boolean',
                'default' => false,
            ),
            'loop' => array(
                'type'    => 'boolean',
                'default' => true,
            ),
            'className' => array(
                'type'    => 'string',
                'default' => '',
            ),
        ),
    ));
}
add_action('init', 'bootstrap_theme_register_bs_tabs_block');
