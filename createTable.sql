DROP TABLE IF EXISTS CartItem;
DROP TABLE IF EXISTS OrderItem;
DROP TABLE IF EXISTS PurchaseHistory;
DROP TABLE IF EXISTS Orders;
DROP TABLE IF EXISTS Product;
DROP TABLE IF EXISTS Customer;
DROP TABLE IF EXISTS Category;
DROP TABLE IF EXISTS Employee;
CREATE TABLE Employee (
employee_id NUMERIC(3,0) PRIMARY KEY,
username VARCHAR(16) NOT NULL UNIQUE,
password VARCHAR(64) NOT NULL COMMENT 'SHA-256 password hash',
must_change_password BOOLEAN NOT NULL DEFAULT TRUE,
employee_email VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE Customer(
 customer_id NUMERIC(3,0) PRIMARY KEY,
 username VARCHAR(16) NOT NULL UNIQUE,
 password VARCHAR(64) NOT NULL COMMENT 'SHA-256 password hash',
 first_name VARCHAR(32) NOT NULL,
 last_name VARCHAR(32) NOT NULL,
 customer_email VARCHAR(100) NOT NULL UNIQUE,
 address VARCHAR(50) NOT NULL
);
CREATE TABLE Category(
category_name VARCHAR(16) PRIMARY KEY,
category_desc VARCHAR(128) NOT NULL
);
CREATE TABLE Product(
product_id NUMERIC(5,0) PRIMARY KEY,
product_name VARCHAR(32) NOT NULL,
product_description VARCHAR(128),
price NUMERIC(8,2) NOT NULL CHECK (price >= 0),
stock_threshold NUMERIC(3,0) NOT NULL CHECK (stock_threshold >= 0),
in_stock NUMERIC(5,0) NOT NULL CHECK (in_stock >= 0),
img VARCHAR(255),
discontinued BOOLEAN NOT NULL DEFAULT FALSE,
category_name VARCHAR(16) NOT NULL,
FOREIGN KEY (category_name)
REFERENCES Category(category_name)
);
CREATE TABLE Orders(
order_id NUMERIC(4,0) PRIMARY KEY,
order_status ENUM(
'Processing',
'Shipped',
'Delivered',
'Cancelled'
) NOT NULL,
order_date DATETIME NOT NULL,
customer_id NUMERIC(3,0) NOT NULL,
total NUMERIC(8,2) NOT NULL DEFAULT 0.00,
FOREIGN KEY (customer_id)
REFERENCES Customer(customer_id)
);
CREATE TABLE OrderItem (
order_id NUMERIC(4,0) NOT NULL,
product_id NUMERIC(5,0) NOT NULL,
quantity NUMERIC(3,0) NOT NULL CHECK (quantity > 0),
ordered_price NUMERIC(8,2) NOT NULL,
PRIMARY KEY (order_id, product_id),
FOREIGN KEY (order_id)
REFERENCES Orders(order_id),
FOREIGN KEY (product_id)
REFERENCES Product(product_id)
);
CREATE TABLE CartItem (
customer_id NUMERIC(3,0) NOT NULL,
product_id NUMERIC(5,0) NOT NULL,
quantity NUMERIC(3,0) NOT NULL CHECK (quantity > 0),
PRIMARY KEY (customer_id, product_id),
FOREIGN KEY (customer_id)
REFERENCES Customer(customer_id),
FOREIGN KEY (product_id)
REFERENCES Product(product_id)
);
CREATE TABLE PurchaseHistory(
history_id NUMERIC (4,0) PRIMARY KEY,
product_id NUMERIC(5,0) NOT NULL,
action VARCHAR(32) NOT NULL,
action_date DATETIME NOT NULL,
old_price NUMERIC(8,2),
new_price NUMERIC(8,2),
old_stock NUMERIC(5,0),
new_stock NUMERIC(5,0),
party_type VARCHAR(16),
party_id NUMERIC(3,0),
order_id NUMERIC(4,0),
FOREIGN KEY (product_id)
REFERENCES Product(product_id),
FOREIGN KEY (order_id)
REFERENCES Orders(order_id)
);
SELECT * FROM Customer;
SELECT * FROM Category;
SELECT * FROM Product;
SELECT * FROM Orders;
SELECT * FROM OrderItem;
SELECT * FROM CartItem;
SELECT * FROM PurchaseHistory;
