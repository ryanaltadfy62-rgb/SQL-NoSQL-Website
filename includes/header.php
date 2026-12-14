<?php
if (!isset($page_title)) {
    $page_title = "موسوعة قواعد البيانات";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">قواعد <span>البيانات</span></div>
<nav>
    <ul class="nav-links">
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="sql.php">SQL</a></li>
        <li><a href="nosql.php">NoSQL</a></li>
        <li><a href="comparison.php">المقارنة</a></li>
        <li><a href="usage.php">الاستخدامات</a></li>
        <li><a href="benefits.php">الفوائد والتكاليف</a></li>
        <li><a href="selection.php">الاختيار</a></li>
        <li><a href="hospital.php">مثال المستشفى</a></li>
        <li><a href="patients.php">إدارة المرضى</a></li>
        <li><a href="quiz.php">اختبر معلوماتك</a></li>
        <li><a href="conclusion.php">الخاتمة والمراجع</a></li>
    </ul>
</nav>
</header>

<main>