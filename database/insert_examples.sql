-- KIWI TRAILS 各資料表新增資料範例
-- 先在 phpMyAdmin 選取 kiwi_trails 資料庫，再逐段執行。
-- members 請先透過 member.php 註冊一個帳號，避免直接存入明碼密碼。

-- 1. 景點 attractions
INSERT INTO attractions
(attraction_key,name,city,description,image,latitude,longitude,is_active)
VALUES
('sample-queenstown-lake','瓦卡蒂普湖','Queenstown','欣賞湖光山色與皇后鎮風景。','image/Queenstown.jpg',-45.0312,168.6626,1);

-- 2. 旅遊商品 products
INSERT INTO products
(name,city,category,description,price,image,is_active)
VALUES
('皇后鎮湖上觀光體驗','Queenstown','water-activities','搭乘觀光船欣賞瓦卡蒂普湖與周邊群山。',1200,NULL,1);

-- 3. 會員 members
-- 建議用網站 member.php 的註冊功能新增，PHP 會使用 password_hash() 安全雜湊密碼。
-- 以下查詢取得剛註冊的會員，後續關聯表會使用 @member_id。
SET @member_id = (SELECT member_id FROM members WHERE email='請換成已註冊的Email' LIMIT 1);

-- 4. 留言 messages
INSERT INTO messages
(member_id,member_name,email,subject,content,status)
VALUES
(@member_id,'示範會員','請換成已註冊的Email','紐西蘭旅遊分享','很期待下一次的紐西蘭旅行！','unread');

-- 5. 最新消息 news
INSERT INTO news
(title,category,summary,content,image,published_at,is_published)
VALUES
('KIWI TRAILS 旅遊資訊更新','網站公告','網站新增紐西蘭旅遊體驗資訊。','歡迎使用 KIWI TRAILS 探索紐西蘭景點、旅遊商品與行程規劃。',NULL,NOW(),1);

-- 6. 訂單 orders
-- 訂單金額應等於訂單明細的單價 × 數量總和。
INSERT INTO orders(order_no,member_id,total_amount,status)
VALUES('KT-SAMPLE-0001',@member_id,2400,'created');
SET @order_id = LAST_INSERT_ID();

-- 7. 訂單明細 order_items
SET @product_id = (SELECT product_id FROM products WHERE name='皇后鎮湖上觀光體驗' ORDER BY product_id DESC LIMIT 1);
INSERT INTO order_items
(order_id,product_id,product_name,unit_price,quantity,experience_date)
SELECT @order_id,product_id,name,price,2,NULL
FROM products WHERE product_id=@product_id;

-- 8. 收藏 favorites
SET @attraction_key = 'sample-queenstown-lake';
INSERT INTO favorites(member_id,item_type,item_key)
VALUES(@member_id,'attraction',@attraction_key);

-- 9. 行程主表 trips
INSERT INTO trips(member_id,trip_name,start_date,days)
VALUES(@member_id,'南島示範行程','2027-03-01',3);
SET @trip_id = LAST_INSERT_ID();

-- 10. 行程景點明細 itinerary_items
SET @attraction_id = (SELECT attraction_id FROM attractions WHERE attraction_key=@attraction_key LIMIT 1);
INSERT INTO itinerary_items
(trip_id,attraction_id,day_number,attraction_key,attraction_name,sort_order)
SELECT @trip_id,attraction_id,1,attraction_key,name,1
FROM attractions WHERE attraction_id=@attraction_id;

-- 注意：
-- 1) favorites.item_type 只能填 attraction 或 product。
-- 2) products.category 請使用 city-tour / water-activities / adventure / nature / culture / day-tour / transport。
-- 3) orders/order_items、trips/itinerary_items 有外鍵關聯，請先新增主表再新增明細表。
-- 4) 若重複執行，請更換 order_no、attraction_key 等唯一值，避免 UNIQUE 衝突。
