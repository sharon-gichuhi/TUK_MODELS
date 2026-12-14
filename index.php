
<!DOCTYPE html>
<html>
<head>
    <title>TUK Models</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>TUK <span>MODELS</span></h2>
    <p>TECHNICAL UNIVERSITY OF KENYA</p>
</header>

<main class="container">

    <section class="welcome">
        <p class="small-title">CONFIDENCE. CREATIVITY. EXPRESSION.</p>

        <h1>Own Your<br>Moment.</h1>

        <p>
            Your individuality deserves a space to shine.
            Discover your confidence, express your style
            and become part of something special.
        </p>

        <p class="welcome-bottom">BE BOLD. BE YOU.</p>
    </section>

    <section class="registration">

        <div id="registrationArea">

            <p class="small-title">YOUR JOURNEY STARTS HERE</p>
            <h2>Model Registration</h2>
            <p>Fill in your details to join TUK Models.</p>

            <p id="errorMessage"></p>

            <form action="process.php" method="POST" id="myForm">

                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Registration Number</label>
                <input type="text" name="registration_number" required>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <label>Phone Number</label>
                <input type="tel" name="phone" required>

                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select gender</option>
                    <option>Female</option>
                    <option>Male</option>
                </select>

                <label>Department</label>
                <select name="department" required>
                    <option value="">Select department</option>
                    <option>Business and Information Technology</option>
                    <option>Computing and Information Technology</option>
                    <option>Engineering</option>
                    <option>Applied Sciences</option>
                    <option>Other</option>
                </select>

                <label>Modelling Category</label>
                <select name="category" required>
                    <option value="">Choose category</option>
                    <option>Runway</option>
                    <option>Commercial</option>
                    <option>Fashion</option>
                    <option>Beauty</option>
                    <option>Promotional</option>
                </select>

                <label>Experience</label>
                <select name="experience" required>
                    <option value="">Select experience</option>
                    <option>Beginner</option>
                    <option>Some experience</option>
                    <option>Experienced</option>
                </select>

                <label>Tell us about yourself</label>
                <textarea name="biography" id="biography"
                maxlength="300" rows="3"></textarea>

                <p id="count">0/300 characters</p>

                <button type="submit">Submit Registration</button>

            </form>
        </div>

        <div id="successMessage">
            <p class="small-title">TUK MODELS</p>
            <h2>You're one step closer.</h2>

            <p>Your registration has been received successfully.</p>

            <p>
                This is only the beginning. Never be afraid
                to take up space, express yourself and let
                the world see what makes you unique.
            </p>

            <h3>Your moment is yours to create.</h3>
        </div>

    </section>

</main>

<footer>
    © 2026 TUK Models | Technical University of Kenya
</footer>

<script src="script.js"></script>

</body>
</html>
