<?php
session_start();
function is_logged_in() { return isset($_SESSION['user_id']); }
function current_user_id(){ return $_SESSION['user_id'] ?? null; }
function require_login_user(){ if(!is_logged_in()){ header('Location: /login.php'); exit; } }
function is_admin(){ return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']===true; }
function require_admin(){ if(!is_admin()){ header('Location: /admin/login.php'); exit; } }
function check_admin($u,$p){ $AU=getenv('FLIX_ADMIN_USER')?:'admin'; $AP=getenv('FLIX_ADMIN_PASS')?:'admin123'; return $u===$AU && $p===$AP; }
?>