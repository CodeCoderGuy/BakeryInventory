<?php
require_once 'dbconfig.php'; #required for database connection
require_once 'models(functions).php'; #required for database functions i.e. getInventory()
require_once 'validate.php'; #required for form validation functions i.e. validatePassword()

if (isset($_POST["loginUser"])) {
    $username = sanitizeInput(trim($_POST["username"]));    #sanitizeInput to prevent XSS attacks
    $pass_word = sanitizeInput(trim($_POST["pass_word"])); #trim to ignore spaces

    if (!empty($username) && !empty($pass_word)) {
        $query = loginUser($pdo, $username, $pass_word);

        if ($query) {
            header("Location: ../homepage.php"); #straight to homepage once login
        } else {
            $_SESSION['message'] = "Invalid username or password.";
            header("Location: ../login.php"); #failed login
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../login.php"); #No input
    }
}

if (isset($_GET["logout"])) { #Once logout button is pressed, terminate session
    unset($_SESSION["username"]);
    header("Location: ../homepage.php"); 
}

if (isset($_POST["registerUser"])) {
    $username = sanitizeInput(trim($_POST["username"]));
    $pass_word = sanitizeInput(trim($_POST["pass_word"]));

    if (!empty($username) && !empty($pass_word)) {
        if (validatePassword($pass_word)){          #validatePassword checks strength of password (details in validate.php)
            $query = insertNewUser($pdo, $username, sha1($pass_word)); #sha1 for hashing password

             if ($query) {
                header("Location: ../login.php"); #successful register 
            } else {
                $_SESSION['message'] = "Error inserting user.";
                header("Location: ../login.php"); #failed register
            }
        } else {
            $_SESSION['message'] = "Password must be 8 characters long and have uppercase, lowercase, and numbers";
            header('Location: ../login.php'); #password weak
        }   
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../login.php"); #No input
    }
    
}

if (isset($_GET["deleteUser"])) {
    $user_id = $_GET["deleteUser"];
    $query = deleteUser($pdo, $user_id);

    if ($query) {
        $_SESSION['message'] = "User deleted successfully."; #successful delete
        header("Location: ../users.php");
        exit;
    } else {
        $_SESSION['message'] = "Error deleting user."; # error deleting user (probably couldn't find user)
        header("Location: ../users.php");
        exit;
    }
}

if (isset($_POST["updateUser"])) {
    $user_id = $_POST["user_id"];
    $username = sanitizeInput(trim($_POST["username"]));
    $pass_word = sanitizeInput(trim($_POST["password"]));
    $email = sanitizeInput(trim($_POST["email"]));
    $phone_number = sanitizeInput(trim($_POST["phone_number"]));

    if (!empty($username) && !empty($pass_word) && !empty($email) && !empty($phone_number)) {
            $query = updateUser($pdo, $user_id, $username, $pass_word, $email, $phone_number, $_SESSION['username']); #sha1 for hashing password

            if ($query) {
                $_SESSION['message'] = "User updated successfully."; #successful update
                header("Location: ../users.php");
                exit;
            } else {
                $_SESSION['message'] = "Error updating user."; # error updating user (probably couldn't find user)
                header("Location: ../users.php");
                exit;
            }
    } else {
        $_SESSION['message'] = "Please fill in all required fields."; # no input or lack of input
        header("Location: ../users.php");
        exit;
    }
}

#----------------------------------------Inventory Section----------------------------------------------#

if (isset($_POST["updateItem"])) {
    $inventory_id = $_POST["inventory_id"];
    $product_name = sanitizeInput(trim($_POST["product_name"]));
    $quantity = sanitizeInput(trim($_POST["quantity"]));
    $price = sanitizeInput(trim($_POST["price"]));

    if (!empty($product_name) && !empty($quantity) && !empty($price)) {
        $query = updateInventoryItem($pdo, $inventory_id, $product_name, $quantity, $price, $_SESSION['username']);

        if ($query) {
            $_SESSION['message'] = "Inventory updated successfully."; #successful update
            header("Location: ../EditInventory.php");
            exit;
        } else {
            $_SESSION['message'] = "Error updating inventory."; # error updating inventory (missing value/s)
            header("Location: ../EditInventory.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields."; # no input or lack of input
        header("Location: ../EditInventory.php");
        exit;
    }
}

if (isset($_GET["deleteItem"])) {
    $inventory_id = $_GET["deleteItem"];
    $query = deleteItem($pdo, $inventory_id);

    if ($query) {
        $_SESSION['message'] = "Inventory item deleted successfully.";
        header("Location: ../EditInventory.php");
        exit;
    } else {
        $_SESSION['message'] = "Error deleting inventory item.";
        header("Location: ../EditInventory.php");
        exit;
    }
}

if (isset($_POST["addItem"])) {
    $product_name = sanitizeInput(trim($_POST["product_name"]));
    $quantity = sanitizeInput(trim($_POST["quantity"]));
    $price = sanitizeInput(trim($_POST["price"]));

    if (!empty($product_name) && !empty($quantity) && !empty($price)) {
        $query = addItem($pdo, $product_name, $quantity, $price, $_SESSION['username']);

        if ($query) {
            $_SESSION['message'] = "Inventory item added successfully.";
            header("Location: ../EditInventory.php");
            exit;
        } else {
            $_SESSION['message'] = "Error adding inventory item.";
            header("Location: ../EditInventory.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../EditInventory.php");
        exit;
    }
}