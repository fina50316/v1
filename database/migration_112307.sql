USE kiwi_trails;

CREATE TABLE IF NOT EXISTS attractions (
  attraction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  attraction_key VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  city VARCHAR(60) NOT NULL,
  description TEXT NULL,
  image VARCHAR(255) NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_attractions_city (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'skyline-queenstown','Skyline Queenstown','Queenstown','搭乘纜車欣賞皇后鎮與瓦卡蒂普湖景色','https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=900',-45.0312000,168.6626000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='skyline-queenstown');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'queenstown-gardens','Queenstown Gardens','Queenstown','湖畔散步與欣賞群山風景','https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=900',-45.0347000,168.6668000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='queenstown-gardens');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'christchurch-gondola','Christchurch Gondola','Christchurch','從高處俯瞰城市與坎特伯雷平原','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900',-43.5781000,172.7008000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='christchurch-gondola');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'shamarra-alpacas','Shamarra Alpacas','Akaroa','近距離認識羊駝，欣賞海港風光','https://images.unsplash.com/photo-1516467508483-a7212fxbe31?w=900',-43.8108000,172.9582000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='shamarra-alpacas');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'te-anau-glowworm-caves','Te Anau Glowworm Caves','TeAnau','搭船探索神奇的螢火蟲洞穴','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900',-45.4167000,167.7167000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='te-anau-glowworm-caves');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'milford-sound','Milford Sound','TeAnau','搭船欣賞峽灣、瀑布與壯麗山壁','https://images.unsplash.com/photo-1469521669194-babee45599def?w=900',-44.6414000,167.8974000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='milford-sound');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'hobbiton-movie-set','Hobbiton Movie Set','Matamata','走進電影場景，探索綠龍酒館與哈比屋','https://images.unsplash.com/photo-1473448912268-2022ce9509d8?w=900',-37.8721000,175.6829000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='hobbiton-movie-set');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'waitomo-glowworm-caves','Waitomo Glowworm Caves','Waitomo','搭船欣賞洞穴內閃爍的藍色螢光','https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=900',-38.2606000,175.1032000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='waitomo-glowworm-caves');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'wellington-cable-car','Wellington Cable Car','Wellington','搭乘紅色纜車前往植物園與觀景點','https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=900',-41.2853000,174.7678000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='wellington-cable-car');
INSERT INTO attractions (attraction_key,name,city,description,image,latitude,longitude)
SELECT 'sky-tower','Sky Tower','Auckland','從高空觀景台俯瞰奧克蘭市區','https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=900',-36.8485000,174.7622000
WHERE NOT EXISTS (SELECT 1 FROM attractions WHERE attraction_key='sky-tower');
\nCREATE TABLE IF NOT EXISTS member_favorites (
  favorite_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  item_type ENUM('attraction','product') NOT NULL,
  item_key VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_member_favorites (member_id,item_type,item_key),
  INDEX idx_member_favorites_member (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE products ADD COLUMN IF NOT EXISTS experience_date DATE NULL;

-- 舊版 itinerary_items / itineraries 保留不動，新的會員行程使用獨立資料表。
CREATE TABLE IF NOT EXISTS trips (
  trip_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  trip_name VARCHAR(80) NOT NULL,
  start_date DATE NOT NULL,
  days TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_trips_member (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS trip_attractions (
  trip_attraction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trip_id INT UNSIGNED NOT NULL,
  attraction_id INT UNSIGNED NOT NULL,
  day_number TINYINT UNSIGNED NOT NULL,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  INDEX idx_trip_attractions_order (trip_id,day_number,sort_order),
  CONSTRAINT fk_trip_attractions_trip FOREIGN KEY (trip_id) REFERENCES trips(trip_id) ON DELETE CASCADE,
  CONSTRAINT fk_trip_attractions_attraction FOREIGN KEY (attraction_id) REFERENCES attractions(attraction_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
