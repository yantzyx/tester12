-- SQL to create a table for customer messages
CREATE TABLE IF NOT EXISTS customer_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    message TEXT NOT NULL,
    sender VARCHAR(32) DEFAULT 'customer',
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
);
