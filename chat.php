<?php
session_start();
if (isset($_SESSION['username'])) {

	include 'app/dbconnec.php';

	include 'app/helpers/user.php';
	include 'app/helpers/chat.php';
	include 'app/helpers/timeAgo.php';
	include 'app/helpers/opened.php';


	if (!isset($_GET['user'])) {
		header("Location: Home.php");
		exit;
	}

	$chatWith = getUSer($_GET['user'], $conn);

	if (empty($chatWith)) {
		header("Location: Home.php");
		exit;
	}

	$chats = getChats($_SESSION['user_id'], $chatWith['user_id'], $conn);

	opened($chatWith['user_id'], $conn, $chats);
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
		<title>Chat App </title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
		<link rel="stylesheet" href="Style1.css">
		<link rel="icon" href="imgs/Log.png">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	</head>

	<body class="d-flex justify-content-center align-items-center vh-100">
		<div class="w-400 shadow p-4 rounded" style="background-color: white;">
			<a href="Home.php" class="fs-4 link-dark">&#8592;</a>
			<div class="d-flex align-items-center">
				<img src="uploads/<?= $chatWith['p_p'] ?>" class="w-15 rounded-circle">

				<h3 class="display-4 fs-sm m-2">
					<?= $chatWith['name'] ?> <br>
					<div class="d-flex 
									align-items-center" title="online">
						<?php
						if (last_seen($chatWith['last_seen']) == "Active") {
						?>
							<div class="online"></div>
							<small class="d-block p-1">Online</small>
						<?php } else { ?>
							<small class="d-block p-1">
								Last seen :
								<?= last_seen($chatWith['last_seen']) ?>
							</small>
						<?php } ?>

					</div>
				</h3>
			</div>

			<div class="shadow p-4 rounded
						d-flex flex-column
						mt-2 h-50 chat-box" id="chatBox">
				<?php
				if (!empty($chats)) {
					foreach ($chats as $chat) {
						if ($chat['from_id'] == $_SESSION['user_id']) { ?>
							<p class="rtext align-self-end
										  border rounded p-2 mb-1">
								<?= $chat['message'] ?>
								<small class="d-block">
									<?= $chat['created_at'] ?>
								</small>
							</p>

						<?php   } else { ?>

							<p class="ltext 
										  border rounded p-2 mb-1" >
								<?= $chat['message'] ?>
								<small class="d-block">
									<?= $chat['created_at'] ?>
								</small>
							</p>
					<?php }
					}
				} else { ?>

					<div class="alert alert-info 
    				            text-center">
						<i class="fa fa-comments d-block fs-big"></i>
						No messages yet, Start the conversation
					</div>

				<?php } ?>

			</div>

			<div class="input-group mb-3" style="margin-top:2%;">
				<textarea cols="3" id="message" class="form-control"></textarea>

				<button class="btn btn-primary" id="sendBtn">
					<i class="fa fa-paper-plane"></i>
				</button>
			</div>

		</div>



		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

		<script>
			var scrollDown = function() {
				let chatBox = document.getElementById('chatBox');
				chatBox.scrollTop = chatBox.scrollHeight;
			}

			scrollDown();

			$(document).ready(function() {

				$("#sendBtn").on('click', function() {
					message = $("#message").val();
					if (message == "") return;

					$.post("app/ajax/insert.php", {
							message: message,
							to_id: <?= $chatWith['user_id'] ?>
						},
						function(data, status) {
							$("#message").val("");
							$("#chatBox").append(data);
							scrollDown();
						});
				});

				let lasSeenUpdate = function() {
					$.get("app/ajax/update_last_seen.php");
				}
				lasSeenUpdate();
				setInterval(lasSeenUpdate, 10000);

				let fechData = function() {
					$.post("app/ajax/getMessage.php", {
							id_2: <?= $chatWith['user_id'] ?>
						},
						function(data, status) {
							$("#chatBox").append(data);
							if (data != "") scrollDown();
						});
				}
				fechData();
				setInterval(fechData, 500);

			});
		</script>
	</body>

	</html>

<?php

} else {
	header("Location: Login.php");
	exit;
}

?>