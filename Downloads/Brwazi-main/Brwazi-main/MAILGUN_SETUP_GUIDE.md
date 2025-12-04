# 📧 إعداد Mailgun لمنصة برواز

## 🎯 لماذا Mailgun؟

-   ✅ **موثوقية عالية** - معدل تسليم 99.9%
-   ✅ **سهولة الإعداد** - لا يحتاج 2FA مثل Gmail
-   ✅ **إحصائيات مفصلة** - تتبع الرسائل والفتح والضغط
-   ✅ **دعم فني ممتاز** - 24/7 support
-   ✅ **API قوي** - للتحكم المتقدم
-   ✅ **سعر مناسب** - خطة مجانية تكفي للبداية

## 🔧 خطوات الإعداد

### 1. إنشاء حساب Mailgun:

1. اذهب لـ [mailgun.com](https://www.mailgun.com)
2. سجل حساب جديد
3. تحقق من بريدك الإلكتروني

### 2. إضافة Domain:

1. في لوحة التحكم، اضغط "Add New Domain"
2. أضف: `mg.brwazi.com`
3. اتبع تعليمات DNS Records

### 3. الحصول على المفاتيح:

-   **API Key**: من Settings > API Keys
-   **SMTP Password**: من Settings > SMTP

## ⚙️ الإعدادات في `.env`

```env
MAIL_MAILER=mailgun
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=postmaster@mg.brwazi.com
MAIL_PASSWORD=YOUR_SMTP_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="Brwaz Platform"

MAILGUN_DOMAIN=mg.brwazi.com
MAILGUN_SECRET=key-YOUR_API_KEY
MAILGUN_ENDPOINT=api.mailgun.net
```

## 🌐 إعداد DNS Records

أضف هذه الـ DNS Records في إعدادات الـ Domain:

| Type  | Name              | Value                             |
| ----- | ----------------- | --------------------------------- |
| MX    | mg                | `mxa.mailgun.org` (Priority: 10)  |
| MX    | mg                | `mxb.mailgun.org` (Priority: 10)  |
| TXT   | mg                | `v=spf1 include:mailgun.org ~all` |
| TXT   | k1.\_domainkey.mg | `(من لوحة Mailgun)`               |
| CNAME | email.mg          | `mailgun.org`                     |

## 🎭 البدائل السريعة

### أ) استخدام Sandbox Domain (للاختبار):

```env
MAILGUN_DOMAIN=sandbox-xxxxx.mailgun.org
MAIL_FROM_ADDRESS="postmaster@sandbox-xxxxx.mailgun.org"
```

### ب) استخدام Shared Domain:

```env
MAILGUN_DOMAIN=mg.mailgun.org
MAIL_FROM_ADDRESS="noreply@mg.mailgun.org"
```

## 📊 مميزات Mailgun

### 1. الخطة المجانية:

-   5,000 رسالة شهرياً
-   100 رسالة يومياً للشهر الأول
-   تحليلات وإحصائيات

### 2. التسعير:

-   **Free**: 5K رسالة/شهر
-   **Foundation**: $35/شهر - 50K رسالة
-   **Scale**: $80/شهر - 100K رسالة

### 3. المميزات المتقدمة:

-   Email Validation API
-   Inbox Placement Testing
-   Reputation Monitoring
-   A/B Testing

## 🧪 اختبار الإعداد

```bash
# اختبار الإرسال
php artisan test:email

# اختبار من tinker
php artisan tinker
Mail::raw('Test', function($msg) { $msg->to('test@example.com'); });
```

## 🔐 الأمان والحماية

-   ✅ **DKIM Signing** - تلقائي
-   ✅ **SPF Records** - حماية من الـ spam
-   ✅ **DMARC** - منع انتحال الهوية
-   ✅ **TLS Encryption** - تشفير الاتصال

## 📱 لوحة التحكم

في لوحة Mailgun يمكنك:

-   مراقبة الرسائل المرسلة
-   تتبع معدل الفتح
-   إدارة القوائم البريدية
-   مراجعة الإحصائيات

## 🚀 للبدء السريع:

1. **أنشئ حساب Mailgun**
2. **استخدم Sandbox domain للاختبار**
3. **اختبر الإرسال**
4. **أضف domain مخصص لاحقاً**

---

**حالة النظام**: 🔄 بانتظار إعداد Mailgun  
**آخر تحديث**: اليوم  
**المطور**: GitHub Copilot
