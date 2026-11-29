<?php 
 declare(strict_types = 1) ;
  require __DIR__.'/../config/database.php' ;
  $stmt = $pdo->prepare ('UPDATE users SET password_hash = :hash') ;
  $stmt-> execute ([ ':hash' => password_hash('Test1234' , PASSWORD_DEFAULT)]) ;
  echo " password reintialises" ;






 
?>