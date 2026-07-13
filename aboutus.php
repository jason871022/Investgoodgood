<?php
$pageTitle = '關於';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
        <div style="max-width:820px; margin:0 auto;">
            <span class="eyebrow" style="display:inline-block; padding:6px 14px; border-radius:999px; font-size:13px; font-weight:700; color:var(--accent); border:1px solid var(--border-glow); background:rgba(56,189,248,0.08); margin-bottom:16px;">關於我們</span>
            <h1 style="font-size:clamp(28px,4vw,40px); font-weight:900; margin:0 0 20px;">
                關於 <span class="grad-text">投資股股</span>
            </h1>

            <div class="prose">
                <p>歡迎來到「投資股股 Invest GoodGood」——你的一站式股市觀測站。</p>
                <p>我們的使命是為每一位投資者提供即時、全面且深入的市場資訊，幫助你掌握股市脈動，做出更精準的投資決策。無論你是新手投資人還是資深股市玩家，投資股股都將是你不可或缺的股市助手。</p>
                <p>在這裡，我們提供個股行情與即時股市數據，呈現最具價值的洞察，讓你能全面掌握每一刻的市場變動——從個股的即時價格到深入的財報分析，從最新的市場新聞到產業趨勢。</p>

                <h2>我們的核心服務</h2>
                <ul>
                    <li><strong>即時市場資訊：</strong>提供大盤走勢與個股價格波動，讓你快速反應市場變動。</li>
                    <li><strong>個股行情與分析：</strong>詳盡的個股資料，包括即時股價、成交量、本益比、殖利率等，幫助你了解每一檔股票的內在價值。</li>
                    <li><strong>投資專欄與研究：</strong>深度個股分析與產業趨勢文章，讓你洞察市場脈動、抓住投資機會。</li>
                </ul>

                <h2>願景</h2>
                <p>投資股股的願景是成為每位投資者日常投資決策的首選平台。我們希望透過專業的市場資訊與數據分析，成為所有人都能輕鬆掌握的投資工具。</p>
            </div>

            <div style="margin-top:32px; display:flex; gap:12px; flex-wrap:wrap;">
                <a class="btn" href="stocks.php">瀏覽個股行情</a>
                <a class="btn btn-ghost" href="columns.php">閱讀投資專欄</a>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
