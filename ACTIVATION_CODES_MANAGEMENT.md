# 🔐 نظام التفعيل - دليل الإدارة

## 📋 نظرة عامة

تم إزالة الواجهة الرسومية لإنشاء الأكواد. الأكواد يتم إدارتها بالكامل من **قاعدة البيانات** (phpMyAdmin) أو من خلال:

1. **توليد عشوائي** - زر واحد في لوحة التحكم
2. **إضافة يدوية** - من phpMyAdmin مباشرة
3. **حذف** - من لوحة التحكم

---

## 📊 جداول قاعدة البيانات

### جدول `activation_codes` - الأكواد الأساسية

| الحقل | النوع | الوصف |
|-------|-------|-------|
| `id` | INT | معرف الكود |
| `code` | VARCHAR | الكود الفريد (مثل: DEMO2025ABC123) |
| `days_valid` | INT | عدد الأيام المحدد للكود |
| `is_used` | BOOLEAN | هل تم تفعيل الكود؟ |
| `description` | TEXT | وصف الكود (اختياري) |
| `created_at` | TIMESTAMP | تاريخ الإنشاء |
| `updated_at` | TIMESTAMP | تاريخ التحديث |

### جدول `activation_licenses` - التفعيلات النشطة

| الحقل | النوع | الوصف |
|-------|-------|-------|
| `id` | INT | معرف الترخيص |
| `code_id` | INT | معرف الكود المرتبط |
| `activated_at` | DATETIME | تاريخ ووقت التفعيل |
| `expires_at` | DATETIME | تاريخ ووقت انتهاء الصلاحية |
| `is_active` | BOOLEAN | هل الترخيص نشط حالياً؟ |
| `created_at` | TIMESTAMP | تاريخ الإنشاء |
| `updated_at` | TIMESTAMP | تاريخ التحديث |

---

## 🛠️ كيفية إضافة كود جديد يدوياً من phpMyAdmin

### الخطوة 1: فتح phpMyAdmin

1. اذهب إلى: `http://localhost/phpmyadmin`
2. اختر قاعدة البيانات الخاصة بك

### الخطوة 2: إدراج في جدول `activation_codes`

```sql
INSERT INTO activation_codes (code, days_valid, is_used, description) 
VALUES ('YOUR_CODE_HERE', 30, false, 'وصف الكود');
```

**مثال:**
```sql
INSERT INTO activation_codes (code, days_valid, is_used, description) 
VALUES ('CLIENT2025PREMIUM', 365, false, 'اشتراك سنوي للعميل أحمد');
```

---

## ⏳ كيفية تفعيل كود يدوياً

### إذا أردت تفعيل كود من قاعدة البيانات:

#### الخطوة 1: احصل على معرف الكود
```sql
SELECT id FROM activation_codes WHERE code = 'YOUR_CODE_HERE';
```

#### الخطوة 2: أدرج سجل في جدول `activation_licenses`

```sql
INSERT INTO activation_licenses (code_id, activated_at, expires_at, is_active) 
VALUES (
    1, 
    NOW(), 
    DATE_ADD(NOW(), INTERVAL 30 DAY), 
    true
);
```

**شرح القيم:**
- `code_id`: معرف الكود من الخطوة 1
- `activated_at`: التاريخ الحالي (NOW())
- `expires_at`: التاريخ الحالي + عدد الأيام
- `is_active`: true للتفعيل الفوري

#### الخطوة 3: حدّث حالة الكود

```sql
UPDATE activation_codes SET is_used = true WHERE code = 'YOUR_CODE_HERE';
```

---

## 🎯 أمثلة عملية

### مثال 1: إضافة كود 3 أيام

```sql
INSERT INTO activation_codes (code, days_valid, is_used, description) 
VALUES ('TRIAL3DAYS', 3, false, 'فترة تجريبية 3 أيام');
```

### مثال 2: تفعيل الكود السابق الآن

```sql
-- 1. الحصول على معرف الكود
SELECT id FROM activation_codes WHERE code = 'TRIAL3DAYS';
-- سيظهر: id = 10 (مثلاً)

-- 2. إضافة الترخيص
INSERT INTO activation_licenses (code_id, activated_at, expires_at, is_active) 
VALUES (10, NOW(), DATE_ADD(NOW(), INTERVAL 3 DAY), true);

-- 3. تحديث حالة الكود
UPDATE activation_codes SET is_used = true WHERE code = 'TRIAL3DAYS';
```

### مثال 3: إضافة كود سنة كاملة

```sql
INSERT INTO activation_codes (code, days_valid, is_used, description) 
VALUES ('YEARLY_SUBSCRIPTION', 365, false, 'اشتراك سنوي كامل');
```

---

## 🔄 تجديد الصلاحية

### لتجديد كود منتهي الصلاحية:

```sql
UPDATE activation_licenses 
SET expires_at = DATE_ADD(NOW(), INTERVAL 30 DAY), is_active = true 
WHERE code_id = (SELECT id FROM activation_codes WHERE code = 'YOUR_CODE_HERE');
```

---

## ❌ إنهاء الصلاحية

### لإيقاف كود:

```sql
UPDATE activation_licenses 
SET is_active = false 
WHERE code_id = (SELECT id FROM activation_codes WHERE code = 'YOUR_CODE_HERE');
```

---

## 📱 لوحة التحكم

### ما يمكنك فعله من `/manager/activation-codes`:

✅ **عرض جميع الأكواد** - مع حالتها وعدد الأيام  
✅ **عرض الترخيص الحالي** - الكود النشط والأيام المتبقية  
✅ **توليد كود عشوائي** - زر سريع  
✅ **حذف كود** - إزالة أكواد قديمة  
✅ **إحصائيات** - إجمالي الأكواد والمستخدمة والمتاحة

### ما لا يمكنك فعله من اللوحة:

❌ **إنشاء كود مخصص**  
❌ **تعديل عدد الأيام**  
❌ **تفعيل كود مباشرة**

---

## 💡 نصائح أمان

1. **استخدم أكواداً قوية** - تجنب الأكواد الضعيفة
   - ❌ سيء: `123`, `ABC`
   - ✅ جيد: `CLIENT2025XYZ789`

2. **احتفظ بسجل** - وثّق الأكواد والعملاء في جدول منفصل:
   ```sql
   CREATE TABLE code_logs (
       id INT PRIMARY KEY AUTO_INCREMENT,
       code VARCHAR(50),
       customer_name VARCHAR(100),
       days_valid INT,
       activated_date DATETIME,
       notes TEXT
   );
   ```

3. **راجع الأكواد دورياً** - احذف الأكواد القديمة المنتهية

---

## 🚀 الخلاصة

- **الأكواد تُدار من قاعدة البيانات مباشرة**
- **لا توجد واجهة رسومية للإنشاء**
- **التفعيل يتم يدوياً من phpMyAdmin**
- **لوحة التحكم للعرض والمراقبة فقط**
- **الموقع آمن - العملاء لا يستطيعون التحكم بالأكواد**

هذا يضمن أنك أنت الوحيد الذي يتحكم بتوزيع الترخيصات! 🔐
