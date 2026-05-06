<?php
session_start();
$db = new mysqli('localhost', 'root', '', 's-bvmk');
if($db->connect_error) {
  exit('Error connecting to database');
}