<?php
session_start();
if (!isset($_SESSION['username'])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <style>
            body {
                background:
                    #91eae4;
                /* fallback for old browsers */
                background: -webkit-linear-gradient(to right,
                        #c471ed,
                        #91eae4);
                /* Chrome 10-25, Safari 5.1-6 */
                background: linear-gradient(to right,
                        #c471ed,
                        #91eae4);
                /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */

            }
        </style>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chat App - Sign up</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="style1.css">
        <link rel="icon" href="imgs/Log.png">

    </head>

    <body class="d-flex justify-content-center align-items-center vh-100">
        <div class="w-400 p-5 shadow rounded " style="background-color: white;">
            <form method="POST" action="app/http/signup.php" enctype="multipart/form-data">

                <div class="d-flex justify-content-center 
                        align-items-center
                        flex-column">
                    <img src="imgs/Log.png" class="w-50">
                    <h3 class="display-4 fs-1 text-center"> Sign Up </h3>
                </div>

                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-warning" role="alert">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php  }
                if (isset($_GET['name'])) {
                    $name = $_GET['name'];
                } else
                    $name = '';

                if (isset($_GET['username'])) {
                    $username = $_GET['username'];
                } else
                    $username = '';

                ?>

                <div class="mb-3">
                    <label class="form-label"> Name </label>
                    <input name="name" value="<?= $name ?>" type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label"> User Name </label>
                    <input name="username" value="<?= $username ?>" type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label"> PassWord </label>
                    <input name="password" type="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label"> Profile Picture </label>
                    <input name="pp" type="file" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary"> Sign up </button>
                <a href="Login.php"> Login </a>
            </form>
        </div>
    </body>

    </html>

<?php

} else {
    header("Location: Login.php");
    exit;
}

?>