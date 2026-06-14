# دليل إعداد Ninja Quick Contact Plugin

## 🎯 الإعدادات المطلوبة:

### 📞 Phone (الهاتف)
- **Value**: +966xxxxxxxxx (رقم هاتفك)
- **Color**: #11998e (أخضر)
- **Icon**: fa-phone

### 💬 WhatsApp (واتساب)
- **Value**: 966xxxxxxxxx (بدون +)
- **Message**: "مرحباً! أحتاج للاستفسار عن خدماتكم"
- **Color**: #25D366 (أخضر واتساب الرسمي)
- **Icon**: fa-whatsapp

### 📧 Email (الإيميل)
- **Value**: info@ninja.com.sa
- **Color**: #ff7b7b (أحمر/وردي)
- **Icon**: fa-envelope

### ✈️ Telegram (تليجرام) - اختياري
- **Value**: username (اسم المستخدم)
- **Color**: #0088cc (أزرق تليجرام)
- **Icon**: fa-telegram

### 👤 Facebook (فيسبوك) - اختياري
- **Value**: https://facebook.com/NinjaPage
- **Color**: #1877f2 (أزرق فيسبوك)
- **Icon**: fa-facebook-f

### 📸 Instagram (انستجرام) - اختياري
- **Value**: https://instagram.com/ninja
- **Color**: #E4405F (وردي/أحمر)
- **Icon**: fa-instagram

### 📍 Location (الموقع الجغرافي) - اختياري
- **Value**: https://maps.google.com/?q=your-location
- **Color**: #EA4335 (أحمر خرائط جوجل)
- **Icon**: fa-map-marker-alt

---

## 🎨 نصائح التصميم:

### الألوان الموصى بها:
```
Main Button: #667eea (بنفسجي)
Phone:       #11998e (أخضر فاتح)
WhatsApp:    #25D366 (أخضر واتساب)
Email:       #ff7b7b (أحمر/وردي)
Telegram:    #0088cc (أزرق)
Facebook:    #1877f2 (أزرق فيسبوك)
Instagram:   #E4405F (وردي)
Location:    #EA4335 (أحمر)
```

### الترتيب الموصى به:
1. ☎️ Phone (الأهم)
2. 💬 WhatsApp (الأكثر استخداماً)
3. 📧 Email
4. ✈️ Telegram
5. 👤 Facebook
6. 📸 Instagram
7. 📍 Location

---

## 📊 Analytics Setup:

### تفعيل التتبع:
- ✅ Enable Analytics
- شاهد التقارير في: **Quick Contact** > **Analytics**
- صدّر البيانات بصيغة CSV

---

## 🎯 Pixel Events (اختياري):

### إذا عندك Facebook Pixel:
1. اذهب إلى: **Quick Contact** > **Pixel Events**
2. اضغط **Add Pixel Event**
3. اختر:
   - Platform: **Facebook**
   - Button: **WhatsApp** (مثلاً)
   - Event Name: **Lead**
4. Save

### إذا عندك Google Analytics:
1. اضغط **Add Pixel Event**
2. اختر:
   - Platform: **Google Analytics**
   - Button: **All Buttons**
   - Event Name: **contact_click**
3. Save

---

## ✅ Checklist النهائي:

- [ ] تفعيل البلاجن
- [ ] تفعيل الويدجت (Enable Widget)
- [ ] إضافة رقم الهاتف
- [ ] إضافة رقم الواتساب
- [ ] إضافة الإيميل
- [ ] اختيار موقع الويدجت (Position)
- [ ] اختيار الأنيميشن
- [ ] حفظ الإعدادات (Save Changes)
- [ ] فتح الموقع والتأكد من ظهور الويدجت
- [ ] تجربة الأزرار

---

## 🚀 بعد الإعداد:

1. افتح موقعك من المتصفح
2. شوف الويدجت في الزاوية اليمين/اليسار السفلية
3. جرب اضغط عليها
4. تأكد إن الأزرار شغالة
5. شوف Analytics بعد فترة

---

## 🎨 تخصيص إضافي (اختياري):

### Custom CSS:
إذا عايز تغير الستايل، اذهب لـ Settings > Custom CSS:

```css
/* مثال: تكبير الزر الرئيسي */
.tqc-main-button {
    width: 70px !important;
    height: 70px !important;
}

/* مثال: تغيير الظل */
.tqc-button {
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25) !important;
}
```

---

## ❓ مشاكل شائعة:

### الويدجت مش ظاهر؟
- تأكد إن "Enable Widget" مفعّل
- تأكد إن في أزرار مفعّلة (enabled)
- امسح الكاش (Cache)

### الأزرار مش شغالة؟
- تأكد من البيانات صح (رقم الواتساب بدون +)
- تأكد من الإيميل صحيح
- جرب من متصفح تاني

### Analytics مش بتسجل؟
- تأكد إن "Enable Analytics" مفعّل
- تأكد إن الأزرار اتضغطت فعلاً
- شوف في قاعدة البيانات

---

Made With Love By Ninja 💜
Developed by Hossam Ahmed | ninja.com.sa
