<?php
require_once "config/database.php";

$page_title = "إضافة مريض جديد";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $age = filter_var($_POST["age"] ?? null, FILTER_VALIDATE_INT);
    $gender = $_POST["gender"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $diagnosis = trim($_POST["diagnosis"] ?? "");

    if (
    $full_name === "" ||
    $age === false ||
    $age === null ||
    $age < 0 ||
    $age > 130 ||
    !in_array($gender, ["ذكر", "أنثى"], true)
) {
    $message = "يرجى إدخال بيانات صحيحة في الحقول المطلوبة.";
} else {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO patients (full_name, age, gender, phone, diagnosis)
                 VALUES (:full_name, :age, :gender, :phone, :diagnosis)"
            );

            $stmt->execute([
                ":full_name" => $full_name,
                ":age" => $age,
                ":gender" => $gender,
                ":phone" => $phone,
                ":diagnosis" => $diagnosis
            ]);

            header("Location: patients.php?added=1");
            exit;

        } catch (PDOException $e) {
            $message = "حدث خطأ أثناء حفظ بيانات المريض.";
        }
    }
}

include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">NEW PATIENT</div>
        <h1>إضافة <span>مريض جديد</span></h1>
        <p>أدخل بيانات المريض لحفظها في قاعدة بيانات المستشفى.</p>
    </div>
    <div class="hero-visual">
        <div class="database-card">
            <div class="database-icon">➕</div>
            <h3>NEW RECORD</h3>
            <p>تسجيل مريض</p>
        </div>
    </div>
</section>

<section class="quiz-section">
    <div class="section-label">PATIENT INFORMATION</div>
    <h2>بيانات المريض</h2>

    <?php if ($message !== ""): ?>
        <div class="quiz-result" style="display:block;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_patient.php" class="patient-form">

        <label>اسم المريض</label>
        <input type="text" name="full_name" required maxlength="150"
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">

        <label>العمر</label>
        <input type="number" name="age" min="0" max="130" required
               value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">

        <label>الجنس</label>
        <select name="gender" required>
            <option value="">اختر الجنس</option>
            <option value="ذكر">ذكر</option>
            <option value="أنثى">أنثى</option>
        </select>

        <label>رقم الهاتف</label>
        <input type="text" name="phone" maxlength="30"
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

        <label>التشخيص</label>
        <textarea name="diagnosis" rows="4" maxlength="255"><?= htmlspecialchars($_POST['diagnosis'] ?? '') ?></textarea>

        <button type="submit" class="primary-button quiz-button">
            حفظ بيانات المريض
        </button>

    </form>
</section>

<?php include "includes/footer.php"; ?>