CREATE DATABASE IF NOT EXISTS aurum_motors CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aurum_motors;

CREATE TABLE IF NOT EXISTS cars (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(80) NOT NULL,
  model VARCHAR(120) NOT NULL,
  year SMALLINT UNSIGNED NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  mileage INT UNSIGNED NOT NULL DEFAULT 0,
  fuel_type VARCHAR(40) NOT NULL DEFAULT 'Petrol',
  transmission VARCHAR(40) NOT NULL DEFAULT 'Automatic',
  image_url VARCHAR(1000) NOT NULL,
  badge VARCHAR(80) DEFAULT 'AVAILABLE',
  description TEXT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  interest VARCHAR(120) NOT NULL,
  message TEXT NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_inquiries_status (status),
  INDEX idx_inquiries_created (created_at)
);

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'Porsche','911 Carrera S',2024,14290000,8200,'Petrol','Automatic','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=85','SIGNATURE','A refined sports car with unmistakable character.',1
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='Porsche' AND model='911 Carrera S');
INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'BMW','M4 Competition',2023,8950000,6400,'Petrol','Automatic','https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=85','NEW ARRIVAL','A performance coupe designed to make every drive memorable.',1
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='BMW' AND model='M4 Competition');
INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'Mercedes-Benz','AMG GT 4-Door',2024,11800000,2100,'Petrol','Automatic','https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1200&q=85','RARE FIND','Performance and comfort in one elegant package.',1
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='Mercedes-Benz' AND model='AMG GT 4-Door');
INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'Audi','RS e-tron GT',2024,10670000,3800,'Electric','Automatic','https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1200&q=85','ELECTRIC PERFORMANCE','Electric performance with a distinctive grand-touring silhouette.',0
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='Audi' AND model='RS e-tron GT');
INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'Range Rover','Sport Autobiography',2023,9640000,9100,'Petrol','Automatic','https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=1200&q=85','REFINED UTILITY','A luxury SUV with a confident road presence.',0
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='Range Rover' AND model='Sport Autobiography');
INSERT INTO cars (brand, model, year, price, mileage, fuel_type, transmission, image_url, badge, description, is_featured)
SELECT 'Ferrari','Roma',2023,21900000,1900,'Petrol','Automatic','https://images.unsplash.com/photo-1592198084033-aade902d1aae?auto=format&fit=crop&w=1200&q=85','COLLECTOR CHOICE','Italian grand touring style with sporting spirit.',0
WHERE NOT EXISTS (SELECT 1 FROM cars WHERE brand='Ferrari' AND model='Roma');

-- Refresh the sample listing prices for the EGP portfolio demo (illustrative values only).
UPDATE cars SET price=14290000 WHERE brand='Porsche' AND model='911 Carrera S';
UPDATE cars SET price=8950000 WHERE brand='BMW' AND model='M4 Competition';
UPDATE cars SET price=11800000 WHERE brand='Mercedes-Benz' AND model='AMG GT 4-Door';
UPDATE cars SET price=10670000 WHERE brand='Audi' AND model='RS e-tron GT';
UPDATE cars SET price=9640000 WHERE brand='Range Rover' AND model='Sport Autobiography';
UPDATE cars SET price=21900000 WHERE brand='Ferrari' AND model='Roma';
