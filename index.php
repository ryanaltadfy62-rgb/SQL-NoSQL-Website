<?php
$page_title = "الرئيسية | موسوعة قواعد البيانات";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">مشروع أكاديمي في قواعد البيانات</div>

        <h1>
            اكتشف عالم قواعد البيانات
            <span>SQL و NoSQL</span>
        </h1>

        <p>
            رحلة معرفية لفهم قواعد البيانات التقليدية والحديثة،
            والتعرف على خصائصها واستخداماتها والفروقات بينها.
        </p>

        <div class="hero-buttons">
            <a href="#sql" class="primary-button">اكتشف SQL</a>
            <a href="#nosql" class="secondary-button">اكتشف NoSQL</a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🗄️</div>
            <h3>SQL</h3>
            <p>قواعد البيانات العلائقية</p>
        </div>

        <div class="database-card">
            <div class="database-icon">🌐</div>
            <h3>NoSQL</h3>
            <p>قواعد البيانات غير العلائقية</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">مقدمة</div>
    <h2>ما هي قواعد البيانات؟</h2>

    <p>
        قواعد البيانات هي أنظمة تُستخدم لتنظيم البيانات وتخزينها
        وإدارتها واسترجاعها بطريقة تسهّل الوصول إليها والاستفادة منها.
        وتُعد SQL و NoSQL من أهم التقنيات المستخدمة في هذا المجال.
    </p>
    <section class="visual-comparison">
    <div class="section-label">VISUAL COMPARISON</div>
    <h2>كيف يتم تنظيم البيانات؟</h2>
    <p class="visual-description">
        تختلف طريقة تخزين البيانات بين قواعد البيانات العلائقية وغير العلائقية.
    </p>

    <div class="visual-container">

        <div class="visual-box">
            <h3>SQL</h3>
            <p>بيانات منظمة ضمن جداول</p>

            <div class="mini-table">
                <div class="mini-row mini-head">
                    <span>ID</span>
                    <span>الاسم</span>
                    <span>العمر</span>
                </div>
                <div class="mini-row">
                    <span>1</span>
                    <span>أحمد</span>
                    <span>25</span>
                </div>
                <div class="mini-row">
                    <span>2</span>
                    <span>سارة</span>
                    <span>22</span>
                </div>
            </div>
        </div>

        <div class="visual-box">
            <h3>NoSQL</h3>
            <p>بيانات على شكل مستندات مرنة</p>

            <div class="document-box" dir="ltr">
                <span>{</span>
                <p>"id": 1,</p>
                <p>"name": "Ahmad",</p>
                <p>"age": 25,</p>
                <p>"city": "Aleppo"</p>
                <span>}</span>
            </div>
        </div>

    </div>
</section>

</section>

<section class="types" id="sql">
    <div class="section-label">النوع الأول</div>
    <h2>قواعد بيانات SQL</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>البيانات المنظمة</h3>
            <p>تعتمد على الجداول والصفوف والأعمدة لتنظيم المعلومات.</p>
        </div>

        <div class="type-card">
            <h3>العلاقات</h3>
            <p>تسمح بإنشاء علاقات واضحة بين الجداول المختلفة.</p>
        </div>

        <div class="type-card">
            <h3>لغة SQL</h3>
            <p>تستخدم لغة SQL لإضافة البيانات وتعديلها واسترجاعها.</p>
        </div>
    </div>
</section>

<section class="types" id="nosql">
    <div class="section-label">النوع الثاني</div>
    <h2>قواعد بيانات NoSQL</h2>

    <div class="type-container">
        <div class="type-card">
            <h3>المرونة</h3>
            <p>تدعم تخزين البيانات بأشكال وبُنى مختلفة.</p>
        </div>

        <div class="type-card">
            <h3>قابلية التوسع</h3>
            <p>تدعم التعامل مع كميات كبيرة ومتزايدة من البيانات.</p>
        </div>

        <div class="type-card">
            <h3>أنواع متعددة</h3>
            <p>تشمل قواعد البيانات الوثائقية والمفتاحية والعمودية والرسومية.</p>
        </div>
    </div>
</section>

<?php
include "includes/footer.php";
?>
