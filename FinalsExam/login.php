<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f8f1e7;
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #4b3025;
    }

    form {
        background-color: #fffaf3;
        width: 90%;
        max-width: 420px;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(75, 48, 37, 0.15);
    }

    h3 {
        color: #70452f;
        font-size: 16px;
        text-align: center;
    }

    p {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border: 1px solid #c9ad94;
        border-radius: 6px;
    }

    button {
        margin-top: 8px;
        padding: 8px 12px;
        background-color: #d8b995;
        color: #4b3025;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"] {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background-color: #70452f;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #563522;
    }

    h3[style] {
        color: red !important;
    }
</style>

</head>
<body>
    <?php if (isset($_SESSION['message'])){ ?>
    <h3 style="color:red;"><?php echo $_SESSION['message']; ?></h3> <!--session messages for registers or login errors -->
    <?php } unset($_SESSION['message']);  ?>
    <form action="core/formhandler.php" method="POST">
        <p><label for="username">Username: </label><input type="text" name="username"></p>
        <p>
            <label for="login-password">Password: </label>
            <input type="password" id="login-password" name="pass_word">
            <!-- This button temporarily reveals or masks the password field. -->
            <button type="button" aria-controls="login-password" aria-pressed="false"
                onclick="togglePasswordVisibility('login-password', this)">Show password</button>
        </p>
        <br>
        <input type="submit" value="Login" name="loginUser"> <!--login button -->
        <br>
        <h3>Don't have an account? Register here</h3>
        <br>
        <input type="submit" value="Register" name="registerUser"> <!--register button -->
        <h3>After pressing register, click login to access your account</h3>
    </form>
    <script>
        // Switch a password field between masked and visible text.
        function togglePasswordVisibility(inputId, button) {
            const passwordInput = document.getElementById(inputId);
            const isVisible = passwordInput.type === 'text';

            passwordInput.type = isVisible ? 'password' : 'text';
            button.textContent = isVisible ? 'Show password' : 'Hide password';
            button.setAttribute('aria-pressed', String(!isVisible));
        }
    </script>
</body>
</html>
