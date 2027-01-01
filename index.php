<?php require_once __DIR__.'/php/database.php'; ?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="utf-8">
    <title>KIWI TRAILS｜下一站，紐西蘭！</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="紐西蘭旅遊、景點探索、旅遊商品、行程規劃" name="keywords">
    <meta content="探索紐西蘭城市、景點與旅遊體驗，規劃專屬旅行回憶。" name="description">
    <link href="image/kiwi.png" rel="icon" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@100..900&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700&family=Satisfy&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/catalog.css" rel="stylesheet">
    <link href="css/pages.css" rel="stylesheet">
    <link href="css/catalog.css" rel="stylesheet">
</head>

<body class="home-page">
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
						<h6 style="margin: 10px 13px 3px;">南島</h6>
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
				<a href="#products" class="nav-item nav-link">旅遊商品</a>
            <a href="itinerary.php" class="nav-item nav-link">行程規劃</a>
            <a href="#news" class="nav-item nav-link">最新消息</a>
            <a href="services.php" class="nav-item nav-link">旅遊服務</a>
            <a href="#message" class="nav-item nav-link">留言板</a>
            <a href="member.php" class="nav-item nav-link">會員</a>
            <a href="car.php" class="nav-item nav-link">購物車</a>
          </div>
        </div>
    </nav>
    <!-- 導覽列 End -->

    <!-- 橫幅 Start -->
    <div class="container-fluid py-5 hero-header"  id="home">
        <div class="container py-5">
            <div class="row justify-content-start">
                <div class="col-lg-9 text-center text-lg-start">
                    <h1 class="display-1 text-uppercase text-white mb-4">下一站，紐西蘭</h1>
                    <h2 class="text-uppercase text-white">探索未知風景收藏專屬於你的旅行回憶</h2>
                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start pt-5">
                        <a href="#attractions" class="btn btn-primary border-inner py-3 px-5 me-5">出發去旅行 →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- 橫幅 End -->

    <!-- 關於 Start -->
    <section class="container-fluid py-6 attraction-section">
        <div class="container">
            <div class=" section-title position-relative text-center mx-auto mb-5" style="max-width: 600px;">
                <h1 class="display-4 text-uppercase">歡迎來到 - 紐西蘭 - </h1>
            </div>
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0 " style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="image/about.jpg" style="object-fit: contain; object-position: top; ;">
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 pb-5">
					
                    <h3 class="mb-4">在遙遠的南太平洋，有一座宛如童話般的國度——紐西蘭</h3><br>
                    <h5 class="mb-3"><b>紐西蘭人的代稱：Kiwi（奇異鳥）</b><br><br>第一次世界大戰期間，紐西蘭軍人因制服上的奇異鳥徽章，被盟軍暱稱為「Kiwis」，這個稱呼逐漸流傳開來，成為紐西蘭人的代稱。<br>——奇異鳥也是紐西蘭獨有的珍稀鳥類與重要象徵。<br><br><br><br>
						<b>毛利傳說：Aotearoa（長白雲之鄉）</b><br>
						根據毛利人的口述，早期航海家庫佩（Kupe）與妻子遠航時，看見地平線上綿延的白雲，因而將這片土地命名為「Aotearoa」，意思是「長白雲之鄉」。<br>
						——「Aotearoa」就此成為紐西蘭在毛利語中的美麗稱呼。</h5>
                </div>
            </div>
        </div>
    </section>
    <!-- 關於 End -->
	
    <!--探索景點 Start -->
    <section class="container-fluid attraction-section" id="attractions">
        <div class="container-fluid px-5">
            <div class="section-title position-relative text-center mx-auto mb-5 pb-3" style="max-width: 600px;">
                <h1 class="display-4 text-uppercase">探索城市</h1>
            </div>
            <div class="tab-class text-center">
                <div class="d-flex flex-nowrap justify-content-center gap-2 mb-3">
                    <button class="category-btn active"
                            type="button" onclick="switchIsland('tab-1', this)">
                        南島
                    </button>
                    <button class="category-btn"
                            type="button" onclick="switchIsland('tab-2', this)">
                        北島
                    </button>
                </div>
                <div class="tab-content">
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="attraction-grid">
                            <a href="attractions.php?city=Queenstown" class="attraction-item">
                                <div class="attraction-card">
                                    <img src="image/Queenstown.jpg" alt="Queenstown" class="attraction-image">
                                    <h5 class="attraction-name">皇后鎮（Queenstown）</h5>
                                </div>
                                <div class="attraction-info">
                                    <p>穿梭湖畔與山巒之間，開啟充滿驚喜的冒險旅程。</p>
                                    <span class="attraction-link">
                                        探索更多 →
                                    </span>
                                </div>
                            </a>
                            
                        </div>
                    </div>
                    <div id="tab-2" class="tab-pane fade p-0">
                        <div class="attraction-grid">
                            <a href="attractions.php?city=Auckland" class="attraction-item">
                                <div class="attraction-card">
                                    <img src="image/Auckland.jpg" alt="Auckland" class="attraction-image">
                                    <h5 class="attraction-name">奧克蘭（Auckland）</h5>
                                </div>
                                <div class="attraction-info">
                                    <p>穿梭繁華港灣與多元街區，感受帆船之都的活力與魅力。</p>
                                    <span class="attraction-link">
                                        探索更多 →
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 探索景點 End -->

    <!-- 旅遊商品 Start -->
    <section class="container-fluid py-6 attraction-section" id="products">
      <div class="container">
        <div class="section-title text-center mx-auto mb-5"><h1 class="display-4 text-uppercase">旅遊商品</h1><p>直接瀏覽商品資訊，加入購物車即可建立展示訂單。</p></div>
        <div id="homeProductGrid" class="database-grid"></div>
      </div>
    </section>
    <!-- 旅遊商品 End -->

    <!-- 旅遊規劃 Start -->
    <section class="container-fluid bg-offer my-5 py-5"  id="itinerary">
        <div class="container py-5">
            <div class="row gx-5 justify-content-center">
                <div class="col-lg-7 text-center">
                    <div class=" text-center mx-auto mb-2 pb-3" style="max-width: 800px;">
                        <h2 class="display-4  text-white">下一站，由你決定！</h2>
                    </div>
                    <p class="text-white mb-4 pb-3">從心儀的景點到精彩的體驗，打造專屬於你的紐西蘭冒險旅程</p>
                    <a href="itinerary.php" class="btn btn-primary border-inner py-3 px-5 me-3">開始規劃</a>
                </div>
            </div>
        </div>
    </section>
    <!-- 旅遊規劃 End -->

    <!-- 最新消息 start-->
    <section class="container-fluid  news-section" id="news">
        <div class="container">
            <!-- 區塊標題 -->
            <div class="section-title position-relative text-center mx-auto mb-5 pb-3">
                <h1  class="display-4 text-uppercase">最新消息</h1>
            </div>

            <!-- 消息列表 -->
            <div class="news-list" id="homeNewsList">

                <a href="#news" class="news-item">
                    <span class="news-date">2026-09-08</span>
                    <span class="news-label">最新</span>
                    <span class="news-title">
                        2026年中秋及教師節連假交通疏運計畫公告
                    </span>
                </a>
            </div>
        </div>
    </section>
    <!-- 最新消息 end-->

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
                        <a href="services.php#entry" class="service-more">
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
                        <a href="services.php#information" class="service-more">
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
                        <a href="services.php#emergency" class="service-more">
                            了解更多
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 旅遊服務 end-->

    <!-- 留言板 -->
    <section class="container-fluid py-6 message-section" id="message">
        <div class="container-fluid px-4">
            <!-- 區塊標題 -->
            <div class="section-title position-relative text-center mx-auto mb-5 pb-3"
                    style="max-width: 600px;">
                <h1>留言板</h1>
            </div>
            <div class="row g-4">
                <!-- 留言輸入區 -->
                <div class="col-lg-6">
                    <div class="message-form">
                        <h4>留下你的旅行足跡</h4>
                        <p class="message-form-text">
                            歡迎分享你的旅遊經驗與心得！
                        </p>
                        <form id="homeMessageForm" action="php/message_add.php" method="POST">
                            <div class="mb-3">
                                <label for="message-name">留言者</label>
                                <input type="text"
                                    id="message-name"
                                    name="member_name"
                                    class="form-control"
                                    placeholder="請輸入姓名"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="message-email">電子郵件</label>
                                <input type="email"
                                    id="message-email"
                                    name="email"
                                    class="form-control"
                                    placeholder="name@example.com"
                                    required>
                                <label for="message-title">留言標題</label>
                                <input type="text"
                                    id="message-title"
                                    name="message_title"
                                    class="form-control"
                                    placeholder="請輸入留言標題"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="message-content">留言內容</label>
                                <textarea id="message-content"
                                        name="message_content"
                                        class="form-control"
                                        rows="5"
                                        placeholder="分享你的旅行心得..."
                                        required></textarea>
                            </div>
                            <button type="submit" class="message-submit">
                                送出留言
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 留言列表 -->
                <div class="col-lg-6">
                    <div class="message-list">
                        <div class="message-list-header">
                            <h4>旅人分享</h4>
                            <span>最新留言</span>
                        </div>

                        <!-- 留言 1 -->
                        <div class="message-item">
                            <div class="message-avatar">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="message-content">
                                <div class="message-meta">
                                    <strong>旅遊愛好者</strong>
                                    <span>2026-09-20</span>
                                </div>
                                <h5>皇后鎮真的太美了！</h5>
                                <p>
                                    這次去了皇后鎮搭乘 Skyline 纜車，
                                    從山頂看下去的風景真的非常漂亮，
                                    很推薦大家安排這個行程！
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                                <a href="services.php">旅遊服務</a>
                                <a href="index.php#message">留言板</a>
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
    <script src="js/home.js"></script>
    <script src="js/catalog.js"></script>
    <script src="js/pages.js"></script>

</body>

</html>