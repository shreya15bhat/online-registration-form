<?php
function clean_input(string $value): string {
    return trim($value);
}

function escape_output(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$full_name = clean_input($_POST["full_name"] ?? "");
$email = clean_input($_POST["email"] ?? "");
$phone = clean_input($_POST["phone"] ?? "");
$course = clean_input($_POST["course"] ?? "");
$gender = clean_input($_POST["gender"] ?? "");
$dob = clean_input($_POST["dob"] ?? "");
$address = clean_input($_POST["address"] ?? "");
$declaration = $_POST["declaration"] ?? "";

$errors = [];

if ($full_name === "") {
    $errors[] = "Full name is required.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Enter a valid 10-digit mobile number.";
}
$allowed_courses = [
    "Computer Science and Engineering",
    "Information Science and Engineering",
    "Electronics and Communication Engineering",
    "Mechanical Engineering",
    "Civil Engineering"
];
if (!in_array($course, $allowed_courses, true)) {
    $errors[] = "Please select a valid course.";
}
if (!in_array($gender, ["Female", "Male", "Other"], true)) {
    $errors[] = "Please select a gender.";
}
if ($dob === "") {
    $errors[] = "Date of birth is required.";
}
if ($address === "") {
    $errors[] = "Address is required.";
}
if ($declaration !== "yes") {
    $errors[] = "Please accept the declaration.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand">CEC <span>Registration Portal</span></div>
        <span class="header-note">Application Status</span>
    </header>

    <main class="page result-page">
        <?php if (!empty($errors)): ?>
            <section class="result-card error-card">
                <div class="result-icon error-icon">!</div>
                <p class="eyebrow">PLEASE CHECK</p>
                <h1>Application not submitted</h1>
                <p>Some information needs your attention:</p>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo escape_output($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="button button-primary" href="index.php">Return to form</a>
            </section>
        <?php else: ?>
            <section class="result-card">
                <div class="result-icon">✓</div>
                <p class="eyebrow">SUBMISSION SUCCESSFUL</p>
                <h1>Thank you, <?php echo escape_output($full_name); ?>!</h1>
                <p class="result-subtitle">Your application details have been received successfully.</p>

                <div class="details-heading">
                    <h2>Submitted information</h2>
                    <span>Application summary</span>
                </div>

                <div class="details-table">
                    <div><span>Full name</span><strong><?php echo escape_output($full_name); ?></strong></div>
                    <div><span>Email address</span><strong><?php echo escape_output($email); ?></strong></div>
                    <div><span>Mobile number</span><strong><?php echo escape_output($phone); ?></strong></div>
                    <div><span>Course</span><strong><?php echo escape_output($course); ?></strong></div>
                    <div><span>Gender</span><strong><?php echo escape_output($gender); ?></strong></div>
                    <div><span>Date of birth</span><strong><?php echo escape_output($dob); ?></strong></div>
                    <div><span>Address</span><strong><?php echo nl2br(escape_output($address)); ?></strong></div>
                </div>

                <div class="success-note">This is a demonstration application. The submitted information is displayed on this page and is not stored in a database.</div>
                <a class="button button-primary" href="index.php">Back to home</a>
            </section>
        <?php endif; ?>
        <p class="page-foot">Student Registration Portal · Academic Application</p>
    </main>
</body>
</html>
