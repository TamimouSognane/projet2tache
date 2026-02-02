<?php 
include "db.php";

function getUsers(){
    global $pdo;
    $req = "select* from users order by prenom";
    $exe = $pdo->query($req);

    return $exe -> fetchAll();
}

// requete preparee
function addUsers($prenom, $nom, $login, $role,$password){

    $stmt= $pdo->prepare( "insert into users(prenom,login,role,password,nom) values (?,?,?,?,?)");
    
    return $stmt -> execute([$prenom, $login, $role,$password, $nom]);

}

// requete parametre equivalent requete preparée
// function addUsers($prenom, $nom, $login, $role,$password){
//     $req = "insert into user(prenom,nom,login,role,password) values (:prenom,:nom,:login,:role,:password)";
//     $exe = $pdo->query($req);
//     $pdo -> bindParam("prenom",$prenom);
//     $pdo -> bindParam("nom",$nom);
//     $pdo -> bindParam("login",$login);
//     $pdo -> bindParam("role",$role);
//     $pdo -> bindParam("password",$password);

//}


?>