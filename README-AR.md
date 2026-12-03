# Campus Workshop Registration System — Lecture Edition

## الهدف
هذه نسخة مبسطة من التصميم الهجين **Grayscale** نفسه، ولكن كود PHP وMySQL مكتوب بأسلوب محاضرات **Web Application Development 2** المرفوعة. **ليس فيها PDO، أو Laravel، أو Composer، أو API، أو JavaScript framework**.

## التشغيل على XAMPP
1. فك ZIP وانقل مجلد `campus-workshop` إلى `C:\xampp\htdocs\`.
2. شغّل **Apache** و**MySQL** من XAMPP.
3. افتح `http://localhost/phpmyadmin` ثم نفّذ واحدًا فقط من الملفين التاليين:
   - **قاعدة Stage 1 الأصلية موجودة ولم تشغّل ترقية PHP سابقًا**: نفّذ `database/upgrade_existing.sql` **مرة واحدة**. سيضيف `password_hash` إلى جدولي students وinstructors دون حذف سجلات.
   - **شغّلت النسخة الهجينة السابقة التي أضافت `students.password_hash` بالفعل**: نفّذ بدلًا منه `database/upgrade_after_hybrid.sql`؛ سيضيف الحقل فقط إلى instructors.
   - **لا توجد قاعدة بيانات بعد**: نفّذ `database/install.sql` على قاعدة جديدة وفارغة **مرة واحدة فقط**.
4. افتح `config.php`. إذا كان MySQL على XAMPP المحلي بإعداداته المعتادة، استخدم `localhost`, `root`, وكلمة مرور فارغة. عدّلها إذا كانت إعداداتك مختلفة.
5. افتح `http://localhost/campus-workshop/`.

## حسابات تجريبية محلية فقط
- **طالب**: `ali.student@example.com` / `Student123!`.
- **منظّم** (حساب instructor): `ahmad.instructor@example.com` / `Organizer123!`.
- يمكن للطلاب إنشاء حساب جديد من صفحة Register.
- **مهم:** هذه كلمات مرور معروفة للعرض الدراسي فقط. غيّرها/احذفها قبل استخدام النظام مع مستخدمين حقيقيين أو نشره على الإنترنت.

## صفحات المشروع
- `index.php`: الصفحة الرئيسية وحساب إجمالي الورش القادمة باستخدام `COUNT`.
- `workshops.php`: قائمة الورش، البحث بـ`GET`، تصفية التاريخ والتصنيف والمقاعد.
- `workshop.php`: تفاصيل الورشة وحالة التسجيل.
- `register.php` و`register_q.php`: نموذج الطالب وحفظ السجل بـ`POST` و`INSERT`.
- `login.php`, `admin_login.php`, `checklogin.php`, `logout.php`: تسجيل الدخول والخروج والصلاحية باستخدام `Sessions`.
- `user_home.php`: لوحة الطالب وعرض تسجيلاته.
- `register_workshop.php` و`cancel_registration.php`: التسجيل أو إلغاؤه بـ`INSERT` و`UPDATE`.
- `admin_home.php`, `admin_workshop.php`, `save_workshop.php`, `attendees.php`: لوحة المنظّم وإنشاء/تعديل الورش ومشاهدة التسجيلات.
- `edit_profile.php`: تعديل اسم الطالب وتخصصه.
- `config.php`, `functions.php`, `header.php`, `footer.php`: ملفات PHP مشتركة باستخدام `include()`.

## ربط العمل بالمحاضرات
| المحاضرة | ما استخدمناه |
|---|---|
| Chapter 1 | `<?php ?>`, `echo`, HTML + PHP |
| Chapter 2 | `if/else`, `while`, عمليات المقارنة والحساب، دوال PHP بسيطة |
| Chapter 3 | `$_GET`, `$_POST`, `include`, `header`, `$_SESSION` |
| Chapter 4 – Part 1 | phpMyAdmin والجداول والمفاتيح |
| Chapter 4 – Part 2 | `mysqli_connect`, `mysqli_query`, `INSERT INTO` |
| Chapter 4 – Part 3 | `SELECT`, `UPDATE`, عرض الصفوف بـ`mysqli_fetch_assoc` |
| Chapter 4 – Part 4 | `ORDER BY`, `COUNT(*)` |
| Chapter 5 | إنشاء الحساب، login، session، role وuser/admin dashboards |

## إضافات أمان صغيرة خارج الأمثلة الحرفية
السلايدات في Chapter 5 تحفظ كلمات المرور كنص عادي وتقارنها بـSQL؛ هذا غير آمن. لذلك أضفنا `password_hash()` و`password_verify()` (بدل كلمة مرور مكشوفة). كما استخدمنا `mysqli_real_escape_string()` لحماية السلاسل داخل الاستعلامات و`htmlspecialchars()` قبل عرضها، و`session_regenerate_id()` عند الدخول. هذه **استثناءات أمان صغيرة** وليست Framework أو مفاهيم معمارية جديدة. نستخدم `(int)` لمعرفات الأرقام.

## حدود النسخة الدراسية
- هذه **نسخة تعليمية محلية** وليست جاهزة للنشر العام أو للاستخدام الإنتاجي. لتصبح جاهزة يجب إضافة استعلامات Prepared Statements، رموز CSRF، ضوابط لمحاولات الدخول، وضمان الحجز المتزامن بقفل/معاملة Database Transaction.
- لا يوجد وضع Preview وهمي الآن: الصفحات تعرض **بيانات MySQL الحقيقية**.
- جداول قاعدة البيانات الأصلية الخمسة والعلاقات الأربع لم تتغير؛ أضفنا فقط عمود كلمة مرور للطلاب والمدربين.
- تسجيل الدخول كمنظّم متاح للحسابات الموجودة في جدول `instructors` التي عُيّنت لها كلمة مرور.
- CSS ملف تصميم منفصل للحفاظ على شكل Grayscale ولا يعتمد على ميزات PHP متقدمة. JavaScript الموجود وظيفته فقط فتح قائمة الموبايل وإظهار خلفية شريط التنقل عند التمرير.
- الكود لا يستخدم `DELETE` لأن المشروع يطلب الاحتفاظ بالسجلات وإلغاء التسجيل بتغيير `status`.
