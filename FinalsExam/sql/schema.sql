    CREATE TABLE users (
        user_id INTEGER PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        pass_word TEXT NOT NULL, 
        email VARCHAR(150) NOT NULL,
        phone_number VARCHAR(20),
        role_id INTEGER NOT NULL, -- Tells whether the user has certain privileges
        date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        added_by VARCHAR(100),
        updated_by VARCHAR(100) DEFAULT NULL
    );

    CREATE TABLE roles (
        role_id INTEGER PRIMARY KEY AUTO_INCREMENT,  -- 1 = admin, 2 = owner, 3 = staff
        role_name VARCHAR(50) NOT NULL
    );

    CREATE TABLE inventory(
        inventory_id INTEGER PRIMARY KEY AUTO_INCREMENT,
        product_name VARCHAR(100) NOT NULL,
        quantity INTEGER NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        added_by VARCHAR(100),
        updated_by VARCHAR(100) DEFAULT NULL,
        is_deleted TINYINT(1) DEFAULT 0,
        deleted_by VARCHAR(100),
        date_deleted DATETIME DEFAULT NULL
    );

    INSERT INTO roles (role_name) VALUES ('Admin'), ('Owner'), ('Staff');

    #premade users for system
    INSERT INTO users (username, pass_word, email, phone_number, role_id, added_by)  
    VALUES ('nico.manzano', 'admin123', 'nico.manzano@admin.com', '123-456-7890', 1, 'System-Admin'),
           ('mang.tandang', 'OldMan123', 'mang.tandang@example.com', '098-765-4321', 2, 'System-Admin'),
           ('kurt.alkier', 'bluearchie143', 'kurt.alkier@example.com', '555-1234', 3, 'System-Admin'),
           ('clarence.john', 'randompassword123', 'clarence.john@example.com', '555-5678', 3, 'System-Admin');

    INSERT INTO inventory (product_name, quantity, price, added_by)
    VALUES ('Pandesal', 60, 3, 'Mang Tandang'),
           ('Loaf Bread', 40, 8, 'Mang Tandang'),
           ('Spanish Bread', 30, 15, 'Mang Tandang'),
           ('Monay', 50, 8, 'Mang Tandang'),
           ('Ensaymada', 20, 10, 'Mang Tandang'),
           ('Cheese Bread', 25, 7, 'Mang Tandang'),
           ('Garlic Bread', 15, 12, 'Mang Tandang'),
           ('Baguette', 10, 55, 'Mang Tandang'),
           ('Wheat Bread', 35, 10, 'Mang Tandang'),
           ('Raisin Bread', 18, 60, 'Mang Tandang');


    