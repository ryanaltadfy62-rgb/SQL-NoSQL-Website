<?php
$page_title = "قواعد بيانات SQL";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">DATABASE TECHNOLOGY</div>
        <h1>قواعد البيانات <span>SQL</span></h1>
        <p>
            تعرّفي على قواعد البيانات العلائقية،
            وكيفية تنظيم البيانات وتخزينها وإدارتها
            باستخدام الجداول والعلاقات.
        </p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🗄️</div>
            <h3>RELATIONAL</h3>
            <p>نظام قواعد البيانات العلائقية</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">01 — DEFINITION</div>
    <h2>ما هي قواعد بيانات SQL؟</h2>
    <p>
        قواعد البيانات العلائقية هي قواعد بيانات تعتمد على
        تنظيم المعلومات ضمن جداول تتكون من صفوف وأعمدة،
        وترتبط هذه الجداول ببعضها من خلال مفاتيح وعلاقات محددة.
        ويتم التعامل معها باستخدام لغة SQL.
    </p>
</section>

<section class="types">
    <div class="section-label">02 — CHARACTERISTICS</div>
    <h2>خصائص قواعد البيانات العلائقية</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>تنظيم البيانات</h3>
            <p>تخزين المعلومات ضمن جداول منظمة تتكون من صفوف وأعمدة.</p>
        </div>

        <div class="type-card">
            <h3>العلاقات</h3>
            <p>ربط الجداول باستخدام المفاتيح الأساسية والخارجية.</p>
        </div>

        <div class="type-card">
            <h3>سلامة البيانات</h3>
            <p>تطبيق القيود للمحافظة على صحة البيانات واتساقها.</p>
        </div>

        <div class="type-card">
            <h3>الاستعلامات</h3>
            <p>البحث عن البيانات وإضافتها وتعديلها وحذفها باستخدام SQL.</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">03 — EXAMPLES</div>
    <h2>أشهر أنظمة إدارة قواعد بيانات SQL</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>MySQL</h3>
            <p>نظام شائع الاستخدام في تطبيقات الويب والمتاجر الإلكترونية.</p>
        </div>

        <div class="type-card">
            <h3>PostgreSQL</h3>
            <p>نظام مفتوح المصدر يدعم المعاملات والاستعلامات المعقدة.</p>
        </div>

        <div class="type-card">
            <h3>Microsoft SQL Server</h3>
            <p>نظام لإدارة البيانات يستخدم في التطبيقات المؤسسية.</p>
        </div>

        <div class="type-card">
            <h3>Oracle Database</h3>
            <p>نظام لإدارة قواعد البيانات يستخدم في المؤسسات الكبيرة.</p>
        </div>
    </div>
</section>

<?php
include "includes/footer.php";
?>