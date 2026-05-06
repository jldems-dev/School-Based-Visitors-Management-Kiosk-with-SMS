<?php
require_once "config.php";

$update_sql = "UPDATE `notifications` set `status` = 'sent' where `id` = '{$_POST['id']}' ";
$update = $db->query($update_sql);
echo json_encode($response);