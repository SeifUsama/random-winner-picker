<?php

$firstName = $_POST["firstName"] ?? ''; // ?? ''; ---> Null coalescing , used to not show the error on the web page
$lastName = $_POST["lastName"] ?? '';
$email = $_POST["email"] ?? '';
  


$errors = array(
        'firstNameError'=>'',
        'lastNameError'=>'',
        'emailError'=>''
    );

if(isset($_POST["submit"])){
    
    // First Name Input Checking
     if(empty($_POST["firstName"])){

        $errors['firstNameError'] = 'Please Enter Your First Name!!';

    }
    
    // Last Name Input Checking
    if(empty($_POST["lastName"])){

        $errors['lastNameError'] = 'Please Enter Your Last Name!!';

    }
    
    // Email Input Checking 
    if(empty($_POST["email"])){

        $errors['emailError'] = 'Please Enter Your Email Name!!';

    }elseif(!filter_var($email , FILTER_VALIDATE_EMAIL)){

        $errors['emailError'] = 'Please Enter Your Email Correctly!!';

    }
    
    
    
    // No Errors Checking , before Inserting information into DB
    if(!array_filter($errors)){

        $firstName = mysqli_real_escape_string($conn,$_POST["firstName"]);
        $lastName = mysqli_real_escape_string($conn,$_POST["lastName"]);
        $email = mysqli_real_escape_string($conn,$_POST["email"]);

        $sql_query = "INSERT INTO users(firstName,lastName,email)VALUES('$firstName' , '$lastName' , '$email')";
    
        if(mysqli_query($conn , $sql_query)){
            header("Location: " . $_SERVER['PHP_SELF']); // Used to reload the index.php web page automatically upon submitting 
        }else {
            echo "Error: " . mysqli_error($conn);
        }
    }   
}


?>