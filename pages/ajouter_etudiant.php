<?php
$host = 'localhost';
$dbname = 'mabase';
$username = 'root';
$password = '';
if(isset($_POST['submit'])){
  try {
  // se connecter Ã  mysql
  $pdo = new PDO("mysql:host=$host;dbname=$dbname","$username","$password");
  } catch (PDOException $exc) {
    echo $exc->getMessage();
    exit();
  }
  // rÃ©cupÃ©rer les valeurs 
  $nom = $_POST['nom']; 
  $prenom = $_POST['prenom'];
  $mail = $_POST['mail']; 
  $mdp = $_POST['mdp'];
  $mdp1 = $_POST['mdp'];
  // RequÃªte mysql pour insÃ©rer des donnÃ©es
  $sql = "INSERT INTO `user`(nom,prenom,mail,password) VALUES (:nom,:prenom,:mail,:mdp)";
  $res = $pdo->prepare($sql);
  $exec = $res->execute(array(":nom"=>$nom,":prenom"=>$prenom,":mail"=>$mail,":mdp"=>$mdp));
  // vÃ©rifier si la requÃªte d'insertion a rÃ©ussi
  if($exec){
    echo 'DonnÃ©es insÃ©rÃ©es';
  }else{
    echo "Ã‰chec de l'opÃ©ration d'insertion";
  }
}
?>

