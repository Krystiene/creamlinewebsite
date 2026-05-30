<?php
include("conn.php");

$teamQuery = mysqli_query($conn,
"SELECT * FROM tblteam_achievements ORDER BY year_achieved ASC");

$awardQuery = mysqli_query($conn,
"SELECT 
    tblplayer_awards.*,
    CONCAT(tblteam.firstname, ' ', tblteam.lastname) AS player_name
FROM tblplayer_awards
INNER JOIN tblteam
ON tblplayer_awards.team_id = tblteam.team_id
ORDER BY year_achieved ASC");

$yearsQuery = mysqli_query($conn, "SELECT DISTINCT year_achieved FROM tblteam_achievements ORDER BY year_achieved ASC");
$teamYears = [];
while($row = mysqli_fetch_assoc($yearsQuery)) {
    $teamYears[] = $row['year_achieved'];
}

$yearsQuery2 = mysqli_query($conn, "SELECT DISTINCT year_achieved FROM tblplayer_awards ORDER BY year_achieved ASC");
$playerYears = [];
while($row = mysqli_fetch_assoc($yearsQuery2)) {
    $playerYears[] = $row['year_achieved'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achievements - Creamline Cool Smashers</title>
    <link rel="stylesheet" href="achieve_style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

    <?php
    include("conn.php");
    $footer_query = mysqli_query($conn, "SELECT * FROM tblfooter ORDER BY footer_id DESC LIMIT 1");
    $footer_data = mysqli_fetch_array($footer_query);
    ?>

    <header class="navbar-header">
        <nav class="modern-nav">
            <div class="nav-logo">
                <img src="images/logo2-removebg-preview.png" alt="Creamline Logo">
            </div>

            <div class="nav-links" id="navLinks">
                <a href="index.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="history.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'history.php') echo 'active'; ?>">
                    <i class="fas fa-history"></i>
                    <span>History</span>
                </a>
                <a href="team.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'team.php') echo 'active'; ?>">
                    <i class="fas fa-users"></i>
                    <span>Team</span>
                </a>
                <a href="achievements.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'achievements.php') echo 'active'; ?>">
                    <i class="fas fa-trophy"></i>
                    <span>Achievements</span>
                </a>
                <a href="media.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'media.php') echo 'active'; ?>">
                    <i class="fas fa-images"></i>
                    <span>Media</span>
                </a>
            </div>

            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </header>

    <section class="page-header">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1>Our Achievements</h1>
            <p>Celebrating victories, honors, and championship glory</p>
        </div>
    </section>

    <section class="intro-section">
        <div class="intro-container">
            <div class="intro-card">
                <div class="intro-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>A Legacy of Excellence</h3>
                <p>
                    The Creamline Cool Smashers have established themselves as one of the most dominant forces in Philippine volleyball. 
                    Through relentless dedication, exceptional teamwork, and unwavering determination, the team has captured numerous 
                    championships and individual accolades that stand as testaments to their greatness.
                </p>
            </div>
            <div class="intro-video-card">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/KoDYAgSN85g" 
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-banner">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number"><?php echo mysqli_num_rows($teamQuery); ?></div>
                <div class="stat-label">Championships</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count($teamYears); ?></div>
                <div class="stat-label">Years of Glory</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo mysqli_num_rows($awardQuery); ?></div>
                <div class="stat-label">Individual Awards</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">1</div>
                <div class="stat-label">Legacy</div>
            </div>
        </div>
    </section>

   
    <section class="achievements-section" id="team-achievements">
        <div class="section-header">
            <div class="section-icon">
                <i class="fas fa-medal"></i>
            </div>
            <h2>Team Achievements</h2>
            <p>Championship victories that define our legacy</p>
        </div>

        <?php
        $currentYear = "";
        $yearIndex = 0;
        mysqli_data_seek($teamQuery, 0);

        while($team = mysqli_fetch_assoc($teamQuery)) {
            if($currentYear != $team['year_achieved']) {
                if($currentYear != "") {
                    echo "</div></div>";
                }

                $currentYear = $team['year_achieved'];

                echo "<div class='year-section'>";
                echo "<div class='year-header'>";
                echo "<span class='year-badge'>$currentYear</span>";
                echo "<div class='year-line'></div>";
                echo "</div>";
                echo "<div class='achievements-grid'>";
                $yearIndex++;
            }

            $image = "images/trophy.jpg";

            if($team['teamachieve_id'] == 1) {
                $image = "images/Reinforced_2018.jfif";
            } elseif($team['teamachieve_id'] == 2) {
                $image = "images/2020_allFilipino.avif";
            } elseif($team['teamachieve_id'] == 3) {
                $image = "images/2022_openCon.jpg";
            } elseif($team['teamachieve_id'] == 4) {
                $image = "images/2024_reinforced.avif";
            }
        ?>

        <div class="achievement-card">
            <div class="card-image-wrapper">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($team['achievement_title']); ?>" class="achievement-img">
                <div class="card-overlay">
                    <div class="card-badge">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
            <div class="card-content">
                <div class="card-league">
                    <i class="fas fa-flag"></i>
                    <span><?php echo htmlspecialchars($team['league']); ?></span>
                </div>
                <h3><?php echo htmlspecialchars($team['achievement_title']); ?></h3>
            </div>
        </div>

        <?php
        }

        if($currentYear != "") {
            echo "</div></div>";
        }
        ?>
    </section>

    
    <section class="achievements-section" id="player-awards">
        <div class="section-header">
            <div class="section-icon">
                <i class="fas fa-user-trophy"></i>
            </div>
            <h2>Player Awards</h2>
            <p>Individual excellence recognized</p>
        </div>

        <?php
        $currentYear = "";
        mysqli_data_seek($awardQuery, 0);

        while($award = mysqli_fetch_assoc($awardQuery)) {
            if($currentYear != $award['year_achieved']) {
                if($currentYear != "") {
                    echo "</div></div>";
                }

                $currentYear = $award['year_achieved'];

                echo "<div class='year-section'>";
                echo "<div class='year-header'>";
                echo "<span class='year-badge'>$currentYear</span>";
                echo "<div class='year-line'></div>";
                echo "</div>";
                echo "<div class='awards-grid'>";
            }

            $image = "images/trophy.png";

            if($award['playeraward_id'] == 1) {
                $image = "images/valdezReinforced2017.jpg";
            } elseif($award['playeraward_id'] == 2) {
                $image = "images/valdezOpen2018.jpg";
            } elseif($award['playeraward_id'] == 3) {
                $image = "images/valdezOpen2022.jfif";
            } elseif($award['playeraward_id'] == 4) {
                $image = "images/carlos2022.jpg";
            } elseif($award['playeraward_id'] == 5) {
                $image = "images/carlosInvite2022.jpg";
            } elseif($award['playeraward_id'] == 8) {
                $image = "images/carlosInvite2022.jpg";
            }
            
        ?>

        <div class="award-card">
            <div class="award-image-wrapper">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($award['player_name']); ?>" class="award-image">
                <div class="award-overlay">
                    <div class="award-badge">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <div class="award-content">
                <h3 class="player-name"><?php echo htmlspecialchars($award['player_name']); ?></h3>
                <div class="award-title">
                    <i class="fas fa-award"></i>
                    <span><?php echo htmlspecialchars($award['award_title']); ?></span>
                </div>
                <div class="award-league">
                    <i class="fas fa-trophy"></i>
                    <span><?php echo htmlspecialchars($award['league']); ?></span>
                </div>
            </div>
        </div>

        <?php
        }

        if($currentYear != "") {
            echo "</div></div>";
        }
        ?>
    </section>

    
    <footer class="modern-footer">
        <div class="footer-container">
            <div class="footer-main">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="images/logo2-removebg-preview.png" alt="Creamline Logo">
                    </div>
                    <h3>Creamline Cool Smashers</h3>
                    <p><?php echo $footer_data ? htmlspecialchars($footer_data['caption']) : 'Official website of the Premier Volleyball League champions.'; ?></p>
                </div>

                <div class="footer-social">
                    <h4>Follow Us</h4>
                    <p>Stay connected with our latest updates and news.</p>
                    <div class="social-icons">
                        <?php if ($footer_data && $footer_data['twitter_link']): ?>
                            <a href="<?php echo htmlspecialchars($footer_data['twitter_link']); ?>" target="_blank" class="social-icon twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php else: ?>
                            <a href="https://x.com/CoolSmashers" target="_blank" class="social-icon twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($footer_data && $footer_data['facebook_link']): ?>
                            <a href="<?php echo htmlspecialchars($footer_data['facebook_link']); ?>" target="_blank" class="social-icon facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php else: ?>
                            <a href="https://www.facebook.com/profile.php?id=61554119617892" target="_blank" class="social-icon facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($footer_data && $footer_data['instagram_link']): ?>
                            <a href="<?php echo htmlspecialchars($footer_data['instagram_link']); ?>" target="_blank" class="social-icon instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php else: ?>
                            <a href="https://www.instagram.com/coolsmashers?igsh=MWNvYWg4bXhxNmNkcw==" target="_blank" class="social-icon instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    <p><?php echo $footer_data ? htmlspecialchars($footer_data['copyright']) : '&copy; ' . date('Y') . ' <strong>Creamline Cool Smashers</strong>. All Rights Reserved.'; ?></p>
                </div>
                <div class="footer-credits">
                    <p>Designed with <a href="login.php"><i class="fas fa-heart"></i></a> for volleyball fans</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const navLinks = document.getElementById('navLinks');

        mobileMenuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = mobileMenuToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.add('fa-bars');
                icon.classList.remove('fa-times');
            });
        });

        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.modern-nav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.achievement-card, .award-card, .year-section').forEach(el => {
            el.classList.add('animate-on-scroll');
            observer.observe(el);
        });
    </script>
</body>
</html>