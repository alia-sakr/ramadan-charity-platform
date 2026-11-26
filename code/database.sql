
CREATE DATABASE IF NOT EXISTS ramadan_charity;
USE ramadan_charity;

-- =====================================================
-- TABLE 1: users
-- =====================================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,         
    full_name VARCHAR(100) NOT NULL,                 
    email VARCHAR(100) NOT NULL UNIQUE,              
    password VARCHAR(255) NOT NULL,                  
    phone VARCHAR(20),                               
    role ENUM('donor', 'admin') DEFAULT 'donor',     
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 2: campaigns
-- =====================================================
CREATE TABLE campaigns (
    campaign_id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_name VARCHAR(150) NOT NULL,              
    description TEXT,                                 
    goal_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00, 
    raised_amount DECIMAL(10, 2) DEFAULT 0.00,        
    status ENUM('active', 'completed', 'paused') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 3: donations
-- =====================================================
CREATE TABLE donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    campaign_id INT,                                  
    amount DECIMAL(10, 2) NOT NULL,
    donation_type ENUM('zakat', 'sadaqah', 'general') DEFAULT 'general',
    message TEXT,                                     
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(campaign_id) ON DELETE SET NULL
);

-- =====================================================
-- TABLE 4: orders
-- =====================================================
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    delivery_address TEXT,
    status ENUM('pending', 'processing', 'delivered', 'cancelled') DEFAULT 'pending',

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLE 5: order_details
-- =====================================================
CREATE TABLE order_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,                  
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,              
    subtotal DECIMAL(10, 2) NOT NULL,                

    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLE 6: receipts (Transcript / Invoice)
-- =====================================================
CREATE TABLE receipts (
    receipt_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    donation_id INT,
    order_id INT,
    receipt_number VARCHAR(50) NOT NULL UNIQUE,       
    total_amount DECIMAL(10, 2) NOT NULL,
    issued_date DATE NOT NULL,
    notes TEXT,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (donation_id) REFERENCES donations(donation_id) ON DELETE SET NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE SET NULL
);


-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Sample users (password for both is "admin123" — hashed with password_hash)
INSERT INTO users (full_name, email, password, phone, role) VALUES
('Admin User', 'admin@example.com', '$2y$12$SDsWkycaAufA9MeWZbr51uqPCczbtFeOycmk3UmcosReC8.OvDJyS', '+20 100 000 0000', 'admin'),
('Ahmed Hassan', 'ahmed@example.com', '$2y$12$SDsWkycaAufA9MeWZbr51uqPCczbtFeOycmk3UmcosReC8.OvDJyS', '+20 111 111 1111', 'donor'),
('Fatima Ali', 'fatima@example.com', '$2y$12$SDsWkycaAufA9MeWZbr51uqPCczbtFeOycmk3UmcosReC8.OvDJyS', '+20 222 222 2222', 'donor');

-- Sample campaigns
INSERT INTO campaigns (campaign_name, description, goal_amount, raised_amount, status) VALUES
('Feed a Family', 'Provide Ramadan food baskets to families in need. Each basket feeds a family of 5 for the entire month.', 10000.00, 3500.00, 'active'),
('Orphan Sponsorship', 'Sponsor orphans during Ramadan with clothing, gifts, and Eid celebrations.', 5000.00, 2100.00, 'active'),
('Iftar Meals Program', 'Serve free iftar meals at local mosques and community centers every evening.', 8000.00, 8000.00, 'completed'),
('Zakat Distribution', 'Distribute Zakat funds to eligible families and individuals in the community.', 15000.00, 6200.00, 'active'),
('Masjid Renovation Fund', 'Renovate and expand the local masjid to accommodate more worshippers during Taraweeh.', 25000.00, 0.00, 'paused');

-- Sample donations
INSERT INTO donations (user_id, campaign_id, amount, donation_type, message) VALUES
(2, 1, 100.00, 'sadaqah', 'May Allah accept this. For the families in need.'),
(2, 2, 250.00, 'zakat', 'Zakat contribution for orphan sponsorship.'),
(3, 1, 50.00, 'sadaqah', 'Ramadan Mubarak!'),
(3, 4, 500.00, 'zakat', 'Annual Zakat payment.'),
(2, NULL, 75.00, 'general', 'General donation to support the platform.');

-- Sample orders (care packages)
INSERT INTO orders (user_id, total_amount, delivery_address, status) VALUES
(2, 120.00, '123 Al-Azhar Street, Cairo, Egypt', 'delivered'),
(3, 75.00, '456 Tahrir Square, Cairo, Egypt', 'pending');

-- Sample order details
INSERT INTO order_details (order_id, item_name, quantity, unit_price, subtotal) VALUES
(1, 'Ramadan Food Basket (Large)', 2, 45.00, 90.00),
(1, 'Dates & Sweets Box', 1, 30.00, 30.00),
(2, 'Iftar Meal Kit (Family of 4)', 3, 25.00, 75.00);

-- Sample receipts
INSERT INTO receipts (user_id, donation_id, order_id, receipt_number, total_amount, issued_date, notes) VALUES
(2, 1, NULL, 'RCP-2024-00001', 100.00, '2024-03-15', 'Sadaqah donation — Feed a Family campaign'),
(2, 2, NULL, 'RCP-2024-00002', 250.00, '2024-03-16', 'Zakat — Orphan Sponsorship'),
(3, 4, NULL, 'RCP-2024-00003', 500.00, '2024-03-20', 'Annual Zakat payment'),
(2, NULL, 1, 'RCP-2024-00004', 120.00, '2024-03-22', 'Care package order receipt');



CREATE TABLE payment_methods (
    payment_method_id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(50) NOT NULL
);

CREATE TABLE payment_attributes (
    attribute_id INT AUTO_INCREMENT PRIMARY KEY,
    payment_method_id INT NOT NULL,
    attribute_name VARCHAR(50) NOT NULL,
    FOREIGN KEY (payment_method_id)
        REFERENCES payment_methods(payment_method_id)
);

CREATE TABLE order_payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method_id INT NOT NULL,
    FOREIGN KEY (order_id)
        REFERENCES orders(order_id),
    FOREIGN KEY (payment_method_id)
        REFERENCES payment_methods(payment_method_id)
);

CREATE TABLE order_payment_values (
    value_id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id INT NOT NULL,
    attribute_id INT NOT NULL,
    attribute_value VARCHAR(255) NOT NULL,
    FOREIGN KEY (payment_id)
        REFERENCES order_payments(payment_id),
    FOREIGN KEY (attribute_id)
        REFERENCES payment_attributes(attribute_id)
);

INSERT INTO payment_methods (method_name) VALUES
('Cash'),
('Card'),
('Wallet');

INSERT INTO payment_attributes (payment_method_id, attribute_name) VALUES
(2, 'Card Number'),
(2, 'Expiry Date'),
(3, 'Wallet Number');

INSERT INTO order_payments (order_id, payment_method_id) VALUES
(1, 2),
(2, 1);

INSERT INTO order_payment_values (payment_id, attribute_id, attribute_value) VALUES
(1, 1, '4111 1111 1111 1111'),
(1, 2, '12/27');
