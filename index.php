
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Online Registration Portal</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="form-container">

        <h1>Online Registration Form</h1>

        <p class="subtitle">
            Please fill in your details to complete registration.
        </p>

        <form id="registrationForm" action="process.php" method="POST">

            <!-- Personal Information -->
            <h2>Personal Information</h2>

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname"
                       placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-group">
                <label>Gender</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender" value="Female" required>
                        Female
                    </label>

                    <label>
                        <input type="radio" name="gender" value="Male">
                        Male
                    </label>

                    <label>
                        <input type="radio" name="gender" value="Other">
                        Other
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone"
                       placeholder="Enter your phone number"
                       pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address"
                          placeholder="Enter your address"
                          rows="3" required></textarea>
            </div>

            <!-- Academic Information -->
            <h2>Academic Information</h2>

            <div class="form-group">
                <label for="qualification">Highest Qualification</label>
                <select id="qualification" name="qualification" required>
                    <option value="">Select Qualification</option>
                    <option value="10th">10th Standard</option>
                    <option value="12th">12th Standard</option>
                    <option value="Diploma">Diploma</option>
                    <option value="Graduation">Graduation</option>
                    <option value="Post Graduation">Post Graduation</option>
                </select>
            </div>

            <div class="form-group">
                <label for="institution">Institution Name</label>
                <input type="text" id="institution" name="institution"
                       placeholder="Enter institution name" required>
            </div>

            <div class="form-group">
                <label for="year">Year of Passing</label>
                <input type="number" id="year" name="year"
                       min="1950" max="2100"
                       placeholder="Enter passing year" required>
            </div>

            <!-- Account Information -->
            <h2>Account Information</h2>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       placeholder="Create a username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Create a password" minlength="8" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword"
                       name="confirmPassword"
                       placeholder="Re-enter your password"
                       minlength="8" required>
            </div>

            <!-- Submit -->
            <button type="submit" class="submit-btn">
                Submit Registration
            </button>

            <button type="reset" class="reset-btn">
                Clear Form
            </button>

        </form>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- JavaScript -->
    <script src="script.js"></script>

</body>
</html>
