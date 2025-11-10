<?php
if (isset($_POST['submit'])) {
    $ID = $_POST['id'];
    $Fname = $_POST['fn'];
    $Lname = $_POST['ln'];
    $Pass = $_POST['pass'];
        $a=md5($Pass);
   
    if (strcmp($Fname, "") == 0 || strlen($Fname) < 1 || strlen($Fname) > 20 || !ctype_alpha($Fname)) {
        echo "Please insert correct first name";
    }
    elseif (strcmp($Lname, "") == 0 || strlen($Lname) < 1 || strlen($Lname) > 20 || !ctype_alpha($Lname)) {
        echo "Please insert correct last name";
    }
    elseif (strcmp($a, "") == 0 || strlen($a) < 2 || strlen($a) > 10) {
        echo "Please insert correct password";
    }
    else {

         $conn = mysqli_connect("localhost", "root", "", "register", 3307);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

        $sql = "INSERT INTO info (ID, Fname, Lname, Password) VALUES ('$ID', '$Fname', '$Lname', '$a')";
        if (mysqli_query($conn, $sql)) {
            echo "Registration successful!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
       
    }

    
}
?>
