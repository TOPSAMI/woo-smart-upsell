<?php
/**
 * Plugin Name: WooCommerce Smart Upsell
 * Plugin URI: https://github.com/TOPSAMI/woocommerce-upsell
 * Description: إضافة خفيفة وسريعة لعرض منتجات Upsell ذكية في WooCommerce مع popup جذاب
 * Version: 1.0.0
 * Author: MADOUI SAMI
 * Author URI: https://github.com/TOPSAMI
 * Text Domain: woo-smart-upsell
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 * License: GPL v2 or later
 */

if (!defined('ABSPATH')) exit;

// التحقق من وجود WooCommerce
if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    return;
}

class WC_Smart_Upsell {
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // تحميل الترجمات
        add_action('plugins_loaded', [$this, 'load_textdomain']);
        
        // إضافة صفحة الإعدادات
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        
        // عرض الـ Upsell في صفحة المنتج
        add_action('woocommerce_after_add_to_cart_button', [$this, 'display_upsell_button']);
        
        // إضافة الـ Scripts والـ Styles
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        
        // AJAX handlers
        add_action('wp_ajax_get_upsell_products', [$this, 'ajax_get_upsell_products']);
        add_action('wp_ajax_nopriv_get_upsell_products', [$this, 'ajax_get_upsell_products']);
        add_action('wp_ajax_add_upsell_to_cart', [$this, 'ajax_add_upsell_to_cart']);
        add_action('wp_ajax_nopriv_add_upsell_to_cart', [$this, 'ajax_add_upsell_to_cart']);
        
        // تحسين الأداء - استخدام Object Cache
        add_action('init', [$this, 'setup_cache']);
    }
    
    public function load_textdomain() {
        load_plugin_textdomain('woo-smart-upsell', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function setup_cache() {
        // استخدام transients للتخزين المؤقت
        if (!wp_using_ext_object_cache()) {
            // تفعيل التخزين المؤقت المحلي
        }
    }
    
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __('Smart Upsell Settings', 'woo-smart-upsell'),
            __('Smart Upsell', 'woo-smart-upsell'),
            'manage_woocommerce',
            'wc-smart-upsell',
            [$this, 'render_settings_page']
        );
    }
    
    public function register_settings() {
        register_setting('wc_smart_upsell_settings', 'wc_smart_upsell_options');
        
        add_settings_section(
            'wc_smart_upsell_main',
            __('Main Settings', 'woo-smart-upsell'),
            null,
            'wc-smart-upsell'
        );
        
        add_settings_field(
            'enable_upsell',
            __('Enable Upsell', 'woo-smart-upsell'),
            [$this, 'render_checkbox_field'],
            'wc-smart-upsell',
            'wc_smart_upsell_main',
            ['name' => 'enable_upsell', 'default' => 1]
        );
        
        add_settings_field(
            'upsell_method',
            __('Upsell Method', 'woo-smart-upsell'),
            [$this, 'render_select_field'],
            'wc-smart-upsell',
            'wc_smart_upsell_main',
            [
                'name' => 'upsell_method',
                'options' => [
                    'related' => __('Related Products', 'woo-smart-upsell'),
                    'category' => __('Same Category', 'woo-smart-upsell'),
                    'manual' => __('Manual Selection', 'woo-smart-upsell')
                ]
            ]
        );
        
        add_settings_field(
            'max_products',
            __('Max Products to Show', 'woo-smart-upsell'),
            [$this, 'render_number_field'],
            'wc-smart-upsell',
            'wc_smart_upsell_main',
            ['name' => 'max_products', 'default' => 3, 'min' => 1, 'max' => 10]
        );
        
        add_settings_field(
            'discount_percentage',
            __('Discount Percentage (%)', 'woo-smart-upsell'),
            [$this, 'render_number_field'],
            'wc-smart-upsell',
            'wc_smart_upsell_main',
            ['name' => 'discount_percentage', 'default' => 10, 'min' => 0, 'max' => 100]
        );
    }
    
    public function render_checkbox_field($args) {
        $options = get_option('wc_smart_upsell_options', []);
        $value = isset($options[$args['name']]) ? $options[$args['name']] : $args['default'];
        echo '<input type="checkbox" name="wc_smart_upsell_options[' . esc_attr($args['name']) . ']" value="1" ' . checked(1, $value, false) . '>';
    }
    
    public function render_select_field($args) {
        $options = get_option('wc_smart_upsell_options', []);
        $value = isset($options[$args['name']]) ? $options[$args['name']] : 'related';
        echo '<select name="wc_smart_upsell_options[' . esc_attr($args['name']) . ']">';
        foreach ($args['options'] as $key => $label) {
            echo '<option value="' . esc_attr($key) . '" ' . selected($value, $key, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
    }
    
    public function render_number_field($args) {
        $options = get_option('wc_smart_upsell_options', []);
        $value = isset($options[$args['name']]) ? $options[$args['name']] : $args['default'];
        echo '<input type="number" name="wc_smart_upsell_options[' . esc_attr($args['name']) . ']" value="' . esc_attr($value) . '" min="' . esc_attr($args['min']) . '" max="' . esc_attr($args['max']) . '">';
    }
    
    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Smart Upsell Settings', 'woo-smart-upsell'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('wc_smart_upsell_settings');
                do_settings_sections('wc-smart-upsell');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
    
    public function enqueue_frontend_assets() {
        if (!is_product()) return;
        
        $options = get_option('wc_smart_upsell_options', []);
        if (empty($options['enable_upsell'])) return;
        
        // CSS مضغوط ومحسّن
        wp_enqueue_style(
            'wc-smart-upsell',
            plugin_dir_url(__FILE__) . 'assets/css/upsell.css',
            [],
            '1.0.0'
        );
        
        // JavaScript محسّن مع defer
        wp_enqueue_script(
            'wc-smart-upsell',
            plugin_dir_url(__FILE__) . 'assets/js/upsell.js',
            ['jquery'],
            '1.0.0',
            true
        );
        
        wp_localize_script('wc-smart-upsell', 'wcSmartUpsell', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wc_smart_upsell_nonce'),
            'i18n' => [
                'loading' => __('Loading...', 'woo-smart-upsell'),
                'add_to_cart' => __('Add to Cart', 'woo-smart-upsell'),
                'added' => __('Added!', 'woo-smart-upsell'),
                'error' => __('Error occurred', 'woo-smart-upsell')
            ]
        ]);
    }
    
    public function enqueue_admin_assets($hook) {
        if ('woocommerce_page_wc-smart-upsell' !== $hook) return;
        
        wp_enqueue_style('wc-smart-upsell-admin', plugin_dir_url(__FILE__) . 'assets/css/admin.css', [], '1.0.0');
    }
    
    public function display_upsell_button() {
        $options = get_option('wc_smart_upsell_options', []);
        if (empty($options['enable_upsell'])) return;
        
        global $product;
        ?>
        <div class="wc-smart-upsell-wrapper">
            <button type="button" class="button wc-smart-upsell-trigger" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                <?php echo esc_html__('🎁 View Special Offers', 'woo-smart-upsell'); ?>
            </button>
        </div>
        
        <div id="wc-smart-upsell-modal" class="wc-smart-upsell-modal">
            <div class="wc-smart-upsell-modal-content">
                <span class="wc-smart-upsell-close">&times;</span>
                <div class="wc-smart-upsell-header">
                    <h2><?php echo esc_html__('Complete Your Order with These Products', 'woo-smart-upsell'); ?></h2>
                    <p class="wc-smart-upsell-subtitle"><?php echo esc_html__('Special discount for you!', 'woo-smart-upsell'); ?></p>
                </div>
                <div class="wc-smart-upsell-products"></div>
            </div>
        </div>
        <?php
    }
    
    public function ajax_get_upsell_products() {
        check_ajax_referer('wc_smart_upsell_nonce', 'nonce');
        
        $product_id = intval($_POST['product_id']);
        $options = get_option('wc_smart_upsell_options', []);
        
        // التحقق من الكاش أولاً
        $cache_key = 'wc_upsell_' . $product_id;
        $cached_products = get_transient($cache_key);
        
        if (false !== $cached_products) {
            wp_send_json_success(['products' => $cached_products]);
            return;
        }
        
        $upsell_products = $this->get_upsell_products($product_id, $options);
        
        $products_data = [];
        foreach ($upsell_products as $upsell_product) {
            $discount = isset($options['discount_percentage']) ? floatval($options['discount_percentage']) : 10;
            $regular_price = floatval($upsell_product->get_regular_price());
            $discounted_price = $regular_price * (1 - $discount / 100);
            
            $products_data[] = [
                'id' => $upsell_product->get_id(),
                'name' => $upsell_product->get_name(),
                'image' => wp_get_attachment_image_url($upsell_product->get_image_id(), 'medium'),
                'regular_price' => wc_price($regular_price),
                'discounted_price' => wc_price($discounted_price),
                'discount' => $discount,
                'permalink' => $upsell_product->get_permalink()
            ];
        }
        
        // حفظ في الكاش لمدة ساعة
        set_transient($cache_key, $products_data, HOUR_IN_SECONDS);
        
        wp_send_json_success(['products' => $products_data]);
    }
    
    private function get_upsell_products($product_id, $options) {
        $product = wc_get_product($product_id);
        $max_products = isset($options['max_products']) ? intval($options['max_products']) : 3;
        $method = isset($options['upsell_method']) ? $options['upsell_method'] : 'related';
        
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $max_products,
            'post__not_in' => [$product_id],
            'orderby' => 'rand',
            'meta_query' => [
                [
                    'key' => '_stock_status',
                    'value' => 'instock'
                ]
            ]
        ];
        
        switch ($method) {
            case 'category':
                $categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'ids']);
                if (!empty($categories)) {
                    $args['tax_query'] = [
                        [
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => $categories
                        ]
                    ];
                }
                break;
                
            case 'related':
            default:
                $upsell_ids = $product->get_upsell_ids();
                if (!empty($upsell_ids)) {
                    $args['post__in'] = $upsell_ids;
                }
                break;
        }
        
        $query = new WP_Query($args);
        $products = [];
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $products[] = wc_get_product(get_the_ID());
            }
        }
        wp_reset_postdata();
        
        return $products;
    }
    
    public function ajax_add_upsell_to_cart() {
        check_ajax_referer('wc_smart_upsell_nonce', 'nonce');
        
        $product_id = intval($_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        $added = WC()->cart->add_to_cart($product_id, $quantity);
        
        if ($added) {
            wp_send_json_success([
                'message' => __('Product added to cart!', 'woo-smart-upsell'),
                'cart_count' => WC()->cart->get_cart_contents_count()
            ]);
        } else {
            wp_send_json_error(['message' => __('Failed to add product', 'woo-smart-upsell')]);
        }
    }
}

// تهيئة الإضافة
WC_Smart_Upsell::get_instance();

// إنشاء الملفات الضرورية عند التفعيل
register_activation_hook(__FILE__, 'wc_smart_upsell_activate');
function wc_smart_upsell_activate() {
    // إنشاء مجلدات الـ Assets
    $upload_dir = wp_upload_dir();
    $plugin_dir = plugin_dir_path(__FILE__);
    
    // إنشاء المجلدات
    wp_mkdir_p($plugin_dir . 'assets/css');
    wp_mkdir_p($plugin_dir . 'assets/js');
    
    // إنشاء ملف CSS
    $css_content = '/* WooCommerce Smart Upsell Styles */
.wc-smart-upsell-wrapper { margin-top: 20px; }
.wc-smart-upsell-trigger { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white !important;
    border: none;
    padding: 15px 30px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.wc-smart-upsell-trigger:hover { 
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}
.wc-smart-upsell-modal {
    display: none;
    position: fixed;
    z-index: 999999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(5px);
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.wc-smart-upsell-modal-content {
    background: white;
    margin: 5% auto;
    padding: 0;
    border-radius: 20px;
    width: 90%;
    max-width: 900px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: slideUp 0.4s ease;
    max-height: 85vh;
    overflow-y: auto;
}
@keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.wc-smart-upsell-close {
    color: #aaa;
    float: right;
    font-size: 32px;
    font-weight: bold;
    padding: 20px;
    cursor: pointer;
    transition: color 0.2s;
}
.wc-smart-upsell-close:hover { color: #000; }
.wc-smart-upsell-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 30px;
    border-radius: 20px 20px 0 0;
    text-align: center;
}
.wc-smart-upsell-header h2 { margin: 0 0 10px 0; font-size: 28px; }
.wc-smart-upsell-subtitle { margin: 0; opacity: 0.9; font-size: 16px; }
.wc-smart-upsell-products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 30px;
}
.wc-upsell-product {
    border: 2px solid #f0f0f0;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.wc-upsell-product:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    border-color: #667eea;
}
.wc-upsell-product img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin-bottom: 15px;
}
.wc-upsell-discount-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ff4757;
    color: white;
    padding: 8px 15px;
    border-radius: 25px;
    font-weight: bold;
    font-size: 14px;
    box-shadow: 0 4px 15px rgba(255,71,87,0.3);
}
.wc-upsell-product-name { font-size: 18px; font-weight: 600; margin: 15px 0; color: #333; }
.wc-upsell-price { margin: 15px 0; }
.wc-upsell-regular-price { 
    text-decoration: line-through; 
    color: #999; 
    margin-right: 10px;
    font-size: 16px;
}
.wc-upsell-discounted-price { 
    color: #667eea; 
    font-size: 24px; 
    font-weight: bold;
}
.wc-upsell-add-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 16px;
}
.wc-upsell-add-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}
.wc-upsell-add-btn:disabled { opacity: 0.6; cursor: not-allowed; }
@media (max-width: 768px) {
    .wc-smart-upsell-products { grid-template-columns: 1fr; }
    .wc-smart-upsell-modal-content { width: 95%; margin: 10% auto; }
}';
    
    file_put_contents($plugin_dir . 'assets/css/upsell.css', $css_content);
    
    // إنشاء ملف JavaScript
    $js_content = "(function($) {
    'use strict';
    
    $(document).ready(function() {
        const modal = $('#wc-smart-upsell-modal');
        const trigger = $('.wc-smart-upsell-trigger');
        const close = $('.wc-smart-upsell-close');
        
        trigger.on('click', function(e) {
            e.preventDefault();
            const productId = $(this).data('product-id');
            loadUpsellProducts(productId);
            modal.fadeIn(300);
        });
        
        close.on('click', function() {
            modal.fadeOut(300);
        });
        
        $(window).on('click', function(e) {
            if ($(e.target).is(modal)) {
                modal.fadeOut(300);
            }
        });
        
        function loadUpsellProducts(productId) {
            const container = $('.wc-smart-upsell-products');
            container.html('<div style=\"text-align:center;padding:40px;\"><div class=\"loader\"></div><p>' + wcSmartUpsell.i18n.loading + '</p></div>');
            
            $.ajax({
                url: wcSmartUpsell.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_upsell_products',
                    product_id: productId,
                    nonce: wcSmartUpsell.nonce
                },
                success: function(response) {
                    if (response.success && response.data.products.length > 0) {
                        let html = '';
                        response.data.products.forEach(function(product) {
                            html += '<div class=\"wc-upsell-product\">';
                            html += '<div class=\"wc-upsell-discount-badge\">-' + product.discount + '%</div>';
                            html += '<img src=\"' + product.image + '\" alt=\"' + product.name + '\">';
                            html += '<h3 class=\"wc-upsell-product-name\">' + product.name + '</h3>';
                            html += '<div class=\"wc-upsell-price\">';
                            html += '<span class=\"wc-upsell-regular-price\">' + product.regular_price + '</span>';
                            html += '<span class=\"wc-upsell-discounted-price\">' + product.discounted_price + '</span>';
                            html += '</div>';
                            html += '<button class=\"wc-upsell-add-btn\" data-product-id=\"' + product.id + '\">' + wcSmartUpsell.i18n.add_to_cart + '</button>';
                            html += '</div>';
                        });
                        container.html(html);
                    } else {
                        container.html('<p style=\"text-align:center;padding:40px;\">لا توجد منتجات متاحة حالياً</p>');
                    }
                },
                error: function() {
                    container.html('<p style=\"text-align:center;padding:40px;color:red;\">' + wcSmartUpsell.i18n.error + '</p>');
                }
            });
        }
        
        $(document).on('click', '.wc-upsell-add-btn', function() {
            const btn = $(this);
            const productId = btn.data('product-id');
            
            btn.prop('disabled', true).text(wcSmartUpsell.i18n.loading);
            
            $.ajax({
                url: wcSmartUpsell.ajax_url,
                type: 'POST',
                data: {
                    action: 'add_upsell_to_cart',
                    product_id: productId,
                    nonce: wcSmartUpsell.nonce
                },
                success: function(response) {
                    if (response.success) {
                        btn.text('✓ ' + wcSmartUpsell.i18n.added).css('background', '#2ecc71');
                        $(document.body).trigger('wc_fragment_refresh');
                        setTimeout(function() {
                            btn.prop('disabled', false).text(wcSmartUpsell.i18n.add_to_cart).css('background', '');
                        }, 2000);
                    } else {
                        btn.prop('disabled', false).text(wcSmartUpsell.i18n.add_to_cart);
                        alert(response.data.message);
                    }
                },
                error: function() {
                    btn.prop('disabled', false).text(wcSmartUpsell.i18n.add_to_cart);
                    alert(wcSmartUpsell.i18n.error);
                }
            });
        });
    });
})(jQuery);";
    
    file_put_contents($plugin_dir . 'assets/js/upsell.js', $js_content);
    
    // إنشاء ملف CSS للإدارة
    $admin_css = '.wc-smart-upsell-admin { padding: 20px; }';
    wp_mkdir_p($plugin_dir . 'assets/css');
    file_put_contents($plugin_dir . 'assets/css/admin.css', $admin_css);
    
    flush_rewrite_rules();
}