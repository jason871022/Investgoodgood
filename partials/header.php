<?php
// 共用頂部導覽列。依登入狀態切換右側選單。
// 各頁只要 include 本檔即可，改導覽列只需改這一個檔。
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedIn = isset($_SESSION['user']);
?>
<header>
    <div class="nav-left">
        <ul>
            <li><a href="home.php">首頁</a></li>
            <li><a href="#">熱門排行</a></li>
            <li><a href="watchlist.php">我的自選股</a></li>
            <li><a href="elite.php">我的訂閱服務</a></li>
        </ul>
    </div>
    <div class="nav-right">
        <ul>
            <?php if ($loggedIn): ?>
                <li><a href="member.php">會員專區</a></li>
                <li><a href="subscribe.php">訂閱功能</a></li>
                <li><a href="#">通知中心</a></li>
                <li><a href="logout.php">登出<?php
                    if (!empty($_SESSION['name'])) {
                        echo '（' . htmlspecialchars($_SESSION['name']) . '）';
                    }
                ?></a></li>
            <?php else: ?>
                <li><a href="login.php">登入/註冊</a></li>
                <li><a href="subscribe.php">訂閱功能</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
