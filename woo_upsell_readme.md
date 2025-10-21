# 📦 WooCommerce Smart Upsell - دليل التثبيت والاستخدام

## 🚀 طريقة التثبيت

### الطريقة 1: التثبيت اليدوي

1. **إنشاء مجلد الإضافة:**
   ```
   wp-content/plugins/woo-smart-upsell/
   ```

2. **حفظ الملفات:**
   - انسخ كود PHP الرئيسي وضعه في:
     ```
     woo-smart-upsell/woo-smart-upsell.php
     ```

3. **تفعيل الإضافة:**
   - اذهب إلى: `لوحة التحكم > إضافات > الإضافات المنصبة`
   - ابحث عن "WooCommerce Smart Upsell"
   - اضغط على "تفعيل"

4. **التحقق من الملفات:**
   - بعد التفعيل، سيتم إنشاء المجلدات والملفات تلقائياً:
     ```
     woo-smart-upsell/
     ├── woo-smart-upsell.php
     └── assets/
         ├── css/
         │   ├── upsell.css
         │   └── admin.css
         └── js/
             └── upsell.js
     ```

### الطريقة 2: رفع كملف ZIP

1. ضع جميع الملفات في مجلد `woo-smart-upsell`
2. اضغط المجلد كملف ZIP
3. اذهب إلى: `لوحة التحكم > إضافات > أضف جديد > رفع إضافة`
4. ارفع ملف ZIP وفعّل الإضافة

---

## ⚙️ الإعدادات

### الوصول إلى صفحة الإعدادات:
```
لوحة التحكم > WooCommerce > Smart Upsell
```

### الخيارات المتاحة:

#### 1. **تفعيل Upsell** (Enable Upsell)
- ✅ مفعّل: عرض عروض Upsell في صفحات المنتجات
- ❌ معطّل: إخفاء الميزة تماماً

#### 2. **طريقة Upsell** (Upsell Method)
- **Related Products**: عرض المنتجات المرتبطة التي حددتها في WooCommerce
- **Same Category**: عرض منتجات من نفس التصنيف
- **Manual Selection**: (للإصدارات المستقبلية) اختيار يدوي

#### 3. **عدد المنتجات** (Max Products)
- الحد الأدنى: 1 منتج
- الحد الأقصى: 10 منتجات
- الافتراضي: 3 منتجات

#### 4. **نسبة الخصم** (Discount Percentage)
- من 0% إلى 100%
- الافتراضي: 10%
- **ملاحظة:** هذا خصم عرض فقط، السعر الفعلي يبقى كما هو

---

## 📱 كيفية الاستخدام

### للزوار:

1. **زيارة صفحة منتج**
2. **النقر على زر:** "🎁 View Special Offers"
3. **عرض المنتجات المقترحة** في نافذة منبثقة جميلة
4. **إضافة المنتجات للسلة** مباشرة

### لأصحاب المتاجر:

#### إعداد المنتجات المرتبطة (Related Products):

1. اذهب إلى: `المنتجات > تحرير منتج`
2. انتقل إلى تبويب: `Linked Products`
3. في قسم `Upsells`، أضف المنتجات التي تريد عرضها
4. احفظ التغييرات

#### تحسين الأداء:

```php
// إضافة في wp-config.php لتفعيل Object Cache
define('WP_CACHE', true);
```

---

## 🎨 التخصيص

### تغيير الألوان:

عدّل ملف `assets/css/upsell.css`:

```css
/* تغيير لون الزر الرئيسي */
.wc-smart-upsell-trigger {
    background: linear-gradient(135deg, #YOUR_COLOR1 0%, #YOUR_COLOR2 100%);
}

/* تغيير لون الهيدر */
.wc-smart-upsell-header {
    background: linear-gradient(135deg, #YOUR_COLOR1 0%, #YOUR_COLOR2 100%);
}
```

### تغيير النصوص:

الإضافة تدعم الترجمة، يمكنك إنشاء ملف ترجمة في:
```
woo-smart-upsell/languages/woo-smart-upsell-ar.po
```

---

## 🔧 الأكواد المخصصة (Hooks & Filters)

### إضافة منتجات مخصصة للـ Upsell:

```php
add_filter('wc_smart_upsell_products', function($products, $product_id) {
    // أضف منطقك المخصص هنا
    return $products;
}, 10, 2);
```

### تغيير عدد المنتجات برمجياً:

```php
add_filter('wc_smart_upsell_max_products', function($max) {
    return 5; // عرض 5 منتجات
});
```

### تخصيص نسبة الخصم حسب المنتج:

```php
add_filter('wc_smart_upsell_discount', function($discount, $product_id) {
    // منتجات معينة خصم 20%
    if (in_array($product_id, [123, 456, 789])) {
        return 20;
    }
    return $discount;
}, 10, 2);
```

---

## 🚀 تحسين الأداء

### 1. استخدام CDN:
```php
// إضافة في functions.php
add_filter('wc_smart_upsell_use_cdn', '__return_true');
```

### 2. زيادة وقت الكاش:
```php
// تغيير من ساعة إلى 6 ساعات
add_filter('wc_smart_upsell_cache_time', function() {
    return 6 * HOUR_IN_SECONDS;
});
```

### 3. Lazy Loading للصور:
الإضافة تستخدم صور Medium size افتراضياً لتحسين الأداء

---

## 🔍 استكشاف الأخطاء

### المشكلة: الزر لا يظهر
**الحل:**
1. تأكد من تفعيل الإضافة
2. تحقق من الإعدادات: "Enable Upsell" مفعّل
3. امسح الكاش (Cache)

### المشكلة: المنتجات لا تظهر
**الحل:**
1. تأكد من وجود منتجات في المخزون
2. أضف منتجات مرتبطة (Upsells) في إعدادات المنتج
3. غيّر طريقة Upsell إلى "Same Category"

### المشكلة: بطء في التحميل
**الحل:**
1. فعّل Object Cache
2. استخدم CDN للصور
3. قلل عدد المنتجات المعروضة

### المشكلة: AJAX لا يعمل
**الحل:**
1. تأكد من تفعيل JavaScript في المتصفح
2. تحقق من Console للأخطاء (F12)
3. تأكد من عدم وجود تعارض مع إضافات أخرى

---

## 📊 إحصائيات الأداء

### معايير الأداء:
- ⚡ **حجم CSS:** ~3 KB (مضغوط)
- ⚡ **حجم JS:** ~2 KB (مضغوط)
- ⚡ **وقت التحميل:** أقل من 100ms
- ⚡ **استهلاك الذاكرة:** أقل من 2 MB

### اختبار السرعة:
```javascript
// في Console المتصفح
console.time('Upsell Load');
// افتح المنتج واضغط على زر Upsell
console.timeEnd('Upsell Load');
```

---

## 🛡️ الأمان

### الميزات الأمنية:
- ✅ Nonce verification لجميع طلبات AJAX
- ✅ Data sanitization و validation
- ✅ Escaping لجميع المخرجات
- ✅ Capability checks للإدارة
- ✅ حماية من SQL Injection

---

## 🔄 التحديثات المستقبلية

### الميزات القادمة (v1.1.0):
- [ ] اختيار المنتجات يدوياً من الإدارة
- [ ] إحصائيات تفصيلية للمبيعات
- [ ] دعم المنتجات المتغيرة (Variable Products)
- [ ] تكامل مع WooCommerce Analytics
- [ ] تصميمات جاهزة متعددة للـ Modal
- [ ] A/B Testing للعروض
- [ ] دعم القسائم التلقائية
- [ ] إشعارات Push للعروض

---

## 📞 الدعم والمساعدة

### الموارد:
- 📚 **التوثيق الكامل:** قريباً
- 💬 **المنتدى:** قريباً
- 🐛 **الإبلاغ عن خلل:** GitHub Issues

### المتطلبات التقنية:
- WordPress 6.0+
- WooCommerce 7.0+
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+

---

## 📄 الترخيص

هذه الإضافة مرخصة تحت **GPL v2 or later**

---

## 🌟 تقييم الإضافة

إذا أعجبتك الإضافة:
- ⭐ قيّمها 5 نجوم
- 📢 شاركها مع أصدقائك
- 💡 اقترح ميزات جديدة

---

**تم التطوير بـ ❤️ للمجتمع العربي**