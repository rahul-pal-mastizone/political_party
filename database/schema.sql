-- Create tables
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  excerpt TEXT,
  body MEDIUMTEXT NOT NULL,
  featured_image VARCHAR(255),
  author_id INT,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  publish_at DATETIME DEFAULT NULL,
  seo_title VARCHAR(200),
  seo_description VARCHAR(300),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create an admin user (change email/password after first login)
INSERT INTO users (name,email,password,role)
VALUES ('Admin','admin@example.com', '$2y$10$WJr6vX7YbQp7rV6m7t4eUeLkQ9A7o7y6F8M1m6rHq9D1VnQzK8m8W', 'admin');
-- Password = admin123  (change it!)
