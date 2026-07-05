CREATE DATABASE IF NOT EXISTS acesis_db;
USE acesis_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(30),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','security','responder','citizen') DEFAULT 'citizen',
    status ENUM('active','inactive','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE wards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ward_name VARCHAR(150) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE villages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ward_id INT NULL,
    village_name VARCHAR(150) NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ward_id) REFERENCES wards(id) ON DELETE SET NULL
);

CREATE TABLE incident_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(150) NOT NULL,
    default_risk ENUM('low','medium','high','critical') DEFAULT 'medium',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE incidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_code VARCHAR(50) UNIQUE NOT NULL,
    reporter_id INT NULL,
    category_id INT NULL,
    ward_id INT NULL,
    village_id INT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    incident_date DATE,
    incident_time TIME,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    risk_level ENUM('low','medium','high','critical') DEFAULT 'medium',
    status ENUM('pending','verified','investigating','resolved','false_alarm') DEFAULT 'pending',
    is_anonymous TINYINT(1) DEFAULT 0,
    assigned_to INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES incident_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (ward_id) REFERENCES wards(id) ON DELETE SET NULL,
    FOREIGN KEY (village_id) REFERENCES villages(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE incident_evidence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    incident_id INT NOT NULL,
    file_type ENUM('photo','video','audio','document') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE
);

CREATE TABLE incident_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    incident_id INT NOT NULL,
    user_id INT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    incident_id INT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE
);

CREATE TABLE emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_name VARCHAR(150) NOT NULL,
    organization VARCHAR(150),
    phone VARCHAR(30) NOT NULL,
    location VARCHAR(150),
    contact_type ENUM('police','vigilante','hospital','fire_service','traditional_leader','other') DEFAULT 'other',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(255) NOT NULL,
    ip_address VARCHAR(100),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO wards (ward_name, description) VALUES
('Obagaji', 'Community ward in Agatu LGA'),
('Odugbeho', 'Community ward in Agatu LGA'),
('Aila', 'Community ward in Agatu LGA'),
('Ogwule', 'Community ward in Agatu LGA'),
('Egba', 'Community ward in Agatu LGA');

INSERT INTO villages (ward_id, village_name, latitude, longitude) VALUES
(1, 'Obagaji', 7.91300000, 7.89000000),
(2, 'Odugbeho', 7.85000000, 7.92000000),
(3, 'Aila', 7.80000000, 7.95000000),
(4, 'Ogwule', 7.78000000, 7.97000000),
(5, 'Egba', 7.76000000, 7.99000000);

INSERT INTO incident_categories (category_name, default_risk, description) VALUES
('Suspicious Movement', 'high', 'Report of unknown persons or suspicious movement'),
('Gunshots', 'critical', 'Report of gunshots or armed violence'),
('Kidnapping', 'critical', 'Report of kidnapping or attempted kidnapping'),
('Herd Movement', 'high', 'Report of unusual herd movement near communities'),
('Armed Robbery', 'critical', 'Report of robbery involving weapons'),
('Missing Person', 'medium', 'Report of missing person'),
('Communal Clash', 'high', 'Report of community conflict or tension'),
('Fire Outbreak', 'medium', 'Report of fire incident'),
('Road Block', 'high', 'Report of illegal road block'),
('Illegal Arms', 'critical', 'Report of weapons or illegal arms');

INSERT INTO emergency_contacts (contact_name, organization, phone, location, contact_type) VALUES
('Agatu Police Division', 'Nigeria Police Force', '08000000001', 'Agatu LGA', 'police'),
('Agatu Vigilante Command', 'Local Vigilante', '08000000002', 'Agatu LGA', 'vigilante'),
('Primary Health Emergency', 'Health Emergency Unit', '08000000003', 'Agatu LGA', 'hospital'),
('Traditional Council Desk', 'Community Leadership', '08000000004', 'Agatu LGA', 'traditional_leader');

INSERT INTO users (full_name, email, phone, password, role, status)
VALUES (
    'System Administrator',
    'admin@acesis.local',
    '08000000000',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy',
    'admin',
    'active'
);