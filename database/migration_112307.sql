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

ALTER TABLE products ADD COLUMN IF NOT EXISTS experience_date DATE NULL;
ALTER TABLE itinerary_items ADD COLUMN IF NOT EXISTS attraction_id INT UNSIGNED NULL;
ALTER TABLE itinerary_items ADD INDEX IF NOT EXISTS idx_itinerary_attraction (attraction_id);
ALTER TABLE itinerary_items ADD CONSTRAINT fk_itinerary_attraction FOREIGN KEY (attraction_id) REFERENCES attractions(attraction_id) ON DELETE RESTRICT;
