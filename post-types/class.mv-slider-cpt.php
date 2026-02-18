<?php


if (!class_exists('MV_Slider_Post_Type')) {
    class MV_Slider_Post_Type
    {
        function __construct()
        {
            add_action('init', array($this, 'create_post_type'));
            add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
            add_action('save_post', array($this, 'save_post'), 10, 2);
            add_filter('manage_mv_slider_posts_columns', array($this, 'mv_slider_cpt_columns'));
            add_action('manage_mv_slider_posts_custom_column', array($this, 'mv_slider_custom_columns'), 10, 2);
            add_filter('manage_edit-mv_slider_sortable_columns', array($this, 'mv_slider_sortable_columns'));
        }

        public function create_post_type()
        {
            register_post_type('mv_slider', array(
                'label' => 'Slider',
                'description' => 'Sliders',
                'labels' => array(
                    'name' => 'Sliders',
                    'singular_name' => 'Slider',
                ),
                'public' => true,
                'supports' => array('title', 'editor', 'thumbnail'),
                'hierarchical' => false,
                'show_ui' => true,
                'show_in_menu' => false,
                'menu_position' => 5,
                'show_in_admin_bar' => true,
                'show_in_nav_menus' => true,
                'can_export' => true,
                'has_archive' => false,
                'exclude_from_search' => false,
                'publicly_queryable' => true,
                'menu_icon' => 'data:image/svg+xml;base64,' . base64_encode('
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 256 256">
                        <path d="M216,40H72A16,16,0,0,0,56,56V72H40A16,16,0,0,0,24,88V200a16,16,0,0,0,16,16H184a16,16,0,0,0,16-16V184h16a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM172,72a12,12,0,1,1-12,12A12,12,0,0,1,172,72Zm12,128H40V88H56v80a16,16,0,0,0,16,16H184Zm32-32H72V120.69l30.34-30.35a8,8,0,0,1,11.32,0L163.31,140,189,114.34a8,8,0,0,1,11.31,0L216,130.07V168Z"></path>
                    </svg>
                '),
                'show_in_rest' => true,
                //'register_meta_box_cb' => array($this, 'add_meta_boxes'),
            ));
        }

        public function mv_slider_cpt_columns($columns)
        {

            $columns['thumbnail'] = __('Thumbnail', 'mv-slider');

            $columns['mv_slider_link_text'] = esc_html__('Link Text', 'mv-slider');
            $columns['mv_slider_link_url'] = esc_html__('Link URL', 'mv-slider');
            return $columns;
        }

        public function mv_slider_custom_columns($column, $post_id)
        {
            if ($column === 'thumbnail') {
                if (has_post_thumbnail($post_id)) {
                    echo get_the_post_thumbnail(
                        $post_id,
                        'thumbnail',
                        ['style' => 'max-width:80px;height:auto;']
                    );
                } else {
                    echo '-';
                }
            }

            switch ($column) {
                case 'mv_slider_link_text':
                    echo esc_html(get_post_meta($post_id, 'mv_slider_link_text', true));
                    break;
                case 'mv_slider_link_url':
                    echo esc_url(get_post_meta($post_id, 'mv_slider_link_url', true));
                    break;
            }
        }

        public function mv_slider_sortable_columns($columns)
        {
            $columns['mv_slider_link_text'] = 'mv_slider_link_text';

            return $columns;
        }

        public function add_meta_boxes()
        {
            add_meta_box(
                'mv_slider_meta_box',
                'Link Options',
                array($this, 'add_inner_meta_boxes'),
                'mv_slider',
                'normal',
                'high',
            );
        }

        public function add_inner_meta_boxes($post)
        {
            require_once(MV_SLIDER_PATH . 'views/mv-slider_metabox.php');
        }

        public function save_post($post_id)
        {
            if (isset($_POST['mv_slider_nounce'])) {
                if (!wp_verify_nonce($_POST['mv_slider_nounce'], 'mv_slider_nounce')) return;
            }
            if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

            if (isset($_POST['post_type']) && $_POST['post_type'] === 'mv_slider') {
                if (!current_user_can('edit_page', $post_id)) {
                    return;
                } elseif (!current_user_can('edit_post', $post_id)) {
                    return;
                }
            }

            if (isset($_POST['action']) && $_POST['action'] == 'editpost') {
                $old_link_text = get_post_meta($post_id, 'mv_slider_link_text', true);
                $new_link_text = $_POST['mv_slider_link_text'];
                $old_link_url = get_post_meta($post_id, 'mv_slider_link_url', true);
                $new_link_url = $_POST['mv_slider_link_url'];

                if (empty($new_link_text)) {
                    update_post_meta($post_id, 'mv_slider_link_text', 'Add some text');
                } else {
                    update_post_meta($post_id, 'mv_slider_link_text', sanitize_text_field($new_link_text), $old_link_text);
                }

                if (empty($new_link_url)) {
                    update_post_meta($post_id, 'mv_slider_link_url', '#');
                } else {
                    update_post_meta($post_id, 'mv_slider_link_url', sanitize_text_field($new_link_url), $old_link_url);
                }
            }
        }
    }
}