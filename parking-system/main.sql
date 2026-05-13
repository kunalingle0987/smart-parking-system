CREATE TABLE slots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    slot_number VARCHAR(10) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE
);

CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    slot_id INT,
    start_time DATETIME,
    end_time DATETIME,
    total_price DECIMAL(10,2),
    qr_hash VARCHAR(255) UNIQUE,
    status ENUM('pending', 'checked_in', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (slot_id) REFERENCES slots(id)
);

