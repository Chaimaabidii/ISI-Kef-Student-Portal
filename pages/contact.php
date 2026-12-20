<?php
$host = 'localhost';
$dbname = 'mabase';
$username = 'root';
$password = '';

if(isset($_POST['submit'])) {
  try {
    // se connecter Ã  mysql
    $pdo = new PDO("mysql:host=$host;dbname=$dbname","$username","$password");
  } catch (PDOException $exc) {
    echo $exc->getMessage();
    exit();
  }
  
  // rÃ©cupÃ©rer les valeurs 
  $comment = $_POST['comment']; 
  $mail = $_POST['mail']; 
  $nom = $_POST['nom'];
  $telephone = $_POST['telephone']; 
 


  // RequÃªte mysql pour insÃ©rer des donnÃ©es
  $sql = "INSERT INTO `comment` (comment ,mail, nom, telephone) VALUES (:comment ,:mail, :nom, :telephone )";
  $res = $pdo->prepare($sql);
  $exec = $res->execute(array(":comment"=>$comment ,":mail"=>$mail, ":nom"=>$nom, ":telephone"=>$telephone));
  
  // vÃ©rifier si la requÃªte d'insertion a rÃ©ussi
  if($exec){
    echo 'DonnÃ©es insÃ©rÃ©es';
  } else {
    echo "Ã‰chec de l'opÃ©ration d'insertion";
  }
}
?>

