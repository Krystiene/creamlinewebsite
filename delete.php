<?php
include("session.php");
include('conn.php');

if (isset($_GET['footerId'])) {
    $id = $_GET['footerId'];
    mysqli_query($conn, "DELETE FROM tblfooter WHERE footer_id='$id'");
    $_SESSION['status'] = "Footer successfully deleted!";
    header('location:dashboard.php?page=footer');
} elseif (isset($_GET['historyId'])) {
    $id = $_GET['historyId'];
    mysqli_query($conn, "DELETE FROM tblhistory WHERE history_id='$id'");
    $_SESSION['status'] = "History record successfully deleted!";
    header('location:dashboard.php?page=history');
} elseif (isset($_GET['playId'])) {
    $id = $_GET['playId'];
    mysqli_query($conn, "DELETE FROM tblteam WHERE team_id='$id'");
    $_SESSION['status'] = "Player successfully deleted!";
    header('location:dashboard.php?page=team');
} elseif (isset($_GET['teamId'])) {
    $id = $_GET['teamId'];
    mysqli_query($conn, "DELETE FROM tblteam WHERE team_id='$id'");
    $_SESSION['status'] = "Player successfully deleted!";
    header('location:dashboard.php?page=team');
} elseif (isset($_GET['homeId'])) {
    $id = $_GET['homeId'];
    mysqli_query($conn, "DELETE FROM tblhome WHERE home_id='$id'");
    $_SESSION['status'] = "Home content successfully deleted!";
    header('location:dashboard.php?page=home');
} elseif (isset($_GET['achieveId'])) {
    $id = $_GET['achieveId'];
    mysqli_query($conn, "DELETE FROM tblteam_achievements WHERE teamachieve_id='$id'");
    $_SESSION['status'] = "Achievement successfully deleted!";
    header('location:dashboard.php?page=achievements');
} elseif (isset($_GET['awardId'])) {
    $id = $_GET['awardId'];
    mysqli_query($conn, "DELETE FROM tblplayer_awards WHERE playeraward_id='$id'");
    $_SESSION['status'] = "Award successfully deleted!";
    header('location:dashboard.php?page=awards');
} elseif (isset($_GET['photoId'])) {
    $id = $_GET['photoId'];
    mysqli_query($conn, "DELETE FROM tblmedia_photos WHERE photo_id='$id'");
    $_SESSION['status'] = "Photo successfully deleted!";
    header('location:dashboard.php?page=photos');
} elseif (isset($_GET['videoId'])) {
    $id = $_GET['videoId'];
    mysqli_query($conn, "DELETE FROM tblmedia_videos WHERE video_id='$id'");
    $_SESSION['status'] = "Video successfully deleted!";
    header('location:dashboard.php?page=videos');
} else {
    $_SESSION['status'] = "Invalid deletion request!";
    header('location:dashboard.php');
}
exit();
?>