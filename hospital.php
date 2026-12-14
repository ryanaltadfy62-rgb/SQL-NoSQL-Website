<?php
$page_title = "مثال عملي: نظام إدارة المستشفى";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">PRACTICAL SQL EXAMPLE</div>
        <h1>نظام إدارة <span>المستشفى</span></h1>
        <p>تطبيق عملي يوضح كيف يمكن استخدام قواعد بيانات SQL لتنظيم معلومات المرضى والأطباء والمواعيد الطبية.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🏥</div>
            <h3>HOSPITAL SYSTEM</h3>
            <p>نظام معلومات متكامل</p>
        </div>
    </div>
</section>

<section class="types">
    <div class="section-label">01 — DATABASE TABLES</div>
    <h2>الجداول الأساسية في النظام</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>جدول المرضى Patients</h3>
            <p>يحتوي على رقم المريض واسمه وعمره ورقم هاتفه.</p>
        </div>

        <div class="type-card">
            <h3>جدول الأطباء Doctors</h3>
            <p>يحتوي على رقم الطبيب واسمه وتخصصه.</p>
        </div>

        <div class="type-card">
            <h3>جدول المواعيد Appointments</h3>
            <p>يربط بين المرضى والأطباء ويحدد تاريخ الموعد.</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">02 — SQL TABLE EXAMPLE</div>
    <h2>إنشاء جدول المرضى باستخدام SQL</h2>

    <div class="type-card" dir="ltr" style="text-align:left; overflow-x:auto;">
        <pre style="white-space:pre-wrap; color:#e8c4d1;"><code>CREATE TABLE Patients (
    PatientID INT PRIMARY KEY,
    PatientName VARCHAR(100),
    Age INT,
    Phone VARCHAR(20)
);</code></pre>
    </div>
</section>

<section class="types">
    <div class="section-label">03 — SQL QUERIES</div>
    <h2>أمثلة على أوامر SQL</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>إضافة مريض</h3>
            <pre dir="ltr" style="white-space:pre-wrap; color:#e8c4d1;"><code>INSERT INTO Patients
VALUES (1, 'Ahmad', 35, '0991234567');</code></pre>
        </div>

        <div class="type-card">
            <h3>عرض المرضى</h3>
            <pre dir="ltr" style="white-space:pre-wrap; color:#e8c4d1;"><code>SELECT * FROM Patients;</code></pre>
        </div>

        <div class="type-card">
            <h3>البحث عن مريض</h3>
            <pre dir="ltr" style="white-space:pre-wrap; color:#e8c4d1;"><code>SELECT * FROM Patients
WHERE PatientID = 1;</code></pre>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">04 — SYSTEM BENEFITS</div>
    <h2>فوائد استخدام SQL في المستشفى</h2>
    <p>يساعد النظام على تنظيم بيانات المرضى والأطباء والمواعيد، وتقليل تكرار المعلومات، وتسهيل البحث عن السجلات، وربط المعلومات ببعضها بطريقة منظمة وآمنة.</p>
</section>

<?php
include "includes/footer.php";
?>