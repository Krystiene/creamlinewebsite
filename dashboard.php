<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Creamline Web</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    
    <header class="header">
        <div class="header-left">
            <div class="logo">
                <img src="images/logo2-removebg-preview.png" alt="Creamline Logo">
            </div>
            <h4 class="header-title">Admin Dashboard</h4>
        </div>

        <div class="header-right">
            <span class="welcome-text">
                <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?>
            </span>&nbsp;&nbsp;
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </header>

    <div class="container-layout">
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php?page=dashboard"
                    class="nav-item <?php if(!isset($_GET['page']) || (isset($_GET['page']) && $_GET['page']=='dashboard')) echo 'active'; ?>">
                    <i class="fas fa-desktop"></i>
                    <span>Dashboard</span>
                </a>

                <a href="dashboard.php?page=home"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='home') echo 'active'; ?>">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>

                <a href="dashboard.php?page=history"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='history') echo 'active'; ?>">
                    <i class="fas fa-history"></i>
                    <span>History</span>
                </a>

                <a href="dashboard.php?page=team"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='team') echo 'active'; ?>">
                    <i class="fas fa-users"></i>
                    <span>Team</span>
                </a>

                <a href="dashboard.php?page=achievements"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='achievements') echo 'active'; ?>">
                    <i class="fas fa-trophy"></i>
                    <span>Team Achievements</span>
                </a>

                <a href="dashboard.php?page=awards"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='awards') echo 'active'; ?>">
                    <i class="fas fa-medal"></i>
                    <span>Player Awards</span>
                </a>

                <a href="dashboard.php?page=photos"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='photos') echo 'active'; ?>">
                    <i class="fas fa-images"></i>
                    <span>Media (Photos)</span>
                </a>

                <a href="dashboard.php?page=videos"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='videos') echo 'active'; ?>">
                    <i class="fas fa-video"></i>
                    <span>Media (Videos)</span>
                </a>

                <a href="dashboard.php?page=footer"
                    class="nav-item <?php if(isset($_GET['page']) && $_GET['page']=='footer') echo 'active'; ?>">
                    <i class="fas fa-paw"></i>
                    <span>Footer</span>
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <?php
                if(isset($_GET['page'])) {
                    $page = $_GET['page'];

                    switch($page) {
                        case 'home':
                            include('home_admin.php');
                            break;

                        case 'history':
                            include('history_home.php');
                            break;

                        case 'team':
                            include('player_home.php');
                            break;

                        case 'achievements':
                            include('teamachieve_home.php');
                            break;

                        case 'awards':
                            include('awards_home.php');
                            break;

                        case 'photos':
                            include('photos_home.php');
                            break;

                        case 'videos':
                            include('videos_home.php');
                            break;

                        case 'footer':
                            include('footer_home.php');
                            break;

                        case 'dashboard':
                            include('dashboard_home.php');
                            break;

                        default:
                            include('dashboard_home.php');
                    }
                } else {
                    include('dashboard_home.php');
                }
            ?>
        </main>
    </div>

    <footer class="footer-container">
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> <strong>Creamline Cool Smashers</strong>. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            
            if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>

    <?php include("js.php"); ?>
</body>
</html>