<?php
require_once "config.php";

$notif_sql = "SELECT * FROM `notifications` where `status` = 'unsent'";
$notif_qry = $db->query($notif_sql);

$notifs = [];
if($notif_qry->num_rows > 0){
    
    $notifs = $notif_qry->fetch_all(MYSQLI_ASSOC);
}

echo json_encode($notifs);