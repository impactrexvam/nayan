CREATE DATABASE IF NOT EXISTS nayan_db;
USE nayan_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'officer') DEFAULT 'officer',
    badge_number VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS incidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    threat_level ENUM('low', 'medium', 'high', 'critical') DEFAULT 'low',
    status ENUM('open', 'investigating', 'resolved', 'closed') DEFAULT 'open',
    reported_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS threats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    source_ip VARCHAR(45),
    target VARCHAR(100),
    severity ENUM('low', 'medium', 'high', 'critical') DEFAULT 'low',
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'critical') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS investigations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    incident_id INT NOT NULL,
    assigned_to INT,
    status VARCHAR(50) DEFAULT 'ongoing',
    notes TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS suspicious_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    username VARCHAR(100) NOT NULL,
    risk_score INT DEFAULT 0,
    reason TEXT,
    detected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ai_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_type VARCHAR(50),
    generated_summary TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS network_nodes (
    id VARCHAR(50) PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    type ENUM('suspect', 'ip', 'device', 'account') NOT NULL,
    risk_score INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS network_edges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source VARCHAR(50) NOT NULL,
    target VARCHAR(50) NOT NULL,
    relationship VARCHAR(50),
    FOREIGN KEY (source) REFERENCES network_nodes(id) ON DELETE CASCADE,
    FOREIGN KEY (target) REFERENCES network_nodes(id) ON DELETE CASCADE
);

-- Dummy Data for Users (Password is 'password' hashed using BCRYPT)
INSERT IGNORE INTO users (username, password_hash, role, badge_number) VALUES
('admin_nayan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'NP-1001'),
('officer_ram', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'officer', 'NP-2042');

-- Dummy Data for Incidents
INSERT IGNORE INTO incidents (title, description, threat_level, status, reported_by) VALUES
('Mass Phishing Campaign targeting Banks', 'Several fake emails mimicking Nepal Bank sent to hundreds of users.', 'high', 'investigating', 1),
('Suspicious Traffic from Unknown IP', 'High volume of traffic hitting the external firewall.', 'medium', 'open', 2),
('Ransomware hit on Local Business', 'Files encrypted at a tech startup in KTM, demanding Bitcoin.', 'critical', 'investigating', 1);

-- Dummy Data for Alerts
INSERT IGNORE INTO alerts (message, type) VALUES
('New Phishing Attempt Detected', 'warning'),
('Brute Force Attack Prevented on Server A', 'critical'),
('System Update Required', 'info');

-- Dummy Data for Network Nodes
INSERT IGNORE INTO network_nodes (id, label, type, risk_score) VALUES
('N1', 'IP: 192.168.1.55', 'ip', 85),
('N2', 'Suspect: @hacker_ktm', 'account', 90),
('N3', 'Device: MAC-A1B2', 'device', 60),
('N4', 'Suspect: @crypto_scam', 'account', 75);

-- Dummy Data for Network Edges
INSERT IGNORE INTO network_edges (source, target, relationship) VALUES
('N1', 'N2', 'used_by'),
('N2', 'N3', 'owns'),
('N1', 'N4', 'connected_to');
