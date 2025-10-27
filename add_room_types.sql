
CREATE TABLE IF NOT EXISTS room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    room_type VARCHAR(50),
    price DECIMAL(10,2),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id)
);
