
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Function to safely display submitted data
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Collect form data
$fullname = clean($_POST["fullname"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$address = clean($_POST["address"] ?? "");

$qualification = clean($_POST["qualification"] ?? "");
$institution = clean($_POST["institution"] ?? "");
$year = clean($_POST["year"] ?? "");

$username = clean($_POST["username"] ?? "");

$errors = [];

// Server-side validation
if ($fullname === "") {
    $errors[] = "Full name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain exactly 10 digits.";
}

if ($gender === "") {
    $errors[] = "Please select your gender.";
}

if ($username === "") {
    $errors[] = "Username is required.";
}

if (empty($errors)) {
    $success = true;

    // Generate unique registration ID
    $registrationID = "REG" . date("Ymd") . strtoupper(bin2hex(random_bytes(3)));

    // Get registration date and time
    $registrationDate = date("d-m-Y h:i A");

} else {
    $success = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .result-card {
            max-width: 750px;
            margin: 40px auto;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .result-card h1 {
            color: #40379b;
            text-align: center;
        }

        .result-card h2 {
            color: #5b50c9;
            border-bottom: 2px solid #ddd;
            padding-bottom: 8px;
            margin-top: 25px;
        }

        .detail {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: inline-block;
            width: 180px;
            color: #333;
        }

        .success-message {
            color: green;
            text-align: center;
            font-weight: bold;
        }

        .error-message {
            color: red;
            text-align: center;
        }

        .action-buttons {
            text-align: center;
            margin-top: 25px;
        }

        .action-buttons button,
        .action-buttons a {
            display: inline-block;
            padding: 12px 22px;
            margin: 5px;
            background: #5145b5;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        @media print {
            .action-buttons {
                display: none;
            }

            body {
                background: white;
            }

            .result-card {
                box-shadow: none;
                margin: 0 auto;
            }
        }
    </style>
</head>

<body>

<div class="result-card">

<?php if ($success): ?>

    <h1>Registration Successful!</h1>

<p class="success-message">
    Your application has been submitted successfully.
</p>

<div class="detail">
    <strong>Registration ID:</strong>
    <?= $registrationID ?>
</div>

<div class="detail">
    <strong>Registration Date:</strong>
    <?= $registrationDate ?>
</div>

    <h2>Personal Information</h2>

    <div class="detail"><strong>Full Name:</strong> <?= $fullname ?></div>
    <div class="detail"><strong>Date of Birth:</strong> <?= $dob ?></div>
    <div class="detail"><strong>Gender:</strong> <?= $gender ?></div>
    <div class="detail"><strong>Email:</strong> <?= $email ?></div>
    <div class="detail"><strong>Phone:</strong> <?= $phone ?></div>
    <div class="detail"><strong>Address:</strong> <?= $address ?></div>

    <h2>Academic Information</h2>

    <div class="detail"><strong>Qualification:</strong> <?= $qualification ?></div>
    <div class="detail"><strong>Institution:</strong> <?= $institution ?></div>
    <div class="detail"><strong>Year:</strong> <?= $year ?></div>

    <h2>Account Information</h2>

    <div class="detail"><strong>Username:</strong> <?= $username ?></div>

    <p><strong>Password:</strong> Not displayed for security reasons.</p>

    <div class="action-buttons">
        <button onclick="window.print()">Print Details</button>
        <a href="index.php">Back to Registration</a>
    </div>

<?php else: ?>

    <h1>Registration Failed</h1>

    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?= $error ?></p>
        <?php endforeach; ?>
    </div>

    <div class="action-buttons">
        <a href="index.php">Go Back</a>
    </div>

<?php endif; ?>

</div>

</body>
</html>
