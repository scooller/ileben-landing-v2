<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}

$GLOBALS['registered_pattern_categories'] = [];
$GLOBALS['registered_patterns'] = [];

function add_action($hook, $callback, $priority = 10, $accepted_args = 1) {}
function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {}
function __($text, $domain = '') { return $text; }
function esc_attr__($text, $domain = '') { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function register_block_pattern_category($name, $properties) {
    $GLOBALS['registered_pattern_categories'][$name] = $properties;
}
function register_block_pattern($name, $properties) {
    $GLOBALS['registered_patterns'][$name] = $properties;
}

if (!class_exists('WP_HTML_Tag_Processor')) {
    class WP_HTML_Tag_Processor {
        private string $html;
        private bool $matched = false;
        private array $classes = [];

        public function __construct($html) {
            $this->html = (string) $html;
        }
        public function next_tag($tag) {
            $this->matched = stripos($this->html, '<' . $tag) !== false;
            return $this->matched;
        }
        public function add_class($class) {
            if ($this->matched) {
                $this->classes[] = $class;
            }
        }
        public function get_updated_html() {
            if (!$this->matched || empty($this->classes)) {
                return $this->html;
            }
            $extra = implode(' ', $this->classes);
            return preg_replace('/(<img\b[^>]*class="[^"]*)(")/i', '$1 ' . $extra . '$2', $this->html, 1);
        }
    }
}

require __DIR__ . '/../inc/block-patterns.php';

ileben_register_block_patterns();

// 1. Category registered
if (!isset($GLOBALS['registered_pattern_categories']['ileben-layouts'])) {
    throw new RuntimeException('Pattern category ileben-layouts must be registered.');
}

// 2. All expected patterns registered with valid postTypes, blockTypes and bs-container markup
$expected = [
    'ileben/page-landing-full' => 'page',
    'ileben/page-container'    => 'page',
    'ileben/page-hero'         => 'page',
    'ileben/post-standard'     => 'post',
    'ileben/post-no-image'     => 'post',
];

foreach ($expected as $slug => $post_type) {
    if (!isset($GLOBALS['registered_patterns'][$slug])) {
        throw new RuntimeException("Missing pattern: {$slug}");
    }
    $pattern = $GLOBALS['registered_patterns'][$slug];
    if (!in_array($post_type, $pattern['postTypes'] ?? [], true)) {
        throw new RuntimeException("Pattern {$slug} must target postType {$post_type}.");
    }
    if (!in_array('core/post-content', $pattern['blockTypes'] ?? [], true)) {
        throw new RuntimeException("Pattern {$slug} must include core/post-content blockType.");
    }
    if (strpos($pattern['content'], '<!-- wp:bootstrap-theme/bs-container') === false) {
        throw new RuntimeException("Pattern {$slug} must use bootstrap-theme/bs-container.");
    }
}

// 3. Default post template injected for post, untouched for page, and respects existing template
$post_args = ileben_default_post_block_template([], 'post');
if (empty($post_args['template']) || $post_args['template'][0][0] !== 'bootstrap-theme/bs-container') {
    throw new RuntimeException('Post default template must start with bootstrap-theme/bs-container.');
}
if (!empty($post_args['template_lock'])) {
    throw new RuntimeException('Post default template must not lock editing.');
}

$page_args = ileben_default_post_block_template([], 'page');
if (isset($page_args['template'])) {
    throw new RuntimeException('Page post type must not receive forced post template.');
}

$custom_args = ileben_default_post_block_template(['template' => [['core/paragraph']]], 'post');
if ($custom_args['template'] !== [['core/paragraph']]) {
    throw new RuntimeException('Existing post template must not be overwritten.');
}

// 4. Featured image block adds object-fit-cover and h-100 to inner <img>
$html = '<figure class="wp-block-post-featured-image"><img src="a.jpg" class="attachment-post-thumbnail" alt=""></figure>';
$filtered = ileben_post_featured_image_classes($html);
if (strpos($filtered, 'object-fit-cover') === false || strpos($filtered, 'h-100') === false) {
    throw new RuntimeException('Featured image <img> must receive object-fit-cover and h-100 classes.');
}

echo "All block-patterns tests passed successfully.\n";
