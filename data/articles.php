<?php
/**
 * 編輯部原創產業專欄（教育用途、非投資建議）。
 * 與 data/columns.json（你 Obsidian 的產業筆記）並存顯示。
 * 每篇用 html 欄位，可含小標、條列、表格。
 */
return [

    'ai-server' => [
        'title' => 'AI 伺服器供應鏈：台灣為何是 AI 硬體的世界工廠',
        'tag' => '產業分析', 'date' => '2026-07-16', 'image' => null,
        'excerpt' => 'AI 把伺服器從標準品推向高度客製的加速運算系統，組裝、散熱、電源幾乎都握在台廠手上。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 訓練與推論的爆發，把伺服器從「標準品」推向「整櫃交付的加速運算系統」，而系統組裝、散熱、電源、板卡幾乎都由台廠掌握，台灣成為 AI 硬體的關鍵生產基地。</p>
<h3>產業結構</h3>
<ul>
<li><strong>運算主體轉移：</strong>傳統伺服器以 CPU 為核心，AI 伺服器改以 GPU／自研 ASIC 為主體，單機的價值量、功耗與散熱需求跳增數倍。</li>
<li><strong>價值往系統整合集中：</strong>從賣主機板變成整櫃（rack）交付，含運算板、交換器、電源、液冷與機櫃，ODM 的整合與量產能力成為門檻。</li>
<li><strong>供應鏈在地化：</strong>雲端大廠要求在地製造與長約綁定，帶動台廠赴美設廠。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>整櫃液冷方案：</strong>高密度機櫃成主流，拉高單櫃價值與台廠含金量。</li>
<li><strong>ASIC 自研浪潮：</strong>雲端大廠自研加速晶片，利多設計服務與先進封裝，也分散對單一 GPU 供應商的依賴。</li>
<li><strong>電源與散熱升級：</strong>單櫃功耗上看百千瓦級，帶動高瓦數電源與液冷滲透。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th><th>定位</th></tr></thead><tbody>
<tr><td>系統組裝 ODM</td><td>鴻海、廣達、緯創／緯穎、英業達</td><td>運算板與整櫃組裝、系統整合</td></tr>
<tr><td>散熱</td><td>奇鋐、雙鴻</td><td>液冷板、散熱模組</td></tr>
<tr><td>電源</td><td>台達電、光寶科</td><td>高瓦數電源、電源系統</td></tr>
<tr><td>板卡與連接</td><td>金像電、嘉澤、貿聯-KY</td><td>高速 PCB、連接器、線纜</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>整櫃方案的出貨節奏與良率爬升</li>
<li>液冷滲透率、單櫃散熱與電源的價值量變化</li>
<li>雲端自研 ASIC 的擴散速度與對 GPU 需求的排擠</li>
<li>台廠赴美設廠的稼動與獲利認列時點</li>
</ul>',
    ],

    'cowos' => [
        'title' => '先進封裝（CoWoS）：AI 晶片的真正瓶頸在這裡',
        'tag' => '產業分析', 'date' => '2026-07-15', 'image' => null,
        'excerpt' => '當製程微縮變慢，把多顆晶片與 HBM 整合在一起的先進封裝，成為決定 AI 晶片效能與供給的關鍵。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>當單純的製程微縮變慢、成本變高，「把運算晶片與高頻寬記憶體整合封裝」的先進封裝（2.5D／3D）成為 AI 晶片效能與供給的真正瓶頸，也是台廠的護城河。</p>
<h3>為什麼重要</h3>
<ul>
<li><strong>整合取代微縮：</strong>用先進封裝把 GPU/ASIC 與 HBM 放在同一載板上，縮短距離、拉高頻寬，效益不輸再縮一個製程節點。</li>
<li><strong>產能就是供給：</strong>AI 晶片一度缺貨，卡的常不是晶圓，而是先進封裝與測試產能。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>2.5D／3D 堆疊：</strong>矽中介層（interposer）、TSV、混合鍵合等技術決定整合密度。</li>
<li><strong>面板級／扇出封裝：</strong>為降成本、放大面積而發展的新路線。</li>
<li><strong>設備與材料在地化：</strong>擴產帶動封測設備、載板、耗材需求。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th><th>定位</th></tr></thead><tbody>
<tr><td>先進封裝主力</td><td>台積電</td><td>2.5D／3D 整合封裝</td></tr>
<tr><td>專業封測</td><td>日月光投控、京元電子</td><td>封裝、測試產能</td></tr>
<tr><td>設備</td><td>辛耘、弘塑、萬潤、家登</td><td>封裝設備、載具</td></tr>
<tr><td>載板／材料</td><td>欣興、南電、景碩</td><td>ABF 載板</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>先進封裝月產能的擴充進度與良率</li>
<li>設備廠的接單能見度與交期</li>
<li>新封裝路線（面板級）落地時程</li>
</ul>',
    ],

    'abf-substrate' => [
        'title' => 'ABF 載板：高速運算的隱形塞子',
        'tag' => '產業分析', 'date' => '2026-07-14', 'image' => null,
        'excerpt' => 'ABF 載板是高階晶片與電路板之間的橋樑，AI 與高速運算讓它從景氣循環財變成結構性吃緊。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>ABF 載板是高階晶片與主機板之間的「橋樑」，層數與面積隨運算複雜度上升，AI／伺服器／網通需求讓它從典型的景氣循環財，走向結構性吃緊與量價齊揚。</p>
<h3>產業結構</h3>
<ul>
<li><strong>技術門檻高：</strong>高層數、細線路、大面積良率不易，擴產前置期長，供給彈性低。</li>
<li><strong>需求分層：</strong>AI GPU/ASIC 用最高階、伺服器 CPU 次之、一般 PC 為基本盤。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>長約與提前擴產：</strong>客戶為鎖定產能提前付款、簽長約。</li>
<li><strong>缺口循環：</strong>高階產能吃緊時，報價與稼動同步走高。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>公司</th><th>定位</th></tr></thead><tbody>
<tr><td>欣興</td><td>ABF 載板龍頭，AI／伺服器主力</td></tr>
<tr><td>南電</td><td>ABF 載板，高階運算</td></tr>
<tr><td>景碩</td><td>載板，涵蓋 BT／ABF</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>高階 ABF 稼動率與報價</li>
<li>擴產進度與資本支出高原期</li>
<li>PC 基本盤與 AI 高階需求的此消彼長</li>
</ul>',
    ],

    'semi-equipment' => [
        'title' => '半導體設備：擴產與國產化的雙引擎',
        'tag' => '產業分析', 'date' => '2026-07-13', 'image' => null,
        'excerpt' => '先進製程與先進封裝擴產、加上設備國產化趨勢，讓台灣半導體設備廠有結構性成長機會。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>先進製程與先進封裝的資本支出、加上「設備與零組件國產化」，讓原本被國際大廠主導的半導體設備，出現台廠切入的結構性機會。</p>
<h3>驅動力</h3>
<ul>
<li><strong>資本支出循環：</strong>晶圓廠與封測擴產帶動設備、耗材、廠務工程需求。</li>
<li><strong>國產替代：</strong>台廠從廠務、零組件、二手設備翻新，逐步往前段設備延伸。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>先進封裝設備：</strong>受惠 CoWoS 類擴產。</li>
<li><strong>檢測與量測：</strong>製程越先進，良率管理越吃重。</li>
<li><strong>廠務工程：</strong>新廠興建的無塵室、氣體、化學供應系統。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>領域</th><th>代表台廠</th></tr></thead><tbody>
<tr><td>封裝／製程設備</td><td>辛耘、弘塑、志聖、京鼎</td></tr>
<tr><td>檢測量測</td><td>致茂、閎康、德律</td></tr>
<tr><td>廠務工程</td><td>帆宣、亞翔、漢唐、聖暉</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>晶圓與封測廠的資本支出方向</li>
<li>台廠切入前段設備的驗證進度</li>
<li>在手訂單與交期能見度</li>
</ul>',
    ],

    'networking' => [
        'title' => '高速網通與交換器：AI 資料中心的神經網路',
        'tag' => '產業分析', 'date' => '2026-07-12', 'image' => null,
        'excerpt' => 'AI 叢集需要把成千上萬顆加速器連在一起，交換器與高速傳輸的速度規格一路往上跳。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 訓練需要把成千上萬顆加速器連成一個叢集，資料中心內部的「連接」變成瓶頸，帶動交換器（Switch）速率規格與高速傳輸元件一路升級。</p>
<h3>產業結構</h3>
<ul>
<li><strong>速率世代升級：</strong>交換器頻寬每一代跳升，帶動晶片、光模組、連接器、PCB 同步升級。</li>
<li><strong>白牌趨勢：</strong>雲端大廠採用白牌交換器，利多台系 ODM。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>高速交換器：</strong>更高頻寬的交換平台放量。</li>
<li><strong>背板與線纜：</strong>機櫃內高速連接需求增加。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th></tr></thead><tbody>
<tr><td>交換器 ODM</td><td>智邦、緯穎、中磊、明泰</td></tr>
<tr><td>網通晶片／IC</td><td>瑞昱</td></tr>
<tr><td>連接器／線纜</td><td>嘉澤、貿聯-KY</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>新一代交換器的導入與放量時點</li>
<li>白牌滲透率與客戶集中度</li>
<li>光模組／連接規格升級的受惠彈性</li>
</ul>',
    ],

    'optical-cpo' => [
        'title' => '光通訊與 CPO：把光帶進晶片旁邊',
        'tag' => '產業分析', 'date' => '2026-07-11', 'image' => null,
        'excerpt' => '資料量爆炸讓「用光傳輸」滲透到更短距離，矽光子與 CPO 是下一個高速互連的關鍵。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 資料中心的傳輸量爆炸，讓「用光取代銅」滲透到越來越短的距離；矽光子與 CPO（共封裝光學）把光學元件搬到交換晶片旁邊，是下一個高速互連的關鍵題材。</p>
<h3>技術脈絡</h3>
<ul>
<li><strong>光模組升級：</strong>速率一代一代往上，單價與用量同步提升。</li>
<li><strong>CPO／矽光子：</strong>降低功耗與延遲，為更高頻寬鋪路，但量產仍在早期。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>高速光模組放量：</strong>資料中心升級直接受惠。</li>
<li><strong>矽光子生態：</strong>晶圓、封裝、被動元件的新供應鏈。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th></tr></thead><tbody>
<tr><td>光通訊元件／模組</td><td>聯亞、波若威、光聖、昇達科</td></tr>
<tr><td>矽光子相關</td><td>穩懋、聯發科相關生態</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>高速光模組的滲透與價格</li>
<li>CPO 從樣品到量產的時程</li>
<li>台廠在矽光子供應鏈的卡位</li>
</ul>',
    ],

    'thermal' => [
        'title' => '散熱與液冷：機櫃越熱，價值越高',
        'tag' => '產業分析', 'date' => '2026-07-10', 'image' => null,
        'excerpt' => 'AI 機櫃功耗飆升讓氣冷不夠用，液冷從選配變標配，散熱模組的含金量大幅提升。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 機櫃功耗越來越高，傳統氣冷散不掉，液冷從「選配」變「標配」，散熱模組在整機的價值量大幅提升，是 AI 硬體最直接受惠的環節之一。</p>
<h3>技術路線</h3>
<ul>
<li><strong>氣冷升級：</strong>更大更密的散熱鰭片與均熱板撐一段。</li>
<li><strong>液冷：</strong>冷板式（cold plate）先普及，浸沒式為長線方向。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>液冷滲透：</strong>冷板、分歧管、快接頭、CDU 需求成長。</li>
<li><strong>單櫃價值量：</strong>散熱佔比隨功耗上升。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th></tr></thead><tbody>
<tr><td>散熱模組／液冷</td><td>奇鋐、雙鴻</td></tr>
<tr><td>風扇／機構</td><td>建準</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>液冷滲透率與客戶導入進度</li>
<li>冷板、CDU 等新品的價值量</li>
<li>浸沒式落地的時程</li>
</ul>',
    ],

    'mlcc' => [
        'title' => '被動元件（MLCC）：不起眼但無所不在',
        'tag' => '產業分析', 'date' => '2026-07-09', 'image' => null,
        'excerpt' => '每台裝置都要用到成千上萬顆 MLCC，AI 伺服器與車用把高階規格的需求往上推。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>MLCC（積層陶瓷電容）是所有電子產品的必需品，單價低但用量龐大；AI 伺服器、車用、高階手機把「高容、高壓、小型化」的高階規格需求往上推，帶動產品結構優化。</p>
<h3>產業特性</h3>
<ul>
<li><strong>典型景氣循環：</strong>需求與庫存波動大，報價隨供需擺盪。</li>
<li><strong>規格分層：</strong>一般消費級競爭激烈，高階車規／伺服器級毛利較佳。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>AI 伺服器用量增：</strong>單機被動元件用量提升。</li>
<li><strong>車用規格：</strong>電動車與 ADAS 拉動高可靠度需求。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>公司</th><th>定位</th></tr></thead><tbody>
<tr><td>國巨</td><td>被動元件整合，涵蓋 MLCC／電阻</td></tr>
<tr><td>華新科、禾伸堂</td><td>MLCC 供應</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>庫存水位與稼動率</li>
<li>高階（車規／伺服器）產品佔比</li>
<li>報價與產品組合變化</li>
</ul>',
    ],

    'power-grid' => [
        'title' => '重電與電網：AI 用電催出的長線題材',
        'tag' => '產業分析', 'date' => '2026-07-08', 'image' => null,
        'excerpt' => '資料中心用電暴增、加上電網老化與能源轉型，讓重電設備進入難得的長期擴張。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 資料中心用電暴增、電網老化更新、加上再生能源併網，讓變壓器、開關設備等重電產品進入難得的長期擴張循環，訂單能見度拉長。</p>
<h3>驅動力</h3>
<ul>
<li><strong>電力需求結構改變：</strong>資料中心成為新的用電大戶。</li>
<li><strong>電網投資：</strong>強韌電網、輸配電更新帶動設備需求。</li>
<li><strong>能源轉型：</strong>綠電併網需要更多電力設備。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>變壓器供不應求：</strong>全球性缺口拉長交期。</li>
<li><strong>海外訂單：</strong>台廠切入國際電力市場。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>公司</th><th>定位</th></tr></thead><tbody>
<tr><td>士電、中興電、華城</td><td>變壓器、重電設備</td></tr>
<tr><td>亞力</td><td>配電盤、電力設備</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>在手訂單與交期</li>
<li>海外市場拓展與毛利</li>
<li>電網投資政策的推進</li>
</ul>',
    ],

    'pcb' => [
        'title' => 'PCB：AI 把電路板推向高速高多層',
        'tag' => '產業分析', 'date' => '2026-07-07', 'image' => null,
        'excerpt' => 'AI 伺服器與交換器需要更高速、更高層數的電路板，材料與製程升級改變 PCB 的價值結構。',
        'source' => '投資股股編輯部整理',
        'html' => '
<p><strong>一句話主軸：</strong>AI 伺服器與高速交換器需要更高速率、更多層、更低損耗的電路板，帶動高階 PCB 與高速銅箔基板（CCL）材料升級，價值量與技術門檻同步提高。</p>
<h3>產業結構</h3>
<ul>
<li><strong>分層明顯：</strong>高速高多層板、HDI、載板各有專精，AI 需求集中在高階。</li>
<li><strong>材料是關鍵：</strong>低損耗 CCL 決定高速訊號品質，供給相對集中。</li>
</ul>
<h3>關鍵題材</h3>
<ul>
<li><strong>高速板放量：</strong>伺服器與交換器升級直接受惠。</li>
<li><strong>材料升級：</strong>低損耗等級的 CCL 需求成長。</li>
</ul>
<h3>台廠個股地圖</h3>
<table><thead><tr><th>環節</th><th>代表台廠</th></tr></thead><tbody>
<tr><td>高速／高多層 PCB</td><td>金像電、健鼎、燿華</td></tr>
<tr><td>CCL 材料</td><td>台光電、聯茂、台燿</td></tr>
<tr><td>HDI／載板</td><td>欣興、健鼎</td></tr>
</tbody></table>
<h3>觀察重點</h3>
<ul>
<li>高階板佔比與稼動</li>
<li>低損耗 CCL 的供需與報價</li>
<li>伺服器平台世代切換的節奏</li>
</ul>',
    ],

];
