<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once '../includes/config.php';
require_once '../includes/db.php';
