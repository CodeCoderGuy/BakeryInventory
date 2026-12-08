<?php
require_once 'core/dbConfig.php';
require_once 'core/models(functions).php';
require_once 'core/formhandler.php';

$editUser = isset($_GET['edit']) && $_GET['edit'] === 'true';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Editing Tutor</title>
	<style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
	</style>
</head>
<body>
    <h1><a href="homepage.php">Back to Home</a></h1>

    <?php if (isset($_SESSION['message'])){ ?>
    <h3 style="color:red;"><?php echo $_SESSION['message']; ?></h3> 
    <?php } unset($_SESSION['message']);  ?>

	<?php $getUser = getUser($pdo); ?>
     <table>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Added By</th>
                <th>Last Updated</th>
                <th>Updated By</th>
                <th>Actions</th>
            </tr>
    <?php
    foreach ($getUser as $user) {
        echo "<tr>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['pass_word'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['phone_number'] . "</td>";
        echo "<td>" . $user['added_by'] . "</td>";
        echo "<td>" . $user['last_updated'] . "</td>";
        echo "<td>" . $user['updated_by'] . "</td>";
        echo "<td><a href='?edit=true&user_id=" . urlencode($user['user_id']) . "'>Edit</a>  / <a href='core/formhandler.php?deleteUser=" . $user['user_id'] . "'>Delete</a></td>";
        echo "</tr>";
    }
    ?>
    <?php if($editUser == true): ?>
        <?php 
        $user_id = $_GET['user_id'];
        $InfoToEdit = getUserById($pdo, $user_id); # get specific user info
        ?>
        <h2>Edit User</h2>
        <form action="core/formhandler.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($InfoToEdit['user_id']); ?>">
            <p><label for="username">Username: </label><input type="text" name="username" value="<?php echo htmlspecialchars($InfoToEdit['username']); ?>"></p>
            <p><label for="password">Password: </label><input type="text" name="password" value="<?php echo htmlspecialchars($InfoToEdit['pass_word']); ?>"></p>
            <p><label for="email">Email: </label><input type="email" name="email" value="<?php echo htmlspecialchars($InfoToEdit['email']); ?>"></p>
            <p><label for="phone_number">Phone Number: </label><input type="tel" name="phone_number" value="<?php echo htmlspecialchars($InfoToEdit ['phone_number']); ?>"></p>
            <br>
            <input type="submit" value="Update User" name="updateUser"> <br> <br>
        </form>
    <?php endif; ?>
</body>
</html>
