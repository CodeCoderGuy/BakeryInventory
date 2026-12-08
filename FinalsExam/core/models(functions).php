<?php
require_once 'dbconfig.php';
function getInventory($pdo) {
    $sql = "SELECT * FROM inventory"; #sql for take all
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute();
    if ($executequery) {
        return $stmt->fetchAll(); # get all entries
    } else {
        $_SESSION['message'] = "Error fetching inventory: "; # session message if failed to fetch
    }    

}

function getInventoryItem($pdo, $inventory_id) {
    $sql = "SELECT * FROM inventory WHERE inventory_id = ?"; #sql for take specific entry
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute([$inventory_id]);
    if ($executequery) {
        return $stmt->fetch(); # get specific entry
    } else {
        $_SESSION['message'] = "Error fetching inventory item: "; # session message if failed to fetch
    }
}

function updateInventoryItem($pdo, $inventory_id, $product_name, $quantity, $price, $updated_by) {
    $sql = "UPDATE inventory SET product_name = ?, quantity = ?, price = ?, updated_by = ?, last_updated = NOW() WHERE inventory_id = ?"; #sql for update specific entry
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$product_name, $quantity, $price, $updated_by, $inventory_id]); 
}

function addItem($pdo, $product_name, $quantity, $price, $added_by) {
    $sql = "INSERT INTO inventory (product_name, quantity, price, added_by) VALUES (?, ?, ?, ?)"; #sql for add new entry
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$product_name, $quantity, $price, $added_by]);
}

function deleteItem($pdo, $inventory_id) {
    $sql = "DELETE FROM inventory WHERE inventory_id = ?"; #sql for deleting an entry
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$inventory_id]);
}

#----------------------------------------User Section----------------------------------------------#
function loginUser($pdo, $username, $pass_word) {
    $sql = "SELECT * FROM users WHERE username = ?"; #check username in database
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);

    if ($stmt->rowCount() == 1){   #if username exists in database, check password
        $userInfoRow = $stmt->fetch();
        $userID = $userInfoRow['user_id'];
        $userDB = $userInfoRow['username'];
        $pass_wordDB = $userInfoRow['pass_word'];

        if ($pass_word == $pass_wordDB) { # check if password matches the one in database
            $_SESSION['user_id'] = $userID;
            $_SESSION['username'] = $userDB;
            $_SESSION['role_id'] = $userInfoRow['role_id'];
            $_SESSION['message'] = "Login successful!"; # successful login 
            return true;
        } 
        else {
            $_SESSION['message'] = 'Password is invalid, For User: "insert User" ' ; #wrong password
        }
    }
    if ($stmt->rowCount() == 0){
        $_SESSION['message'] = 'User does not Exist, please register first'; #user not found
    }
}

function insertNewUser($pdo, $username, $pass_word) {
    $checkUserSql = "SELECT * FROM users WHERE username = ?"; # check if username already exists
    $checkUserSql = $pdo->prepare($checkUserSql);
    $checkUserSql->execute([$username]);
    if ($checkUserSql->rowCount() == 0) {
        $sql = "INSERT INTO users (username, pass_word, role_id) VALUES (?, ?, ?)"; # insert info from form
        $stmt = $pdo->prepare($sql);
        $executequery = $stmt->execute([$username, $pass_word, 3]);  # default role_id is 3 for staff
        if ($executequery) {
            $_SESSION['message'] = "User registered successfully!"; # successful registration
            return true;
        }
        else {
            $_SESSION["message"] = "Error registering user."; # registration failed
        }

    } else {
        $_SESSION["message"] = "Username already exists."; #user already exists
    }

}
function getUser($pdo) {
    $sql = "SELECT * FROM users"; # get all user info 
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute();
    if ($executequery) {
        return $stmt->fetchAll(); # return all user info
    }
}

function getUserById($pdo, $user_id) {
    $sql = "SELECT * FROM users WHERE user_id = ?"; # get specific user info
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute([$user_id]);
    if ($executequery) {
        return $stmt->fetch(); # return specific user info
    }
}
function deleteUser($pdo, $user_id) {
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$user_id]);
}

function updateUser($pdo, $user_id, $username, $pass_word, $email, $phone_number, $updated_by) {
    $sql = "UPDATE users SET username = ?, pass_word = ?, email = ?, phone_number = ?, updated_by = ?, last_updated = NOW() WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$username, $pass_word, $email, $phone_number, $updated_by, $user_id]);
}
