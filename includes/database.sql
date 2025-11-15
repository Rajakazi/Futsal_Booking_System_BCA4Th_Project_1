CREATE TABLE slider_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_name VARCHAR(255) NOT NULL,
    slide_text VARCHAR(255) DEFAULT NULL,
    slide_paragraph TEXT DEFAULT NULL,
    button_text VARCHAR(255) DEFAULT NULL,
    button_link VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

// Head Line News Database 
CREATE TABLE futsal_news (
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    ->     news_text TEXT NOT NULL,
    ->     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    -> );


CREATE TABLE news_ticker (
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    ->     news_text TEXT NOT NULL,
    ->     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    -> );

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    contact VARCHAR(20),
    type ENUM('admin','manager','user') DEFAULT 'user'
);

CREATE TABLE futsals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    address VARCHAR(255),
    city VARCHAR(50),
    contact VARCHAR(20),
    manager_id INT,
    logo VARCHAR(255),
    FOREIGN KEY(manager_id) REFERENCES users(id)
);

CREATE TABLE slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    futsal_id INT,
    slot_date DATE,
    start_time TIME,
    end_time TIME,
    status ENUM('available','booked') DEFAULT 'available',
    FOREIGN KEY(futsal_id) REFERENCES futsals(id)
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    slot_id INT,
    booking_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('confirmed','cancelled') DEFAULT 'confirmed',
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(slot_id) REFERENCES slots(id)
);