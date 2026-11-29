<?php 
 declare (strict_types = 1) ;
 $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ,
    PDO::ATTR_EMULATE_PREPARES=> false ,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 ] ;
  try {
 $pdo= new PDO("mysql:host=localhost;dbname=lsi_pfe_db;charset=utf8mb4","root","",$options);
 //echo "OK,connexion réussie " ;
  } catch ( PDOException $e) {
    error_log($e->getMessage()) ;
         exit( " erreur de connexion à la base de données  " )  ;
  }
?>