
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Computer Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="stylesheet.css">
<?php session_start(); ?>
    <header class="navbar">
        <div class="logo">Computer Academy</div>
        <nav>
            <ul>
                <li><a href="User.php" >Home</a></li>
                <li><a href="User.php#about">About</a></li>
                <li><a href="User.php#objectives">Objective</a></li>
                <li><a href="ContactUs.php" class="active">Contact Us</a></li>

                <?php if (isset($_SESSION['username'])): ?>
                    <li><a href="#">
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
        <h1>Contact Us</h1>
        <p class="subtitle">Please fill in this form and send it to us</p>
    </section>

    <section class="contact-us">
        <form id="fcf-form-id" class="fcf-form-class" method="post" action="contact-form-process.php">
            
            <div class="fcf-form-group">
                <label for="Name" class="fcf-label">Your name</label>
                <div class="fcf-input-group">
                    <input type="text" id="Name" name="Name" class="fcf-form-control" required>
                </div>
            </div>
    
            <div class="fcf-form-group">
                <label for="Email" class="fcf-label">Your email address</label>
                <div class="fcf-input-group">
                    <input type="email" id="Email" name="Email" class="fcf-form-control" required>
                </div>
            </div>
    
            <div class="fcf-form-group">
                <label for="Message" class="fcf-label">Your message</label>
                <div class="fcf-input-group">
                    <textarea id="Message" name="Message" class="fcf-form-control" rows="6" maxlength="3000" required></textarea>
                </div>
            </div>
    
            <div class="fcf-form-group">
                <button type="submit" id="fcf-button" class="fcf-btn fcf-btn-primary fcf-btn-lg fcf-btn-block">Send Message</button>
            </div>
    
            
        </form>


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



    </script>
</body>
</html>
