<?php require_once __DIR__.'/php/database.php'; ?>
<!doctype html>
<html lang="zh-Hant">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>行程規劃｜KIWI TRAILS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+TC:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/itinerary.css?v=112306" />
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

    <main class="app-shell">
      <aside class="sidebar">
        <div class="side-heading">
          <span>我的行程</span
          ><button id="newTripBtn" class="icon-add" title="新增行程">＋</button>
        </div>
        <div id="tripList" class="trip-list"></div>
        <div class="side-bottom"><span>☘</span> 讓每一段旅程，都成為故事。</div>
      </aside>

      <section class="planner">
        <div class="page-heading">
          <div>
            <h1>行程規劃</h1>
            <p>把收藏的景點排進旅程，開始探索紐西蘭。</p>
          </div>
          <button id="editTripBtn" class="button button-outline">
            ✎ 編輯行程
          </button>
        </div>
        <section class="trip-summary">
          <div class="trip-summary-main">
            <span class="summary-icon">✈</span>
            <div>
              <h2 id="currentTripName">我的紐西蘭之旅</h2>
              <p id="tripMeta">選擇日期，安排你的每日旅程</p>
            </div>
          </div>
          <div class="summary-days">
            <strong id="tripDayCount">5</strong><span>天旅程</span>
          </div>
        </section>

        <div class="day-toolbar">
          <div>
            <h3>每日行程</h3>
            <span id="dayHint">選擇日期查看當天安排</span>
          </div>
          <div class="day-actions">
            <button id="removeDayBtn" class="button button-outline" type="button">－ 減少一天</button>
            <button id="addDayBtn" class="button button-light" type="button">＋ 增加一天</button>
          </div>
        </div>
        <div id="dayTabs" class="day-tabs"></div>

        <div class="selected-day-head">
          <div>
            <span class="day-kicker" id="selectedDayKicker">DAY 01</span>
            <h2 id="selectedDateTitle">第一天</h2>
          </div>
          <button id="addAttractionBtn" class="button button-primary">
            ＋ 加入收藏景點
          </button>
        </div>

        <div id="attractionList" class="attraction-list"></div>
        <div id="emptyDay" class="empty-state hidden">
          <div class="empty-illustration">🏞️</div>
          <h3>這一天還沒有安排景點</h3>
          <p>從你的收藏中加入景點，打造專屬行程。</p>
          <button class="button button-primary" id="emptyAddBtn">
            ＋ 選擇收藏景點
          </button>
        </div>

        <div class="route-note">
          <span>ⓘ</span> 拖曳景點卡片或使用上下箭頭，即可調整參觀順序。
        </div>
      </section>

      <aside class="map-panel">
        <div class="map-top">
          <div>
            <h3>行程地圖</h3>
          </div>
          <span class="map-live"><i></i> 地圖同步</span>
        </div>
        <div class="map-controls">
          <div class="map-action-row">
            <button id="routeBtn" class="button button-primary route-button" type="button">⌁ 顯示開車路線</button>
            <button id="fitMapBtn" class="map-icon-btn" type="button" title="顯示全部景點">⛶</button>
          </div>
          <p id="routeDuration" class="route-duration" aria-live="polite">依照景點順序規劃開車路線</p>
          <button id="routeGoogleBtn" class="button button-outline route-google-btn" type="button" disabled>在 Google 地圖開啟 ↗</button>
        </div>
        <div id="map" role="application" aria-label="Google 地圖行程規劃"></div>
        <div class="map-legend">
          <span><i class="legend-dot"></i> 行程景點</span
          ><span><i class="legend-line"></i> 景點路線</span>
        </div>
        <div class="map-footer">
          <span id="mapCount">目前 0 個景點</span><span>Google Maps</span>
        </div>
      </aside>
    </main>

    <!-- 新增 / 編輯行程 -->
    <dialog id="tripDialog" class="planner-dialog">
      <form id="tripForm" method="dialog">
        <div class="modal-head">
          <div>
            <h2 id="tripDialogTitle">新增行程</h2>
          </div>
          <button type="button" class="close-btn" data-close="tripDialog">
            ×
          </button>
        </div>
        <label
          >行程名稱<input
            id="tripNameInput"
            type="text"
            maxlength="40"
            placeholder="例如：南島自駕之旅"
            required
        /></label>
        <div class="form-grid">
          <label
            >出發日期<input id="tripDateInput" type="date" required /></label
          ><label
            >旅遊天數<input
              id="tripDaysInput"
              type="number"
              min="1"
              max="30"
              value="5"
              required
          /></label>
        </div>
        <p class="form-help">
          修改天數時，系統會自動新增或移除每日行程；若移除的日期已有景點，請先確認。
        </p>
        <div class="modal-actions">
          <button
            type="button"
            class="button button-outline"
            data-close="tripDialog"
          >
            取消</button
          ><button class="button button-primary" type="submit">儲存行程</button>
        </div>
      </form>
    </dialog>

    <!-- 從收藏加入景點 -->
    <dialog id="favoriteDialog" class="planner-dialog favorite-modal">
      <div class="modal-head">
        <div>
          <span class="eyebrow">MY FAVORITES</span>
          <h2>加入收藏景點</h2>
          <p>選擇要加入這一天的景點。</p>
        </div>
        <button type="button" class="close-btn" data-close="favoriteDialog">
          ×
        </button>
      </div>
      <div class="favorite-tools">
        <input
          id="favoriteSearch"
          type="search"
          placeholder="搜尋景點或城市…"
        /><select id="favoriteCity">
          <option value="">全部城市</option>
        </select>
      </div>
      <div id="favoriteChoices" class="favorite-choices"></div>
      <div class="modal-actions">
        <button
          type="button"
          class="button button-outline"
          data-close="favoriteDialog"
        >
          取消</button
        ><button
          type="button"
          id="confirmFavoritesBtn"
          class="button button-primary"
        >
          加入選取景點
        </button>
      </div>
    </dialog>

    <!-- JavaScript -->
    <script src="js/google-maps-config.js"></script>
    <script src="js/app.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

  </body>
</html>