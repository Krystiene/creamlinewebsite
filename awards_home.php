<?php
    include("session.php");
    include("conn.php");
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Awards - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
    

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-medal"></i>
                <h1>Player Awards</h1>
            </div>
            <div class="page-actions">
                <a href="add_awards.php" class="btn-action btn-add">
                    <i class="fas fa-plus"></i>
                    <span>Add Award</span>
                </a>
                <a href="search_award.php" class="btn-action btn-search">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </a>
            </div>
        </div>

        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert alert-success" id="successAlert">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['status']); ?></span>
                <button class="alert-close" onclick="closeAlert()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php unset($_SESSION['status']); ?>
        <?php endif; ?>

        <div class="main-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-id-badge"></i>
                                    Award ID
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-user"></i>
                                    Player
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-trophy"></i>
                                    Award Title
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-landmark"></i>
                                    League
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-calendar"></i>
                                    Year Achieved
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fas fa-cog"></i>
                                    Actions
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn,
                            "SELECT 
                                tblplayer_awards.*,
                                CONCAT(tblteam.firstname, ' ', tblteam.lastname) AS player_name
                            FROM tblplayer_awards
                            INNER JOIN tblteam
                            ON tblplayer_awards.team_id = tblteam.team_id
                            ORDER BY playeraward_id ASC");
                        
                        if (mysqli_num_rows($query) > 0) {
                            while($row = mysqli_fetch_array($query)) {
                                $id = $row['playeraward_id'];
                                $teamid = $row['team_id'];
                                $playername = $row['player_name'];
                                $awardtitle = $row['award_title'];
                                $league = $row['league'];
                                $year = $row['year_achieved'];
                                ?>
                                <tr>
                                    <td>
                                        <span class="id-badge">#<?php echo htmlspecialchars($id); ?></span>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span class="id-badge" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); font-size: 12px;">#<?php echo htmlspecialchars($teamid); ?></span>
                                            <span class="title-text"><?php echo htmlspecialchars($playername); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="title-text"><?php echo htmlspecialchars($awardtitle); ?></span>
                                    </td>
                                    <td>
                                        <span class="content-text"><?php echo htmlspecialchars($league); ?></span>
                                    </td>
                                    <td>
                                        <span class="content-text"><?php echo htmlspecialchars($year); ?></span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_award.php?awardId=<?php echo $id; ?>" 
                                               class="btn-action btn-edit" 
                                               title="Edit Award">
                                                <i class="fas fa-edit"></i>
                                                <span>Edit</span>
                                            </a>
                                            <a href="delete.php?awardId=<?php echo $id; ?>" 
                                               class="btn-action btn-delete" 
                                               onclick="return confirm('Are you sure you want to delete this award?');"
                                               title="Delete Award">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Delete</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <div class="empty-content">
                                        <i class="fas fa-medal"></i>
                                        <h3>No Awards Found</h3>
                                        <p>Start adding player awards to recognize achievements.</p>
                                        <a href="add_awards.php" class="btn-action btn-add">
                                            <i class="fas fa-plus"></i>
                                            <span>Add First Award</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function closeAlert() {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.display = 'none';
            }
        }

        setTimeout(function() {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.3s ease';
                setTimeout(() => alert.style.display = 'none', 300);
            }
        }, 5000);
    </script>

    <?php include("js.php"); ?>
</body>
</html>