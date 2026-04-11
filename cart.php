<!doctype html>
<html lang="en-US">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../css/bgs-style.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"> </script> 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"> </script> 
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"> </script>
  <style></style>
  <title>Cart | The Board Game Store!</title>
 </head>

 <body class="container-fluid">
  <header class="row">
   <h1><?php session_start();
   $user = $_SESSION["username_login"];
   echo $user["username_login"]; ?> 's Shopping Cart</h1>
  </header>
  
  <div class="row">
   <nav class="navbar navbar-expand-sm custom-nav-backround-color-a">
    <ul class="bt navbar-nav">
     <li class="nav-item"><a class="nav-link" href="board-game-store-home.html">Home</a></li>
   	 <li class="nav-item"><a class="nav-link" href="board-game-store-login.html">Login</a></li>
   	 <li class="nav-item"><a class="nav-link" href="board-game-store-shop.html">Shop Online</a></li>
   	 <li class="nav-item"><a class="nav-link" href="board-game-store-cart.html">Cart</a></li>
   	 <li class="nav-item"><a class="nav-link" href="board-game-store-wishlist.html">Wishlist</a></li>
   	 <li class="nav-item"><a class="nav-link" href="board-game-store-about.html">About</a></li>
    </ul>
   </nav>
  </div>
  
  <main class="row">
   <section>
    <table>
        <tr>
            <th>Product Name </th>
            <th>Quantity </th>
            <th>Price </th>
            <th>Total </th>
        </tr>

        <?php
         $servername = "localhost";
         $username = "root";
         $password = "";
         $dbname = "shp";
        
         // Creating the connection
         $conn = new mysqli($servername, $username, $password, $dbname);
        
         // Checking the connection
         if($conn->connect_error){
            die("Connection failed: " . $conn->connect_error);
            }
            
         $total = 0;
            
         // Loop through items in cart and display in table
         foreach($_SESSION['cart'] as $product_id => $quantity){
         $sql = "SELECT * FROM Physical_Games WHERE game_id = $product_id";
         $result = $conn->query($sql);
                    
         if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $name = $row["game_name"];
            $price = $row["game_price"];
            $item_total = $quantity * $price;
            $total += $item_total;
            
                
            echo "<tr>";
            echo "<td>$name</td>";
            echo "<td>$quantity</td>";
            echo "<td>$price $</td>";
            echo "<td>$item_total $</td>";
            echo "</tr>";
            }
        }
            
        // Display total
        echo "<tr>";
        echo "<td colspan='3'>Total Amount:</td>";
        echo "<td>$total $</td>";
        echo "</tr>"; ?>
    </table>
    <form action="checkout.php" method="post">
     <button type="submit" value="Checkout" class="button">Order</button>
    </form>
   </section>
  </main>

  <div class="row">
  <footer class="col"><p>The Board Game Store! &copy; 2026</p></footer>
 </div>
</body>
</html>