<?php
$page_title = "الخاتمة والمراجع";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">CONCLUSION & REFERENCES</div>
        <h1>الخاتمة <span>والمراجع</span></h1>
        <p>نستعرض في هذه الصفحة أهم النتائج التي توصل إليها البحث، والمصادر العلمية التي تم الاعتماد عليها.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">📚</div>
            <h3>RESEARCH SUMMARY</h3>
            <p>النتائج والمصادر العلمية</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">01 — CONCLUSION</div>
    <h2>الخاتمة</h2>
    <p>
        من خلال دراسة قواعد بيانات SQL وNoSQL، تبيّن أن لكل منهما خصائص ومميزات
        تجعله مناسباً لأنواع مختلفة من التطبيقات. تعتمد قواعد بيانات SQL على
        الجداول والعلاقات المنظمة، وتوفر إمكانات قوية للحفاظ على اتساق البيانات.
        أما NoSQL فتقدم نماذج تخزين متنوعة ومرونة في التعامل مع البيانات المختلفة،
        وتدعم التوسع في كثير من الأنظمة الحديثة.
    </p>
    <p style="margin-top:20px;">
        لذلك لا يمكن اعتبار أحد النوعين أفضل بشكل مطلق، بل يعتمد الاختيار على
        طبيعة المشروع ومتطلباته وحجم البيانات وطريقة استخدامها. وقد تلجأ بعض
        المؤسسات إلى الجمع بين النوعين لتحقيق أفضل أداء ومرونة.
    </p>
</section>

<section class="types">
    <div class="section-label">02 — MAIN FINDINGS</div>
    <h2>أهم النتائج</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>SQL</h3>
            <p>مناسبة للبيانات المنظمة والتطبيقات التي تعتمد على العلاقات والمعاملات الدقيقة.</p>
        </div>

        <div class="type-card">
            <h3>NoSQL</h3>
            <p>توفر مرونة في تخزين البيانات المتنوعة وتناسب كثيراً من التطبيقات واسعة النطاق.</p>
        </div>

        <div class="type-card">
            <h3>الاختيار المناسب</h3>
            <p>يتحدد وفق احتياجات المشروع، وليس وفق حداثة التقنية أو انتشارها فقط.</p>
        </div>
    </div>
</section>

<section class="types">
    <div class="section-label">03 — REFERENCES</div>
    <h2>المراجع والمصادر العلمية</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>MySQL</h3>
            <p>الوثائق الرسمية لنظام MySQL.</p>
            <a href="https://dev.mysql.com/doc/" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>

        <div class="type-card">
            <h3>PostgreSQL</h3>
            <p>الوثائق الرسمية لنظام PostgreSQL.</p>
            <a href="https://www.postgresql.org/docs/" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>

        <div class="type-card">
            <h3>MongoDB</h3>
            <p>الوثائق الرسمية لقواعد بيانات MongoDB.</p>
            <a href="https://www.mongodb.com/docs/" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>

        <div class="type-card">
            <h3>Amazon DynamoDB</h3>
            <p>الوثائق الرسمية لخدمة DynamoDB.</p>
            <a href="https://docs.aws.amazon.com/dynamodb/" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>

        <div class="type-card">
            <h3>Redis</h3>
            <p>الوثائق الرسمية لنظام Redis.</p>
            <a href="https://redis.io/docs/" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>

        <div class="type-card">
            <h3>SQLite</h3>
            <p>الوثائق الرسمية لنظام SQLite.</p>
            <a href="https://www.sqlite.org/docs.html" target="_blank" style="color:#c16b89;">زيارة المصدر</a>
        </div>
    </div>
</section>

<?php
include "includes/footer.php";
?>