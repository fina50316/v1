# KIWI TRAILS PHP / MySQL 版本

## 啟動方式
1. 使用 XAMPP 啟動 Apache 與 MySQL。
2. 在 phpMyAdmin 匯入 `database/kiwi_trails.sql`，建立 `kiwi_trails` 資料庫與資料表。
3. 確認 `php/database.php` 的主機、資料庫名稱、帳號與密碼符合本機設定（預設 localhost / kiwi_trails / root / 空密碼）。
4. 將專案放在 XAMPP 的 `htdocs` 目錄，使用 `http://localhost/v1/index.php` 開啟。PHP 不能直接用 GitHub Pages 執行。
5. 先透過 `member.php` 註冊會員，再測試會員行程、收藏與建立展示訂單。

## PHP 頁面
- `index.php`：首頁，載入景點、旅遊商品、最新消息與留言。
- `attractions.php`：景點資料庫頁。
- `itinerary.php`：會員行程，資料存入 trips / itinerary_items。
- `member.php`：會員註冊、登入、登出。
- `car.php`：購物車與展示訂單。
- `services.php`：旅遊服務說明頁（內容為靜態資訊，但共用 PHP 資料庫連線）。
- `news.php?id=...`：最新消息詳細內容。

## PHP API
- `php/attractions.php`：讀取上架景點。
- `php/products.php`：讀取上架商品。
- `php/news_public.php`：讀取已發布消息。
- `php/messages_public.php`：讀取留言。
- `php/message_add.php`：新增留言。
- `php/register.php`、`php/login.php`、`php/logout.php`、`php/session.php`：會員操作。
- `php/favorites.php`、`php/favorite_toggle.php`：會員收藏。
- `php/trips.php`：會員行程與景點明細。
- `php/order_create.php`：建立展示訂單，不會付款或預約。

## 商品卡片調整
首頁商品卡片直接顯示分類、城市、名稱、介紹、價格與加入購物車按鈕；不顯示商品圖片、不開啟商品詳細視窗，也不要求選擇體驗日期。購物車可調整數量並建立展示訂單。

## 新增資料範例
請參考 `database/insert_examples.sql`。會員新增另外提供 `database/insert_member_example.php`，使用 `password_hash()` 雜湊密碼；也可以直接使用網站註冊表單，請勿把明碼密碼寫入資料庫。訂單與行程明細需要先有對應的主表資料。
