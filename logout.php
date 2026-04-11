<?php
 session_start();
?>

<!doctype html>
<head></head>
<body>
 <?php
  session_unset();
  session_destroy();
 ?>
 <script>
  window.location.href= "../html/board-game-store-login.html";
 </script>
</body>