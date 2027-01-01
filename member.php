<?php require_once __DIR__.'/php/database.php'; ?>
<!doctype html>
<html lang="zh-TW">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>會員｜KIWI TRAILS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/pages.css?v=112306" rel="stylesheet" />
    <link href="css/banner.css?v=112306" rel="stylesheet" />
  </head>
  <body>
    <nav
      class="navbar navbar-expand-lg bg-white navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-0"
    >
      <div class="container-fluid">
        <a class="navbar-brand d-lg-none fw-bold" href="index.php"
          >KIWI TRAILS</a
        >
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarCollapse"
          aria-controls="navbarCollapse"
          aria-expanded="false"
          aria-label="切換導覽列"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
          <div class="navbar-nav ms-auto mx-lg-auto py-0">
            <a href="index.php" class="nav-item nav-link">首頁</a>
            <div class="nav-item dropdown">
              <a
                href="attractions.php"
                class="nav-link dropdown-toggle"
                data-bs-toggle="dropdown"
                >城市</a
              >
              <div class="dropdown-menu m-0">
                <h6 class="dropdown-heading">南島</h6>
                <a href="attractions.php?city=Queenstown" class="dropdown-item"
                  >皇后鎮（Queenstown）</a
                ><a
                  href="attractions.php?city=Christchurch"
                  class="dropdown-item"
                  >基督城（Christchurch）</a
                ><a href="attractions.php?city=Dunedin" class="dropdown-item"
                  >但尼丁（Dunedin）</a
                ><a href="attractions.php?city=TeAnau" class="dropdown-item"
                  >蒂阿瑙（Te Anau）</a
                ><a href="attractions.php?city=Akaroa" class="dropdown-item"
                  >阿卡羅阿（Akaroa）</a
                >
                <h6 class="dropdown-heading">北島</h6>
                <a href="attractions.php?city=Auckland" class="dropdown-item"
                  >奧克蘭（Auckland）</a
                ><a
                  href="attractions.php?city=Wellington"
                  class="dropdown-item"
                  >威靈頓（Wellington）</a
                ><a href="attractions.php?city=Rotorua" class="dropdown-item"
                  >羅吐魯阿（Rotorua）</a
                ><a href="attractions.php?city=Taupo" class="dropdown-item"
                  >陶波（Taupo）</a
                ><a href="attractions.php?city=Matamata" class="dropdown-item"
                  >瑪塔瑪塔（Matamata）</a
                >
              </div>
            </div>
            <div class="nav-item dropdown">
              <a
                href="index.php#products"
                class="nav-link dropdown-toggle"
                data-bs-toggle="dropdown"
                >旅遊商品</a
              >
              <div class="dropdown-menu m-0">
                <a href="index.php#products" class="dropdown-item"
                  >城市觀光與導覽</a
                ><a
                  href="index.php#products"
                  class="dropdown-item"
                  >遊船與水上活動</a
                ><a
                  href="index.php#products"
                  class="dropdown-item"
                  >極限運動與冒險</a
                ><a href="index.php#products" class="dropdown-item"
                  >自然生態與動物</a
                ><a href="index.php#products" class="dropdown-item"
                  >文化歷史與博物館</a
                ><a href="index.php#products" class="dropdown-item"
                  >一日遊與跨城市行程</a
                ><a
                  href="index.php#products"
                  class="dropdown-item"
                  >交通票券</a
                >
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
      </div>
    </nav>
    <main>
      <section class="page-section">
        <div class="container">
          <div class="section-heading">
            <h1>會員中心</h1>
          </div>
        </div>
        <div class="container member-wrap">
          <div class="content-card member-card">
            <div class="member-tabs">
              <button
                type="button"
                class="member-tab active"
                data-member-tab="login"
              >
                會員登入</button
              ><button
                type="button"
                class="member-tab"
                data-member-tab="register"
              >
                註冊帳號
              </button>
            </div>
            <form id="loginForm" class="member-form">
              <h2>歡迎回來</h2>
              <p>登入 KIWI TRAILS 會員</p>
              <label for="loginEmail">電子郵件</label
              ><input
                id="loginEmail"
                type="email"
                required
                placeholder="name@example.com"
              /><label for="loginPassword">密碼</label
              ><input
                id="loginPassword"
                type="password"
                required
                minlength="6"
                placeholder="至少 6 個字元"
              /><button class="btn btn-primary w-100 py-3" type="submit">
                登入
              </button>
              <p class="form-feedback" id="loginFeedback" role="status"></p>
            </form>
            <form id="registerForm" class="member-form" hidden>
              <h2>建立會員帳號</h2>
              <p>填寫基本資料，開始規劃旅程</p>
              <label for="registerName">姓名</label
              ><input id="registerName" name="name" required maxlength="50" /><label
                for="registerEmail"
                >電子郵件</label
              ><input
                id="registerEmail"
                type="email"
                required
                placeholder="name@example.com"
              /><label for="registerPassword">設定密碼</label
              ><input
                id="registerPassword"
                type="password"
                required
                minlength="6"
              /><button class="btn btn-primary w-100 py-3" type="submit">
                建立帳號
              </button>
              <p class="form-feedback" id="registerFeedback" role="status"></p>
            </form>
            </div>
        </div>
      </section>
    <div class="container text-end mb-4"><button id="logoutBtn" class="btn btn-outline-secondary" type="button">會員登出</button> <a id="adminEntry" href="admin.html" class="btn btn-outline-success" hidden>管理後台</a></div>
    </main>
    <footer class="site-footer">
      <div class="container">
        <div class="row gy-4">
          <div class="col-md-6">
            <h4>KIWI TRAILS</h4>
            <p>下一站，紐西蘭！探索未知風景，收藏專屬於你的旅行回憶。</p>
          </div>
          <div class="col-md-3">
            <h5>快速連結</h5>
            <a href="attractions.php">探索城市</a
            ><a href="index.php#products">旅遊商品</a
            ><a href="itinerary.php">行程規劃</a>
          </div>
          <div class="col-md-3">
            <h5>旅遊協助</h5>
            <a href="services.php">旅遊服務</a><a href="index.php#message">留言板</a
            ><a href="member.php">會員中心</a>
          </div>
        </div>
        </div>
    </footer>
    <a
      href="#"
      class="btn btn-primary border-inner py-3 fs-4 back-to-top"
      aria-label="回到頁面頂端"
      ><i class="bi bi-arrow-up"></i
    ></a>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/pages.js"></script>
  </body>
</html>