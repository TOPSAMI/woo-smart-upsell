# 🚀 دليل البدء السريع - WooCommerce Smart Upsell

## ⚡ البدء في 5 دقائق

### المتطلبات الأساسية
```bash
✅ Docker & Docker Compose
✅ Git
✅ Make (اختياري لكن مستحسن)
```

### التثبيت السريع

#### الطريقة 1: باستخدام Make (الأسرع)
```bash
# 1. استنساخ المشروع
git clone https://github.com/yourname/woo-smart-upsell.git
cd woo-smart-upsell

# 2. تثبيت كل شيء بأمر واحد!
make install

# 3. افتح المتصفح
# WordPress: http://localhost:8080
# Username: admin
# Password: admin
```

#### الطريقة 2: يدوياً
```bash
# 1. استنساخ المشروع
git clone https://github.com/yourname/woo-smart-upsell.git
cd woo-smart-upsell

# 2. تشغيل Docker
docker-compose up -d

# 3. تثبيت التبعيات
composer install
npm install

# 4. إعداد WordPress
docker-compose exec wpcli wp core install \
  --url=http://localhost:8080 \
  --title="Dev Site" \
  --admin_user=admin \
  --admin_password=admin \
  --admin_email=admin@example.com

# 5. تثبيت WooCommerce
docker-compose exec wpcli wp plugin install woocommerce --activate

# 6. تفعيل الإضافة
docker-compose exec wpcli wp plugin activate woo-smart-upsell
```

---

## 📋 أوامر Make المفيدة

```bash
make help          # عرض جميع الأوامر المتاحة
make start         # تشغيل البيئة
make stop          # إيقاف البيئة
make restart       # إعادة التشغيل
make logs          # عرض السجلات
make test          # تشغيل الاختبارات
make lint          # فحص الكود
make fix           # إصلاح الكود تلقائياً
make build         # بناء للإنتاج
make zip           # إنشاء ملف ZIP
make watch         # مراقبة التغييرات
make clean         # تنظيف البيئة
make create-product # إنشاء منتجات تجريبية
```

---

## 🎯 البدء في التطوير

### 1. إنشاء منتجات تجريبية
```bash
make create-product
```

### 2. مراقبة التغييرات (Hot Reload)
```bash
make watch
```

### 3. فتح المحرر وابدأ التطوير!
```bash
# تعديل الملفات
code .

# الملفات الأساسية:
# - woo-smart-upsell.php (الملف الرئيسي)
# - assets/css/upsell.css (التصميم)
# - assets/js/upsell.js (التفاعل)
```

---

## 🧪 اختبار التطوير

### اختبار PHP
```bash
# تشغيل جميع الاختبارات
make test

# أو يدوياً
vendor/bin/phpunit

# اختبار ملف معين
vendor/bin/phpunit tests/test-upsell.php
```

### اختبار JavaScript
```bash
npm test

# مع التغطية
npm test -- --coverage
```

### فحص الكود
```bash
# فحص شامل
make lint

# فحص PHP فقط
vendor/bin/phpcs

# فحص JavaScript
npm run lint:js

# فحص CSS
npm run lint:css
```

### إصلاح تلقائي
```bash
make fix
```

---

## 📦 البناء والنشر

### بناء للإنتاج
```bash
# بناء وتحسين الملفات
make build

# إنشاء ملف ZIP جاهز للرفع
make zip

# أو كل شيء معاً
make deploy
```

### النشر على WordPress.org
```bash
# 1. تأكد من تحديث الإصدار في:
#    - woo-smart-upsell.php (Version: 1.0.0)
#    - readme.txt (Stable tag: 1.0.0)

# 2. إنشاء tag في Git
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin v1.0.0

# 3. إنشاء حزمة النشر
make deploy

# 4. رفع الملف إلى WordPress.org
```

---

## 🔧 التخصيص والتطوير

### إضافة ميزة جديدة

#### 1. إنشاء Hook جديد
```php
// في woo-smart-upsell.php
public function my_new_feature() {
    do_action('wc_smart_upsell_before_feature');
    
    // الكود الخاص بك
    
    do_action('wc_smart_upsell_after_feature');
}

// السماح للمطورين بالتعديل
$value = apply_filters('wc_smart_upsell_feature_value', $default_value);
```

#### 2. إضافة AJAX Handler
```php
// في __construct()
add_action('wp_ajax_my_action', [$this, 'ajax_my_action']);
add_action('wp_ajax_nopriv_my_action', [$this, 'ajax_my_action']);

// الدالة
public function ajax_my_action() {
    check_ajax_referer('wc_smart_upsell_nonce', 'nonce');
    
    // الكود الخاص بك
    
    wp_send_json_success(['data' => $result]);
}
```

#### 3. تعديل التصميم
```css
/* في assets/css/upsell.css */
.wc-smart-upsell-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    border-radius: 10px;
}
```

#### 4. إضافة JavaScript
```javascript
// في assets/js/upsell.js
function myCustomFunction() {
    // الكود الخاص بك
}

// ربطه بحدث
$(document).on('wc_smart_upsell_loaded', function() {
    myCustomFunction();
});
```

---

## 🐛 استكشاف الأخطاء

### تفعيل وضع التطوير
```php
// في wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
```

### عرض السجلات
```bash
# سجلات WordPress
make logs

# سجلات PHP
tail -f wp-content/debug.log

# سجلات MySQL
docker-compose logs db
```

### مشاكل شائعة

#### المشكلة: الزر لا يظهر
```bash
# 1. تحقق من التفعيل
docker-compose exec wpcli wp plugin list

# 2. تحقق من الإعدادات
docker-compose exec wpcli wp option get wc_smart_upsell_options

# 3. امسح الكاش
docker-compose exec wpcli wp cache flush
```

#### المشكلة: AJAX لا يعمل
```javascript
// افتح Console (F12) في المتصفح
// تحقق من الأخطاء
console.log(wcSmartUpsell);

// اختبار AJAX يدوياً
jQuery.post(wcSmartUpsell.ajax_url, {
    action: 'get_upsell_products',
    product_id: 123,
    nonce: wcSmartUpsell.nonce
}, function(response) {
    console.log(response);
});
```

#### المشكلة: أخطاء CSS/JS
```bash
# إعادة بناء الملفات
npm run build

# مسح الكاش
make restart
```

---

## 📊 قياس الأداء

### اختبار السرعة
```bash
# قياس الأداء
make benchmark

# أو يدوياً
curl -o /dev/null -s -w "Time: %{time_total}s\n" \
  http://localhost:8080/product/test-product/
```

### تحليل الحجم
```bash
# حجم الملفات
du -h assets/css/upsell.css
du -h assets/js/upsell.js

# حجم الحزمة الكاملة
du -sh .
```

### فحص الذاكرة
```php
// إضافة في نهاية الملف الرئيسي
add_action('shutdown', function() {
    echo '<!-- Memory: ' . size_format(memory_get_peak_usage(true)) . ' -->';
});
```

---

## 🤝 المساهمة في المشروع

### 1. Fork المشروع
```bash
# على GitHub، اضغط Fork
# ثم استنسخ نسختك
git clone https://github.com/YOUR-USERNAME/woo-smart-upsell.git
```

### 2. إنشاء Branch جديد
```bash
git checkout -b feature/amazing-feature
```

### 3. التطوير
```bash
# تأكد من اتباع معايير الكود
make lint
make test

# إصلاح أي مشاكل
make fix
```

### 4. Commit والـ Push
```bash
git add .
git commit -m "✨ Add amazing feature"
git push origin feature/amazing-feature
```

### 5. إنشاء Pull Request
- اذهب إلى GitHub
- اضغط "New Pull Request"
- اكتب وصف واضح للتغييرات

### معايير الكود

#### PHP
```php
// ✅ صحيح
public function get_products( $args = [] ) {
    $default = [
        'post_type' => 'product',
        'posts_per_page' => 10,
    ];
    
    return new WP_Query( wp_parse_args( $args, $default ) );
}

// ❌ خاطئ
public function getProducts($args=[]) {
    return new WP_Query($args);
}
```

#### JavaScript
```javascript
// ✅ صحيح
const loadProducts = (productId) => {
    return fetch(wcSmartUpsell.ajax_url, {
        method: 'POST',
        body: formData
    });
};

// ❌ خاطئ
function loadProducts(productId){
    $.ajax({url:ajaxurl,data:{id:productId}})
}
```

#### CSS
```css
/* ✅ صحيح */
.wc-smart-upsell-modal {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ❌ خاطئ */
.modal{display:flex}
```

---

## 📚 موارد إضافية

### التوثيق
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WooCommerce Documentation](https://woocommerce.com/documentation/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

### أدوات مفيدة
- **Query Monitor** - تصحيح أخطاء WordPress
- **Debug Bar** - معلومات تطوير مفصلة
- **WP-CLI** - إدارة WordPress من السطر

### مجتمع
- [WordPress Stack Exchange](https://wordpress.stackexchange.com/)
- [WooCommerce Community](https://woocommerce.com/community/)

---

## 🎓 أمثلة عملية

### مثال 1: تخصيص عدد المنتجات حسب دور المستخدم
```php
add_filter('wc_smart_upsell_max_products', function($max) {
    if (current_user_can('subscriber')) {
        return 3; // 3 منتجات للمشتركين
    }
    if (current_user_can('customer')) {
        return 5; // 5 منتجات للعملاء
    }
    return $max;
});
```

### مثال 2: خصم مخصص للمنتجات المميزة
```php
add_filter('wc_smart_upsell_discount', function($discount, $product_id) {
    $product = wc_get_product($product_id);
    
    if ($product->is_featured()) {
        return 25; // 25% خصم للمنتجات المميزة
    }
    
    return $discount;
}, 10, 2);
```

### مثال 3: إضافة تتبع Google Analytics
```javascript
$(document).on('click', '.wc-upsell-add-btn', function() {
    const productId = $(this).data('product-id');
    
    // تتبع الحدث
    gtag('event', 'upsell_click', {
        'product_id': productId,
        'event_category': 'ecommerce'
    });
});
```

### مثال 4: عرض Upsell في صفحة السلة
```php
add_action('woocommerce_cart_contents', function() {
    $plugin = WC_Smart_Upsell::get_instance();
    
    // عرض منتجات مقترحة في السلة
    echo '<div class="cart-upsell">';
    echo do_shortcode('[wc_smart_upsell max="3"]');
    echo '</div>';
});
```

---

## 🔐 الأمان

### Best Practices
```php
// ✅ استخدم nonce دائماً
check_ajax_referer('wc_smart_upsell_nonce', 'nonce');

// ✅ تنظيف المدخلات
$product_id = absint($_POST['product_id']);
$text = sanitize_text_field($_POST['text']);

// ✅ escape المخرجات
echo esc_html($text);
echo esc_url($url);
echo esc_attr($attr);

// ✅ التحقق من الصلاحيات
if (!current_user_can('manage_woocommerce')) {
    wp_die(__('Unauthorized', 'woo-smart-upsell'));
}
```

---

## 📝 قائمة المراجعة قبل النشر

- [ ] جميع الاختبارات تعمل (`make test`)
- [ ] لا توجد أخطاء في الكود (`make lint`)
- [ ] تم تحديث رقم الإصدار
- [ ] تم تحديث CHANGELOG
- [ ] تم اختبار التوافق مع أحدث WordPress
- [ ] تم اختبار التوافق مع أحدث WooCommerce
- [ ] تم تحسين الملفات (`make build`)
- [ ] تم اختبار على متصفحات مختلفة
- [ ] تم اختبار على أجهزة مختلفة
- [ ] تم مراجعة الأمان
- [ ] تم تحديث التوثيق
- [ ] تم إنشاء backup

---

## 🎉 مبروك!

أنت الآن جاهز لتطوير إضافة WooCommerce Smart Upsell! 

**التالي:**
- جرّب إنشاء ميزة جديدة
- شارك مساهماتك
- ساعد الآخرين في المجتمع

**أسئلة؟**
- افتح Issue على GitHub
- انضم إلى المناقشات
- راجع التوثيق

---

**صنع بـ ❤️ للمطورين العرب**