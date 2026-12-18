
CREATE DATABASE IF NOT EXISTS kembali_in
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kembali_in;

-- 1. USERS
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. CATEGORIES
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. LOCATIONS
CREATE TABLE locations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4. REPORTS
CREATE TABLE reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    location_id INT UNSIGNED NULL,
    type ENUM('LOST', 'FOUND') NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    color VARCHAR(50) NULL,
    event_date DATE NOT NULL,
    photo_path VARCHAR(255) NULL,
    status ENUM('active', 'resolved', 'archived')
        NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reports_user
        FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_reports_category
        FOREIGN KEY (category_id) REFERENCES categories(id),
    CONSTRAINT fk_reports_location
        FOREIGN KEY (location_id) REFERENCES locations(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. MATCHES
CREATE TABLE matches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lost_report_id INT UNSIGNED NOT NULL,
    found_report_id INT UNSIGNED NOT NULL,
    score DECIMAL(5,2) NOT NULL DEFAULT 0,
    status ENUM('suggested', 'accepted', 'rejected')
        NOT NULL DEFAULT 'suggested',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_matches_lost
        FOREIGN KEY (lost_report_id) REFERENCES reports(id),
    CONSTRAINT fk_matches_found
        FOREIGN KEY (found_report_id) REFERENCES reports(id),

    UNIQUE KEY unique_report_pair (
        lost_report_id, found_report_id
    )
) ENGINE=InnoDB;

-- 6. CLAIMS
CREATE TABLE claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    report_id INT UNSIGNED NOT NULL,
    claimant_id INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected')
        NOT NULL DEFAULT 'pending',
    reviewed_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_claims_report
        FOREIGN KEY (report_id) REFERENCES reports(id),
    CONSTRAINT fk_claims_claimant
        FOREIGN KEY (claimant_id) REFERENCES users(id),
    CONSTRAINT fk_claims_reviewer
        FOREIGN KEY (reviewed_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;
