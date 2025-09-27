-- Create gallery_categories table
CREATE TABLE IF NOT EXISTS gallery_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create gallery_images table
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES gallery_categories(id) ON DELETE SET NULL
);

-- Insert default gallery categories
INSERT INTO gallery_categories (name, description) VALUES
('Hotel Exterior', 'Beautiful views of our hotel building and surroundings'),
('Rooms & Suites', 'Showcase of our luxurious rooms and suites'),
('Dining & Restaurant', 'Our restaurant and dining experiences'),
('Facilities', 'Hotel facilities including pool, spa, and fitness center'),
('Events & Functions', 'Events and function rooms for special occasions'),
('Amenities', 'Various amenities available in our hotel');

-- Create gallery_tags table for better image organization
CREATE TABLE IF NOT EXISTS gallery_tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create junction table for image-tag relationship
CREATE TABLE IF NOT EXISTS gallery_image_tags (
    image_id INT,
    tag_id INT,
    PRIMARY KEY (image_id, tag_id),
    FOREIGN KEY (image_id) REFERENCES gallery_images(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES gallery_tags(id) ON DELETE CASCADE
);

-- Insert some common tags
INSERT INTO gallery_tags (name) VALUES
('Luxury'),
('Modern'),
('Classic'),
('Scenic'),
('Interior'),
('Exterior'),
('Day'),
('Night'),
('Aerial'),
('Seasonal');

-- Add indexes for better performance
ALTER TABLE gallery_images ADD INDEX idx_category (category_id);
ALTER TABLE gallery_images ADD INDEX idx_featured (is_featured);
ALTER TABLE gallery_images ADD INDEX idx_sort_order (sort_order);
ALTER TABLE gallery_image_tags ADD INDEX idx_tag (tag_id);

-- Add a view count column to track popular images
ALTER TABLE gallery_images ADD COLUMN view_count INT DEFAULT 0;

-- Create a view for featured images with their categories and tags
CREATE VIEW v_featured_gallery AS
SELECT 
    gi.id,
    gi.title,
    gi.description,
    gi.image_path,
    gi.thumbnail_path,
    gi.view_count,
    gc.name as category_name,
    GROUP_CONCAT(DISTINCT gt.name) as tags
FROM gallery_images gi
LEFT JOIN gallery_categories gc ON gi.category_id = gc.category_id
LEFT JOIN gallery_image_tags git ON gi.id = git.image_id
LEFT JOIN gallery_tags gt ON git.tag_id = gt.id
WHERE gi.is_featured = 1
GROUP BY gi.id;

-- Create a trigger to update the updated_at timestamp
DELIMITER //
CREATE TRIGGER before_gallery_image_update
BEFORE UPDATE ON gallery_images
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END;//
DELIMITER ;
