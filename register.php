
<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit();
}

// Function to safely read form data
function getInput($field) {
    return htmlspecialchars(trim($_POST[$field] ?? ""), ENT_QUOTES, "UTF-8");
}

// Receive form details
$name = getInput("name");
$dob = getInput("dob");
$gender = getInput("gender");
$email = getInput("email");
$phone = getInput("phone");
$branch = getInput("branch");
$course = getInput("course");
$address = getInput("address");

// Server-side validation
$errors = [];

if (strlen($name) < 3) {
    $errors[] = "Invalid name.";
}

$date = DateTime::createFromFormat('Y-m-d', $dob);

if (!$date || $date->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
    $errors[] = "Invalid date of birth.";
}

if (!in_array($gender, ["Male", "Female", "Other"])) {
    $errors[] = "Invalid gender.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain 10 digits.";
}

$allowedBranches = [
    "Computer Science",
    "Information Science",
    "Artificial Intelligence",
    "Electronics and Communication",
    "Electrical and Electronics",
    "Mechanical Engineering",
    "Civil Engineering"
];

if (!in_array($branch, $allowedBranches)) {
    $errors[] = "Please select a valid branch.";
}

$allowedCourses = [
    "Web Development",
    "Python Programming",
    "Java Programming",
    "Data Science",
    "Cyber Security",
    "Cloud Computing"
];

if (!in_array($course, $allowedCourses)) {
    $errors[] = "Please select a valid course.";
}

if ($address === "" || strlen($address) > 100) {
    $errors[] = "Address must contain 1 to 100 characters.";
}

// Display errors if any
if (!empty($errors)) {
    echo "<h2>Registration Failed</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="index.html">Go Back</a>';
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Registration Successful!</h1>
        <p>Your registration details have been received.</p>
    </div>

    <h3>Student Details</h3>

    <div class="result-details">

        <p><strong>Name:</strong> <?php echo $name; ?></p>

        <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>

        <p><strong>Gender:</strong> <?php echo $gender; ?></p>

        <p><strong>Email:</strong> <?php echo $email; ?></p>

        <p><strong>Phone Number:</strong> <?php echo $phone; ?></p>

        <p><strong>Branch:</strong> <?php echo $branch; ?></p>

        <p><strong>Course:</strong> <?php echo $course; ?></p>

        <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>

    </div>

    <div class="button-group">
        <button onclick="window.location.href='index.html'"
                class="submit-btn">
            Back to Registration
        </button>
    </div>

</div>

</body>
</html>
