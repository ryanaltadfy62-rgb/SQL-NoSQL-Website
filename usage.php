<?php
$page_title = "التطبيقات العملية لقواعد البيانات";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">REAL WORLD APPLICATIONS</div>

        <h1>قواعد البيانات في <span>العالم الحقيقي</span></h1>

        <p>
            كيف تعتمد التطبيقات والشركات الكبرى على قواعد البيانات؟
            اكتشفي دور SQL وNoSQL في تشغيل الخدمات الرقمية
            وإدارة كميات ضخمة من المعلومات.
        </p>
    </div>

    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🌍</div>
            <h3>REAL WORLD</h3>
            <p>التطبيقات الواقعية</p>
        </div>
    </div>
</section>

<section class="intro">
    <div class="section-label">01 — APPLICATIONS</div>
    <h2>أين نستخدم قواعد البيانات؟</h2>

    <p>
        تدخل قواعد البيانات في معظم الأنظمة الرقمية الحديثة،
        من الخدمات المصرفية والمستشفيات إلى المتاجر الإلكترونية
        ومنصات التواصل الاجتماعي وخدمات البث.
        ويعتمد اختيار النوع المناسب على طبيعة البيانات
        ومتطلبات التطبيق.
    </p>
</section>

<section class="types">
    <div class="section-label">02 — SQL IN PRACTICE</div>
    <h2>استخدامات قواعد بيانات SQL</h2>

    <div class="type-container">

        <div class="type-card">
            <h3>🏦 الأنظمة المصرفية</h3>
            <p>
                إدارة حسابات العملاء وعمليات الإيداع والسحب
                والتحويلات والأرصدة المالية.
            </p>
            <p><strong>السبب:</strong> الحاجة إلى الدقة واتساق البيانات.</p>
        </div>

        <div class="type-card">
            <h3>🏥 أنظمة المستشفيات</h3>
            <p>
                تنظيم بيانات المرضى والأطباء والمواعيد
                والفحوصات والسجلات الطبية.
            </p>
            <p><strong>السبب:</strong> وجود علاقات واضحة بين البيانات.</p>
        </div>

        <div class="type-card">
            <h3>🎓 أنظمة الجامعات</h3>
            <p>
                إدارة الطلاب والمقررات والتسجيل
                والدرجات والنتائج الأكاديمية.
            </p>
            <p><strong>السبب:</strong> ترابط البيانات والحاجة إلى تنظيمها.</p>
        </div>

    </div>
</section>

<section class="types">
    <div class="section-label">03 — NoSQL IN PRACTICE</div>
    <h2>استخدامات قواعد بيانات NoSQL</h2>

    <div class="type-container">

        <div class="type-card">
            <h3>🎬 منصات البث</h3>
            <p>
                التعامل مع بيانات متنوعة تتعلق بالمحتوى
                وتفاعلات المستخدمين وتوصيات المشاهدة.
            </p>
            <p><strong>مثال للدراسة:</strong> Netflix</p>
        </div>

        <div class="type-card">
            <h3>🛒 التجارة الإلكترونية</h3>
            <p>
                التعامل مع بيانات المنتجات وتنوع خصائصها
                وبيانات الاستخدام والطلبات.
            </p>
            <p><strong>مثال للدراسة:</strong> Amazon</p>
        </div>

        <div class="type-card">
            <h3>👥 شبكات التواصل الاجتماعي</h3>
            <p>
                التعامل مع بيانات المستخدمين والمنشورات
                والتفاعلات والعلاقات الاجتماعية.
            </p>
            <p><strong>مثال للدراسة:</strong> Meta</p>
        </div>

    </div>
</section>

<section class="intro">
    <div class="section-label">04 — POLYGLOT PERSISTENCE</div>
    <h2>هل تستخدم الشركات نوعاً واحداً فقط؟</h2>

    <p>
        لا. يمكن للشركات التقنية الكبرى استخدام أكثر من نموذج
        لقواعد البيانات داخل التطبيق نفسه، وتسمى هذه الفكرة
        تعدد نماذج تخزين البيانات
        (Polyglot Persistence).
    </p>

    <p style="margin-top: 20px;">
        فقد تستخدم SQL لإدارة بعض بيانات الحسابات والعمليات،
        وNoSQL لتخزين أنواع أخرى من البيانات،
        وقواعد البيانات البيانية لتحليل العلاقات بين المستخدمين.
    </p>
</section>

<?php
include "includes/footer.php";
?>