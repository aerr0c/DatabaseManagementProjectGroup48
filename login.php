<?php
 session_start();
?>

<!doctype html>
<html>
 <head></head>
 <body>
  <?php
  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username_login"];
    $password = $_POST["password_login"];
        
    // Connecting to database
    $host = "localhost";
    $dbname = "shp";
    $username_db = "root";
    $password_db = "";
    
    try {
        $db = new PDO(
            "mysql:host=$host;dbname=$dbname",
            $username_db,
            $password_db
        );
                
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
        // Checking to see if the user exists in the database
        $stmt = $db->prepare("SELECT * FROM Customers WHERE customer_username = :username");
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
        if($user){
            // Verifying the password
            if(password_verify($password, $username["password_login"])){
                session_start();
                $_SESSION["username_login"] = $username;
                echo "Hi " . $_SESSION["username_login"];
                echo '<script type="text/javascript">
                        window.onload = function(){
                        alert("Welcome to The Board Game Store website!");
                        window.location.href = "shop.php"; 
                      };</script>';
                echo '<a href="logout.php">Logout</a>';
            }
            else {
                echo "<h2>Login Failed</h2>";
                echo "Invalid email or password.";
            }
        }
        else {
            echo "<h2>Login Failed</h2>";
            echo "This user doesn't exist";
        }
    }
    catch(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
    }
   }
  ?>
 </body>
</html>




