    <?php
    // session_start();
    if (!empty($_SESSION['username_cafe'])) {
        header('location:home');
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Login</title>
        <link rel="stylesheet" href="aset/login.css">
    </head>

    <body style="
    background-image: url('aset/cafe.jpg'); 
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
    margin: 0; 
    height: 100vh; 
    width: 100vw;">

        <div class="container">
            <form action="proses/proses_login.php" method="POST" class="Login-email">
                <p style="font-size:2rem; font-weight:850px"> Please Login</p>

                <div class="input-group">
                    <input type="text" placeholder="Username" name="username" required>
                </div>

                <div class="input-group">
                    <input type="password" placeholder="Password" name="password" required>
                </div>

                <div class="input-group">
                    <button name="Submit" class="btn" value="abc">Login</button>
                </div>
            </form>
        </div>
    </body>

    </html>