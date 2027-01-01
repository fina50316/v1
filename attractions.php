<?php require_once __DIR__.'/php/database.php'; ?>
<!doctype html>
<html lang="zh-TW">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>景點探索 | KIWI TRAILS</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/attractions.css?v=112307" rel="stylesheet" />
    <link href="css/catalog.css" rel="stylesheet" />
    <link href="css/banner.css?v=112306" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
  </head>

  <body>
    <!-- 導覽列 Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-0">
      <button class="navbar-toggler" type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarCollapse"
          aria-controls="navbarCollapse"
          aria-expanded="false"
          aria-label="切換導覽列">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto mx-lg-auto py-0">
				<a href="index.php" class="nav-item nav-link active">首頁</a>
				<div class="nav-item dropdown">
                    <a href="attractions.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">城市</a>
                    <div class="dropdown-menu m-0">
						<h6 style="margin: 10px 13px 3px;">南島</h1>
                        <a href="attractions.php?city=Queenstown" class="dropdown-item">皇后鎮（Queenstown）</a>
                        <a href="attractions.php?city=Christchurch" class="dropdown-item">基督城（Christchurch）</a>
						<a href="attractions.php?city=Dunedin" class="dropdown-item">但尼丁（Dunedin）</a>
                        <a href="attractions.php?city=TeAnau" class="dropdown-item">蒂阿瑙（Te Anau）</a>
						<a href="attractions.php?city=Akaroa" class="dropdown-item">阿卡羅阿（Akaroa）</a>
						<h6 style="margin: 10px 13px 3px;">北島</h6>
                        <a href="attractions.php?city=Auckland" class="dropdown-item">奧克蘭（Auckland）</a>
                        <a href="attractions.php?city=Wellington" class="dropdown-item">威靈頓（Wellington）</a>
						<a href="attractions.php?city=Rotorua" class="dropdown-item">羅吐魯阿（Rotorua）</a>
                        <a href="attractions.php?city=Taupo" class="dropdown-item">陶波（Taupo）</a>
						<a href="attractions.php?city=Matamata" class="dropdown-item">瑪塔瑪塔（Matamata）</a>
                    </div>
                </div>
				<div class="nav-item dropdown">
                    <a href="index.php#products"
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown">
                        旅遊商品
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="index.php#products"
                        class="dropdown-item">城市觀光與導覽</a>

                        <a href="index.php#products"
                        class="dropdown-item">遊船與水上活動</a>

                        <a href="index.php#products"
                        class="dropdown-item">極限運動與冒險</a>

                        <a href="index.php#products"
                        class="dropdown-item">自然生態與動物</a>

                        <a href="index.php#products"
                        class="dropdown-item">文化歷史與博物館</a>

                        <a href="index.php#products"
                        class="dropdown-item">一日遊與跨城市行程</a>

                        <a href="index.php#products"
                        class="dropdown-item">交通票券</a>
                    </div>
                </div>
            <a href="itinerary.php" class="nav-item nav-link">行程規劃</a>
            <a href="index.php#news" class="nav-item nav-link">最新消息</a>
            <a href="services.php" class="nav-item nav-link">旅遊服務</a>
            <a href="index.php#message" class="nav-item nav-link">留言板</a>
            <a href="member.php" class="nav-item nav-link">會員</a>
            <a href="car.php" class="nav-item nav-link">購物車</a>
          </div>
        </div>
    </nav>
    <!-- 導覽列 End -->

    <!--探索景點 Start -->
    <section class="attraction-list-section py-5">
      <div class="container">
        <div class="section-title text-center mx-auto mb-5"><h1 id="attractionTitle" class="display-4">探索紐西蘭景點</h1><p>點擊景點卡片，查看圖片、簡介並收藏喜愛的地點。</p></div>
        <div id="attractionDatabaseGrid" class="database-grid"></div>
      </div>
    </section>

    <!-- Footer Start -->
    <div class="container-fluid footer-section text-secondary">
      <div class="container">
        <div class="row gx-5">
          <div class="col-lg-8 col-md-6">
            <div class="row gx-5">
              <div class="col-lg-4 col-md-12 pt-3 mb-3">
                <h4 class="text-primary text-uppercase mb-4">聯絡方式</h4>
                <div class="d-flex mb-2">
                  <i class="bi bi-geo-alt text-primary me-2"></i>
                  <p class="mb-0">720臺南市官田區二鎮里工業路40號</p>
                </div>
                <div class="d-flex mb-2">
                  <i class="bi bi-envelope-open text-primary me-2"></i>
                  <p class="mb-0">abc123@gmail.com</p>
                </div>
                <div class="d-flex mb-2">
                  <i class="bi bi-telephone text-primary me-2"></i>
                  <p class="mb-0">06-6985945</p>
                </div>
              </div>
              <div class="col-lg-4 col-md-12 pt-3 mb-3">
                <h4 class="text-primary text-uppercase mb-4">快速連結</h4>
                <div class="footer-links">
                  <a href="#home">首頁</a>
                  <a href="#attractions">探索景點</a>
                  <a href="#products">旅遊商品</a>
                  <a href="#itinerary">行程規劃</a>
                  <a href="#news">最新消息</a>
                  <a href="#services">旅遊服務</a>
                  <a href="#message">留言板</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-inner py-3 fs-4 back-to-top" aria-label="回到頁面頂端">
        <i class="bi bi-arrow-up"></i>
    </a>  

    <!-- JavaScript -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/favorites.js"></script>
    <script src="js/catalog.js"></script>

  </body>
</html>