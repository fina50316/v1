<?php require_once __DIR__.'/php/database.php'; ?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>旅遊服務｜KIWI TRAILS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@100..900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/pages.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-white navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-0">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="切換導覽列"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <div class="navbar-nav ms-auto mx-lg-auto py-0">
        <a href="index.php" class="nav-item nav-link">首頁</a>
        <a href="attractions.php" class="nav-item nav-link">城市</a>
        <a href="index.php#products" class="nav-item nav-link">旅遊商品</a>
        <a href="itinerary.php" class="nav-item nav-link">行程規劃</a>
        <a href="index.php#news" class="nav-item nav-link">最新消息</a>
        <a href="services.php" class="nav-item nav-link active">旅遊服務</a>
        <a href="index.php#message" class="nav-item nav-link">留言板</a>
        <a href="member.php" class="nav-item nav-link">會員</a>
        <a href="car.php" class="nav-item nav-link">購物車</a>
      </div>
    </div>
  </nav>
  <main>
    <!-- 旅遊服務 Start-->
    <section class="container-fluid py-6 travel-service-section" id="services">
        <div class="container">
            <div class="section-title position-relative text-center mx-auto mb-5 pb-3"
                style="max-width: 600px;">
                <h1 class="display-4 text-uppercase">旅遊服務</h1>
            </div>
            <div class="row g-4">
                <!-- 入出境須知 -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <h4>入出境須知</h4>
                        <p>
                            從簽證申請到入境規定，
                            提前了解相關注意事項，讓出發更加順利。
                        </p>
                        <a href="#entry" class="service-more">
                            了解更多
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <!-- 實用資訊 -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h4>實用資訊</h4>
                        <p>
                            認識當地文化、貨幣、交通與生活資訊，
                            輕鬆做好旅行準備。
                        </p>
                        <a href="#information" class="service-more">
                            了解更多
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>
                <!-- 緊急情況 -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>緊急情況</h4>
                        <p>
                            提供緊急聯絡、醫療協助與事故處理資訊，
                            讓旅途中多一份安心。
                        </p>
                        <a href="#emergency" class="service-more">
                            了解更多
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
            <div class="service-columns container mt-5">
              <div class="service-latest">
                <div class="service-updated">資訊更新日期：2026 年 12 月 7 日</div>
                <section id="entry" class="service-block content-card">
                  <span class="section-kicker">01 / BEFORE YOU GO</span><h2>入境與旅行準備</h2>
                  <ul class="service-bullets">
                    <li>持台灣晶片護照且符合免簽條件者，可免簽停留最多 90 天；出發前仍須申請 NZeTA，並支付適用的 IVL。</li>
                    <li>NZeTA 建議預留最多 72 小時處理，請使用紐西蘭移民局官方網站或官方 App。</li>
                    <li>所有入境旅客都須完成 NZ Traveller Declaration（NZTD）；搭機旅客可在旅程開始前 24 小時內提交。</li>
                    <li>食品、植物、動物產品、泥土及戶外裝備可能涉及生物安全規定；不確定就申報。</li>
                  </ul>
                  <div class="service-source-links"><a href="https://www.immigration.govt.nz/visas/new-zealand-electronic-travel-authority-nzeta/" target="_blank" rel="noopener">NZeTA／移民局 ↗</a><a href="https://www.immigration.govt.nz/visit/what-you-need-to-visit-new-zealand/arriving-in-new-zealand/" target="_blank" rel="noopener">入境與 NZTD ↗</a><a href="https://www.mofa.gov.tw/CountryInfo.aspx?CASN=5&n=5&s=77&sms=33" target="_blank" rel="noopener">外交部紐西蘭國家資訊 ↗</a></div>
                </section>
                <section id="information" class="service-block content-card">
                  <span class="section-kicker">02 / PRACTICAL TIPS</span><h2>旅途中實用資訊</h2>
                  <ul class="service-bullets">
                    <li><strong>貨幣：</strong>紐西蘭使用紐西蘭元（NZD），主要城市信用卡與感應支付普遍可用。</li>
                    <li><strong>小費：</strong>一般不強制也不期待給小費；若服務特別出色，可自行決定是否致謝。</li>
                    <li><strong>電力：</strong>使用 Type I 三扁腳插頭，電壓 230/240V、50Hz；台灣插頭通常需要轉接頭。</li>
                    <li><strong>時差：</strong>紐西蘭標準時間比台灣快 4 小時；夏令時間比台灣快 5 小時。</li>
                    <li><strong>自駕：</strong>紐西蘭靠左行駛；出發前確認駕照文件、租車保險及道路狀況。</li>
                  </ul>
                  <div class="service-source-links"><a href="https://www.newzealand.com/nz/feature/new-zealand-currency/" target="_blank" rel="noopener">貨幣與現金 ↗</a><a href="https://www.newzealand.com/nz/feature/internet-and-wifi-access-in-new-zealand/" target="_blank" rel="noopener">插頭與電壓 ↗</a><a href="https://www.newzealand.com/us/feature/new-zealand-time-zones/" target="_blank" rel="noopener">時區與夏令時間 ↗</a></div>
                </section>
                <section id="emergency" class="emergency-panel">
                  <span class="section-kicker">03 / SAFETY</span><h2>緊急情況</h2><p>警察、消防或救護車緊急事故請撥打：</p><div class="emergency-number">111</div><p>非緊急警察案件可使用 105。旅途中請留意天候、道路封閉與戶外活動安全公告。</p><a href="https://www.police.govt.nz/" target="_blank" rel="noopener">New Zealand Police ↗</a><a href="https://www.metservice.com/" target="_blank" rel="noopener">紐西蘭氣象服務 ↗</a>
                </section>
              </div>
              <aside class="service-faq content-card"><span class="section-kicker">TRAVEL FAQ</span><h2>紐西蘭旅遊常見問答</h2>
                <details open><summary>紐西蘭旅遊天數幾天比較好？</summary><p>第一次造訪若想兼顧南北島，建議安排約 10–14 天；若只有 7 天，建議集中玩一個島。</p></details>
                <details><summary>紐西蘭有給小費的文化或習慣嗎？</summary><p>沒有強制或普遍期待的小費文化。若對服務特別滿意，可自行選擇給予。</p></details>
                <details><summary>紐西蘭電壓多少？需要帶轉接頭嗎？</summary><p>電壓為 230/240V、50Hz，插座為 Type I 三扁腳。從台灣出發建議攜帶 Type I 轉接頭。</p></details>
                <details><summary>入境紐西蘭有哪些事項要特別留意？</summary><p>出發前確認 NZeTA、IVL 與 NZTD。食品、植物、肉類、動物產品、泥土及戶外裝備請確認申報規定，不確定就申報。</p></details>
                <p class="faq-disclaimer">簽證、入境、生物安全與費用規定可能調整；出發前請以官方網站最新公告為準。</p>
              </aside>
            </div>

    <!-- 旅遊服務 end-->

  </main>
  <footer class="site-footer"><div class="container"><div class="row gy-4">
    <div class="col-md-6"><h4>KIWI TRAILS</h4><p>下一站，紐西蘭！探索未知風景，收藏專屬於你的旅行回憶。</p></div>
    <div class="col-md-3"><h5>快速連結</h5><a href="index.php">首頁</a><a href="attractions.php">探索城市</a><a href="index.php#products">旅遊商品</a><a href="itinerary.php">行程規劃</a></div>
    <div class="col-md-3"><h5>旅遊協助</h5><a href="services.php">旅遊服務</a><a href="index.php#message">留言板</a><a href="member.php">會員中心</a></div>
  </div></div></footer>
  <a href="#" class="btn btn-primary border-inner py-3 fs-4 back-to-top" aria-label="回到頁面頂端"><i class="bi bi-arrow-up"></i></a>
  <script src="js/bootstrap.bundle.min.js"></script><script src="js/main.js"></script><script src="js/navbar.js"></script>
</body>
</html>