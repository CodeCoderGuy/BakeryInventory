<?php
require_once 'core/dbConfig.php';
require_once 'core/models(functions).php';
require_once 'core/formhandler.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    $_SESSION['message'] = "Please log in to access the inventory editing page.";
    exit;
}
$editItem = isset($_GET['edit']) && $_GET['edit'] === 'true';
$addItem = isset($_GET['add']) && $_GET['add'] === 'true';
?>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Inventory</title>
	<style>
		body {
			font-family: "Arial";
		}
		input {
			font-size: 1.5em;
			height: 50px;
			width: 200px;
		}
		table, th, td {
		  border:1px solid black;
		}
	</style>
</head>
<body>
	<?php $InventoryItems = getInventory($pdo); ?>
    <h1>Edit Inventory</h1>
    <h2><a href="homepage.php">Back to Home</a></h2>

    <?php if (isset($_SESSION['message'])){ ?>
    <h3 style="color:red;"><?php echo $_SESSION['message']; ?></h3> 
    <?php } unset($_SESSION['message']);  ?>

    <table>
        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Added By</th>
            <th>Last Updated</th>
            <th>Updated By</th>
            <th>Actions</th>
        </tr>
        <?php
        foreach ($InventoryItems as $item) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($item['product_name']) . "</td>";
            echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
            echo "<td>" . htmlspecialchars($item['price']) . "</td>";
            echo "<td>" . htmlspecialchars($item['added_by']) . "</td>";
            echo "<td>" . htmlspecialchars($item['last_updated']) . "</td>";
            echo "<td>" . htmlspecialchars($item['updated_by']) . "</td>";
            echo "<td><a href='?edit=true&inventory_id=" . urlencode($item['inventory_id']) . "'>Edit</a> / <a href='core/formhandler.php?deleteItem=" . $item['inventory_id'] . "'>Delete</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
       <h2><a href='?add=true'>Add Item</a></h2>
    <br>
    <?php if($addItem == true): ?>
        <h2>Add Item</h2>
        <form action="core/formhandler.php" method="POST">
            <p><label for="product_name">Product Name: </label><input type="text" name="product_name" required></p>
            <p><label for="quantity">Quantity: </label><input type="number" name="quantity" required></p>
            <p><label for="price">Price: </label><input type="number" step="0.01" name="price" required></p>
            <br>
            <input type="submit" value="Add Item" name="addItem">
        </form>
    <?php endif; ?>
    <?php if($editItem == true): ?>
        <?php 
        $inventory_id = $_GET['inventory_id'];
        $itemToEdit = getInventoryItem($pdo, $inventory_id);
        ?>
        <h2>Edit Item</h2>
        <form action="core/formhandler.php" method="POST">
            <input type="hidden" name="inventory_id" value="<?php echo htmlspecialchars($itemToEdit['inventory_id']); ?>">
            <p><label for="product_name">Product Name: </label><input type="text" name="product_name" value="<?php echo htmlspecialchars($itemToEdit['product_name']); ?>"></p>
            <p><label for="quantity">Quantity: </label><input type="number" name="quantity" value="<?php echo htmlspecialchars($itemToEdit['quantity']); ?>"></p>
            <p><label for="price">Price: </label><input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($itemToEdit['price']); ?>"></p>
            <br>
            <input type="submit" value="Update Item" name="updateItem">
        </form>
    <?php endif; ?>
</body>
</html>