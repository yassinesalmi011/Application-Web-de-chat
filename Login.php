<?php
session_start();
if (!isset($_SESSION['username'])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <style>
            body {
                background: #91eae4;
                /* fallback for old browsers */
                background: -webkit-linear-gradient(to right, #c471ed, #91eae4);
                /* Chrome 10-25, Safari 5.1-6 */
                background: linear-gradient(to right, #c471ed, #91eae4);
                /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
            }
        </style>

        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chat App - Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="Style1.css">
        <link rel="icon" href="imgs/Log.png">

    </head>

    <body class="d-flex justify-content-center align-items-center vh-100">
        <div class="w-400 p-5 shadow rounded "  style="background-color: white;">
            <form method="post" action="app/http/auth.php">
                <div class="d-flex justify-content-center 
                          align-items-center
                          flex-column">
                    <img src="imgs/Log.png" class="w-100">
                    <h3 class="display-4 fs-1 text-center"> Login </h3>
                </div>

                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-warning" role="alert">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo htmlspecialchars($_GET['success']); ?>
                    </div>
                <?php } ?>
                <div class="mb-3">
                    <label class="form-label"> User Name </label>
                    <input type="text" class="form-control" name="username">
                </div>

                <div class="mb-3">
                    <label class="form-label"> PassWord </label>
                    <input type="password" class="form-control" name="password">
                </div>

                <button type="submit" class="btn btn-primary"> Login </button>
                <a href="signup.php"> Sign Up</a>
            </form>
        </div>
    </body>

    </html>

<?php

} else {
    header("Location: Home.php");
    exit;
}

?>