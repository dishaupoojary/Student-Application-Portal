
<?php

// ==========================================
// 1. ACCEPT POST REQUEST ONLY
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// ==========================================
// 2. HELPER FUNCTIONS
// ==========================================

// Safely receive text values from the form.

function getPostValue($key) {
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return "";
    }

    return trim($_POST[$key]);
}

// Escape values before displaying them in HTML.

function escapeHTML($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

// Count characters safely, including UTF-8 text.

function textLength($value) {
    if (function_exists("mb_strlen")) {
        return mb_strlen($value, "UTF-8");
    }

    return strlen($value);
}

// ==========================================
// 3. RECEIVE FORM DATA
// ==========================================

$fullName = getPostValue("full_name");
$email = getPostValue("email");
$dob = getPostValue("dob");
$gender = getPostValue("gender");
$college = getPostValue("college");
$department = getPostValue("department");
$studyYear = getPostValue("study_year");
$message = getPostValue("message");
$terms = getPostValue("terms");

// Receive multiple selected interests.

$interests = [];

if (isset($_POST["interests"]) && is_array($_POST["interests"])) {

    foreach ($_POST["interests"] as $interest) {

        if (is_string($interest)) {
            $interests[] = trim($interest);
        }

    }

    $interests = array_values(array_unique($interests));
}

// ==========================================
// 4. VALIDATION
// ==========================================

$errors = [];

// Validate full name.

if (
    textLength($fullName) < 2 ||
    textLength($fullName) > 80
) {
    $errors[] = "Please enter a valid full name.";
}

// Validate email.

if (
    textLength($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = "Please enter a valid email address.";
}

// Validate date of birth.

$dobDate = DateTime::createFromFormat("!Y-m-d", $dob);

if (
    !$dobDate ||
    $dobDate->format("Y-m-d") !== $dob ||
    $dob > date("Y-m-d")
) {
    $errors[] = "Please enter a valid date of birth.";
}

// Validate gender.

$allowedGenders = [
    "Female",
    "Male",
    "Prefer not to say"
];

if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Please select a valid gender option.";
}

// Validate college name.

if (
    textLength($college) < 2 ||
    textLength($college) > 150
) {
    $errors[] = "Please enter a valid institution name.";
}

// Validate department.

$allowedDepartments = [
    "Computer Science",
    "Information Science",
    "Electronics and Communication",
    "Electrical and Electronics",
    "Mechanical",
    "Civil",
    "Other"
];

if (!in_array($department, $allowedDepartments, true)) {
    $errors[] = "Please select a valid department.";
}

// Validate year of study.

$allowedYears = [
    "First Year",
    "Second Year",
    "Third Year",
    "Fourth Year"
];

if (!in_array($studyYear, $allowedYears, true)) {
    $errors[] = "Please select a valid year of study.";
}

// Validate interests.

$allowedInterests = [
    "Web Development",
    "Artificial Intelligence",
    "Data Science",
    "Cybersecurity",
    "App Development",
    "Software Development"
];

if (count($interests) === 0) {

    $errors[] = "Please select at least one area of interest.";

} else {

    foreach ($interests as $interest) {

        if (!in_array($interest, $allowedInterests, true)) {
            $errors[] = "An invalid area of interest was submitted.";
            break;
        }

    }

}

// Validate additional message.

if (textLength($message) > 500) {
    $errors[] = "The additional message cannot exceed 500 characters.";
}

// Validate terms and conditions.

if ($terms !== "accepted") {
    $errors[] = "Please confirm the declaration before submitting.";
}

// ==========================================
// 5. DISPLAY VALIDATION ERRORS
// ==========================================

if (!empty($errors)) {

    http_response_code(422);

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Errors | APPLY.</title>
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>

        <header class="portal-header">
            <a href="index.php" class="portal-logo">
                APPLY<span>.</span>
            </a>

            <span class="header-status">
                VALIDATION REQUIRED
            </span>
        </header>

        <main class="result-page">

            <div class="result-card error-card">

                <div class="result-symbol error-symbol">!</div>

                <p class="result-kicker">APPLICATION NOT SUBMITTED</p>

                <h1>Please check your details.</h1>

                <p class="result-description">
                    We found some issues with your application.
                    Please review the following information.
                </p>

                <div class="error-list">

                    <?php foreach ($errors as $error): ?>

                        <p>
                            <span>✕</span>
                            <?php echo escapeHTML($error); ?>
                        </p>

                    <?php endforeach; ?>

                </div>

                <a href="index.php" class="result-button">
                    Return to Application ↗
                </a>

            </div>

        </main>

        <footer class="portal-footer">
            <p>APPLY. — A new step towards your next chapter.</p>
            <p>Student Application Portal | 2026</p>
        </footer>

    </body>
    </html>

    <?php

    exit;
}

// ==========================================
// 6. FORMAT DATA FOR DISPLAY
// ==========================================

$formattedDOB = $dobDate->format("d F Y");

$submittedDate = date("d F Y");

$formattedMessage = $message !== ""
    ? $message
    : "No additional information provided.";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Student application submission confirmation.">

    <title>Application Submitted | APPLY.</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- Header -->

    <header class="portal-header">

        <a href="index.php" class="portal-logo">
            APPLY<span>.</span>
        </a>

        <span class="header-status">
            <span class="status-dot"></span>
            APPLICATION RECEIVED
        </span>

    </header>

    <main class="result-page">

        <div class="result-card">

            <!-- Success Message -->

            <div class="success-header">

                <div class="result-symbol success-symbol">
                    ✓
                </div>

                <p class="result-kicker">
                    APPLICATION SUCCESSFULLY SUBMITTED
                </p>

                <h1>
                    You're all<br>
                    <span>set!</span>
                </h1>

                <p class="result-description">
                    Thank you for completing your application.
                    Your submitted information is displayed below.
                </p>

            </div>

            <!-- Submission Information -->

            <div class="submission-meta">

                <div>
                    <small>APPLICANT</small>
                    <strong><?php echo escapeHTML($fullName); ?></strong>
                </div>

                <div>
                    <small>SUBMISSION DATE</small>
                    <strong><?php echo escapeHTML($submittedDate); ?></strong>
                </div>

            </div>

            <!-- Personal Information -->

            <section class="result-section">

                <div class="result-section-heading">

                    <span>01</span>

                    <div>
                        <p>SECTION ONE</p>
                        <h2>Personal Information</h2>
                    </div>

                </div>

                <div class="result-details-grid">

                    <div class="result-detail">
                        <small>Full Name</small>
                        <strong><?php echo escapeHTML($fullName); ?></strong>
                    </div>

                    <div class="result-detail">
                        <small>Email Address</small>
                        <strong><?php echo escapeHTML($email); ?></strong>
                    </div>

                    <div class="result-detail">
                        <small>Date of Birth</small>
                        <strong><?php echo escapeHTML($formattedDOB); ?></strong>
                    </div>

                    <div class="result-detail">
                        <small>Gender</small>
                        <strong><?php echo escapeHTML($gender); ?></strong>
                    </div>

                </div>

            </section>

            <!-- Academic Information -->

            <section class="result-section">

                <div class="result-section-heading">

                    <span>02</span>

                    <div>
                        <p>SECTION TWO</p>
                        <h2>Academic Information</h2>
                    </div>

                </div>

                <div class="result-details-grid">

                    <div class="result-detail full-result-width">
                        <small>College / Institution</small>
                        <strong><?php echo escapeHTML($college); ?></strong>
                    </div>

                    <div class="result-detail">
                        <small>Department</small>
                        <strong><?php echo escapeHTML($department); ?></strong>
                    </div>

                    <div class="result-detail">
                        <small>Year of Study</small>
                        <strong><?php echo escapeHTML($studyYear); ?></strong>
                    </div>

                </div>

            </section>

            <!-- Interests -->

            <section class="result-section">

                <div class="result-section-heading">

                    <span>03</span>

                    <div>
                        <p>SECTION THREE</p>
                        <h2>Areas of Interest</h2>
                    </div>

                </div>

                <div class="submitted-interests">

                    <?php foreach ($interests as $interest): ?>

                        <span>
                            <?php echo escapeHTML($interest); ?>
                        </span>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Additional Information -->

            <section class="result-section">

                <div class="result-section-heading">

                    <span>04</span>

                    <div>
                        <p>SECTION FOUR</p>
                        <h2>Additional Information</h2>
                    </div>

                </div>

                <div class="submitted-message">
                    <?php echo nl2br(escapeHTML($formattedMessage)); ?>
                </div>

            </section>

            <!-- Final Confirmation -->

            <div class="final-confirmation">

                <span>✦</span>

                <div>
                    <h3>Thank you, <?php echo escapeHTML($fullName); ?>!</h3>

                    <p>
                        Your application information has been
                        successfully processed and displayed.
                    </p>
                </div>

            </div>

            <!-- Navigation Buttons -->

            <div class="result-actions">

                <a href="index.php" class="result-button">
                    New Application ↗
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="result-print-button">
                    Print Application ↗
                </button>

            </div>

        </div>

    </main>

    <!-- Footer -->

    <footer class="portal-footer">

        <p>APPLY. — A new step towards your next chapter.</p>

        <p>Student Application Portal | 2026</p>

    </footer>

</body>
</html>
