
<?php

include("./connection.php");
session_start();

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashpassword = password_hash($password, PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $image = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $targetfile = "./images/userimages/" . basename($image);
    move_uploaded_file($tempname, $targetfile);


    if($role == "hospital"){

        $status = "Not Approved";

    }
    else{
         $status = "Approved";
    }


unset($_SESSION['errors']);
    unset($_SESSION['success']);
    unset($_SESSION['old']);

    $errors = [];


    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (empty($name)) {
        $errors[] = "Full Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }


    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Validate Role
    if (empty($role) || !in_array($role, ['patient', 'hospital'])) {
        $errors[] = "Please select a valid role.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['name' => $name, 'email' => $email, 'role' => $role];
        header('Location: register.php');
        exit();
    }




    $query = "INSERT INTO `users`(`name`, `email`, `password`, `image`, `role`,`status`) VALUES ('$name','$email','$hashpassword','$image','$role','$status')";
    $result = mysqli_query($conn, $query);

  
    

    if ($result) {

        $_SESSION['message'] = "Congratulations ! user register successfully";
        header("location: login.php");
    }
}



else if(isset($_POST['login'])){
 $name = $_POST['username'];
 $password = $_POST['password'];


  
    if (empty($name) || empty($password)) {
        $_SESSION['message'] = "Please fill all fields.";
        header("Location: login.php");
        exit();
    }

    

  

 $loginquery = "SELECT * FROM `users` WHERE `name`= '$name'";
 $result = mysqli_query($conn ,$loginquery);


 if(mysqli_num_rows($result)== 1){

$row = mysqli_fetch_assoc($result);

if($row['name'] == $name){
    
    if(password_verify($password,$row['password'])){

      if($row['status'] == "Approved"){

  


       if( $row['role']== "admin"){
        $_SESSION['user'] = $row['name'];
         $_SESSION['image'] = $row['image'];
          $_SESSION['role'] = $row['role'];
           $_SESSION['id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
        header("location: index.php");

       }

        else if( $row['role']== "hospital"){
            $_SESSION['user'] = $row['name'];
         $_SESSION['image'] = $row['image'];
          $_SESSION['role'] = $row['role'];
           $_SESSION['id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
        header("location: ../hospital/index.php");

       }

       else if( $row['role']== "patient"){
        $_SESSION['user'] = $row['name'];
         $_SESSION['image'] = $row['image'];
          $_SESSION['role'] = $row['role'];
           $_SESSION['id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
        header("location: ../user/index.php");

       }
       


      }
       else{
                $_SESSION['message'] = "Sorry Your Account is not Approved ";


header("Location: Login.php");

       }
    }
    else{
         $_SESSION['message'] = "Incorrect password.";
        header("Location: login.php");
        exit();
    }
  
    
}
else{
  $_SESSION['message'] = "Username not found.";
        header("Location: login.php");
        exit();
}


}
else{
    echo"username aik sai ziada hai";
}

}

else{
    echo "Sorry invail action";
}

