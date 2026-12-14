<?php
$page_title = "كيفية اختيار قاعدة البيانات";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">DATABASE SELECTION GUIDE</div>
        <h1>كيف نختار قاعدة البيانات <span>المناسبة؟</span></h1>
        <p>لا توجد قاعدة بيانات واحدة تناسب جميع المشاريع، فالاختيار يعتمد على طبيعة البيانات وحجمها وطريقة استخدامها ومتطلبات النظام.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">⚖️</div>
            <h3>SMART CHOICE</h3>
            <p>الاختيار حسب احتياجات المشروع</p>
        </div>
    </div>
</section>

<section class="types">
    <div class="section-label">01 — WHEN TO USE SQL</div>
    <h2>متى نستخدم SQL؟</h2>
    <div class="type-container">
        <div class="type-card">
            <h3>البيانات المنظمة</h3>
            <p>عندما تكون البيانات منظمة ضمن جداول ذات بنية واضحة.</p>
        </div>
        <div class="type-card">
            <h3>العلاقات المعقدة</h3>
            <p>عندما يحتاج المشروع إلى ربط عدة جداول وإجراء استعلامات بينها.</p>
        </div>
        <div class="type-card">
            <h3>دقة المعاملات</h3>
            <p>عندما تكون سلامة البيانات واتساقها أمراً أساسياً، مثل الأنظمة المصرفية.</p>
        </div>
    </div>
</section>

<section class="types">
    <div class="section-label">02 — WHEN TO USE NoSQL</div>
    <h2>متى نستخدم NoSQL؟</h2>
    <div class="type-container">
        <div class="type-card">
            <h3>البيانات المتنوعة</h3>
            <p>عندما تكون البيانات غير ثابتة البنية أو تختلف من سجل إلى آخر.</p>
        </div>
        <div class="type-card">
            <h3>الحجم الكبير</h3>
            <p>عندما يحتاج المشروع إلى التعامل مع كميات ضخمة ومتزايدة من البيانات.</p>
        </div>
        <div class="type-card">
            <h3>التوسع والسرعة</h3>
            <p>عندما يحتاج النظام إلى توزيع البيانات والتوسع وفق متطلبات الاستخدام.</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">03 — IMPORTANT NOTE</div>
    <h2>هل يمكن استخدام SQL وNoSQL معاً؟</h2>
    <p>نعم، يمكن للمؤسسات استخدام أكثر من نوع من قواعد البيانات ضمن النظام نفسه. ويُعرف هذا الأسلوب باسم Polyglot Persistence، حيث يُختار نوع قاعدة البيانات لكل مهمة وفق طبيعة البيانات ومتطلبات العمل.</p>
</section>

<?php
include "includes/footer.php";
?>