CREATE DATABASE IF NOT EXISTS loyalbox CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loyalbox;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE product_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 code_hash CHAR(64) NOT NULL UNIQUE,
 product_name VARCHAR(150) NOT NULL,
 points INT UNSIGNED NOT NULL,
 status ENUM('active','redeemed','revoked') NOT NULL DEFAULT 'active',
 expires_at DATETIME NULL,
 created_at DATETIME NOT NULL,
 INDEX idx_product_status(status)
) ENGINE=InnoDB;

CREATE TABLE code_redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_code_id BIGINT UNSIGNED NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 points_awarded INT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_cr_code FOREIGN KEY(product_code_id) REFERENCES product_codes(id),
 CONSTRAINT fk_cr_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_cr_user(user_id)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT,
 points_required INT UNSIGNED NOT NULL,
 stock INT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE reward_redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 reward_id BIGINT UNSIGNED NOT NULL,
 points_spent INT UNSIGNED NOT NULL,
 status ENUM('pending','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_rr_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_rr_reward FOREIGN KEY(reward_id) REFERENCES rewards(id),
 INDEX idx_rr_user(user_id),
 INDEX idx_rr_status(status)
) ENGINE=InnoDB;

CREATE TABLE point_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 points_delta INT NOT NULL,
 transaction_type ENUM('earn','redeem','refund','adjustment') NOT NULL,
 reference_id BIGINT UNSIGNED NULL,
 note VARCHAR(255),
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_pt_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_pt_user(user_id)
) ENGINE=InnoDB;

CREATE TABLE security_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 event_type VARCHAR(80) NOT NULL,
 detail VARCHAR(500),
 ip_address VARCHAR(45),
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_se_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_se_created(created_at),
 INDEX idx_se_type(event_type)
) ENGINE=InnoDB;

INSERT INTO rewards(name,description,points_required,stock,is_active,created_at) VALUES
('Factory Welcome Gift','A small thank-you gift from the factory.',100,100,1,NOW()),
('Exclusive Product Pack','Redeem points for a special product pack.',250,50,1,NOW()),
('Premium Gift Box','A premium gift for our most loyal customers.',500,20,1,NOW());
