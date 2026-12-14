<?php
require_once "config/database.php";

$page_title = "تعديل بيانات المريض";
$message = "";

$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("رقم المريض غير صحيح.");
}

$stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
$stmt->execute([":id" => $id]);
$patient = $stmt->fetch();

if (!$patient) {
    die("المريض غير موجود.");
}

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
        $message = "يرجى إدخال بيانات صحيحة.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE patients
             SET full_name = :full_name,
                 age = :age,
                 gender = :gender,
                 phone = :phone,
                 diagnosis = :diagnosis
             WHERE id = :id"
        );

        $stmt->execute([
            ":full_name" => $full_name,
            ":age" => $age,
            ":gender" => $gender,
            ":phone" => $phone,
            ":diagnosis" => $diagnosis,
            ":id" => $id
        ]);

        header("Location: patients.php?updated=1");
        exit;
    }

    $patient["full_name"] = $full_name;
    $patient["age"] = $_POST["age"];
    $patient["gender"] = $gender;
    $patient["phone"] = $phone;
    $patient["diagnosis"] = $diagnosis;
}

include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <div class="small-title">EDIT PATIENT</div>
        <h1>تعديل <span>بيانات المريض</span></h1>
        <p>يمكنك تحديث بيانات السجل وحفظ التعديلات.</p>
    </div>
</section>

<section class="quiz-section">
    <h2>بيانات المريض</h2>

    <?php if ($message !== ""): ?>
        <div class="quiz-result" style="display:block;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit_patient.php?id=<?= $id ?>" class="patient-form">

        <label>اسم المريض</label>
        <input type="text" name="full_name" required maxlength="150"
        value="<?= htmlspecialchars($patient["full_name"]) ?>">

        <label>العمر</label>
        <input type="number" name="age" min="0" max="130" required
        value="<?= htmlspecialchars((string)$patient["age"]) ?>">

        <label>الجنس</label>
        <select name="gender" required>
            <option value="ذكر" <?= $patient["gender"] === "ذكر" ? "selected" : "" ?>>ذكر</option>
            <option value="أنثى" <?= $patient["gender"] === "أنثى" ? "selected" : "" ?>>أنثى</option>
        </select>

        <label>رقم الهاتف</label>
        <input type="text" name="phone" maxlength="30"
        value="<?= htmlspecialchars($patient["phone"] ?? "") ?>">

        <label>التشخيص</label>
        <textarea name="diagnosis" rows="4" maxlength="255"><?= htmlspecialchars($patient["diagnosis"] ?? "") ?></textarea>

        <button type="submit" class="primary-button quiz-button">
            حفظ التعديلات
        </button>

    </form>
</section>

<?php include "includes/footer.php"; ?>