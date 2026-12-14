<?php
$page_title = "قواعد بيانات NoSQL";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">DATABASE TECHNOLOGY</div>

        <h1>قواعد البيانات <span>NoSQL</span></h1>

        <p>
            اكتشفي عالم قواعد البيانات غير العلائقية،
            وطرق تخزين البيانات المرنة، وكيفية التعامل
            مع كميات ضخمة ومتنوعة من المعلومات.
        </p>
    </div>

    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🌐</div>
            <h3>NoSQL</h3>
            <p>قواعد البيانات غير العلائقية</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">01 — DEFINITION</div>

    <h2>ما هي قواعد بيانات NoSQL؟</h2>

    <p>
        هي قواعد بيانات غير علائقية لا تعتمد بالضرورة
        على الجداول التقليدية، وتوفر نماذج مختلفة لتخزين
        البيانات وإدارتها، مثل المستندات والمفاتيح والقيم
        والأعمدة والرسوم البيانية.
        وتتميز بمرونة التعامل مع البيانات المتنوعة
        وإمكانية التوسع وفق احتياجات التطبيق.
    </p>
</section>

<section class="types">
    <div class="section-label">02 — DATABASE TYPES</div>

    <h2>الأنواع الأربعة لقواعد بيانات NoSQL</h2>

    <div class="type-container">

        <div class="type-card">
            <h3>01. Document Database</h3>
            <p>
                تخزن البيانات على شكل مستندات تشبه JSON،
                وتسمح بمرونة في بنية المعلومات.
            </p>
            <p><strong>مثال: MongoDB</strong></p>
        </div>

        <div class="type-card">
            <h3>02. Key-Value Database</h3>
            <p>
                تخزن البيانات على شكل مفتاح وقيمة،
                وتناسب الوصول السريع إلى البيانات.
            </p>
            <p><strong>مثال: Redis</strong></p>
        </div>

        <div class="type-card">
            <h3>03. Wide-Column Database</h3>
            <p>
                تنظم البيانات ضمن عائلات من الأعمدة،
                وتستخدم في بعض الأنظمة الموزعة واسعة النطاق.
            </p>
            <p><strong>مثال: Apache Cassandra</strong></p>
        </div>

        <div class="type-card">
            <h3>04. Graph Database</h3>
            <p>
                تعتمد على العقد والعلاقات لتمثيل الروابط
                بين البيانات وتحليلها.
            </p>
            <p><strong>مثال: Neo4j</strong></p>
        </div>

    </div>
</section>

<section class="intro">
    <div class="section-label">03 — POPULAR SYSTEMS</div>

    <h2>أشهر أنظمة NoSQL</h2>

    <div class="type-container">

        <div class="type-card">
            <h3>MongoDB</h3>
            <p>قاعدة بيانات مستندية تخزن المعلومات بصيغة تشبه JSON.</p>
        </div>

        <div class="type-card">
            <h3>Redis</h3>
            <p>تستخدم للتخزين المؤقت وإدارة جلسات المستخدمين.</p>
        </div>

        <div class="type-card">
            <h3>Apache Cassandra</h3>
            <p>قاعدة بيانات موزعة مناسبة للتعامل مع أحجام كبيرة من البيانات.</p>
        </div>

        <div class="type-card">
            <h3>Neo4j</h3>
            <p>قاعدة بيانات بيانية لتحليل العلاقات والروابط.</p>
        </div>

        <div class="type-card">
            <h3>Amazon DynamoDB</h3>
            <p>خدمة قواعد بيانات غير علائقية مُدارة من Amazon Web Services.</p>
        </div>

    </div>
</section>

<?php
include "includes/footer.php";
?>