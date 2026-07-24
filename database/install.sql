-- TinyRoom Essentials database installation
-- Select hajjhas_Tinyroom in phpMyAdmin before importing this file.
-- This script creates the tables and adds the 20 starting products.

SET NAMES utf8mb4;
SET time_zone = '+00:00';


-- This table stores customer and administrator accounts.
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(40) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    province VARCHAR(100) DEFAULT NULL,
    postal_code VARCHAR(20) DEFAULT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    preferred_theme ENUM('regular','cozy','night') NOT NULL DEFAULT 'regular',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores the twenty main catalogue products.
CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 20,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_category (category),
    INDEX idx_products_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores option group names, such as Colour or Size.
CREATE TABLE IF NOT EXISTS product_option_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_group_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores the choices and extra prices inside each option group.
CREATE TABLE IF NOT EXISTS product_option_values (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_id INT UNSIGNED NOT NULL,
    label VARCHAR(120) NOT NULL,
    extra_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_value_group FOREIGN KEY (group_id) REFERENCES product_option_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores one active or completed cart for each customer.
CREATE TABLE IF NOT EXISTS carts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    status ENUM('active','converted','abandoned') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_cart_user_status (user_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores the products and chosen options inside a cart.
CREATE TABLE IF NOT EXISTS cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    selected_options TEXT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_item_cart FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_item_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores checkout information and the order status.
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(40) NOT NULL UNIQUE,
    customer_name VARCHAR(170) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) DEFAULT NULL,
    address_line VARCHAR(220) NOT NULL,
    city VARCHAR(100) NOT NULL,
    province VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    delivery_method ENUM('pickup','standard','express') NOT NULL DEFAULT 'standard',
    status ENUM('Pending','Confirmed','Preparing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    subtotal DECIMAL(10,2) NOT NULL,
    delivery_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
    tax DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_order_user (user_id),
    INDEX idx_order_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table keeps a permanent copy of every item in an order.
CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(160) NOT NULL,
    quantity INT NOT NULL,
    selected_options TEXT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_order_item_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores customer star ratings and written reviews.
CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT NOT NULL,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_review_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_review_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product_review (user_id,product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores customer questions and administrator replies.
CREATE TABLE IF NOT EXISTS questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Open','Answered','Closed') NOT NULL DEFAULT 'Open',
    admin_reply TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    answered_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_question_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_question_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- This table stores simple website settings, such as the default theme.
CREATE TABLE IF NOT EXISTS site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- These starting settings make the Regular theme the default.
INSERT INTO site_settings (setting_key,setting_value) VALUES
('default_theme','regular'),
('store_name','TinyRoom Essentials'),
('store_status','online')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);


-- This creates the temporary administrator account used for the first login.
INSERT INTO users
(first_name,last_name,email,password_hash,role,is_active,must_change_password)
VALUES ('TinyRoom','Administrator','admin@tinyroom.example','$2y$12$4kcsVCVrLYiFiFNqoA5KjeiCCEOvJrwKwKQFpIUE2HAzAx0TxlGXC','admin',1,1)
ON DUPLICATE KEY UPDATE role='admin',is_active=1;


-- The next records add the twenty starting products.
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (1,'Compact Toaster Oven','compact-toaster-oven','Kitchen',69.99,'A small toaster oven for toast, frozen snacks, and simple student meals. It fits well on a small counter.','images/product-01.jpg',23,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (2,'Electric Kettle','electric-kettle','Kitchen',29.99,'A quick electric kettle for tea, coffee, soup, and oatmeal. It has an automatic shut-off feature.','images/product-02.jpg',26,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (3,'Mini Rice Cooker','mini-rice-cooker','Kitchen',44.99,'A compact rice cooker for rice, grains, and one-pot meals. It is useful for one or two people.','images/product-03.jpg',29,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (4,'Personal Blender','personal-blender','Kitchen',39.99,'A small blender for smoothies and simple sauces. The blending cup can also be used as a travel cup.','images/product-04.jpg',32,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (5,'Adjustable Desk Lamp','adjustable-desk-lamp','Study',32.99,'An adjustable LED desk lamp with different brightness levels for studying, reading, or drawing.','images/product-05.jpg',35,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (6,'Compact Desk Fan','compact-desk-fan','Comfort',24.99,'A small desk fan that gives gentle airflow without using much room. It is helpful during warm study days.','images/product-06.jpg',38,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (7,'Mini Drawer Organizer','mini-drawer-organizer','Storage',19.99,'A small drawer organizer for stationery, skincare, chargers, and other small items in a student room.','images/product-07.jpg',20,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (8,'Fabric Storage Basket','fabric-storage-basket','Storage',26.99,'A soft fabric basket that helps organize clothing, blankets, books, or school supplies in a small room.','images/product-08.jpg',23,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (9,'Foldable Storage Bag','foldable-storage-bag','Storage',22.99,'A zippered storage bag for clothing, blankets, and seasonal items. It folds down when it is not being used.','images/product-09.jpg',26,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (10,'Folding Laundry Hamper','folding-laundry-hamper','Storage',27.99,'A light laundry hamper that folds flat when it is not being used. Strong handles make it easier to carry.','images/product-10.jpg',29,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (11,'Memory Foam Pillow','memory-foam-pillow','Bedroom',35.99,'A supportive pillow made for comfortable sleep in a dorm or studio bedroom.','images/product-11.jpg',32,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (12,'Twin Comforter Set','twin-comforter-set','Bedroom',54.99,'A soft comforter set made for a twin bed. The set includes one comforter and one pillow sham.','images/product-12.jpg',35,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (13,'Fitted Sheet Set','fitted-sheet-set','Bedroom',31.99,'A simple sheet set with a fitted sheet, flat sheet, and pillowcase for a student bed.','images/product-13.jpg',38,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (14,'Insulated Water Bottle','insulated-water-bottle','Kitchen',18.99,'A reusable insulated bottle that keeps water or other drinks cold or warm while studying or travelling.','images/product-14.jpg',20,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (15,'Wooden Cooking Utensil Set','wooden-cooking-utensil-set','Kitchen',16.99,'A simple wooden utensil set for stirring, serving, and preparing meals in a small student kitchen.','images/product-15.jpg',23,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (16,'Small Saucepan','small-saucepan','Kitchen',28.99,'A small saucepan for soup, noodles, sauces, and other simple meals.','images/product-16.jpg',26,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (17,'Non-Slip Bath Mat','non-slip-bath-mat','Bathroom',21.99,'A soft bath mat with a non-slip bottom for a small bathroom.','images/product-17.jpg',29,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (18,'Wall Shower Organizer','wall-shower-organizer','Bathroom',23.99,'A wall organizer for shampoo, soap, skincare, and other shower items. It keeps bathroom products off the floor.','images/product-18.jpg',32,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (19,'Foldable Laptop Stand','foldable-laptop-stand','Study',36.99,'An adjustable laptop stand that raises the screen and folds down for easy storage.','images/product-19.jpg',35,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;
INSERT INTO products (id,name,slug,category,price,description,image,stock_quantity,is_active) VALUES (20,'Cable Organizer Kit','cable-organizer-kit','Study',17.99,'A set of clips, ties, and labels that keeps charging cables and desk wires organized.','images/product-20.jpg',38,1) ON DUPLICATE KEY UPDATE name=VALUES(name),slug=VALUES(slug),category=VALUES(category),price=VALUES(price),description=VALUES(description),image=VALUES(image),stock_quantity=VALUES(stock_quantity),is_active=1;

-- Rebuild the option records so the starting data stays consistent.
DELETE FROM product_option_values;
DELETE FROM product_option_groups;

INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (1,1,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (1,1,'Black',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (2,1,'White',3.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (2,1,'Power Level',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (3,2,'900 W',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (4,2,'1200 W',12.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (3,2,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (5,3,'Cream',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (6,3,'Blue',2.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (4,2,'Capacity',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (7,4,'1.0 L',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (8,4,'1.7 L',7.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (5,3,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (9,5,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (10,5,'Mint',4.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (6,3,'Capacity',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (11,6,'2 Cups',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (12,6,'3 Cups',9.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (7,4,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (13,7,'Pink',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (14,7,'Grey',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (8,4,'Cup Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (15,8,'400 mL',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (16,8,'600 mL',6.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (9,5,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (17,9,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (18,9,'Black',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (10,5,'Light Mode',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (19,10,'3 Modes',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (20,10,'5 Modes',8.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (11,6,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (21,11,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (22,11,'Black',2.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (12,6,'Speed Settings',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (23,12,'3 Speeds',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (24,12,'5 Speeds',8.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (13,7,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (25,13,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (26,13,'Grey',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (14,7,'Drawer Count',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (27,14,'2 Drawers',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (28,14,'3 Drawers',5.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (15,8,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (29,15,'Cream',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (30,15,'Charcoal',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (16,8,'Set Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (31,16,'One Basket',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (32,16,'Set of 2',15.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (17,9,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (33,17,'Clear Grey',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (34,17,'Navy',2.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (18,9,'Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (35,18,'60 L',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (36,18,'90 L',7.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (19,10,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (37,19,'Beige',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (38,19,'Green',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (20,10,'Style',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (39,20,'Single Section',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (40,20,'Two Sections',8.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (21,11,'Firmness',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (41,21,'Soft',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (42,21,'Medium',3.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (22,11,'Cover',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (43,22,'Standard Cover',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (44,22,'Cooling Cover',9.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (23,12,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (45,23,'Sage',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (46,23,'Dusty Rose',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (24,12,'Warmth',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (47,24,'Light',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (48,24,'All Season',10.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (25,13,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (49,25,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (50,25,'Light Blue',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (26,13,'Bed Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (51,26,'Twin',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (52,26,'Twin XL',5.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (27,14,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (53,27,'Cream',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (54,27,'Burgundy',1.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (28,14,'Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (55,28,'500 mL',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (56,28,'750 mL',5.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (29,15,'Material',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (57,29,'Beech Wood',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (58,29,'Bamboo',3.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (30,15,'Set Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (59,30,'5 Pieces',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (60,30,'7 Pieces',6.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (31,16,'Material',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (61,31,'Stainless Steel',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (62,31,'Ceramic Coated',7.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (32,16,'Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (63,32,'1.5 L',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (64,32,'2.0 L',6.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (33,17,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (65,33,'Sand',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (66,33,'Teal',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (34,17,'Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (67,34,'Small',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (68,34,'Large',6.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (35,18,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (69,35,'White',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (70,35,'Black',0.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (36,18,'Installation',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (71,36,'Adhesive Mount',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (72,36,'Suction Mount',6.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (37,19,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (73,37,'Silver',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (74,37,'Black',2.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (38,19,'Material',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (75,38,'Strong Plastic',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (76,38,'Aluminum',12.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (39,20,'Colour',1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (77,39,'Neutral Mix',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (78,39,'Pastel Mix',2.00,2);
INSERT INTO product_option_groups (id,product_id,name,sort_order) VALUES (40,20,'Kit Size',2);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (79,40,'20 Pieces',0.00,1);
INSERT INTO product_option_values (id,group_id,label,extra_price,sort_order) VALUES (80,40,'40 Pieces',7.00,2);
