<?php
 session_start();
?>

<html>
<head></head>
 <body>
  <?php $_SESSION["username_login"] = $_POST["username_login"]; ?>
  <script>window.location.href = "login.php";</script>
 </body>
</html>