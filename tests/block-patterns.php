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
        private ?int $current_offset = null;
        private int $search_offset = 0;

        public function __construct($html) {
            $this->html = (string) $html;
        }
        public function next_tag($query = null) {
            $pattern = '/<([a-zA-Z0-9]+)\b[^>]*>/';
            while (preg_match($pattern, $this->html, $m, PREG_OFFSET_CAPTURE, $this->search_offset)) {
                $tag_html = $m[0][0];
                $tag_pos  = $m[0][1];
                $tag_name = strtoupper($m[1][0]);
                $this->search_offset = $tag_pos + strlen($tag_html);

                if (is_string($query) && strtoupper($query) !== $tag_name) {
                    continue;
                }
                if (is_array($query) && !empty($query['class_name'])) {
                    if (!preg_match('/class="([^"]*)"/', $tag_html, $cm)) {
                        continue;
                    }
                    $list = preg_split('/\s+/', trim($cm[1]), -1, PREG_SPLIT_NO_EMPTY);
                    if (!in_array($query['class_name'], $list, true)) {
                        continue;
                    }
                }
                $this->current_offset = $tag_pos;
                return true;
            }
            $this->current_offset = null;
            return false;
        }
        private function update_classes(callable $mutator) {
            if ($this->current_offset === null) {
                return;
            }
            if (!preg_match('/<([a-zA-Z0-9]+)\b[^>]*>/', $this->html, $m, 0, $this->current_offset)) {
                return;
            }
            $old_tag = $m[0];
            $new_tag = preg_replace_callback('/class="([^"]*)"/', function ($cm) use ($mutator) {
                $list = preg_split('/\s+/', trim($cm[1]), -1, PREG_SPLIT_NO_EMPTY);
                $list = $mutator($list);
                return 'class="' . implode(' ', array_values(array_unique($list))) . '"';
            }, $old_tag, 1);
            $delta = strlen($new_tag) - strlen($old_tag);
            $this->html = substr_replace($this->html, $new_tag, $this->current_offset, strlen($old_tag));
            $this->search_offset += $delta;
        }
        public function add_class($class) {
            $this->update_classes(function ($list) use ($class) {
                $list[] = $class;
                return $list;
            });
        }
        public function remove_class($class) {
            $this->update_classes(function ($list) use ($class) {
                return array_filter($list, fn($c) => $c !== $class);
            });
        }
        public function get_updated_html() {
            return $this->html;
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

// 5. Group block moves custom className from outer .wp-block-group to .wp-block-group__inner-container
$group_html = '<div class="wp-block-group d-flex flex-column"><div class="wp-block-group__inner-container is-layout-constrained"><p>A</p></div></div>';
$group_out = ileben_group_move_custom_classes_to_inner($group_html, ['attrs' => ['className' => 'd-flex flex-column']]);
if (strpos($group_out, '<div class="wp-block-group">') === false) {
    throw new RuntimeException('Outer .wp-block-group must not keep moved custom classes.');
}
if (strpos($group_out, 'wp-block-group__inner-container is-layout-constrained d-flex flex-column') === false) {
    throw new RuntimeException('Inner .wp-block-group__inner-container must receive custom classes.');
}

echo "All block-patterns tests passed successfully.\n";
