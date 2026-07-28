CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE buildings (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT,
  building_id INT NOT NULL,
  user_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (building_id),
  KEY (user_id),
  FOREIGN KEY (building_id) REFERENCES buildings(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE users_permissions (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE users_buildings (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  building_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (building_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (building_id) REFERENCES buildings(id)
);

INSERT INTO users (username, email, password, role) VALUES
  ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO users_permissions (user_id, permission) VALUES
  (1, 'الصفحة الرئيسية'),
  (1, 'قائمة المنشآت'),
  (1, 'قائمة الحجوزات'),
  (1, 'قائمة المستخدمين'),
  (1, 'إدارة المنشآت'),
  (1, 'إدارة الحجوزات'),
  (1, 'إدارة المستخدمين');

INSERT INTO buildings (name, description) VALUES
  ('Building 1', 'This is building 1'),
  ('Building 2', 'This is building 2');

INSERT INTO bookings (building_id, user_id, start_date, end_date) VALUES
  (1, 1, '2022-01-01', '2022-01-31'),
  (2, 1, '2022-02-01', '2022-02-28');