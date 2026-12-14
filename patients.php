<?php
require_once "config/database.php";

$page_title = "إدارة المرضى";
$totalPatients = $conn->query(
    "SELECT COUNT(*) FROM patients"
)->fetchColumn();

$totalMales = $conn->query(
    "SELECT COUNT(*) FROM patients WHERE gender = 'ذكر'"
)->fetchColumn();

$totalFemales = $conn->query(
    "SELECT COUNT(*) FROM patients WHERE gender = 'أنثى'"
)->fetchColumn();
include "includes/header.php";

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM patients
         WHERE full_name LIKE :search
         ORDER BY id DESC"
    );

    $stmt->execute([':search' => "%$search%"]);
    $patients = $stmt->fetchAll();
} else {
    $patients = $conn->query(
        "SELECT * FROM patients ORDER BY id DESC"
    )->fetchAll();
}

?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">HOSPITAL MANAGEMENT SYSTEM</div>
        <h1>إدارة <span>المرضى</span></h1>
        <p>لوحة لإدارة سجلات المرضى وعرض بياناتهم وتنظيم المعلومات الطبية.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">🏥</div>
            <h3>PATIENTS</h3>
            <p>سجلات المرضى</p>
        </div>
    </div>
</section>

<section class="types">
    <div class="section-label">PATIENT RECORDS</div>
    <h2>سجلات المرضى المسجلة</h2>
    <div class="patient-toolbar">

    <form method="GET" action="patients.php" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="ابحث عن مريض بالاسم..."
            value="<?= htmlspecialchars($search) ?>"
        >
        <button type="submit" class="primary-button">بحث</button>
        <a href="patients.php" class="primary-button">عرض الكل</a>

    </form>

</div>
<div class="stats-container">

    <div class="stat-card">
        <div class="stat-icon">🏥</div>
        <h3>إجمالي المرضى</h3>
        <p><?= $totalPatients ?></p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">👨</div>
        <h3>عدد الذكور</h3>
        <p><?= $totalMales ?></p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">👩</div>
        <h3>عدد الإناث</h3>
        <p><?= $totalFemales ?></p>
    </div>

</div>
    <input
        type="text"
        name="search"
        placeholder="ابحث عن مريض بالاسم..."
        value="<?= htmlspecialchars($search) ?>"
        style="flex:1; min-width:200px; padding:13px; border-radius:8px; border:1px solid #702D46;"
    >

    <button type="submit" class="primary-button">
        بحث
    </button>

    <a href="patients.php" class="primary-button">
        عرض الكل
    </a>

</form>
<a href="add_patient.php" class="primary-button">
    + إضافة مريض جديد
</a>
    <div class="type-card">
        <h3>إجمالي عدد المرضى</h3>
        <p style="font-size:35px;color:#c16b89;font-weight:bold;">
            <?= count($patients) ?>
        </p>
    </div>

    <div style="overflow-x:auto;margin-top:30px;">
        <table class="comparison-table">
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اسم المريض</th>
                    <th>العمر</th>
                    <th>الجنس</th>
                    <th>الهاتف</th>
                    <th>التشخيص</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($patients) > 0): ?>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?= htmlspecialchars($patient['id']) ?></td>
                            <td><?= htmlspecialchars($patient['full_name']) ?></td>
                            <td><?= htmlspecialchars($patient['age']) ?></td>
                            <td><?= htmlspecialchars($patient['gender']) ?></td>
                            <td><?= htmlspecialchars($patient['phone'] ?? '') ?></td>
                            <td><?= htmlspecialchars($patient['diagnosis'] ?? '') ?></td>
                            <td><a href="edit_patient.php?id=<?= $patient['id'] ?>"class="primary-button">تعديل</a>
    <form method="POST" action="delete_patient.php"
          style="display:inline;"
          onsubmit="return confirm('هل أنت متأكد من حذف سجل هذا المريض؟');">

        <input type="hidden" name="id"
               value="<?= $patient['id'] ?>">

        <button type="submit"
                class="primary-button">حذف</button>
    </form>
</td>
                            
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">لا توجد سجلات مرضى حالياً.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
 include "includes/footer.php"; 
 ?>
