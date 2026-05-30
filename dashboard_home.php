<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Home</title>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <?php
    include("session.php");
    include("conn.php");
    
    $players_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tblteam");
    $players_count = mysqli_fetch_array($players_query)['total'];
    
    $awards_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tblplayer_awards");
    $awards_count = mysqli_fetch_array($awards_query)['total'];
    
    $achievements_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tblteam_achievements");
    $achievements_count = mysqli_fetch_array($achievements_query)['total'];
    ?>
    
    <div id="dashboard">

    <div class="welcome-banner">

        <div>
            <h1>
                Welcome,
                <span class="admin-name">
                    <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?>
                </span>!
            </h1>

            <p>
                Manage the Creamline Cool Smashers website content, team information,
                achievements, and media updates from your admin dashboard.
            </p>
        </div>

    </div>

    <div class="dashboard-cards">

        <div class="dashboard-card players-card">

            <div class="card-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <h5>Total Players</h5>
                <h2><?php echo $players_count; ?></h2>
            </div>

        </div>

        <div class="dashboard-card awards-card">

            <div class="card-icon">
                <i class="fa-solid fa-trophy"></i>
            </div>

            <div>
                <h5>Total Awards</h5>
                <h2><?php echo $awards_count + $achievements_count; ?></h2>
            </div>

        </div>

    </div>

</div>

</body>
</html>