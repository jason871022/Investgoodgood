<?php
// 網站入口：已登入導向首頁，未登入導向登入頁
session_start();
if (isset($_SESSION['user'])) {
    header('Location: home.php');
} else {
    header('Location: login.php');
}
exit;
