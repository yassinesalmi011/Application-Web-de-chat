<?php
session_start();

if (isset($_SESSION['username'])) {
    # database connection file
    include 'app/dbconnec.php';

    include 'app/helpers/user.php';
    include 'app/helpers/conversations.php';
    include 'app/helpers/timeAgo.php';
    include 'app/helpers/last_chat.php';

    # Getting User data data
    $user = getUser($_SESSION['username'], $conn);

    # Getting User conversations
    $conversations = getConversation($user['user_id'], $conn);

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
        <title>Chat App - Home</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="Style1.css">
        <link rel="icon" href="imgs/Log.png">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>

    <body class="d-flex justify-content-center align-items-center vh-100">
        <div style="background-color: white;">
            <div class="p-2 w-400 rounded shadow">
                <div>
                    <div class="d-flex mb-3 p-3 bg-light 
                        justify-content-between align-items-center">
                        <div class="d-flex
                                align-items-center">
                            <img src="uploads/<?= $user['p_p'] ?>" class="w-25 rounded-circle">
                            <h3 class="fs-xs m-2 "> <?= $user['name'] ?></h3>
                        </div>
                        <a href="Logout.php" class="btn btn-dark"> Logout </a>
                    </div>

                    <div class="input-group mb-3">

                        <input type="text" placeholder="Search..." class="form-control" id="searchText">
                        <button class="btn btn-primary" id="searchbtn">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                    <ul id="chatList" class="list-group mvh-50 overflow-auto">
                        <?php if (!empty($conversations)) { ?>
                            <?php

                            foreach ($conversations as $conversation) { ?>
                                <li class="list-group-item">
                                    <a href="chat.php?user=<?= $conversation['username'] ?>" class="d-flex
	    				          justify-content-between
	    				          align-items-center p-2">
                                        <div class="d-flex
	    					            align-items-center">
                                            <img src="uploads/<?= $conversation['p_p'] ?>" class="w-10 rounded-circle">
                                            <h3 class="fs-xs m-2">
                                                <?= $conversation['name'] ?><br>
                                                <small>
                                                    <?php
                                                    echo lastChat($_SESSION['user_id'], $conversation['user_id'], $conn);
                                                    ?>
                                                </small>
                                            </h3>
                                        </div>
                                        <?php if (last_seen($conversation['last_seen']) == "Active") { ?>
                                            <div title="online">
                                                <div class="online"></div>
                                            </div>
                                        <?php } ?>
                                    </a>
                                </li>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="alert alert-info 
    				            text-center">
                                <i class="fa fa-comments d-block fs-big"></i>
                                No messages yet, Start the conversation
                            </div>
                        <?php } ?>
                    </ul>
                </div>
            </div>

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

            <script>
                $(document).ready(function() {

                    $("#searchText").on("input", function() {
                        var searchText = $(this).val();
                        if (searchText == "") return;
                        $.post('app/ajax/search.php', {
                                key: searchText
                            },
                            function(data, status) {
                                $("#chatList").html(data);
                            });
                    });


                    $("#searchbtn").on("click", function() {
                        var searchText = $("#searchText").val();
                        if (searchText == "") return;
                        $.post('app/ajax/search.php', {
                                key: searchText
                            },
                            function(data, status) {
                                $("#chatList").html(data);
                            });
                    });



                    let lasSeenUpdate = function() {
                        $.get("app/ajax/update_last_seen.php");
                    }
                    lasSeenUpdate();

                    setInterval(lasSeenUpdate, 10000);
                });
            </script>
        </div>
    </body>

    </html>

<?php

} else {
    header("Location: Login.php");
    exit;
}

?>