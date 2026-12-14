DROP PROCEDURE IF EXISTS create_employee;
DELIMITER //
CREATE PROCEDURE create_employee(
 IN p_employee_id NUMERIC(3,0),
 IN p_username VARCHAR(16),
 IN p_password VARCHAR(64),
 IN p_employee_email VARCHAR(100)
)
BEGIN
 INSERT INTO Employee(employee_id, username, password, employee_email)
 VALUES (p_employee_id, p_username, p_password, p_employee_email);
END //
DELIMITER ;
DROP PROCEDURE IF EXISTS insert_category;
DELIMITER //
CREATE PROCEDURE insert_category(
 IN p_category_name VARCHAR(16),
 IN p_category_desc VARCHAR(128)
)
BEGIN
 INSERT INTO Category(category_name, category_desc)
 VALUES (p_category_name, p_category_desc);
END //
DELIMITER ;
DROP PROCEDURE IF EXISTS insert_product;
DELIMITER //
CREATE PROCEDURE insert_product(
IN p_product_id NUMERIC(5,0),
IN p_product_name VARCHAR(32),
IN p_product_description VARCHAR(128),
IN p_price NUMERIC(8,2),
IN p_stock_threshold NUMERIC(3,0),
IN p_in_stock NUMERIC(5,0),
IN p_img VARCHAR(255),
IN p_discontinued BOOLEAN,
IN p_category_name VARCHAR(16),
IN p_employee_id NUMERIC(3,0)
)
BEGIN
DECLARE v_history_id NUMERIC(4,0);
SELECT COALESCE(MAX(history_id),0) + 1
INTO v_history_id
FROM PurchaseHistory;
INSERT INTO Product(
product_id,
product_name,
product_description,
price,
stock_threshold,
in_stock,
img,
discontinued,
category_name
)
VALUES(
p_product_id,
p_product_name,
p_product_description,
p_price,
p_stock_threshold,
p_in_stock,
p_img,
p_discontinued,
p_category_name
);
INSERT INTO PurchaseHistory(
history_id,
product_id,
action,
action_date,
old_price,
new_price,
old_stock,
new_stock,
party_type,
party_id,
order_id
)
VALUES(
v_history_id,
p_product_id,
'INSERT',
NOW(),
NULL,
p_price,
NULL,
p_in_stock,
'Employee',
p_employee_id,
NULL
);
END//
DELIMITER ;
DROP PROCEDURE IF EXISTS log_product_update;
DELIMITER //
CREATE PROCEDURE log_product_update(
IN p_product_id NUMERIC(5,0),
IN p_old_price NUMERIC(8,2),
IN p_new_price NUMERIC(8,2),
IN p_old_stock NUMERIC(5,0),
IN p_new_stock NUMERIC(5,0),
IN p_employee_id NUMERIC(3,0)
)
BEGIN
DECLARE v_history_id NUMERIC(4,0);
SELECT COALESCE(MAX(history_id), 0) + 1
INTO v_history_id
FROM PurchaseHistory;
INSERT INTO PurchaseHistory(
history_id,
product_id,
action,
action_date,
old_price,
new_price,
old_stock,
new_stock,
party_type,
party_id,
order_id
)
VALUES (
v_history_id,
p_product_id,
'UPDATE',
NOW(),
p_old_price,
p_new_price,
p_old_stock,
p_new_stock,
'Employee',
p_employee_id,
NULL
);
END //
DELIMITER ;
DROP TRIGGER IF EXISTS prevent_product_id_update;
DELIMITER //
CREATE TRIGGER prevent_product_id_update
BEFORE UPDATE ON Product
FOR EACH ROW
BEGIN
IF NEW.product_id <> OLD.product_id THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Product ID cannot be changed';
END IF;
END //
DELIMITER ;
DROP TRIGGER IF EXISTS prevent_product_delete;
DELIMITER //
CREATE TRIGGER prevent_product_delete
BEFORE DELETE ON Product
FOR EACH ROW
BEGIN
IF @reset_sample_data IS NULL
OR @reset_sample_data <> TRUE THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Products cannot be deleted';
END IF;
END //
DELIMITER ;
DROP PROCEDURE IF EXISTS checkout;
DELIMITER //
CREATE PROCEDURE checkout(
IN p_customer_id NUMERIC(3,0)
)
BEGIN
DECLARE v_order_id NUMERIC(4,0);
DECLARE v_total NUMERIC(8,2) DEFAULT 0.00;
DECLARE v_done BOOLEAN DEFAULT FALSE;
DECLARE v_product_id NUMERIC(5,0);
DECLARE v_quantity NUMERIC(3,0);
DECLARE v_price NUMERIC(8,2);
DECLARE v_stock NUMERIC(5,0);
DECLARE v_cart_count NUMERIC(5,0) DEFAULT 0;
DECLARE v_history_id NUMERIC(4,0);
DECLARE v_new_stock NUMERIC(5,0);
DECLARE v_discontinued BOOLEAN;
DECLARE cart_cursor CURSOR FOR
SELECT product_id, quantity
FROM CartItem
WHERE customer_id = p_customer_id;
DECLARE EXIT HANDLER FOR SQLEXCEPTION
BEGIN
 SET @checkout_logging = NULL;
 ROLLBACK;
 RESIGNAL;
END;
START TRANSACTION;
SELECT COUNT(*)
INTO v_cart_count
FROM CartItem
WHERE customer_id = p_customer_id;
IF v_cart_count = 0 THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Cannot checkout: cart is empty';
END IF;
SELECT COALESCE(MAX(order_id), 0) + 1
INTO v_order_id
FROM Orders;
INSERT INTO Orders (order_id, order_status, order_date, customer_id, total)
VALUES (
v_order_id,
'Processing',
NOW(),
p_customer_id,
0.00
);
 OPEN cart_cursor;
 BEGIN
 DECLARE CONTINUE HANDLER FOR NOT FOUND
 SET v_done = TRUE;
 FETCH cart_cursor INTO v_product_id, v_quantity;
 WHILE v_done = FALSE DO
 SELECT price, in_stock, discontinued
 INTO v_price, v_stock, v_discontinued
 FROM Product
 WHERE product_id = v_product_id
 FOR UPDATE;
 IF v_discontinued = TRUE THEN
 SIGNAL SQLSTATE '45000'
 SET MESSAGE_TEXT = 'Cannot checkout: product is discontinued';
 END IF;
 IF v_stock < v_quantity THEN
 SIGNAL SQLSTATE '45000'
 SET MESSAGE_TEXT = 'Insufficient stock for product';
 END IF;
 SET v_total = v_total + (v_price * v_quantity);
 SET @checkout_logging = TRUE;
UPDATE Product
SET in_stock = in_stock - v_quantity
WHERE product_id = v_product_id;
SET @checkout_logging = NULL;
 SET v_new_stock = v_stock - v_quantity;
 SELECT COALESCE(MAX(history_id), 0) + 1
 INTO v_history_id
 FROM PurchaseHistory;
 INSERT INTO PurchaseHistory (
 history_id,
 product_id,
 action,
 action_date,
 old_price,
 new_price,
 old_stock,
 new_stock,
 party_type,
 party_id,
 order_id
 )
 VALUES (
 v_history_id,
 v_product_id,
 'PURCHASE',
 NOW(),
 v_price,
 v_price,
 v_stock,
 v_new_stock,
 'Customer',
 p_customer_id,
 v_order_id
 );
 INSERT INTO OrderItem (
 order_id, product_id, quantity, ordered_price
 )
 VALUES (
 v_order_id, v_product_id, v_quantity, v_price
 );
 FETCH cart_cursor INTO v_product_id, v_quantity;
 END WHILE;
 END;
 CLOSE cart_cursor;
 UPDATE Orders
 SET total = v_total
 WHERE order_id = v_order_id;
 DELETE FROM CartItem
 WHERE customer_id = p_customer_id;
 COMMIT;
END //
DELIMITER ;
DROP TRIGGER IF EXISTS log_product_changes;
DELIMITER //
CREATE TRIGGER log_product_changes
AFTER UPDATE ON Product
FOR EACH ROW
BEGIN
 DECLARE v_history_id NUMERIC(4,0);
 IF COALESCE(@checkout_logging, FALSE) <> TRUE
 AND COALESCE(@sample_history_loading, FALSE) <> TRUE THEN
 IF OLD.price <> NEW.price
 OR OLD.in_stock <> NEW.in_stock
 OR OLD.product_name <> NEW.product_name
 OR NOT (OLD.product_description <=> NEW.product_description)
 OR OLD.stock_threshold <> NEW.stock_threshold
 OR NOT (OLD.img <=> NEW.img)
 OR OLD.discontinued <> NEW.discontinued
 OR OLD.category_name <> NEW.category_name
 THEN
 SELECT COALESCE(MAX(history_id), 0) + 1
 INTO v_history_id
 FROM PurchaseHistory;
 INSERT INTO PurchaseHistory (
 history_id,
 product_id,
 action,
 action_date,
 old_price,
 new_price,
 old_stock,
 new_stock,
 party_type,
 party_id,
 order_id
 )
 VALUES (
 v_history_id,
 NEW.product_id,
 'UPDATE',
 NOW(),
 OLD.price,
 NEW.price,
 OLD.in_stock,
 NEW.in_stock,
    @current_party_type,
    @current_party_id,
    NULL
 );
 END IF;
 END IF;
END //
DELIMITER ;
SHOW TRIGGERS;
