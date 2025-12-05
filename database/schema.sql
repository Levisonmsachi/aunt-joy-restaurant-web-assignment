-- ==========================================
-- AUNT JOY RESTAURANT - COMPLETE SCHEMA
-- With Security, Sessions, Preferences, and Sample Data
-- ==========================================

-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS aunt_joy_restaurant;
CREATE DATABASE aunt_joy_restaurant;
USE aunt_joy_restaurant;

-- ============================
-- USERS TABLE
-- ============================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    role ENUM('customer', 'admin', 'sales', 'manager') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT TRUE,
    login_attempts INT DEFAULT 0,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- USER SESSIONS TABLE
-- ============================
CREATE TABLE user_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL UNIQUE,
    user_agent TEXT,
    ip_address VARCHAR(45),
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_expires_at (expires_at),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- SECURITY EVENTS TABLE
-- ============================
CREATE TABLE security_events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    event_type VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    additional_data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- CATEGORIES TABLE
-- ============================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- MEALS TABLE
-- ============================
CREATE TABLE meals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    preparation_time INT DEFAULT 30,
    image_url VARCHAR(255),
    ingredients TEXT,
    nutritional_info TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_available (is_available),
    INDEX idx_featured (is_featured),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- ORDERS TABLE
-- ============================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    customer_phone VARCHAR(20),
    special_notes TEXT,
    special_instructions TEXT,
    payment_method ENUM('cash', 'mobile_money', 'card') DEFAULT 'cash',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    estimated_delivery_time TIMESTAMP NULL,
    actual_delivery_time TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number),
    INDEX idx_created_at (created_at),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- ORDER ITEMS TABLE
-- ============================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) GENERATED ALWAYS AS (quantity * unit_price) STORED,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_meal (meal_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- CART TABLE
-- ============================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_meal (user_id, meal_id),
    INDEX idx_user (user_id),
    INDEX idx_meal (meal_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- USER PREFERENCES TABLE
-- ============================
CREATE TABLE user_preferences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    email_notifications BOOLEAN DEFAULT TRUE,
    sms_notifications BOOLEAN DEFAULT TRUE,
    marketing_emails BOOLEAN DEFAULT FALSE,
    save_order_history BOOLEAN DEFAULT TRUE,
    preferred_payment_method ENUM('cash', 'mobile_money', 'card') DEFAULT 'cash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- REVIEWS TABLE
-- ============================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    meal_id INT NOT NULL,
    order_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    is_approved BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_meal_order (user_id, meal_id, order_id),
    INDEX idx_user_id (user_id),
    INDEX idx_meal_id (meal_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- NOTIFICATIONS TABLE
-- ============================
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('order_update', 'promotion', 'system', 'security') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    metadata JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================
-- TRIGGERS
-- ============================
DELIMITER $$

-- Trigger to auto-generate order number
CREATE TRIGGER before_orders_insert
BEFORE INSERT ON orders
FOR EACH ROW
BEGIN
    IF NEW.order_number IS NULL THEN
        SET NEW.order_number = CONCAT('ORD-', 
            DATE_FORMAT(NOW(), '%Y%m%d'), 
            '-', 
            LPAD(FLOOR(RAND() * 10000), 4, '0'));
    END IF;
END$$

-- Trigger to update order total when items change
CREATE TRIGGER after_order_items_insert
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders 
    SET total_amount = (
        SELECT SUM(total_price) 
        FROM order_items 
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END$$

CREATE TRIGGER after_order_items_update
AFTER UPDATE ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders 
    SET total_amount = (
        SELECT SUM(total_price) 
        FROM order_items 
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END$$

CREATE TRIGGER after_order_items_delete
AFTER DELETE ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders 
    SET total_amount = (
        SELECT COALESCE(SUM(total_price), 0) 
        FROM order_items 
        WHERE order_id = OLD.order_id
    )
    WHERE id = OLD.order_id;
END$$

DELIMITER ;

-- ============================
-- SAMPLE DATA
-- ============================

-- Insert Categories
INSERT INTO categories (name, description, image_url) VALUES
('Breakfast', 'Start your day with our delicious breakfast options', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
('Lunch', 'Hearty meals for your midday break', 'https://images.unsplash.com/photo-1553621042-f6e147245754?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
('Dinner', 'Perfect meals to end your day', 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
('Malawian Specialties', 'Traditional Malawian dishes', 'https://images.unsplash.com/photo-1603092807900-6ee70d1e0c31?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
('Drinks & Beverages', 'Refreshments and beverages', 'https://images.unsplash.com/photo-1571079988701-4811a6e74a5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
('Desserts', 'Sweet treats and desserts', 'https://images.unsplash.com/photo-1601972599720-381b3df1e0c8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');

-- Insert Meals (Prices in MWK)
INSERT INTO meals (category_id, name, description, price, preparation_time, image_url, ingredients, is_featured) VALUES
-- Breakfast (Category 1)
(1, 'Pancake Stack', 'Fluffy pancakes with maple syrup and fresh fruits', 4500, 15, 'https://images.unsplash.com/photo-1587731506372-5f0e3f564e4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Flour, eggs, milk, butter, maple syrup, mixed berries', TRUE),
(1, 'Mandasi Platter', 'Traditional Malawian fried dough balls', 3500, 10, 'https://images.unsplash.com/photo-1595152772835-219674b2a8a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Flour, sugar, yeast, vegetable oil', TRUE),
(1, 'Full English Breakfast', 'Eggs, bacon, sausage, beans, mushrooms & toast', 7500, 20, 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Eggs, bacon, sausage, baked beans, mushrooms, tomatoes, toast', FALSE),

-- Lunch (Category 2)
(2, 'Grilled Chicken Burger', 'Juicy grilled chicken with lettuce, tomato and special sauce', 6500, 18, 'https://images.unsplash.com/photo-1606755962773-d324e0a130de?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Chicken breast, burger bun, lettuce, tomato, onion, special sauce', TRUE),
(2, 'Caesar Salad', 'Fresh romaine lettuce with Caesar dressing, croutons and parmesan', 5500, 12, 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Romaine lettuce, Caesar dressing, croutons, parmesan cheese, anchovies', FALSE),
(2, 'Beef Lasagna', 'Layers of pasta, beef mince, cheese and tomato sauce', 8500, 25, 'https://images.unsplash.com/photo-1574894709920-11b28e7367e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Pasta sheets, beef mince, tomatoes, cheese, herbs', TRUE),

-- Dinner (Category 3)
(3, 'Grilled Salmon', 'Fresh salmon fillet with lemon butter sauce and vegetables', 12500, 22, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Salmon fillet, lemon, butter, asparagus, potatoes, herbs', TRUE),
(3, 'T-Bone Steak', 'Premium T-bone steak with pepper sauce and chips', 18500, 25, 'https://images.unsplash.com/photo-1546964124-0cce460f38ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'T-bone steak, pepper, cream, potatoes, vegetables', TRUE),
(3, 'Vegetable Stir Fry', 'Mixed vegetables stir-fried in garlic and ginger sauce with rice', 6500, 15, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Mixed vegetables, garlic, ginger, soy sauce, rice', FALSE),

-- Malawian Specialties (Category 4)
(4, 'Nsima with Chicken & Vegetables', 'Traditional Malawian maize porridge with grilled chicken and relish', 8500, 30, 'https://images.unsplash.com/photo-1603092807900-6ee70d1e0c31?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Maize flour, chicken, tomatoes, onions, pumpkin leaves', TRUE),
(4, 'Kambuzi Fry with Nsima', 'Deep-fried small fish with traditional nsima', 7500, 28, 'https://images.unsplash.com/photo-1571643552315-4bcd45a9b7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Kambuzi fish, maize flour, oil, salt, tomatoes', TRUE),
(4, 'Malawian Beef Stew with Rice', 'Hearty beef stew with local spices served with rice', 9500, 35, 'https://images.unsplash.com/photo-1598514982781-07f15b8e5c57?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Beef, tomatoes, onions, local spices, rice', FALSE),

-- Drinks (Category 5)
(5, 'Fresh Orange Juice', 'Freshly squeezed orange juice', 2500, 5, 'https://images.unsplash.com/photo-1571079988701-4811a6e74a5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Fresh oranges', TRUE),
(5, 'Malawi Mango Shake', 'Creamy mango milkshake made with local mangoes', 3500, 7, 'https://images.unsplash.com/photo-1579954115545-a9551e274e39?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Mangoes, milk, sugar, ice', TRUE),
(5, 'Local Coffee', 'Freshly brewed coffee from Malawian beans', 2000, 4, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Coffee beans, water, milk optional', FALSE),

-- Desserts (Category 6)
(6, 'Chocolate Lava Cake', 'Warm chocolate cake with molten center, served with ice cream', 4500, 12, 'https://images.unsplash.com/photo-1601972599720-381b3df1e0c8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Chocolate, flour, eggs, sugar, vanilla ice cream', TRUE),
(6, 'Malawi Donuts', 'Freshly made sugar donuts', 3000, 10, 'https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Flour, sugar, yeast, oil, cinnamon', TRUE),
(6, 'Fruit Salad', 'Fresh seasonal fruit mix with honey dressing', 4000, 8, 'https://images.unsplash.com/photo-1519996529931-28324d5a630e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'Mixed fresh fruits, honey, mint leaves', FALSE);

-- Insert Users
INSERT INTO users (full_name, email, phone, password, address, role) VALUES
('System Administrator', 'admin@auntjoys.com', '0999123456', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '123 Admin Street, Lilongwe', 'admin'),
('Sales Manager', 'sales@auntjoys.com', '0999876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '456 Sales Road, Blantyre', 'sales'),
('Restaurant Manager', 'manager@auntjoys.com', '0999988776', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '789 Manager Avenue, Mzuzu', 'manager'),
('John Customer', 'john@example.com', '0888111222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '101 Customer Lane, Zomba', 'customer'),
('Mary Customer', 'mary@example.com', '0888333444', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '202 Customer Street, Lilongwe', 'customer');

-- Insert User Preferences
INSERT INTO user_preferences (user_id, email_notifications, sms_notifications, marketing_emails, preferred_payment_method) VALUES
(1, TRUE, TRUE, FALSE, 'cash'),
(2, TRUE, FALSE, TRUE, 'mobile_money'),
(3, TRUE, TRUE, FALSE, 'card'),
(4, TRUE, TRUE, TRUE, 'mobile_money'),
(5, FALSE, TRUE, FALSE, 'cash');

-- ============================
-- VIEWS FOR REPORTING
-- ============================

-- View for meal details with category
CREATE VIEW vw_meal_details AS
SELECT 
    m.id,
    m.name AS meal_name,
    m.description,
    m.price,
    m.preparation_time,
    m.image_url,
    m.is_available,
    m.is_featured,
    c.name AS category_name,
    c.is_active AS category_active
FROM meals m
JOIN categories c ON m.category_id = c.id;

-- View for order summary
CREATE VIEW vw_order_summary AS
SELECT 
    o.id,
    o.order_number,
    o.total_amount,
    o.status,
    o.payment_method,
    o.payment_status,
    o.created_at,
    o.estimated_delivery_time,
    o.actual_delivery_time,
    u.full_name AS customer_name,
    u.email AS customer_email,
    u.phone AS customer_phone,
    COUNT(oi.id) AS total_items,
    SUM(oi.quantity) AS total_quantity
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id, o.order_number, o.total_amount, o.status, o.created_at, u.full_name, u.email, u.phone;

-- View for popular meals
CREATE VIEW vw_popular_meals AS
SELECT 
    m.id,
    m.name,
    m.price,
    m.image_url,
    c.name AS category,
    COUNT(oi.id) AS times_ordered,
    SUM(oi.quantity) AS total_quantity
FROM meals m
JOIN categories c ON m.category_id = c.id
LEFT JOIN order_items oi ON m.id = oi.meal_id
GROUP BY m.id, m.name, m.price, m.image_url, c.name
ORDER BY times_ordered DESC;

-- ============================
-- STORED PROCEDURES
-- ============================
DELIMITER $$

-- Procedure to get user cart with details
CREATE PROCEDURE sp_get_user_cart(IN p_user_id INT)
BEGIN
    SELECT 
        c.id AS cart_id,
        c.quantity,
        m.id AS meal_id,
        m.name,
        m.description,
        m.price,
        m.image_url,
        m.preparation_time,
        (c.quantity * m.price) AS total_price
    FROM cart c
    JOIN meals m ON c.meal_id = m.id
    WHERE c.user_id = p_user_id
    ORDER BY c.created_at DESC;
END$$

-- Procedure to place an order from cart
CREATE PROCEDURE sp_place_order_from_cart(
    IN p_user_id INT,
    IN p_delivery_address TEXT,
    IN p_special_notes TEXT,
    IN p_payment_method ENUM('cash', 'mobile_money', 'card')
)
BEGIN
    DECLARE v_order_id INT;
    DECLARE v_total_amount DECIMAL(10,2) DEFAULT 0;
    DECLARE done INT DEFAULT FALSE;
    DECLARE cur_meal_id INT;
    DECLARE cur_quantity INT;
    DECLARE cur_price DECIMAL(10,2);
    
    DECLARE cart_cursor CURSOR FOR 
        SELECT c.meal_id, c.quantity, m.price 
        FROM cart c 
        JOIN meals m ON c.meal_id = m.id 
        WHERE c.user_id = p_user_id;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    START TRANSACTION;
    
    -- Create order
    INSERT INTO orders (user_id, delivery_address, special_notes, payment_method, status)
    VALUES (p_user_id, p_delivery_address, p_special_notes, p_payment_method, 'pending');
    
    SET v_order_id = LAST_INSERT_ID();
    
    OPEN cart_cursor;
    
    cart_loop: LOOP
        FETCH cart_cursor INTO cur_meal_id, cur_quantity, cur_price;
        IF done THEN
            LEAVE cart_loop;
        END IF;
        
        -- Insert order item
        INSERT INTO order_items (order_id, meal_id, quantity, unit_price)
        VALUES (v_order_id, cur_meal_id, cur_quantity, cur_price);
        
        SET v_total_amount = v_total_amount + (cur_quantity * cur_price);
    END LOOP;
    
    CLOSE cart_cursor;
    
    -- Update order total
    UPDATE orders SET total_amount = v_total_amount WHERE id = v_order_id;
    
    -- Clear user's cart
    DELETE FROM cart WHERE user_id = p_user_id;
    
    COMMIT;
    
    SELECT v_order_id AS order_id, v_total_amount AS total_amount;
END$$

-- Procedure to get daily sales report
CREATE PROCEDURE sp_get_daily_sales_report(IN p_date DATE)
BEGIN
    SELECT 
        DATE(o.created_at) AS sale_date,
        COUNT(DISTINCT o.id) AS total_orders,
        SUM(o.total_amount) AS total_revenue,
        SUM(oi.quantity) AS total_items_sold,
        AVG(o.total_amount) AS average_order_value,
        MIN(o.total_amount) AS min_order_value,
        MAX(o.total_amount) AS max_order_value
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE DATE(o.created_at) = p_date
        AND o.status = 'delivered'
    GROUP BY DATE(o.created_at);
END$$

DELIMITER ;

-- ============================
-- FINAL INITIALIZATION
-- ============================
SELECT '==========================================' AS message;
SELECT 'Aunt Joy Restaurant Database Created Successfully!' AS message;
SELECT '==========================================' AS message;
SELECT 'Database: aunt_joy_restaurant' AS detail;
SELECT CONCAT('Tables Created: ', COUNT(*)) AS detail FROM information_schema.tables WHERE table_schema = 'aunt_joy_restaurant';
SELECT CONCAT('Sample Users: ', COUNT(*)) AS detail FROM users;
SELECT CONCAT('Sample Meals: ', COUNT(*)) AS detail FROM meals;
SELECT CONCAT('Sample Categories: ', COUNT(*)) AS detail FROM categories;
SELECT '==========================================' AS message;
SELECT 'Default Admin Credentials:' AS note;
SELECT 'Email: admin@auntjoys.com' AS credential;
SELECT 'Password: password' AS credential;
SELECT '==========================================' AS message;