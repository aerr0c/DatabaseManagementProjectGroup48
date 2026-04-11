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

$sql_orders = 'SELECT * FROM Orders WHERE Customer_ID = "$username_login"'; 
$result = mysql_query($conn, $sql_orders);

while ($row = mysql_fetch_array($result)){
    echo "<div>
         <h3>" . $row['order_id'] . "</h3>
         <h3>" . $row['order_amount'] . "</h3>
         <h3>" . $row['order_date'] . "</h3>
         <h3>" . $row['order_subtotal'] . "</h3>
         <h3>" . $row['order_total'] . "</h3>
         <h3>" . $row['order_address'] . "</h3>
         <h3>" . $row['order_status'] . "</h3>
    </div>";}
?>