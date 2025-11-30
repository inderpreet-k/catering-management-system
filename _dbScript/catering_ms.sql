DROP DATABASE IF EXISTS catering_ms;
CREATE DATABASE catering_ms
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE catering_ms;

-- Shared bcrypt hash for password "test123"
-- $2y$10$gWtFPVcewNoSQoAvOj7L5.qTRsxKAQag8hy8mLPbZw3Nh15UBvJBC

CREATE TABLE customers (
  customerID   INT NOT NULL AUTO_INCREMENT,
  fullName     VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL UNIQUE,
  phone        VARCHAR(20),
  address      VARCHAR(255),
  passwordHash VARCHAR(255) NOT NULL,
  PRIMARY KEY (customerID)
);

INSERT INTO customers (customerID, fullName, email, phone, address, passwordHash) VALUES
(1, 'Inderpreet Kaur', 'inderpreetkaur762@gmail.com', '6040000000', 'Surrey, BC', '$2y$10$gWtFPVcewNoSQoAvOj7L5.qTRsxKAQag8hy8mLPbZw3Nh15UBvJBC');


CREATE TABLE staff (
  staffID      INT NOT NULL AUTO_INCREMENT,
  fullName     VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL UNIQUE,
  role         VARCHAR(50) NOT NULL,
  passwordHash VARCHAR(255) NOT NULL,
  PRIMARY KEY (staffID)
);


INSERT INTO staff (staffID, fullName, email, role, passwordHash) VALUES
(1, 'Inderpreet Kaur', 'cateringsystem1@gmail.com', 'admin', '$2y$10$gWtFPVcewNoSQoAvOj7L5.qTRsxKAQag8hy8mLPbZw3Nh15UBvJBC'),
(2, 'Inderpreet Kaur (Staff)', 'inderpreetkaur2@student.kpu.ca',  'staff', '$2y$10$gWtFPVcewNoSQoAvOj7L5.qTRsxKAQag8hy8mLPbZw3Nh15UBvJBC');


CREATE TABLE dishes (
  dishID   INT NOT NULL AUTO_INCREMENT,
  dishName VARCHAR(100) NOT NULL,
  price    DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (dishID)
);


INSERT INTO dishes (dishID, dishName, price) VALUES

(1,  'Appetizer - Vegetable Spring Rolls',   8.50),
(2,  'Appetizer - Bruschetta Platter',       9.00),
(3,  'Appetizer - Chicken Satay Skewers',   11.50),
(4,  'Appetizer - Mini Samosas',             7.50),
(5,  'Appetizer - Stuffed Mushrooms',        9.25),
(6,  'Appetizer - Cheese & Cracker Tray',   10.00),
(7,  'Appetizer - Shrimp Cocktail',         13.00),
(8,  'Appetizer - Hummus & Pita Platter',    8.75),
(9,  'Appetizer - Charcuterie Board',       15.00),
(10, 'Appetizer - Spinach Artichoke Dip',    9.75),


(11, 'Main - Butter Chicken',               14.99),
(12, 'Main - Paneer Tikka Masala',          13.99),
(13, 'Main - Grilled Salmon Fillet',        18.50),
(14, 'Main - Roasted Vegetable Lasagna',    15.25),
(15, 'Main - Herb Roasted Chicken',         16.50),
(16, 'Main - Beef Stroganoff',              17.00),
(17, 'Main - Mixed Vegetable Biryani',      12.99),
(18, 'Main - Lemon Garlic Shrimp Pasta',    16.75),
(19, 'Main - BBQ Pulled Pork Sliders',      14.50),
(20, 'Main - Stuffed Bell Peppers',         13.25),


(21, 'Dessert - Chocolate Brownie Bites',    7.50),
(22, 'Dessert - Assorted Mini Cheesecakes',  8.75),
(23, 'Dessert - Fresh Fruit Platter',        6.50),
(24, 'Dessert - Tiramisu Cups',              8.25),
(25, 'Dessert - Gulab Jamun',                6.00),


(26, 'Drink - Iced Tea Pitcher',             5.50),
(27, 'Drink - Fresh Lemonade Pitcher',       5.50),
(28, 'Drink - Coffee & Tea Service',         4.50),
(29, 'Drink - Sparkling Juice Assortment',   7.00),
(30, 'Drink - Bottled Water',                1.50),


(31, 'Side - Garden Green Salad',            5.75),
(32, 'Side - Caesar Salad',                  6.25),
(33, 'Side - Roasted Seasonal Vegetables',   6.99),
(34, 'Side - Garlic Mashed Potatoes',        5.99);


CREATE TABLE bookings (
  bookingID       INT NOT NULL AUTO_INCREMENT,
  customerID      INT NOT NULL,
  eventDate       DATE NOT NULL,
  eventTime       TIME NOT NULL,
  location        VARCHAR(255) NOT NULL,
  guests          INT NOT NULL,
  status          VARCHAR(20) NOT NULL,
  rejectionReason TEXT DEFAULT NULL,
  approvedBy      INT DEFAULT NULL,
  paymentStatus   VARCHAR(20) DEFAULT 'unpaid',
  paymentAmount   DECIMAL(10,2) DEFAULT 0.00,
  paymentDate     DATE DEFAULT NULL,
  PRIMARY KEY (bookingID)
);

ALTER TABLE bookings
  ADD CONSTRAINT fk_booking_customer
    FOREIGN KEY (customerID)
    REFERENCES customers(customerID)
    ON DELETE CASCADE,
  ADD CONSTRAINT fk_booking_staff
    FOREIGN KEY (approvedBy)
    REFERENCES staff(staffID)
    ON DELETE SET NULL;


CREATE TABLE booking_dishes (
  bookingID INT NOT NULL,
  dishID    INT NOT NULL,
  quantity  INT NOT NULL,
  PRIMARY KEY (bookingID, dishID)
);

ALTER TABLE booking_dishes
  ADD CONSTRAINT fk_bd_booking
    FOREIGN KEY (bookingID)
    REFERENCES bookings(bookingID)
    ON DELETE CASCADE,
  ADD CONSTRAINT fk_bd_dish
    FOREIGN KEY (dishID)
    REFERENCES dishes(dishID)
    ON DELETE CASCADE;



CREATE TABLE staff_tasks (
  taskID    INT NOT NULL AUTO_INCREMENT,
  staffID   INT NOT NULL,
  bookingID INT NOT NULL,
  taskDesc  VARCHAR(255) NOT NULL,
  dueDate   DATE NOT NULL,
  status    VARCHAR(20) DEFAULT 'Pending',
  PRIMARY KEY (taskID)
);

ALTER TABLE staff_tasks
  ADD CONSTRAINT fk_task_staff
    FOREIGN KEY (staffID)
    REFERENCES staff(staffID)
    ON DELETE CASCADE,
  ADD CONSTRAINT fk_task_booking
    FOREIGN KEY (bookingID)
    REFERENCES bookings(bookingID)
    ON DELETE CASCADE;


CREATE TABLE invoices (
  invoiceID  INT NOT NULL AUTO_INCREMENT,
  bookingID  INT NOT NULL,
  amount     DECIMAL(10,2) NOT NULL,
  issuedDate DATE NOT NULL,
  paid       TINYINT(1) DEFAULT 0,
  PRIMARY KEY (invoiceID)
);

ALTER TABLE invoices
  ADD CONSTRAINT fk_invoice_booking
    FOREIGN KEY (bookingID)
    REFERENCES bookings(bookingID)
    ON DELETE CASCADE;

CREATE TABLE payments (
  paymentID     INT NOT NULL AUTO_INCREMENT,
  bookingID     INT NOT NULL,
  amount        DECIMAL(10,2) NOT NULL,
  paymentMethod VARCHAR(50) NOT NULL,
  paymentDate   DATETIME DEFAULT CURRENT_TIMESTAMP,
  status        VARCHAR(20) DEFAULT 'paid',
  PRIMARY KEY (paymentID)
);

ALTER TABLE payments
  ADD CONSTRAINT fk_payment_booking
    FOREIGN KEY (bookingID)
    REFERENCES bookings(bookingID)
    ON DELETE CASCADE;



INSERT INTO bookings
  (bookingID, customerID, eventDate, eventTime, location, guests,
   status, rejectionReason, approvedBy, paymentStatus, paymentAmount, paymentDate)
VALUES
  (1, 1, '2025-12-15', '18:00:00', 'Surrey Community Hall', 80,
   'confirmed', NULL, 1, 'paid', 1200.00, '2025-12-01');

INSERT INTO booking_dishes (bookingID, dishID, quantity) VALUES
  (1, 1, 40),   -- Spring Rolls
  (1, 11, 80),  -- Butter Chicken
  (1, 31, 80),  -- Garden Salad
  (1, 26, 10),  -- Iced Tea
  (1, 30, 80);  -- Water

INSERT INTO invoices (invoiceID, bookingID, amount, issuedDate, paid) VALUES
  (1, 1, 1200.00, '2025-12-01', 1);

INSERT INTO payments (paymentID, bookingID, amount, paymentMethod, status)
VALUES
  (1, 1, 1200.00, 'Cash', 'paid');


ALTER TABLE customers   MODIFY customerID INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 2;
ALTER TABLE staff       MODIFY staffID    INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 3;
ALTER TABLE dishes      MODIFY dishID     INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 35;
ALTER TABLE bookings    MODIFY bookingID  INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 2;
ALTER TABLE staff_tasks MODIFY taskID     INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 1;
ALTER TABLE invoices    MODIFY invoiceID  INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 2;
ALTER TABLE payments    MODIFY paymentID  INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 2;
