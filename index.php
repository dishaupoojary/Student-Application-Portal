
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Application Portal for online registration.">
    <title>Apply | Student Application Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Top Navigation -->
    <header class="portal-header">
        <a href="index.php" class="portal-logo">
            APPLY<span>.</span>
        </a>

        <div class="header-label">
            STUDENT APPLICATION PORTAL
        </div>

        <span class="header-status">
            <span class="status-dot"></span>
            OPEN REGISTRATION
        </span>
    </header>

    <main class="application-layout">

        <!-- Left Introduction Panel -->
        <section class="application-intro">

            <div class="intro-top">
                <span class="intro-tag">✦ APPLICATION FORM / 2026</span>
            </div>

            <h1>
                Your next<br>
                chapter<br>
                <span>starts here.</span>
            </h1>

            <p class="intro-description">
                Great opportunities begin with a single step.
                Complete your application with the details below
                and take the next step towards your goals.
            </p>

            <div class="intro-divider"></div>

            <div class="application-steps">

                <div class="step-item active-step">
                    <span class="step-number">01</span>
                    <div>
                        <h3>Personal Information</h3>
                        <p>Tell us about yourself.</p>
                    </div>
                </div>

                <div class="step-item">
                    <span class="step-number">02</span>
                    <div>
                        <h3>Academic Details</h3>
                        <p>Your education background.</p>
                    </div>
                </div>

                <div class="step-item">
                    <span class="step-number">03</span>
                    <div>
                        <h3>Interests & Submission</h3>
                        <p>Almost there!</p>
                    </div>
                </div>

            </div>

            <div class="intro-footer">
                <span>✳</span>
                GOOD THINGS START WITH SHOWING UP.
            </div>

        </section>

        <!-- Registration Form Section -->
        <section class="form-section">

            <div class="form-heading">

                <div>
                    <p class="form-kicker">LET'S GET STARTED</p>
                    <h2>Application details<span>.</span></h2>
                    <p class="form-subtitle">
                        Fill in the information carefully before submitting.
                    </p>
                </div>

                <div class="form-count">
                    <strong>01</strong>
                    <span>/ 01</span>
                </div>

            </div>

            <div class="form-progress">
                <div class="progress-fill"></div>
            </div>

            <!-- Registration Form -->
            <form id="applicationForm"
                  action="process.php"
                  method="POST">

                <!-- Section 1: Personal Information -->
                <div class="form-section-title">

                    <span class="form-section-number">01</span>

                    <div>
                        <h3>Personal Information</h3>
                        <p>Let's get to know you.</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="input-group full-width">
                        <label for="fullName">
                            Full Name <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="fullName"
                            name="full_name"
                            placeholder="Enter your full name"
                            minlength="2"
                            maxlength="80"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <label for="email">
                            Email Address <span>*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="example@email.com"
                            maxlength="150"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <label for="dob">
                            Date of Birth <span>*</span>
                        </label>

                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            required
                        >
                    </div>

                    <div class="input-group full-width">
                        <label>Gender <span>*</span></label>

                        <div class="radio-options">

                            <label class="choice-option">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="Female"
                                    required
                                >
                                <span>Female</span>
                            </label>

                            <label class="choice-option">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="Male"
                                >
                                <span>Male</span>
                            </label>

                            <label class="choice-option">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="Prefer not to say"
                                >
                                <span>Prefer not to say</span>
                            </label>

                        </div>
                    </div>

                </div>

                <!-- Section 2: Academic Information -->
                <div class="form-section-title">

                    <span class="form-section-number">02</span>

                    <div>
                        <h3>Academic Information</h3>
                        <p>Tell us about your education.</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="input-group full-width">
                        <label for="college">
                            College / Institution <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="college"
                            name="college"
                            placeholder="Enter your institution name"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <label for="department">
                            Department <span>*</span>
                        </label>

                        <select
                            id="department"
                            name="department"
                            required
                        >
                            <option value="">Select department</option>
                            <option value="Computer Science">
                                Computer Science
                            </option>
                            <option value="Information Science">
                                Information Science
                            </option>
                            <option value="Electronics and Communication">
                                Electronics and Communication
                            </option>
                            <option value="Electrical and Electronics">
                                Electrical and Electronics
                            </option>
                            <option value="Mechanical">
                                Mechanical
                            </option>
                            <option value="Civil">
                                Civil
                            </option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="studyYear">
                            Year of Study <span>*</span>
                        </label>

                        <select
                            id="studyYear"
                            name="study_year"
                            required
                        >
                            <option value="">Select year</option>
                            <option value="First Year">First Year</option>
                            <option value="Second Year">Second Year</option>
                            <option value="Third Year">Third Year</option>
                            <option value="Fourth Year">Fourth Year</option>
                        </select>
                    </div>

                </div>

                <!-- Section 3: Areas of Interest -->
                <div class="form-section-title">

                    <span class="form-section-number">03</span>

                    <div>
                        <h3>Areas of Interest</h3>
                        <p>Choose the areas you are interested in.</p>
                    </div>

                </div>

                <div class="input-group full-width">

                    <label>
                        Select Your Interests <span>*</span>
                    </label>

                    <div class="interest-grid">

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="Web Development"
                            >
                            <span>🌐 Web Development</span>
                        </label>

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="Artificial Intelligence">
                            <span>🤖 Artificial Intelligence</span>
                        </label>

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="Data Science"
                            >
                            <span>📊 Data Science</span>
                        </label>

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="Cybersecurity"
                            >
                            <span>🔐 Cybersecurity</span>
                        </label>

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="App Development"
                            >
                            <span>📱 App Development</span>
                        </label>

                        <label class="interest-option">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="Software Development"
                            >
                            <span>💻 Software Development</span>
                        </label>

                    </div>

                    <p id="interestError" class="field-error"
                       aria-live="polite"></p>

                </div>

                <!-- Section 4: Additional Information -->
                <div class="form-section-title">

                    <span class="form-section-number">04</span>

                    <div>
                        <h3>Additional Information</h3>
                        <p>Tell us a little more.</p>
                    </div>

                </div>

                <div class="input-group full-width">

                    <label for="message">
                        Why are you interested in applying?
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        maxlength="500"
                        placeholder="Share your goals, interests or expectations..."
                    ></textarea>

                    <div class="character-count">
                        <span id="charCount">0</span>/500 characters
                    </div>

                </div>

                <!-- Terms and Conditions -->
                <div class="terms-group">

                    <label class="terms-option">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            value="accepted"
                            required
                        >

                        <span>
                            I confirm that the information provided
                            above is accurate and complete.
                        </span>

                    </label>

                </div>

                <!-- Form Status -->
                <div id="formStatus"
                     class="form-status"
                     role="alert"
                     aria-live="polite"></div>

                <!-- Submit Button -->
                <div class="form-actions">

                    <button type="reset" class="reset-button">
                        Clear Form ↺
                    </button>

                    <button type="submit" class="submit-button">
                        Submit Application
                        <span>↗</span>
                    </button>

                </div>

                <p class="form-bottom-note">
                    ✦ Please review your details before submitting.
                    All fields marked * are required.
                </p>

            </form>

        </section>

    </main>

    <!-- Footer -->
    <footer class="portal-footer">
        <p>APPLY. — A new step towards your next chapter.</p>
        <p>Student Application Portal | 2026</p>
    </footer>

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- External JavaScript -->
    <script src="js/script.js"></script>

</body>
</html>
