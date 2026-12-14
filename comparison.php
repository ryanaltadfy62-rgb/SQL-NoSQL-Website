<?php
$page_title = "المقارنة بين SQL و NoSQL";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">DATABASE COMPARISON</div>

        <h1>SQL مقابل <span>NoSQL</span></h1>

        <p>
            مقارنة شاملة بين قواعد البيانات العلائقية
            وغير العلائقية من حيث البنية والتخزين
            والمرونة والأداء والاستخدامات.
        </p>
    </div>

    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">⚖️</div>
            <h3>SQL VS NoSQL</h3>
            <p>مقارنة بين التقنيتين</p>
        </div>
    </div>
</section>

<section class="types" id="comparison">
    <div class="section-label">01 — COMPARISON TABLE</div>

    <h2>جدول المقارنة الرئيسي</h2>

    <div class="comparison-table">
        <table>
            <thead>
                <tr>
                    <th>وجه المقارنة</th>
                    <th>SQL</th>
                    <th>NoSQL</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>نوع قاعدة البيانات</td>
                    <td>علائقية</td>
                    <td>غير علائقية</td>
                </tr>

                <tr>
                    <td>طريقة التخزين</td>
                    <td>جداول وصفوف وأعمدة</td>
                    <td>مستندات أو مفاتيح وقيم أو أعمدة أو رسوم بيانية</td>
                </tr>

                <tr>
                    <td>بنية البيانات</td>
                    <td>مخطط محدد ومنظم غالباً</td>
                    <td>تختلف حسب نوع النظام وقد تكون مرنة</td>
                </tr>

                <tr>
                    <td>العلاقات</td>
                    <td>تدعم العلاقات بين الجداول</td>
                    <td>تختلف طريقة تمثيل العلاقات حسب النظام</td>
                </tr>

                <tr>
                    <td>لغة الاستعلام</td>
                    <td>لغة SQL</td>
                    <td>تختلف واجهات الاستعلام حسب النظام</td>
                </tr>

                <tr>
                    <td>التوسع</td>
                    <td>يدعم التوسع الرأسي والأفقي وفق النظام والتصميم</td>
                    <td>تدعم أنظمة كثيرة التوسع الأفقي والتوزيع</td>
                </tr>

                <tr>
                    <td>الاتساق</td>
                    <td>تدعم المعاملات والقيود لضمان سلامة البيانات</td>
                    <td>تختلف ضمانات الاتساق والمعاملات من نظام لآخر</td>
                </tr>

                <tr>
                    <td>أمثلة</td>
                    <td>MySQL و PostgreSQL و Oracle</td>
                    <td>MongoDB و Redis و Cassandra و Neo4j</td>
                </tr>

                <tr>
                    <td>الاستخدامات</td>
                    <td>الأنظمة المصرفية وإدارة الجامعات والمستشفيات</td>
                    <td>التطبيقات الموزعة وتحليل العلاقات والتخزين المرن</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<section class="intro">
    <div class="section-label">02 — FINAL ANALYSIS</div>

    <h2>هل SQL أفضل أم NoSQL؟</h2>

    <p>
        لا يمكن اعتبار أحد النوعين أفضل بشكل مطلق،
        فالاختيار يعتمد على طبيعة المشروع ومتطلبات
        التطبيق وحجم البيانات وطريقة استخدامها.
        لذلك يجب دراسة احتياجات النظام قبل اختيار
        تقنية قواعد البيانات المناسبة.
    </p>
</section>

<?php
include "includes/footer.php";
?>