-- SQL to create the 'product' table and insert products as shown in the image
CREATE TABLE IF NOT EXISTS product (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    unit VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    stock INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0,
    img VARCHAR(255)
);

INSERT INTO product (product_name, unit, stock, img) VALUES
('FULL SUB 2026', 'Full Sublimation', 4, '../img/fullsub2026.jpg'),
('Full subli 2', 'Full Sublimation', 36, '../img/fullsubli2.jpg'),
('Sash 25', 'Sash', 2, '../img/sash25.jpg'),
('Cap 25', 'Cap', 1, '../img/cap25.jpg'),
('Sintra 2', 'Sintra', 2, '../img/sintra2.jpg'),
('Mug 2', 'Mug', 3, '../img/mug2.jpg'),
('Sticker (Logo)', 'Sticker', 56, '../img/sticker_logo.jpg'),
('C-Tarp25', 'Tarpaulin', 25, '../img/c_tarp25.jpg'),
('Trophy / Plaque', 'Trophy', 95, '../img/trophy_plaque.jpg'),
('Sintra', 'Sintra', 201, '../img/sintra.jpg'),
('FPRRD', 'FPRRD', 6, '../img/fprrd.jpg'),
('FullSubli', 'Full Sublimation', 154, '../img/fullsubli.jpg'),
('Sticker', 'Sticker', 84, '../img/sticker.jpg'),
('Tarpaulin', 'Tarpaulin', 177, '../img/tarpaulin.jpg'),
('Campaignsticker', 'Sticker', 3, '../img/campaignsticker.jpg'),
('Keychain', 'Keychain', 23, '../img/keychain.jpg'),
('Tshirt Printing', 'Tshirt Printing', 576, '../img/tshirt_printing.jpg'),
('Handy Fan', 'Handy Fan', 12, '../img/handyfan.jpg');
