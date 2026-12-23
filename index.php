
<?php

session_start();
require_once __DIR__ . '/db.php';

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = "";
$error = "";

// HTML escape function
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Contact form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = "Session expired. Please refresh and try again.";
    } else {

        // Form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validation
        if ($name === '' || $email === '' || $message === '') {
            $error = "Please fill all required fields.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email.";
        }
        elseif (
            strlen($name) > 100 ||
            strlen($email) > 150 ||
            strlen($subject) > 200 ||
            strlen($message) > 5000
        ) {
            $error = "Your entered details are too long.";
        }
        else {

            try {

                // 1. Save message in database
                $sql = "INSERT INTO messages (name, email, subject, message)
                VALUES (:name, :email, :subject, :message)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'name'    => $name,
                    'email'   => $email,
                    'subject' => $subject,
                    'message' => $message
                ]);

                // 2. Gmail configuration
                $mailConfig = require "config.php";

                // Check Gmail configuration
                if (
                    empty($mailConfig['smtp_username']) ||
                    empty($mailConfig['smtp_app_password']) ||
                    empty($mailConfig['recipient_email'])
                ) {
                    throw new Exception("Gmail configuration missing.");
                }

                // 3. Load PHPMailer
                require_once __DIR__ . "/vendor/autoload.php";

                $mail = new PHPMailer\PHPMailer\PHPMailer(true);

                // 4. SMTP Settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = $mailConfig['smtp_username'];
                $mail->Password = $mailConfig['smtp_app_password'];
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->CharSet = 'UTF-8';
                $mail->SMTPDebug = 2;
                $mail->Debugoutput = 'error_log';

                // 5. Sender and receiver
                $mail->setFrom(
                    $mailConfig['smtp_username'],
                    'Ayush Portfolio'
                );

                // Message will arrive at your Gmail
                $mail->addAddress($mailConfig['recipient_email']);

                // Reply directly to visitor
                $mail->addReplyTo($email, $name);

                // 6. Email subject
                $mail->Subject = "Portfolio Contact: " .
                    ($subject !== '' ? $subject : 'New Message');

                // 7. Email content
                $mail->isHTML(true);

                $mail->Body = "
                    <h2>New Portfolio Contact Message</h2>

                    <p><b>Name:</b> " . e($name) . "</p>

                    <p><b>Email:</b> " . e($email) . "</p>

                    <p><b>Subject:</b> " . e($subject) . "</p>

                    <p><b>Message:</b><br>" .
                        nl2br(e($message)) . "</p>
                ";

                // Plain text version
                $mail->AltBody =
                    "Name: $name\n" .
                    "Email: $email\n" .
                    "Subject: $subject\n\n" .
                    "Message:\n$message";

                // 8. Send email
                $mail->send();

                // 9. Success message
                $success = "Thank you! Your message has been sent successfully.";

                // Generate new CSRF token
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            }
            catch (Throwable $ex) {

    error_log("Portfolio Contact Error: " . $ex->getMessage());

    $error = "Error: " . $ex->getMessage();
}
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ayush Kandoliya | Portfolio</title>

    <meta name="description" content="Ayush Kandoliya's portfolio, skills, projects and experience.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include __DIR__ . '/header.php'; ?>

<main>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="container hero-grid">

        <div class="hero-copy">

            <span class="availability">
                <span class="dot"></span>
                OPEN TO OPPORTUNITIES
            </span>

            <p class="eyebrow">HELLO, I'M</p>

            <h1>Ayush <span class="gradient">Kandoliya</span></h1>

            <h2>I'm a <span id="typing">Web Developer</span><span class="cursor">|</span></h2>

            <p class="intro">
                I create responsive, user-friendly websites and digital experiences.
                I also bring professional experience in stock maintenance,
                data entry and banking operations.
            </p>

            <div class="hero-actions">
                <a class="btn primary" href="#projects">Explore Projects ↗</a>
                <a class="btn secondary" href="#contact" data-open-contact-dialog>Contact Me</a>
                <a class="btn text-btn" href="ayush.pdf" target="_blank" rel="noopener">View Resume ↗</a>
            </div>

            <div class="social-links">
                <a href="https://github.com/" target="_blank" rel="noopener">GitHub ↗</a>
                <a href="https://linkedin.com/" target="_blank" rel="noopener">LinkedIn ↗</a>
            </div>

        </div>

        <div class="hero-art" aria-label="Portfolio profile illustration">

            <div class="ring ring-a"></div>
            <div class="ring ring-b"></div>

            <div class="profile-card">
                <div class="avatar">AK</div>
                <h3>Ayush Kandoliya</h3>
                <p>Developer &amp; Professional</p>

                <div class="pills">
                    <span>💻 Coding</span>
                    <span>🚀 Learning</span>
                </div>
            </div>

            <span class="float-icon float-1">⚡</span>
            <span class="float-icon float-2">🎨</span>
            <span class="float-icon float-3">⌨️</span>

        </div>

    </div>
</section>

<!-- ABOUT SECTION -->
<section class="section" id="about">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">ABOUT ME</p>
            <h2>Turning Ideas Into <span class="gradient">Reality</span></h2>
        </div>

        <div class="about-grid">

            <div class="about-highlight">
                <span class="large-icon">👨‍💻</span>
                <h3>Creative Developer</h3>
                <p>Passionate about coding, designing and creating modern web experiences.</p>
            </div>

            <div class="about-content">
                <h3>A little about me</h3>

                <p>
                    Hello! My name is Ayush Bharatbhai Kandoliya, and I am from Rajkot, Gujarat.
                </p>

                <p>
                    I have completed my Bachelor of Arts (B.A.) and have a strong interest in web development and technology.
                </p>

                <p>
                    I have completed 6 months of training and 6 months of internship at Niyam Webtech, 
                    where I gained practical experience in HTML, CSS, JavaScript and PHP.
                </p>

                <p>
                   I also have 2.5 years of professional experience at Neptune Chemical Industries,
                   working in stock maintenance, data entry and banking operations.
                </p>

                 <p>
                   My technical skills include HTML, CSS, JavaScript, PHP and MySQL. I also have knowledge of MS Office, 
                   Kuber Accounting Software and Shree Accounting Software.
                </p>

                 <p>
                   I am passionate about learning new technologies, improving my programming skills and creating user-friendly websites.
                    My goal is to grow as a professional Web Developer.
                </p>

                <a class="btn primary" href="#contact" data-open-contact-dialog>Let's Connect ↗</a>
            </div>

        </div>
    </div>
</section>

<!-- SKILLS SECTION -->
<section class="section alt" id="skills">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">MY TOOLKIT</p>
            <h2>Skills &amp; <span class="gradient">Technologies</span></h2>
            <p>Technologies and software I work with and continue to learn.</p>
        </div>

        <div class="skills-grid">

            <article class="skill-card">
                <div class="skill-icon">🌐</div>
                <h3>HTML</h3>
                <p>Web Structure</p>
            </article>

            <article class="skill-card">
                <div class="skill-icon">🎨</div>
                <h3>CSS</h3>
                <p>Responsive Styling</p>
            </article>

            <article class="skill-card">
                <div class="skill-icon">⚡</div>
                <h3>JavaScript</h3>
                <p>Interactive UI</p>
            </article>

            <article class="skill-card">
                <div class="skill-icon">🐘</div>
                <h3>PHP</h3>
                <p>Server-side Logic</p>
            </article>

            <article class="skill-card">
                <div class="skill-icon">🗄️</div>
                <h3>MySQL</h3>
                <p>Database Management</p>
            </article>

        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section class="section" id="projects">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">SELECTED WORK</p>
            <h2><span class="gradient">Projects</span></h2>
            <p>Projects that demonstrate my practical development skills.</p>
        </div>

        <div class="projects-grid">

            <article class="project-card">
                <div class="project-visual purple">
                    <span>🛒</span>
                    <small>01 / E-COMMERCE</small>
                </div>

                <div class="project-body">
                    <h3>E-Commerce Website</h3>
                    <p>Online shopping website with products, user accounts and cart functionality.</p>

                    <div class="tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>

                    <a href="AD-Cart/index.php">Open project (local) ↗</a>
                </div>
            </article>

            <article class="project-card">
                <div class="project-visual blue">
                    <span>🏨</span>
                    <small>02 / MANAGEMENT</small>
                </div>

                <div class="project-body">
                    <h3>Hotel Management</h3>
                    <p>Hotel record management interface with database CRUD operations.</p>

                    <div class="tags">
                        <span>PHP</span>
                        <span>MySQL</span>
                        <span>JavaScript</span>
                    </div>

                    <a href="Hotel-ayush/index.php">Open project (local) ↗</a>
                </div>
            </article>

            <article class="project-card">
                <div class="project-visual pink">
                    <span>💼</span>
                    <small>03 / PORTFOLIO</small>
                </div>

                <div class="project-body">
                    <h3>Personal Portfolio</h3>
                    <p>Responsive portfolio website with a modern layout and direct contact links.</p>

                    <div class="tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                        <span>PHP</span>
                    </div>

                    <a href="#contact" data-open-contact-dialog>Contact for details ↗</a>
                </div>
            </article>

        </div>
    </div>
</section>

<!-- EXPERIENCE SECTION -->
<section class="section alt" id="experience">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">PROFESSIONAL JOURNEY</p>
            <h2>Work <span class="gradient">Experience</span></h2>
        </div>

        <div class="timeline">
            <div class="timeline-entry">

                <span class="timeline-label">6 Month TRAINING</span><br>
                <span class="timeline-label">6 Month INTERNSHIP</span>

                <h3>Niyam Webtech</h3>

                <p>Web Developer</p>

                <p>
                    Worked on website development using HTML, CSS, JavaScript
                    and PHP. Gained experience in responsive web design,
                    frontend development and backend functionality.
                </p>

            </div>
            <div class="timeline-entry">

                <span class="timeline-label">2.5 YEARS</span>

                <h3>Neptune Chemical Industries</h3>

                <p>Stock Maintenance · Data Entry · Banking</p>

                <p>
                    Worked with inventory records, data entry tasks
                    and banking-related responsibilities.
                </p>

            </div>
        </div>

    </div>
</section>

<!-- EDUCATION SECTION -->
<section class="section" id="education">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">ACADEMIC JOURNEY</p>
            <h2>Education <span class="gradient">Details</span></h2>
        </div>

        <div class="timeline">

            <div class="timeline-entry">
                <span class="timeline-label">GRADUATION</span>
                <h3>Bachelor of Arts (B.A.)</h3>
                <p>Completed</p>
            </div>

            <div class="timeline-entry">
                <span class="timeline-label">HIGHER SECONDARY</span>
                <h3>HSC</h3>
                <p>HSC Pass · HSCB Board</p>
            </div>

            <div class="timeline-entry">
                <span class="timeline-label">SECONDARY</span>
                <h3>SSC</h3>
                <p>SSC Pass · GSEB Board</p>
            </div>

        </div>
    </div>
</section>

<!-- QUALIFICATIONS SECTION -->
<section class="section alt" id="qualifications">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">PROFESSIONAL EXPERTISE</p>
            <h2>Computer &amp; Software <span class="gradient">Qualifications</span></h2>
            <p>Office productivity and accounting applications.</p>
        </div>

        <div class="qualification-grid">

            <article class="qualification-card">
                <span>💻</span>
                <h3>MS Office</h3>
                <p>Computer Applications</p>
            </article>

            <article class="qualification-card">
                <span>📊</span>
                <h3>Kuber Accounting</h3>
                <p>Accounting Software</p>
            </article>

            <article class="qualification-card">
                <span>🧾</span>
                <h3>Shree Accounting</h3>
                <p>Accounting Software</p>
            </article>

        </div>
    </div>
</section>

<!-- ACHIEVEMENTS SECTION -->
<section class="section" id="achievements">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">HIGHLIGHTS</p>
            <h2>Awards &amp; <span class="gradient">Achievements</span></h2>
        </div>

        <div class="projects-grid">

            <article class="project-card achievement">
                <div class="project-visual purple">
                    <span>🏆</span>
                    <small>SPORTS</small>
                </div>

                <div class="project-body">
                    <h3>Kabaddi</h3>
                    <p>Participated in a city school-level Kabaddi event, Junagadh.</p>
                </div>
            </article>

            <article class="project-card achievement">
                <div class="project-visual blue">
                    <span>🔬</span>
                    <small>SCIENCE</small>
                </div>

                <div class="project-body">
                    <h3>District Science Center</h3>
                    <p>Certificate of participation at Shri Brahmanandji District Community Science Center, Junagadh.</p>
                </div>
            </article>

            <article class="project-card achievement">
                <div class="project-visual pink">
                    <span>📜</span>
                    <small>SCIENCE CENTER</small>
                </div>

                <div class="project-body">
                    <h3>National Children's Science Center</h3>
                    <p>Certificate of participation in National Children's Science Center, Ahmedabad. </p>
                </div>
            </article>

        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="section contact-section" id="contact">
    <div class="container">

        <div class="section-heading">
            <p class="eyebrow">LET'S CONNECT</p>
            <h2>Get In <span class="gradient">Touch</span></h2>
            <p>Have an opportunity or idea? Send me a message.</p>
        </div>

        <div class="contact-grid">

            <div class="contact-info">

                <h3>Let's talk! ✨</h3>

                <p>I'm open to web projects, professional opportunities and learning new things.</p>

                <button class="btn primary" type="button" data-open-contact-dialog>Send a message ↗</button>

                <div class="contact-detail">
                    <span>📧</span>
                    <div>
                        <b>Email</b>
                        <a href="mailto:ayushkandoliya12@gmail.com">ayushkandoliya12@gmail.com</a>
                    </div>
                </div>

                <div class="contact-detail">
                    <span>📱</span>
                    <div>
                        <b>Phone</b>
                        <a href="tel:7046562761">7046562761</a>
                    </div>
                </div>

                <div class="contact-detail">
                    <span>📍</span>
                    <div>
                        <b>Location</b>
                        <p>Rajkot, Gujarat, India</p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<dialog class="contact-dialog" id="contact-dialog" aria-labelledby="contact-dialog-title">
    <div class="dialog-header">
        <div>
            <p class="eyebrow">LET'S CONNECT</p>
            <h2 id="contact-dialog-title">Send me a message</h2>
        </div>
        <button class="dialog-close" type="button" aria-label="Close message dialog">&times;</button>
    </div>

    <p class="dialog-description">Your message will be sent to Ayush's inbox.</p>

    <form class="contact-form" id="contact-form" action="https://formsubmit.co/ajax/aysssss12@gmail.com" method="POST">
        <input type="hidden" name="_subject" value="New portfolio contact message">

        <div class="honeypot" aria-hidden="true">
            <label for="contact-website">Leave this field empty</label>
            <input id="contact-website" type="text" name="_honey" tabindex="-1" autocomplete="off">
        </div>

        <label for="contact-name">Your name</label>
        <input id="contact-name" type="text" name="name" maxlength="100" autocomplete="name" required>

        <label for="contact-email">Your email</label>
        <input id="contact-email" type="email" name="email" maxlength="150" autocomplete="email" required>

        <label for="contact-subject">Subject</label>
        <input id="contact-subject" type="text" name="subject" maxlength="200">

        <label for="contact-message">Message</label>
        <textarea id="contact-message" name="message" rows="5" maxlength="5000" required></textarea>

        <p class="form-status" id="contact-form-status" role="status" aria-live="polite"></p>

        <button class="btn primary submit-btn" id="contact-form-submit" type="submit">Send message</button>
    </form>
</dialog>

</main>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
