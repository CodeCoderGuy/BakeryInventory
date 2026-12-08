<?php 
require_once 'core/dbconfig.php'; #required for database connection
require_once 'core/formhandler.php';  #required for form handling i.e. buttons
require_once 'core/models(functions).php'; #required for database functions i.e. getInventory()
?>

<html lang="en">
<head>
 <meta charset="UTF_8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery Inventory System</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>
    <h1>Bakery Inventory System</h1> <!--title of the page-->
       
    <!--sesson messages for any errors or alerts -->
    <?php if (isset($_SESSION['message'])){ ?>
    <h3 style="color:red;"><?php echo $_SESSION['message']; ?></h3> 
    <?php } unset($_SESSION['message']);  ?>


    <?php if (isset($_SESSION['username'])) { ?> <!--checks if a user is logged in-->
        <h3>Welcome, <?php echo $_SESSION['username']; ?>!</h3>
        <?php if (isset($_SESSION['role_id']) && (int)$_SESSION['role_id'] == 1) { ?>
        <a href="users.php">Manage Users</a> <br> <?php } ?> <!--checks if user is admin to manage users-->
        <a href="core/formhandler.php?logout=1">Logout</a>

        <h1>Inventory</h1>
        <a href="editInventory.php">Edit Inventory</a>
        <br> <br>
        <?php $InventoryItems = getInventory($pdo); ?>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Added By</th>
                <th>Last Updated</th>
            </tr>
            <?php
            foreach ($InventoryItems as $item) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($item['product_name']) . "</td>";
                echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
                echo "<td>" . htmlspecialchars($item['price']) . "</td>";
                echo "<td>" . htmlspecialchars($item['added_by']) . "</td>";
                echo "<td>" . htmlspecialchars($item['last_updated']) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    <?php } else { echo "No user logged in. Please <a href='login.php'>Login</a>"; }?> <!--will appear if no one is logged in-->
</body>
</html>