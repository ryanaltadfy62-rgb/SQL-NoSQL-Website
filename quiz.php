<?php
$page_title = "اختبر معلوماتك | SQL و NoSQL";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">INTERACTIVE QUIZ</div>
        <h1>اختبر معلوماتك في <span>قواعد البيانات</span></h1>
        <p>أجب عن الأسئلة التالية واكتشف مدى فهمك للفروقات بين SQL وNoSQL.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🧠</div>
            <h3>KNOWLEDGE TEST</h3>
            <p>اختبر معلوماتك</p>
        </div>
    </div>
</section>

<section class="quiz-section">
    <div class="section-label">DATABASE KNOWLEDGE TEST</div>
    <h2>اختبار قواعد البيانات</h2>
    <p class="quiz-intro">اختر إجابة واحدة صحيحة لكل سؤال، ثم اضغط على زر تصحيح الاختبار.</p>

    <form id="quizForm">

        <div class="quiz-question">
            <h3>السؤال الأول: ماذا تعني SQL؟</h3>
            <label><input type="radio" name="q1" value="a"> لغة الاستعلامات الهيكلية</label>
            <label><input type="radio" name="q1" value="b"> نظام تشغيل</label>
            <label><input type="radio" name="q1" value="c"> لغة تصميم المواقع</label>
        </div>

        <div class="quiz-question">
            <h3>السؤال الثاني: كيف تنظم قواعد بيانات SQL البيانات؟</h3>
            <label><input type="radio" name="q2" value="a"> الصور والملفات فقط</label>
            <label><input type="radio" name="q2" value="b"> الجداول والصفوف والأعمدة</label>
            <label><input type="radio" name="q2" value="c"> المستندات فقط</label>
        </div>

        <div class="quiz-question">
            <h3>السؤال الثالث: أي مما يلي يُعد قاعدة بيانات NoSQL؟</h3>
            <label><input type="radio" name="q3" value="a"> MySQL</label>
            <label><input type="radio" name="q3" value="b"> PostgreSQL</label>
            <label><input type="radio" name="q3" value="c"> MongoDB</label>
        </div>

        <div class="quiz-question">
            <h3>السؤال الرابع: ما إحدى ميزات قواعد بيانات NoSQL؟</h3>
            <label><input type="radio" name="q4" value="a"> المرونة في تخزين البيانات</label>
            <label><input type="radio" name="q4" value="b"> الاعتماد الإجباري على الجداول</label>
            <label><input type="radio" name="q4" value="c"> عدم إمكانية التوسع</label>
        </div>

        <div class="quiz-question">
            <h3>السؤال الخامس: هل يمكن استخدام SQL وNoSQL معاً في النظام نفسه؟</h3>
            <label><input type="radio" name="q5" value="a"> لا، مستحيل</label>
            <label><input type="radio" name="q5" value="b"> نعم، حسب احتياجات المشروع</label>
            <label><input type="radio" name="q5" value="c"> فقط في الألعاب</label>
        </div>

        <button type="submit" class="primary-button quiz-button">
            تصحيح الاختبار
        </button>

    </form>

    <div id="quizResult" class="quiz-result" aria-live="polite"></div>
</section>

<script>
document.getElementById("quizForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const answers = {
        q1: "a",
        q2: "b",
        q3: "c",
        q4: "a",
        q5: "b"
    };

    let score = 0;
    let unanswered = 0;

    for (let question in answers) {
        const selected = document.querySelector(
            'input[name="' + question + '"]:checked'
        );

        if (!selected) {
            unanswered++;
        } else if (selected.value === answers[question]) {
            score++;
        }
    }

    const result = document.getElementById("quizResult");

    if (unanswered > 0) {
        result.innerHTML = "يرجى الإجابة عن جميع الأسئلة أولاً. الأسئلة المتبقية: " + unanswered;
        result.style.display = "block";
        return;
    }

    let message = "";

    if (score === 5) {
        message = "ممتاز! لديك فهم رائع لقواعد البيانات.";
    } else if (score >= 3) {
        message = "أحسنت! لديك معرفة جيدة، تابع التعلم.";
    } else {
        message = "لا بأس، راجع صفحات الموقع وحاول مرة أخرى.";
    }
    result.innerHTML =
        "<h3>نتيجتك: " + score + " من 5</h3><p>" + message + "</p>";

    result.style.display = "block";
});
</script>

<?php
include "includes/footer.php";
?>