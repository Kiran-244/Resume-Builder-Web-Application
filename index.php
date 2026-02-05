<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn && isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>


    <!DOCTYPE html>
    <html>
        <head>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <title>Home Page</title>
            <meta name="description" content="">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="assets/css/main.css">
        </head>
        <body>

            <nav class="navbar bg-white">
                <div class="container">
                    <div class="navbar-content">
                        <div class="brand-and-toggler">
                            <a href="index.php" class="navbar-brand">
                                <img src="assets/images/curriculum-vitae.png" alt="" class="navbar-brand-icon">
                                <span class="navbar-brand-text">Pro<span>File.</span></span>
                            </a>
                        
                                <div class="login">
            <?php if ($isLoggedIn): ?>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </nav>
                        </div>
                    </div>
                </div>
            </nav>
            <header class="header bg-bright" id="header">
                <div class="container">
                    <div class="header-content text-center">
                        <!-- <h6 class="text-uppercase text-blue-dark fs-14 fw-6 ls-1">online resume builder</h6> -->
                        <h1 class="lg-title">Create a Professional Resume in Minutes That Gets You Hired Faster</h1>
                        <p class="text-dark fs-18">Use professional field-tested resume templates that follow that exact 'resume rules' employers look for. Easy to use and done within minutes - try now for free!</p>
                        <a href="#" id="create-resume" class="btn btn-primary text-uppercase">Create My Resume</a>
                        <img src="assets/images/kiran_cv.png">
                    </div>
                </div>
            </header>
<div id="login-popup" class="popup-overlay" style="display: none;">
    <div class="popup-box">
        <p>Please login to create your resume.</p>
        <a href="login.php" class="btn btn-primary">Go to Login</a>
        <button class="btn btn-secondary" id="close-popup">Close</button>
    </div>
</div>  
            <div class="section-one">
                <div class="container">
                    <div class="section-one-content">
                        <div class="section-one-l">
                            <img src="assets/images/creative-innovation-inspiration-light-bulb-graphic-word.jpg">
                        </div>
                        <div class="section-one-r text-center">
                            <h2 class="lg-title">Use the best resume maker as your guide!</h2>
                            <p class="text">Getting that dream job can seem like an impossible task. We're here to change that. Give yourself a real advantage with the best online resume maker: created by experts, imporved by data, trusted by millions of professionals.</p>
                            <div class="btn-group">
                                <a href="#" id="create-resume-top" class="btn btn-primary text-uppercase">Create My Resume</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

           <div class="section-two bg-bright">
    <div class="container">
        <div class="section-two-content">
            <div class="section-items">
                
                <div class="section-item card">
                    <div class="section-item-icon">
                        <img src="assets/images/feature-1-edf4481d69166ac81917d1e40e6597c8d61aa970ad44367ce78049bf830fbda5.svg" alt="">
                    </div>
                    <h5 class="section-item-title">Make a resume that wins interviews!</h5>
                    <p class="text">Use our resume maker with its advanced creation tools to tell a professional story that engages recruiters, hiring managers and even CEOs.</p>
                </div>

                <div class="section-item card">
                    <div class="section-item-icon">
                        <img src="assets/images/feature-2-a7a471bd973c02a55d1b3f8aff578cd3c9a4c5ac4fc74423d94ecc04aef3492b.svg" alt="">
                    </div>
                    <h5 class="section-item-title">Resume writing made easy!</h5>
                    <p class="text">Resume writing has never been this effortless. Pre-generated text, visual designs and more - all already integrated into the resume maker. Just fill in your details.</p>
                </div>

                <div class="section-item card">
                    <div class="section-item-icon">
                        <img src="assets/images/feature-3-4e87a82f83e260488c36f8105e26f439fdc3ee5009372bb5e12d9421f32eabdd.svg" alt="">
                    </div>
                    <h5 class="section-item-title">A recruiter-tested CV maker tool</h5>
                    <p class="text">Our resume builder and its pre-generated content are tested by recruiters and IT experts. We help your CV become truly competitive in the hiring process.</p>
                </div>

            </div>
        </div>
    </div>
</div>


            <footer class="footer bg-dark">
                <div class="container">
                    <div class="footer-content text-center">
                        <p class="fs-15">&copy;Copyright 2025. All Rights Reserved - <span>Kiran Sandhu</span></p>
                    </div>
                </div>
            </footer>
        <script>
    const isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;

    function handleCreateResumeClick(e) {
        e.preventDefault();
        if (isLoggedIn) {
            window.location.href = "resume.html";
        } else {
            document.getElementById('login-popup').style.display = 'flex';
        }
    }

    const btnTop = document.getElementById("create-resume-top");
    const btnSection = document.getElementById("create-resume");

    if (btnTop) btnTop.addEventListener("click", handleCreateResumeClick);
    if (btnSection) btnSection.addEventListener("click", handleCreateResumeClick);

    // Close popup when "Close" button is clicked
    document.getElementById("close-popup").addEventListener("click", function() {
        document.getElementById('login-popup').style.display = 'none';
    });
</script>

        </body>
        
    </html>
