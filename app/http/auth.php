<?php  
session_start();

# check if username & password  submitted
if(isset($_POST['username']) &&
   isset($_POST['password'])){

   # database connection file
   include '../dbconnec.php';
   
   # get data from POST request and store them in var
   $password = $_POST['password'];
   $username = $_POST['username'];
   
   #simple form Validation
   if(empty($username)){
      # error message
      $em = "Username is required";

      # redirect to 'Login.php' and passing error message
      header("Location: ../../Login.php?error=$em");
   }else if(empty($password)){
      # error message
      $em = "Password is required";

      # redirect to 'Login.php' and passing error message
      header("Location: ../../Login.php?error=$em");
   }
   else{
    $sql = "SELECT * FROM
            users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);


    if($stmt->rowCount() === 1){
        $user = $stmt->fetch();

    if($user['username'] === $username){
        
        if(password_verify($password, $user['password'])){
            
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['user_id'] = $user['user_id'];

            header("Location: ../../Home.php");
        }
        else{
            # error message
            $em = "Password is required";

            # redirect to 'Login.php' and passing error message
            header("Location: ../../Login.php?error=$em");
        }
    }
    else{
      # error message
      $em = "Incorrect Username or Password";
      # redirect to 'Login.php' and passing error message
      header("Location: ../../Login.php?error=$em");
    }
    }
   }
}

else {
  header("Location: ../../Login.php");
  exit;
}