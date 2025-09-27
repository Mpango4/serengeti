-- Create Rooms Table
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    room_type ENUM('Standard', 'Deluxe', 'Suite', 'Presidential', 'Family') NOT NULL,
    price_per_night DECIMAL(10, 2) NOT NULL,
    capacity VARCHAR(50) NOT NULL,
    status ENUM('Available', 'Booked', 'Maintenance', 'Unavailable') DEFAULT 'Available',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Room Amenities Junction Table
CREATE TABLE room_amenities (
    room_id INT,
    amenity_id INT,
    PRIMARY KEY (room_id, amenity_id),
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
);

-- Create Room Images Table
CREATE TABLE room_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Insert sample room features for reference
INSERT INTO rooms (room_number, name, room_type, price_per_night, capacity, status, description)
VALUES 
('101', 'Standard Room', 'Standard', 199.00, '2 Adults', 'Available', 'Comfortable and affordable accommodation with all basic amenities'),
('201', 'Deluxe Room', 'Deluxe', 299.00, '2 Adults, 1 Child', 'Available', 'Spacious room with premium amenities and beautiful views'),
('301', 'Executive Suite', 'Suite', 499.00, '2 Adults, 2 Children', 'Available', 'Luxurious suite with separate living area and premium services'),
('401', 'Presidential Suite', 'Presidential', 799.00, '3 Adults', 'Available', 'The ultimate luxury experience with panoramic views and exclusive amenities'),
('501', 'Family Room', 'Family', 349.00, '2 Adults, 2 Children', 'Available', 'Spacious accommodation perfect for families with children');

-- Note: Insert room_amenities data after populating both rooms and amenities tables
-- Example of linking rooms with amenities (adjust amenity_id based on your amenities table data):
-- INSERT INTO room_amenities (room_id, amenity_id) VALUES 
-- (1, 1), -- Room 101 has WiFi
-- (1, 2), -- Room 101 has TV
-- (1, 3), -- Room 101 has AC
-- (2, 1), -- Room 201 has WiFi
-- (2, 2), -- Room 201 has TV
-- etc...

-- Create indexes for better performance
CREATE INDEX idx_room_status ON rooms(status);
CREATE INDEX idx_room_type ON rooms(room_type);
CREATE INDEX idx_room_price ON rooms(price_per_night);
