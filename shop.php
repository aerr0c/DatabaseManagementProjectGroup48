<?php
 session_start();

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

// Check if the add to cart button is clicked
if (isset($_POST["add_to_cart"])) {
  
    // Get the product ID from the form
    $game_id = $_POST["game_id"];
  
    // Get the product quantity from the form
    $game_stock = $_POST["game_stock"];

    // Initialize the cart session variable
    // if it does not exist
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
        header("location:cart.php");
    }

    // Add the product and quantity to the cart
    $_SESSION["cart"][$game_id] = $game_stock;
    header("location:cart.php");
}
?>

<!doctype html>
<html lang="en-US">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../css/bgs-style.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script> 
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <style></style>
  <title>Cart | The Board Game Store!</title>
 </head>

 <body class="container-fluid">
  <div class="row">
   <header class="col"><h1>Welcome <?php $user = $_SESSION["username_login"];
    echo $username["username_login"]; ?> 
    to The Board Game Store!</h1>
   </header>
  </div>
 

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
    <section class="col">
        <h2>Products</h2>
        <ul>
         <li>
          <h3>GFG Bag</h3>
          <form method="post" action="shop.php" class="table-item">
           <p>$44.99</p>
           <input type="hidden" name="product_id" value="1">
           <label for="product1_quantity">Quantity:</label>
           <input type="number" id="product1_quantity" name="product_quantity" value="" min="0" max="25">
           <button type="submit" name="add_to_cart">Add to Cart</button>
          </form>
         </li>
            
            <li>
                <h3>GFG T-Shirt</h3>
                <p>100% cotton t-shirts</p>
                <p><span>$20</span></p>
                <form method="post" action="shop.php">
                    <input type="hidden" name="product_id" value="2">
                    <label for="product2_quantity">Quantity:</label>
                    <input type="number" id="product2_quantity" name="product_quantity" value="" min="0" max="10">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </li>
            <li>
                <h3>GFG Hoodie</h3>
                <p>Black Color Stylish Hoodie</p>
                <p><span>$50</span></p>
                
                <form method="post" action="shop.php">
                    <input type="hidden" name="product_id" value="3">
                    <label for="product3_quantity">Quantity:</label>
                    <input type="number" id="product3_quantity" name="product_quantity" value="" min="0" max="10">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </li>
            <!-- Add forms for the other products here -->
        </ul>
    </section>
  </main>

    <div class="row">
  <footer class="col"><p>The Board Game Store! &copy; 2026</p></footer>
 </div>
    <script src="shop.php"></script>
 </body>
</html>