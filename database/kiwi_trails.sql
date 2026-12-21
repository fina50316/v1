-- 1. 建立資料庫
CREATE DATABASE IF NOT EXISTS kiwi_trails
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kiwi_trails;


-- =====================================================
-- 2. 會員資料表
-- 對應：php/register.php、php/login.php
-- =====================================================

CREATE TABLE IF NOT EXISTS members (
    member_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '會員編號',

    name VARCHAR(50) NOT NULL
        COMMENT '會員姓名',

    email VARCHAR(120) NOT NULL UNIQUE
        COMMENT '電子郵件及登入帳號',

    password_hash VARCHAR(255) NOT NULL
        COMMENT '加密後的會員密碼',

    role ENUM('member', 'admin') NOT NULL DEFAULT 'member'
        COMMENT '會員權限：member一般會員、admin管理者',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '註冊時間'

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='會員資料表';


-- =====================================================
-- 3. 留言資料表
-- 對應：php/message_add.php
-- =====================================================

CREATE TABLE IF NOT EXISTS messages (
    message_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '留言編號',

    member_id INT UNSIGNED NULL
        COMMENT '會員編號，訪客留言可為空',

    member_name VARCHAR(50) NOT NULL
        COMMENT '留言者姓名',

    email VARCHAR(120) NOT NULL
        COMMENT '留言者電子郵件',

    subject VARCHAR(100) NOT NULL
        COMMENT '留言主旨',

    content TEXT NOT NULL
        COMMENT '留言內容',

    status ENUM('unread', 'read', 'replied')
        NOT NULL DEFAULT 'unread'
        COMMENT '留言狀態：未讀、已讀、已回覆',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '留言時間',

    INDEX idx_messages_member (member_id),

    CONSTRAINT fk_messages_member
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE SET NULL

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='會員留言資料表';


-- =====================================================
-- 4. 景點資料表
-- 整合 112307 新增的景點管理功能
-- 對應：attractions.html、js/catalog.js
-- =====================================================

CREATE TABLE IF NOT EXISTS attractions (
    attraction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '景點編號',

    attraction_key VARCHAR(100) NOT NULL UNIQUE
        COMMENT '景點唯一識別碼',

    name VARCHAR(150) NOT NULL
        COMMENT '景點名稱',

    city VARCHAR(60) NOT NULL
        COMMENT '所屬城市',

    description TEXT NULL
        COMMENT '景點介紹',

    image VARCHAR(255) NULL
        COMMENT '景點圖片路徑或網址',

    latitude DECIMAL(10,7) NULL
        COMMENT '景點緯度',

    longitude DECIMAL(10,7) NULL
        COMMENT '景點經度',

    is_active TINYINT(1) NOT NULL DEFAULT 1
        COMMENT '上架狀態：1上架、0下架',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '景點建立時間',

    INDEX idx_attractions_city (city),
    INDEX idx_attractions_active (is_active)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='紐西蘭景點資料表';


-- =====================================================
-- 5. 旅遊商品資料表
-- 對應：首頁商品區塊、php/products.php
-- =====================================================

CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '商品編號',

    name VARCHAR(150) NOT NULL
        COMMENT '商品名稱',

    city VARCHAR(60) NOT NULL
        COMMENT '所屬城市',

    category VARCHAR(40) NOT NULL
        COMMENT '商品分類代碼',

    description TEXT NULL
        COMMENT '商品介紹',

    price DECIMAL(10,2) NOT NULL DEFAULT 0
        COMMENT '商品價格',

    image VARCHAR(255) NULL
        COMMENT '商品圖片路徑',

    experience_date DATE NULL
        COMMENT '預計體驗日期',

    is_active TINYINT(1) NOT NULL DEFAULT 1
        COMMENT '上架狀態：1上架、0下架',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '商品建立時間',

    INDEX idx_products_city_category (city, category),
    INDEX idx_products_active (is_active)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='旅遊商品資料表';


-- =====================================================
-- 6. 訂單資料表
-- 對應：php/order_create.php
-- =====================================================

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '訂單編號',

    order_no VARCHAR(30) NOT NULL UNIQUE
        COMMENT '訂單識別碼',

    member_id INT UNSIGNED NULL
        COMMENT '下單會員編號',

    total_amount DECIMAL(10,2) NOT NULL
        COMMENT '訂單總金額',

    status ENUM('created', 'cancelled', 'completed')
        NOT NULL DEFAULT 'created'
        COMMENT '訂單狀態：已建立、已取消、已完成',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '下單時間',

    INDEX idx_orders_member (member_id),

    CONSTRAINT fk_orders_member
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE SET NULL

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='訂單資料表';


-- =====================================================
-- 7. 訂單項目資料表
-- 保存下單時的商品名稱及價格
-- =====================================================

CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '訂單項目編號',

    order_id INT UNSIGNED NOT NULL
        COMMENT '所屬訂單編號',

    product_id INT UNSIGNED NULL
        COMMENT '商品編號',

    product_name VARCHAR(150) NOT NULL
        COMMENT '下單時商品名稱',

    unit_price DECIMAL(10,2) NOT NULL
        COMMENT '下單時商品單價',

    quantity INT UNSIGNED NOT NULL DEFAULT 1
        COMMENT '購買數量',

    experience_date DATE NULL
        COMMENT '預計體驗日期',

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(product_id)
        ON DELETE SET NULL,

    CONSTRAINT chk_order_quantity
        CHECK (quantity > 0),

    INDEX idx_order_items_product (product_id)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='訂單項目資料表';


-- =====================================================
-- 8. 會員收藏資料表
-- 可收藏景點或旅遊商品
-- =====================================================

CREATE TABLE IF NOT EXISTS favorites (
    favorite_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '收藏編號',

    member_id INT UNSIGNED NOT NULL
        COMMENT '會員編號',

    item_type ENUM('attraction', 'product') NOT NULL
        COMMENT '收藏類型：景點或商品',

    item_key VARCHAR(100) NOT NULL
        COMMENT '收藏項目的識別碼',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '收藏時間',

    UNIQUE KEY uq_member_favorite
        (member_id, item_type, item_key),

    INDEX idx_favorites_member (member_id),

    CONSTRAINT fk_favorites_member
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='會員收藏資料表';


-- =====================================================
-- 9. 行程主資料表
-- 儲存會員建立的旅遊行程
-- =====================================================

CREATE TABLE IF NOT EXISTS trips (
    trip_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '行程編號',

    member_id INT UNSIGNED NOT NULL
        COMMENT '建立行程的會員編號',

    trip_name VARCHAR(80) NOT NULL
        COMMENT '行程名稱',

    start_date DATE NOT NULL
        COMMENT '行程開始日期',

    days TINYINT UNSIGNED NOT NULL
        COMMENT '旅遊天數',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '行程建立時間',

    INDEX idx_trips_member (member_id),

    CONSTRAINT fk_trips_member
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='旅遊行程主資料表';


-- =====================================================
-- 10. 行程景點明細資料表
-- 整合原版 itinerary_items 與新版景點關聯功能
-- 僅儲存景點，不包含旅遊商品
-- =====================================================

CREATE TABLE IF NOT EXISTS itinerary_items (
    itinerary_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '行程景點項目編號',

    trip_id INT UNSIGNED NOT NULL
        COMMENT '所屬行程編號',

    attraction_id INT UNSIGNED NULL
        COMMENT '關聯景點資料表的景點編號',

    day_number TINYINT UNSIGNED NOT NULL
        COMMENT '第幾天的行程',

    attraction_key VARCHAR(100) NOT NULL
        COMMENT '景點唯一識別碼',

    attraction_name VARCHAR(150) NOT NULL
        COMMENT '景點名稱快照',

    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0
        COMMENT '景點排列順序',

    UNIQUE KEY uq_trip_day_attraction
        (trip_id, day_number, attraction_key),

    INDEX idx_itinerary_attraction (attraction_id),
    INDEX idx_itinerary_order (trip_id, day_number, sort_order),

    CONSTRAINT fk_itinerary_trip
        FOREIGN KEY (trip_id)
        REFERENCES trips(trip_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_itinerary_attraction
        FOREIGN KEY (attraction_id)
        REFERENCES attractions(attraction_id)
        ON DELETE SET NULL

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='行程景點明細資料表';


-- =====================================================
-- 11. 最新消息資料表
-- 儲存首頁最新消息及公告
-- =====================================================

CREATE TABLE IF NOT EXISTS news (
    news_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT '消息編號',

    title VARCHAR(180) NOT NULL
        COMMENT '消息標題',

    category VARCHAR(50) NOT NULL DEFAULT '網站公告'
        COMMENT '消息分類',

    summary TEXT NULL
        COMMENT '消息摘要',

    content MEDIUMTEXT NOT NULL
        COMMENT '消息完整內容',

    image VARCHAR(255) NULL
        COMMENT '消息圖片路徑',

    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT '發布時間',

    is_published TINYINT(1) NOT NULL DEFAULT 1
        COMMENT '發布狀態：1發布、0隱藏',

    INDEX idx_news_published (is_published, published_at)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COMMENT='最新消息資料表';


-- =====================================================
-- 12. 初始景點資料
-- 使用 attraction_key 避免重複新增
-- =====================================================

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'skyline-queenstown',
'Skyline Queenstown',
'Queenstown',
'搭乘纜車欣賞皇后鎮與瓦卡蒂普湖景色',
'https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=900',
-45.0312000,
168.6626000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'skyline-queenstown'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'queenstown-gardens',
'Queenstown Gardens',
'Queenstown',
'湖畔散步與欣賞群山風景',
'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=900',
-45.0347000,
168.6668000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'queenstown-gardens'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'christchurch-gondola',
'Christchurch Gondola',
'Christchurch',
'從高處俯瞰城市與坎特伯雷平原',
'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900',
-43.5781000,
172.7008000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'christchurch-gondola'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'shamarra-alpacas',
'Shamarra Alpacas',
'Akaroa',
'近距離認識羊駝，欣賞海港風光',
'https://images.unsplash.com/photo-1516467508483-a7212fxbe31?w=900',
-43.8108000,
172.9582000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'shamarra-alpacas'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'te-anau-glowworm-caves',
'Te Anau Glowworm Caves',
'TeAnau',
'搭船探索神奇的螢火蟲洞穴',
'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900',
-45.4167000,
167.7167000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'te-anau-glowworm-caves'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'milford-sound',
'Milford Sound',
'TeAnau',
'搭船欣賞峽灣、瀑布與壯麗山壁',
'https://images.unsplash.com/photo-1469521669194-babee45599def?w=900',
-44.6414000,
167.8974000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'milford-sound'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'hobbiton-movie-set',
'Hobbiton Movie Set',
'Matamata',
'走進電影場景，探索綠龍酒館與哈比屋',
'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?w=900',
-37.8721000,
175.6829000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'hobbiton-movie-set'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'waitomo-glowworm-caves',
'Waitomo Glowworm Caves',
'Waitomo',
'搭船欣賞洞穴內閃爍的藍色螢光',
'https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=900',
-38.2606000,
175.1032000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'waitomo-glowworm-caves'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'wellington-cable-car',
'Wellington Cable Car',
'Wellington',
'搭乘紅色纜車前往植物園與觀景點',
'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=900',
-41.2853000,
174.7678000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'wellington-cable-car'
);

INSERT INTO attractions
(attraction_key, name, city, description, image, latitude, longitude)
SELECT
'sky-tower',
'Sky Tower',
'Auckland',
'從高空觀景台俯瞰奧克蘭市區',
'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=900',
-36.8485000,
174.7622000
WHERE NOT EXISTS (
    SELECT 1 FROM attractions
    WHERE attraction_key = 'sky-tower'
);


-- =====================================================
-- 13. 初始旅遊商品資料
-- 僅供首頁展示，沒有實際付款或預約
-- =====================================================

INSERT INTO products
(name, city, category, description, price, image)
SELECT
'魔戒生態之旅 - 格勒諾奇半日遊',
'Queenstown',
'city-tour',
'探索格勒諾奇的壯麗山谷與電影取景地。',
0,
'Activity-img/the-rings-tour.jpg'
WHERE NOT EXISTS (
    SELECT 1 FROM products
    WHERE name = '魔戒生態之旅 - 格勒諾奇半日遊'
);


