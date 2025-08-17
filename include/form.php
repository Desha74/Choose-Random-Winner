<?php 
if (isset($_POST['submit'])) { 
    $firstname= mysqli_real_escape_string($conn, $_POST['firstname']); 
    $lastname= mysqli_real_escape_string($conn, $_POST['lastname']); 
    $email= mysqli_real_escape_string($conn, $_POST['email']);

    $error = [
        'firstNameError' => '',
        'lastNameError' => '',
        'emailError' => ''
    ];
    // echo $firstname . "/" . $lastname . "/" . $email;

    $sql = "INSERT INTO users(firstname, lastname, email) 
            VALUES ('$firstname', '$lastname', '$email')";

// firstname validation
    if(empty($firstname)){
        $error['firstNameError'] = "Please Enter the First Name";
    }
// lastname validation
    if(empty($lastname)){
        $error['lastNameError'] = "Please Enter the Last Name";
    } 
// email validation
    if(empty($email)){
        $error['emailError'] = "Please Enter the Email";
    }elseif(! filter_var($email, FILTER_VALIDATE_EMAIL)){
		$error['emailError'] = "Please Enter Email With Correct Format";
    }
// SQL query
    if(!array_filter($error)) {
            if(mysqli_query($conn, $sql)){
            header('Location:' . $_SERVER['PHP_SELF']);
            }else {
        echo "Error" . mysqli_error($conn);
    };
    }}
?>