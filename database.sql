CREATE DATABASE IF NOT EXISTS ecommerce_store CHARACTER SET utf8mb4;
USE ecommerce_store;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  address VARCHAR(255) DEFAULT '',
  mobile VARCHAR(20) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE categories (category_id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100) NOT NULL);
CREATE TABLE brands (brand_id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100) NOT NULL);
CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  keywords VARCHAR(255),
  category_id INT, brand_id INT,
  image VARCHAR(255),
  price INT NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(category_id),
  FOREIGN KEY (brand_id) REFERENCES brands(brand_id)
);
CREATE TABLE user_orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  amount_due INT NOT NULL,
  invoice_number INT NOT NULL,
  total_products INT NOT NULL,
  order_date DATETIME NOT NULL,
  complete_status VARCHAR(20) NOT NULL DEFAULT 'Incomplete',
  payment_status VARCHAR(20) NOT NULL DEFAULT 'Unpaid',
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
CREATE TABLE orders_pending (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES user_orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id)
);

INSERT INTO categories (title) VALUES ('Juices'),('Milk products'),('Chips'),('Fruits'),('Books'),('Biryani'),('Clothing');
INSERT INTO brands (title) VALUES ('Mc Donalds'),('Zomato'),('Alahabadi'),('Nike'),('Adidas'),('Amazon'),('Flipkart');
INSERT INTO products (title,description,keywords,category_id,brand_id,image,price) VALUES
('Books','Books play a quintessential role in every students life by introducing them to a world.','books,study,reading',5,6,'books.jpg',300),
('Jeans','Buy Jeans for men, women & kids online from our store. Shop the latest collections','jeans,clothes,denim',7,4,'jeans.jpg',900),
('Fresh Juices','Juices are good for health. Juices are good for health.','juice,drink,fresh',1,2,'juice.jpg',100),
('Fresh Mango','Mangoes are always tasty. Eat once you will ask for more.','mango,fruit',4,7,'mango.jpg',500),
('Kids Dress','Beautiful pink party dress for girls, soft and comfortable.','dress,kids,clothes',7,5,'dress.jpg',700),
('Chicken Biryani','Hot and flavourful biryani delivered fresh to your door.','biryani,food,rice',6,3,'biryani.jpg',250);
