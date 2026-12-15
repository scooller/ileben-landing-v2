<?php
/**
 * Core Blocks Animation Support
 * Adds animation data attributes to core/heading and core/paragraph blocks
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register animation attributes for core blocks
 * 
 * NOTE: Attributes are registered in JavaScript (blocks/core-blocks-extension.js)
 * We don't register them here to avoid WordPress passing empty/null values
 */
// Removed server-side registration to prevent default value pollution

/**
 * Add animation attributes to core blocks on render
 */
function ileben_add_animation_to_core_blocks($block_content, $block) {
    // Debug: see incoming attrs for core blocks
    /*if (in_array($block['blockName'], ['core/heading', 'core/paragraph', 'core/image'], true)) {
        error_log('[core-anim] ' . $block['blockName'] . ' attrs: ' . json_encode($block['attrs'] ?? []));
    }*/
    // Only process heading, paragraph and image blocks
    if (!in_array($block['blockName'], ['core/heading', 'core/paragraph', 'core/image'], true)) {
        return $block_content;
    }

    // Check if block has animation type and it's not empty
    if (!isset($block['attrs']['animationType']) || $block['attrs']['animationType'] === '') {
        return $block_content;
    }

    $attrs = $block['attrs'];
    
    // Build data attributes array - only add attributes that are actually set
    $data_attrs = [];
    
    // Required: animation type
    $data_attrs['data-animate-type'] = $attrs['animationType'];
    
    // Optional: only add if set and not empty
    if (!empty($attrs['animationTrigger'])) {
        $data_attrs['data-animate-trigger'] = $attrs['animationTrigger'];
    }
    
    if (isset($attrs['animationDuration']) && $attrs['animationDuration'] !== '') {
        $data_attrs['data-animate-duration'] = $attrs['animationDuration'];
    }
    
    if (isset($attrs['animationDelay']) && $attrs['animationDelay'] !== '') {
        $data_attrs['data-animate-delay'] = $attrs['animationDelay'];
    }
    
    if (!empty($attrs['animationEase'])) {
        $data_attrs['data-animate-ease'] = $attrs['animationEase'];
    }
    
    if (isset($attrs['animationRepeat']) && $attrs['animationRepeat'] !== '') {
        $data_attrs['data-animate-repeat'] = $attrs['animationRepeat'];
    }
    
    if (isset($attrs['animationRepeatDelay']) && $attrs['animationRepeatDelay'] !== '') {
        $data_attrs['data-animate-repeat-delay'] = $attrs['animationRepeatDelay'];
    }
    
    if (isset($attrs['animationYoyo']) && $attrs['animationYoyo'] === true) {
        $data_attrs['data-animate-yoyo'] = 'true';
    }
    
    if (!empty($attrs['animationDistance'])) {
        $data_attrs['data-animate-distance'] = $attrs['animationDistance'];
    }
    
    if (isset($attrs['animationRotation']) && $attrs['animationRotation'] !== '') {
        $data_attrs['data-animate-rotation'] = $attrs['animationRotation'];
    }
    
    if (!empty($attrs['animationScale'])) {
        $data_attrs['data-animate-scale'] = $attrs['animationScale'];
    }
    
    if (!empty($attrs['animationHoverEffect'])) {
        $data_attrs['data-animate-hover-effect'] = $attrs['animationHoverEffect'];
    }
    
    if (isset($attrs['animationMobileEnabled'])) {
        $data_attrs['data-animate-mobile'] = $attrs['animationMobileEnabled'] ? 'true' : 'false';
    }
    
    // Add ScrollTrigger attributes
    if (!empty($attrs['animationScrollStart'])) {
        $data_attrs['data-animate-scroll-start'] = $attrs['animationScrollStart'];
    }
    
    if (!empty($attrs['animationScrollEnd'])) {
        $data_attrs['data-animate-scroll-end'] = $attrs['animationScrollEnd'];
    }
    
    if (isset($attrs['animationScrollMarkers']) && $attrs['animationScrollMarkers'] === true) {
        $data_attrs['data-animate-scroll-markers'] = 'true';
    }
    
    // Add CountUp attributes
    if (!empty($attrs['animationCountTo'])) {
        $data_attrs['data-animate-count-to'] = $attrs['animationCountTo'];
    }
    
    if (!empty($attrs['animationCountIncrement'])) {
        $data_attrs['data-animate-count-increment'] = $attrs['animationCountIncrement'];
    }
    
    // Add SplitText attributes if enabled
    if (!empty($attrs['enableSplitText'])) {
        $data_attrs['data-split-text'] = 'true';
        
        if (!empty($attrs['splitTextType'])) {
            $data_attrs['data-split-type'] = $attrs['splitTextType'];
        }
        
        if (isset($attrs['splitTextStagger']) && $attrs['splitTextStagger'] !== '') {
            $data_attrs['data-split-stagger'] = $attrs['splitTextStagger'];
        }
    }

    // Convert data attributes to string
    $data_attrs_string = '';
    foreach ($data_attrs as $key => $value) {
        $data_attrs_string .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
    }

    // Find the opening tag and add attributes (allow leading whitespace/newlines)
    if ($block['blockName'] === 'core/heading') {
        $block_content = preg_replace(
            '/\s*<h([1-6])([^>]*)>/i',
            '<h$1$2' . $data_attrs_string . '>',
            $block_content,
            1
        );
    } elseif ($block['blockName'] === 'core/paragraph') {
        $block_content = preg_replace(
            '/\s*<p([^>]*)>/i',
            '<p$1' . $data_attrs_string . '>',
            $block_content,
            1
        );
    } elseif ($block['blockName'] === 'core/image') {
        $block_content = preg_replace(
            '/\s*<img([^>]*)\/?>/i',
            '<img$1' . $data_attrs_string . ' />',
            $block_content,
            1
        );
    }

    return $block_content;
}

add_filter('render_block', 'ileben_add_animation_to_core_blocks', 10, 2);

/**
 * Apply responsive mobile font size to core/paragraph when mobileFontSize is set.
 */
function ileben_add_mobile_font_size_to_paragraph($block_content, $block)
{
    if (empty($block['attrs']['mobileFontSize'])) {
        return $block_content;
    }

    $val = trim((string) $block['attrs']['mobileFontSize']);
    if (!preg_match('/^(\d+(\.\d+)?(px|rem|em|vw|vh|%)|var\(--wp--preset--font-size--[a-z0-9-]+\))$/i', $val)) {
        return $block_content;
    }

    if (class_exists('WP_HTML_Tag_Processor')) {
        $processor = new WP_HTML_Tag_Processor($block_content);
        if ($processor->next_tag('P')) {
            $processor->add_class('has-mobile-font-size');
            $existing_style = (string) $processor->get_attribute('style');
            $existing_style = rtrim(trim($existing_style), ';');
            $new_style = ($existing_style !== '' ? $existing_style . '; ' : '') . '--ileben-mobile-font-size: ' . $val;
            $processor->set_attribute('style', $new_style);
            return $processor->get_updated_html();
        }
    }

    return $block_content;
}
add_filter('render_block_core/paragraph', 'ileben_add_mobile_font_size_to_paragraph', 10, 2);
