
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computer Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body class="light">
    <?php session_start(); ?>
    <header class="navbar">
        <div class="logo">Computer Academy</div>
        <nav>
            <ul>
                <li><a href="Admin.php" class="active">Home</a></li>
                <li><a href="Admin.php#about">About</a></li>
                <li><a href="Admin.php#objectives">Objective</a></li>
                <li><a href="ContactUs.php">Contact Us</a></li>

                <?php if (isset($_SESSION['username'])): ?>
                    <li><a href="adminDashboard.php">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </a></li>
                <?php else: ?>
                    <li><a href="Signin.html">Sign In</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <button id="theme-toggle" class="theme-toggle">Toggle Theme</button>
    </header>


    <section class="hero">
        <h1>Welcome to Computer Academy</h1>
        <p>We challenge young minds and teach how to learn, not just what to learn. Empower your future with knowledge and confidence.</p>
        <a href="Apply.html" class="cta-button">Apply Now</a>
    </section>

    <section id="about" class="about">
        <h2>About Our Dean</h2>
        <img src="https://res.cloudinary.com/grand-canyon-university/image/fetch/w_750,h_564,c_fill,g_faces,q_auto/https://www.gcu.edu/sites/default/files/media/images/Blog/teaching-school-administration/male-school-principal.jpg" alt="Dean Photo">
        <p>I'm the Dean at Computer Academy. I believe every person is unique and deserves a caring, inspiring, and engaging atmosphere in which to grow emotionally, intellectually, and socially. My goal is to help students reach their fullest potential by fostering a safe, collaborative, and stimulating learning environment.</p>
    </section>

    <section class="courses">
        <h2>Our Courses</h2>
        <div class="course-grid">
            <div class="course-card">
                <h3>Mathematics</h3>
                <p>Master functions, algebra, graphs, and more with practical applications.</p>
            </div>
            <div class="course-card">
                <h3>JavaScript</h3>
                <p>Learn modern web development with JavaScript, DOM manipulation, and libraries.</p>
            </div>
            <div class="course-card">
                <h3>Database Systems</h3>
                <p>Explore relational databases, SQL programming, and data security fundamentals.</p>
            </div>
            <div class="course-card">
                <h3>Computer Architecture</h3>
                <p>Dive into hardware design, processors, and performance optimization techniques.</p>
            </div>
            <div class="course-card">
                <h3>Web Development</h3>
                <p>Create responsive and accessible websites with HTML, CSS, and JS.</p>
            </div>
            <div class="course-card">
                <h3>English Language</h3>
                <p>Improve communication through literature, writing, and critical thinking.</p>
            </div>
        </div>
    </section>

    <section id="objectives" class="objectives">
        <h2>Our Objectives</h2>
        <p>At Computer Academy, we are committed to creating a collaborative and forward-thinking educational environment:</p>
        <ul class="objective-list">
            <li>🎯 Foster critical thinking and problem-solving skills.</li>
            <li>🌐 Encourage community engagement and global awareness.</li>
            <li>🚀 Prepare students for real-world technological challenges.</li>
            <li>🤝 Cultivate teamwork, leadership, and communication abilities.</li>
        </ul>
        <div class="slider">
            <div class="slide"><img src="https://images.unsplash.com/photo-1513258496099-48168024aec0?ixlib=rb-4.0.3&q=80" alt="Slide 1"><p>Learning partnerships between school, home, and community.</p></div>
            <div class="slide"><img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&q=80" alt="Slide 2"><p>Respecting individuals while working towards shared goals.</p></div>
            <div class="slide"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&q=80" alt="Slide 3"><p>A rich, varied, and modern range of learning resources.</p></div>
        </div>
    </section>
    
    <section id="apply" class="apply">
        <h2>Apply Today!</h2>
        <p>Join us and take the first step towards a brighter future. Apply now and be part of the Computer Academy community.</p>
        <a href="Apply.html" class="cta-button">Sign Up</a>
    </section>

    <footer class="footer">
        <p>&copy; 2025 Computer Academy. All rights reserved.</p>
    </footer>

    <script>
        
        const toggleBtn = document.getElementById('theme-toggle');
        const body = document.body;

        
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            body.classList.add(savedTheme);
        } else {
            body.classList.add('light');
        }

        function updateToggleText() {
            if (body.classList.contains('dark')) {
                toggleBtn.textContent = 'Light Mode';
            } else {
                toggleBtn.textContent = 'Dark Mode';
            }
        }

        updateToggleText();

        toggleBtn.addEventListener('click', () => {
            body.classList.toggle('dark');
            body.classList.toggle('light');
            const newTheme = body.classList.contains('dark') ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme);
            updateToggleText();
        });

        const slider = document.querySelector('.slider');

// Auto-scroll every 4 seconds
let scrollAmount = slider.offsetWidth * 0.75; // adjust slide width
let autoScroll = setInterval(() => {
    slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    // Loop back to start if at end
    if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 5) {
        slider.scrollTo({ left: 0, behavior: 'smooth' });
    }
}, 2000);

// Pause auto-scroll on hover
slider.addEventListener('mouseover', () => clearInterval(autoScroll));
slider.addEventListener('mouseout', () => {
    autoScroll = setInterval(() => {
        slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 5) {
            slider.scrollTo({ left: 0, behavior: 'smooth' });
        }
    }, 4000);
});



    </script>
</body>
</html>
