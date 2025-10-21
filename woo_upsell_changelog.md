# Changelog

جميع التغييرات المهمة في المشروع سيتم توثيقها في هذا الملف.

التنسيق مبني على [Keep a Changelog](https://keepachangelog.com/ar/1.0.0/),
وهذا المشروع يتبع [Semantic Versioning](https://semver.org/lang/ar/).

## [Unreleased]

### مخطط له
- دعم المنتجات المتغيرة (Variable Products)
- اختيار المنتجات يدوياً من لوحة التحكم
- تكامل مع WooCommerce Analytics
- A/B Testing للعروض المختلفة
- إحصائيات تفصيلية للمبيعات
- دعم القسائم التلقائية
- تصميمات Modal متعددة
- دعم كامل لـ REST API

## [1.0.0] - 2025-10-21

### ✨ الإصدار الأول

#### Added
- 🎨 عرض منتجات Upsell بتصميم Modal عصري وجذاب
- ⚡ نظام AJAX سريع وآمن بدون إعادة تحميل الصفحة
- 💾 نظام Cache ذكي باستخدام WordPress Transients
- 🎯 3 طرق مختلفة لاختيار المنتجات:
  - Related Products (المنتجات المرتبطة)
  - Same Category (نفس التصنيف)
  - Manual Selection (الاختيار اليدوي - قريباً)
- 💰 نظام عرض خصومات قابل للتخصيص
- 📱 تصميم متجاوب بالكامل (Responsive)
- 🌍 دعم كامل للترجمة وRTL
- ⚙️ لوحة إعدادات سهلة الاستخدام
- 🔒 أمان عالي مع Nonce Verification
- 🚀 أداء محسّن (أقل من 5KB إجمالي)
- 📊 تأثيرات حركية سلسة (CSS Animations)
- 🎨 دعم Tailwind CSS patterns
- 🔧 Hooks و Filters للتخصيص
- 📝 توثيق شامل بالعربية

#### Security
- إضافة Nonce verification لجميع طلبات AJAX
- Data sanitization و validation شامل
- Output escaping لجميع المخرجات
- Capability checks للصلاحيات
- حماية من SQL Injection

#### Performance
- استخدام Object Cache
- Lazy Loading للصور
- CSS و JS محسّنين ومضغوطين
- Database queries محسّنة
- أقل من 100ms وقت تحميل

---

# Contributing Guide

مرحباً بك! نحن سعداء بمساهمتك في تطوير WooCommerce Smart Upsell 🎉

## 📋 جدول المحتويات

- [قواعد السلوك](#قواعد-السلوك)
- [كيف يمكنني المساهمة؟](#كيف-يمكنني-المساهمة)
- [إعداد بيئة التطوير](#إعداد-بيئة-التطوير)
- [عملية التطوير](#عملية-التطوير)
- [معايير الكود](#معايير-الكود)
- [كتابة الاختبارات](#كتابة-الاختبارات)
- [إرسال Pull Request](#إرسال-pull-request)

---

## 🤝 قواعد السلوك

### تعهدنا

نحن كمساهمين ومشرفين نتعهد بجعل المشاركة في مشروعنا تجربة خالية من المضايقات للجميع، بغض النظر عن العمر أو الجنس أو الهوية أو التوجه أو الإعاقة أو المظهر أو العرق أو الدين.

### معاييرنا

أمثلة على السلوك المقبول:
- ✅ استخدام لغة ترحيبية وشاملة
- ✅ احترام وجهات النظر المختلفة
- ✅ قبول النقد البناء بلطف
- ✅ التركيز على ما هو أفضل للمجتمع
- ✅ إظهار التعاطف مع الأعضاء الآخرين

أمثلة على السلوك غير المقبول:
- ❌ استخدام لغة أو صور جنسية
- ❌ التعليقات المسيئة أو الشخصية
- ❌ المضايقة العامة أو الخاصة
- ❌ نشر معلومات خاصة بالآخرين
- ❌ السلوك غير المهني

---

## 💡 كيف يمكنني المساهمة؟

### 🐛 الإبلاغ عن الأخطاء

قبل إنشاء تقرير خطأ:
1. **تحقق من قائمة الأخطاء الحالية** - ربما تم الإبلاغ عنه مسبقاً
2. **حدث المشكلة** - تأكد أنها ليست مشكلة في بيئتك
3. **جرب آخر إصدار** - ربما تم إصلاحها

عند إنشاء تقرير خطأ، يرجى تضمين:
```markdown
**وصف الخطأ:**
وصف واضح ومختصر للخطأ

**خطوات إعادة الإنتاج:**
1. اذهب إلى '...'
2. اضغط على '....'
3. انتقل إلى '....'
4. لاحظ الخطأ

**السلوك المتوقع:**
وصف واضح لما كنت تتوقع حدوثه

**لقطات الشاشة:**
إذا كان ذلك مناسباً، أضف لقطات شاشة

**البيئة:**
- الإصدار: [مثل: 1.0.0]
- WordPress: [مثل: 6.4]
- WooCommerce: [مثل: 8.5]
- PHP: [مثل: 8.1]
- المتصفح: [مثل: Chrome 120]

**سياق إضافي:**
أي معلومات أخرى عن المشكلة
```

### ✨ اقتراح ميزات جديدة

قبل اقتراح ميزة:
1. **تحقق من الميزات المقترحة** - ربما تم اقتراحها مسبقاً
2. **راجع خارطة الطريق** - ربما تكون مخططة بالفعل

عند اقتراح ميزة، يرجى تضمين:
```markdown
**هل اقتراحك مرتبط بمشكلة؟**
وصف واضح للمشكلة. مثل: أشعر بالإحباط عندما [...]

**صف الحل الذي تريده:**
وصف واضح ومختصر لما تريد حدوثه

**صف البدائل التي فكرت فيها:**
وصف واضح لأي حلول أو ميزات بديلة فكرت فيها

**سياق إضافي:**
أضف أي سياق أو لقطات شاشة حول الميزة المقترحة
```

### 📝 تحسين التوثيق

التوثيق الجيد مهم جداً! يمكنك المساعدة في:
- إصلاح الأخطاء الإملائية
- توضيح التعليمات
- إضافة أمثلة
- ترجمة التوثيق
- إضافة لقطات شاشة

### 💻 كتابة الكود

انظر [عملية التطوير](#عملية-التطوير) أدناه.

---

## 🛠️ إعداد بيئة التطوير

### المتطلبات

```bash
# الأساسية
✅ Git
✅ Docker & Docker Compose
✅ PHP 7.4+ (للاختبارات المحلية)
✅ Node.js 18+ & npm
✅ Composer

# اختيارية لكن مستحسنة
✅ Make
✅ VS Code مع ملحقات WordPress/PHP
```

### التثبيت

```bash
# 1. Fork المشروع على GitHub
# 2. استنسخ Fork الخاص بك
git clone https://github.com/YOUR-USERNAME/woo-smart-upsell.git
cd woo-smart-upsell

# 3. أضف المستودع الأصلي كـ upstream
git remote add upstream https://github.com/ORIGINAL-OWNER/woo-smart-upsell.git

# 4. ثبت البيئة
make install

# 5. تحقق أن كل شيء يعمل
make test
```

---

## 🔄 عملية التطوير

### 1. إنشاء Branch جديد

```bash
# احصل على آخر التحديثات
git checkout main
git pull upstream main

# أنشئ branch جديد
git checkout -b feature/your-feature-name
# أو
git checkout -b fix/your-bug-fix
```

### 2. قم بالتطوير

```bash
# شغّل وضع المراقبة
make watch

# طوّر الميزة
# الملفات الرئيسية:
# - woo-smart-upsell.php
# - assets/css/upsell.css
# - assets/js/upsell.js
```

### 3. اختبر تغييراتك

```bash
# تشغيل الاختبارات
make test

# فحص الكود
make lint

# إصلاح المشاكل
make fix
```

### 4. Commit التغييرات

نستخدم [Conventional Commits](https://www.conventionalcommits.org/):

```bash
# أمثلة على الـ commits الجيدة:
git commit -m "feat: add custom discount per product"
git commit -m "fix: resolve AJAX timeout issue"
git commit -m "docs: update installation guide"
git commit -m "style: format code according to WPCS"
git commit -m "refactor: optimize database queries"
git commit -m "test: add unit tests for upsell products"
git commit -m "chore: update dependencies"

# البادئات المستخدمة:
# feat:     ميزة جديدة
# fix:      إصلاح خطأ
# docs:     تحديث التوثيق
# style:    تنسيق الكود (لا يؤثر على المنطق)
# refactor: إعادة هيكلة بدون تغيير الوظائف
# perf:     تحسين الأداء
# test:     إضافة أو تعديل الاختبارات
# chore:    مهام صيانة
```

---

## 📏 معايير الكود

### PHP Standards

نتبع [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/):

```php
<?php
/**
 * مثال على كود PHP صحيح
 */

// ✅ المسافات والتنسيق
class WC_Smart_Upsell_Feature {
    
    /**
     * Property description
     *
     * @var string
     */
    private $property;
    
    /**
     * Constructor
     *
     * @param array $args Arguments.
     */
    public function __construct( $args = [] ) {
        $this->property = isset( $args['property'] ) ? $args['property'] : 'default';
    }
    
    /**
     * Method description
     *
     * @param  int    $id      Product ID.
     * @param  string $context Context.
     * @return array           Results.
     */
    public function get_data( $id, $context = 'view' ) {
        // التحقق من المدخلات
        $id = absint( $id );
        $context = sanitize_key( $context );
        
        // المنطق
        $data = get_post_meta( $id, '_custom_data', true );
        
        // إرجاع آمن
        return apply_filters( 'wc_smart_upsell_data', $data, $id, $context );
    }
}

// ✅ استخدام مسافات، ليس tabs
// ✅ مسافة بعد الأقواس وقبل الأقواس المغلقة
// ✅ استخدام single quotes إلا عند الحاجة
// ✅ التوثيق الكامل لجميع الوظائف
```

### JavaScript Standards

نتبع [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/):

```javascript
/**
 * مثال على كود JavaScript صحيح
 */

// ✅ استخدام const و let
const wcSmartUpsell = {
    
    /**
     * Initialize
     */
    init() {
        this.bindEvents();
        this.loadProducts();
    },
    
    /**
     * Bind events
     */
    bindEvents() {
        $( document ).on( 'click', '.upsell-btn', this.handleClick.bind( this ) );
    },
    
    /**
     * Handle button click
     *
     * @param {Event} e Click event
     */
    handleClick( e ) {
        e.preventDefault();
        
        const $btn = $( e.currentTarget );
        const productId = $btn.data( 'product-id' );
        
        this.addToCart( productId );
    },
    
    /**
     * Add product to cart
     *
     * @param {number} productId Product ID
     * @return {Promise} AJAX promise
     */
    addToCart( productId ) {
        return $.ajax( {
            url: wcSmartUpsell.ajax_url,
            type: 'POST',
            data: {
                action: 'add_upsell_to_cart',
                product_id: productId,
                nonce: wcSmartUpsell.nonce
            }
        } );
    }
};

// ✅ استخدام camelCase للمتغيرات
// ✅ استخدام const/let بدلاً من var
// ✅ توثيق الوظائف بـ JSDoc
// ✅ استخدام arrow functions عند المناسب
```

### CSS Standards

```css
/**
 * مثال على كود CSS صحيح
 */

/* ✅ ترتيب الخصائص أبجدياً */
.wc-smart-upsell-modal {
    align-items: center;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    height: 100%;
    justify-content: center;
    left: 0;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 999999;
}

/* ✅ استخدام BEM naming */
.wc-smart-upsell__button--primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    color: #fff;
    padding: 15px 30px;
}

/* ✅ Media queries في النهاية */
@media (max-width: 768px) {
    .wc-smart-upsell-modal {
        padding: 10px;
    }
}

/* ✅ استخدام متغيرات CSS */
:root {
    --wc-upsell-primary: #667eea;
    --wc-upsell-secondary: #764ba2;
}
```

---

## 🧪 كتابة الاختبارات

### اختبارات PHP (PHPUnit)

```php
<?php
/**
 * Test class example
 */
class Test_Upsell_Feature extends WP_UnitTestCase {
    
    private $plugin;
    
    public function setUp(): void {
        parent::setUp();
        $this->plugin = WC_Smart_Upsell::get_instance();
    }
    
    /**
     * Test feature functionality
     */
    public function test_feature_works() {
        // Arrange
        $product_id = $this->create_test_product();
        
        // Act
        $result = $this->plugin->get_upsell_products( $product_id );
        
        // Assert
        $this->assertIsArray( $result );
        $this->assertNotEmpty( $result );
    }
    
    /**
     * Test error handling
     */
    public function test_invalid_product_id() {
        $this->expectException( Exception::class );
        $this->plugin->get_upsell_products( -1 );
    }
    
    private function create_test_product() {
        $product = new WC_Product_Simple();
        $product->set_name( 'Test Product' );
        $product->set_regular_price( '100' );
        return $product->save();
    }
}
```

### اختبارات JavaScript (Jest)

```javascript
/**
 * Test example
 */
describe( 'WC Smart Upsell', () => {
    
    beforeEach( () => {
        // Setup
    } );
    
    test( 'should load products', async () => {
        // Arrange
        const productId = 123;
        
        // Act
        const products = await wcSmartUpsell.loadProducts( productId );
        
        // Assert
        expect( products ).toBeDefined();
        expect( products.length ).toBeGreaterThan( 0 );
    } );
    
    test( 'should handle errors', async () => {
        // Arrange
        const invalidId = -1;
        
        // Act & Assert
        await expect( 
            wcSmartUpsell.loadProducts( invalidId ) 
        ).rejects.toThrow();
    } );
} );
```

---

## 📤 إرسال Pull Request

### قبل الإرسال

تأكد من:
- [ ] جميع الاختبارات تعمل: `make test`
- [ ] لا توجد أخطاء في الكود: `make lint`
- [ ] تم تحديث التوثيق إذا لزم الأمر
- [ ] تم إضافة اختبارات للميزات الجديدة
- [ ] الـ commits منظمة ومفهومة

### عملية الإرسال

```bash
# 1. تأكد أن branch الخاص بك محدث
git checkout main
git pull upstream main
git checkout your-branch
git rebase main

# 2. Push إلى Fork الخاص بك
git push origin your-branch

# 3. اذهب إلى GitHub وافتح Pull Request
```

### قالب Pull Request

```markdown
## Description
وصف واضح للتغييرات التي قمت بها

## Motivation and Context
لماذا هذا التغيير مطلوب؟ ما المشكلة التي يحلها؟

## How Has This Been Tested?
صف الاختبارات التي قمت بها للتحقق من تغييراتك

## Types of changes
- [ ] Bug fix (تغيير لا يكسر الوظائف الحالية ويصلح مشكلة)
- [ ] New feature (تغيير يضيف وظيفة جديدة)
- [ ] Breaking change (إصلاح أو ميزة تسبب عدم عمل الوظائف الحالية)

## Checklist:
- [ ] تم اختبار الكود
- [ ] تم فحص الكود بـ lint
- [ ] تم تحديث التوثيق
- [ ] تمت إضافة اختبارات
- [ ] الـ commits منظمة
- [ ] تم التحديث من main

## Screenshots (إذا كان مناسباً):
أضف لقطات شاشة هنا
```

---

## 🏷️ إرشادات الإصدارات

نتبع [Semantic Versioning](https://semver.org/):

- **MAJOR** (1.0.0): تغييرات غير متوافقة مع الإصدارات السابقة
- **MINOR** (0.1.0): إضافة وظائف جديدة متوافقة
- **PATCH** (0.0.1): إصلاحات أخطاء متوافقة

### أمثلة:

```
1.0.0 → 1.0.1  (إصلاح خطأ)
1.0.1 → 1.1.0  (ميزة جديدة)
1.1.0 → 2.0.0  (تغيير كبير)
```

---

## 🎯 أولويات التطوير

### High Priority (عالي)
- 🐛 إصلاح الأخطاء الحرجة
- 🔒 مشاكل الأمان
- 📱 مشاكل التوافق
- ⚡ مشاكل الأداء

### Medium Priority (متوسط)
- ✨ ميزات جديدة مطلوبة
- 📚 تحسين التوثيق
- 🧪 إضافة اختبارات
- ♿ تحسينات الوصول

### Low Priority (منخفض)
- 🎨 تحسينات التصميم
- 🔧 Refactoring
- 📝 تحديثات صغيرة

---

## 💬 قنوات التواصل

### للأسئلة والمساعدة:
- 💬 [GitHub Discussions](https://github.com/yourname/woo-smart-upsell/discussions)
- 🐛 [GitHub Issues](https://github.com/yourname/woo-smart-upsell/issues)

### للمناقشات:
- 📧 Email: support@example.com
- 💬 Discord: قريباً
- 🐦 Twitter: @yourhandle

---

## 🌟 المساهمون

شكراً لجميع المساهمين الرائعين! ❤️

<a href="https://github.com/yourname/woo-smart-upsell/graphs/contributors">
  <img src="https://contrib.rocks/image?repo=yourname/woo-smart-upsell" />
</a>

---

## 📜 الترخيص

بمساهمتك، توافق على أن مساهماتك ستكون مرخصة تحت نفس ترخيص المشروع (GPL v2 or later).

---

## 🎓 موارد التعلم

### WordPress Development
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WordPress APIs](https://codex.wordpress.org/WordPress_APIs)

### WooCommerce Development
- [WooCommerce Documentation](https://woocommerce.com/document/create-a-plugin/)
- [WooCommerce Code Reference](https://woocommerce.github.io/code-reference/)
- [WooCommerce Hooks Reference](https://woocommerce.com/documentation/plugins/woocommerce/woocommerce-hooks-reference/)

### Testing
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [WordPress PHPUnit](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)
- [Jest Documentation](https://jestjs.io/docs/getting-started)

### Tools
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards)
- [ESLint](https://eslint.org/)

---

## 📝 أمثلة على المساهمات

### مثال 1: إصلاح خطأ

```bash
# 1. إنشاء branch
git checkout -b fix/modal-not-closing

# 2. إصلاح الخطأ
# تعديل assets/js/upsell.js

# 3. إضافة اختبار
# إضافة اختبار في tests/test-modal.php

# 4. Commit
git commit -m "fix: resolve modal not closing on overlay click"

# 5. Push والـ PR
git push origin fix/modal-not-closing
```

### مثال 2: إضافة ميزة

```bash
# 1. إنشاء branch
git checkout -b feature/custom-button-text

# 2. تطوير الميزة
# تعديل الملفات الضرورية

# 3. إضافة الاختبارات
# إضافة اختبارات في tests/

# 4. تحديث التوثيق
# تحديث README.md

# 5. Commit
git commit -m "feat: add option for custom button text"

# 6. Push والـ PR
git push origin feature/custom-button-text
```

### مثال 3: تحسين الأداء

```bash
# 1. إنشاء branch
git checkout -b perf/optimize-queries

# 2. تحسين الكود
# تحسين database queries

# 3. قياس الأداء
make benchmark

# 4. Commit
git commit -m "perf: optimize product query performance"

# 5. Push والـ PR
git push origin perf/optimize-queries
```

---

## 🙏 شكر خاص

شكراً لك على اهتمامك بالمساهمة في WooCommerce Smart Upsell! 

مساهماتك تساعد في جعل هذا المشروع أفضل للجميع. 

**كل مساهمة مهمة، مهما كانت صغيرة!** 🌟

---

## ❓ FAQ للمساهمين

### س: هل يجب أن أكون خبيراً للمساهمة؟
**ج:** لا! نرحب بالمساهمات من جميع المستويات. يمكنك البدء بإصلاح الأخطاء الإملائية أو تحسين التوثيق.

### س: كم من الوقت يستغرق مراجعة PR الخاص بي؟
**ج:** نحاول المراجعة خلال 48 ساعة. قد يستغرق الأمر وقتاً أطول للتغييرات الكبيرة.

### س: ماذا لو رُفض PR الخاص بي؟
**ج:** لا تقلق! سنوضح الأسباب ونساعدك على تحسينه. الرفض ليس نهاية الطريق.

### س: هل يمكنني العمل على أكثر من ميزة في نفس الوقت؟
**ج:** نعم، لكن استخدم branches منفصلة لكل ميزة.

### س: كيف أبقى محدثاً مع التغييرات؟
**ج:** اتبع المشروع على GitHub، وانضم إلى قنوات التواصل، واقرأ CHANGELOG بانتظام.

---

**مساهمة سعيدة! 🚀**