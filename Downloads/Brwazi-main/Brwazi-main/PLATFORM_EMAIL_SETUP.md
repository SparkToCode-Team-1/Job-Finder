# 📧 دليل إعداد الإيميل لمنصة برواز

## خيارات إعداد الإيميل

### 1️⃣ Gmail (مجاني - الأسهل)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=brwazi.platform@gmail.com
MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx  # App Password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="منصة برويزي"
```

**الخطوات**:

1. إنشاء حساب Gmail جديد: `brwazi.platform@gmail.com`
2. تفعيل 2FA في الحساب
3. إنشاء App Password من [Google Account Settings](https://myaccount.google.com/apppasswords)
4. استخدام App Password في `MAIL_PASSWORD`

### 2️⃣ Mailgun (احترافي - مدفوع)

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.brwazi.com
MAILGUN_SECRET=key-xxxxxxxxxxxxxxxxxxxxxxxx
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="منصة برويزي"
```

### 3️⃣ SendGrid (قوي - مدفوع)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.xxxxxxxxxxxxxxxxxxxxxxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="منصة برويزي"
```

### 4️⃣ SMTP مخصص (إذا عندك سيرفر)

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.brwazi.com
MAIL_PORT=587
MAIL_USERNAME=noreply@brwazi.com
MAIL_PASSWORD=your-strong-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="منصة برويزي"
```

## 📋 قائمة الإيميلات المقترحة للمنصة

| الغرض     | الإيميل المقترح            | الاستخدام             |
| --------- | -------------------------- | --------------------- |
| التحقق    | `noreply@brwazi.com`       | رسائل التحقق والتفعيل |
| الدعم     | `support@brwazi.com`       | خدمة العملاء          |
| الإشعارات | `notifications@brwazi.com` | الإشعارات العامة      |
| الأمان    | `security@brwazi.com`      | تنبيهات الأمان        |
| التسويق   | `marketing@brwazi.com`     | الحملات التسويقية     |
| الإدارة   | `admin@brwazi.com`         | الإدارة الداخلية      |

## 🔧 الإعداد السريع (للبدء)

1. **انسخ هذه الإعدادات في `.env`**:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=YOUR_GMAIL_HERE
MAIL_PASSWORD=YOUR_APP_PASSWORD_HERE
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@brwazi.com"
MAIL_FROM_NAME="منصة برويزي"
```

2. **اختبر الإعدادات**:

```bash
php artisan config:cache
php artisan tinker
>>> Mail::raw('Test email', function($msg) { $msg->to('test@example.com'); });
```

3. **سجل مستخدم جديد وتحقق من الإيميل**

## 🛡️ نصائح الأمان

-   ❌ لا تستخدم كلمة المرور العادية للGmail
-   ✅ استخدم App Password دائماً
-   ✅ احفظ كلمات المرور في مكان آمن
-   ✅ غير كلمات المرور دورياً
-   ✅ راقب استخدام الإيميل

## 📊 مراقبة الرسائل

```bash
# عرض اللوج
tail -f storage/logs/laravel.log

# اختبار الإيميل
php artisan tinker
>>> Auth::user()->sendEmailVerificationNotification();
```

## 🚀 للإنتاج

عند النشر، تأكد من:

-   [ ] إعداد SMTP صحيح
-   [ ] اختبار الإرسال
-   [ ] مراقبة الـ logs
-   [ ] إعداد backup للإيميلات المهمة

---

**آخر تحديث**: سبتمبر 2025  
**المطور**: GitHub Copilot  
**الحالة**: ✅ جاهز للاستخدام
