<?php
/*
SQL VALUES

Customer_Name VARCHAR(255) NOT NULL,
Customer_Address VARCHAR(255) NOT NULL,
Customer_Zip INT UNSIGNED NOT NULL,
Customer_State VARCHAR(48) NOT NULL,
Customer_Phone VARCHAR(24) CHECK(Customer_Phone REGEXP '^[0-9]{10,13}$'),
Customer_Email VARCHAR(255) UNIQUE CHECK(Customer_Email LIKE '%@%.%'),
Customer_Password_Hash VARCHAR(255) NOT NULL,
*/

session_start();

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $address = $_POST["address"];
    $zip_code = $_POST["zip"];
    $state = $_POST["state_location"];
    $phone = $_POST["phone"];

    //Password hashing
    $password_hashing = password_hash($password, PASSWORD_BCRYPT);
    $host = "localhost";
    $dbname = "shp";
    $username_db = "root";
    $password_db = "";
    try {
        $db = new PDO(
          "mysql:host=$host;dbname=$dbname", 
              $username_db, $password_db);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      
        // Insert the user into the database
        $stmt = $db->prepare(
          "INSERT INTO Customers (customer_name, customer_username, customer_address, customer_zip, customer_state, customer_phone, customer_email, customer_password) 
            VALUES (:name, :username, :address, :zip, :state, :phone, :email, :password)");
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":address", $address);
        $stmt->bindParam(":zip", $zip);
        $stmt->bindParam(":state", $state);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->execute();
        echo "<h2>Registration Successful</h2>";
        echo "Thank you for registering, " . $username . "!<br>";
        echo "You'll be redirected to login page in 3 seconds";
        header("refresh:3;url=login.html");
    }
    catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
 }
?>

