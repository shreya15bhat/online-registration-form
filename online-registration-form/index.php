<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <header class="site-header">
        <div class="brand">CEC <span>Registration Portal</span></div>
        <span class="header-note">Online Application</span>
    </header>

    <main class="page">
        <section class="intro">
            <p class="eyebrow">APPLICATION FORM</p>
            <h1>Student Registration</h1>
            <p>Enter your details below to complete your application.</p>
        </section>

        <section class="form-card">
            <div class="card-heading">
                <div>
                    <h2>Personal details</h2>
                    <p>Fields marked with <span class="required">*</span> are required.</p>
                </div>
                <span class="step">01 / 01</span>
            </div>

            <form id="registrationForm" action="submit.php" method="POST">
                <div class="form-grid">
                    <div class="field">
                        <label for="full_name">Full name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required maxlength="80">
                    </div>

                    <div class="field">
                        <label for="email">Email address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="name@example.com" required maxlength="120">
                    </div>

                    <div class="field">
                        <label for="phone">Mobile number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required pattern="[0-9]{10}" maxlength="10">
                        <small>Enter a 10-digit number.</small>
                    </div>

                    <div class="field">
                        <label for="course">Course applied for <span class="required">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">Select a course</option>
                            <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                            <option value="Information Science and Engineering">Information Science and Engineering</option>
                            <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Gender <span class="required">*</span></label>
                        <div class="radio-row">
                            <label class="radio-option"><input type="radio" name="gender" value="Female" required> Female</label>
                            <label class="radio-option"><input type="radio" name="gender" value="Male"> Male</label>
                            <label class="radio-option"><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                    </div>

                    <div class="field">
                        <label for="dob">Date of birth <span class="required">*</span></label>
                        <input type="date" id="dob" name="dob" required>
                    </div>

                    <div class="field full-width">
                        <label for="address">Address <span class="required">*</span></label>
                        <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required maxlength="400"></textarea>
                    </div>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" id="declaration" name="declaration" value="yes" required>
                    <span>I confirm that the information provided above is correct.</span>
                </label>

                <div class="form-actions">
                    <button type="reset" class="button button-light">Clear form</button>
                    <button type="submit" class="button button-primary">Submit application <span aria-hidden="true">→</span></button>
                </div>
            </form>
        </section>

        <p class="page-foot">Student Registration Portal · Academic Application</p>
    </main>

    <script src="script.js"></script>
</body>
</html>
