
CREATE DATABASE IF NOT EXISTS destination_guide;

USE destination_guide;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name, description) VALUES
('Beaches', 'Beautiful beaches'),
('Historical Places', 'Historical destinations'),
('Natural Attractions', 'Natural places');

INSERT INTO destinations (name, description, category_id) VALUES
('Achakar Beach', 'Beautiful beach in Tangier', 1),
('Kasbah', 'Historic place in Tangier', 2),
('Cap Spartel', 'Natural attraction in Tangier', 3);



