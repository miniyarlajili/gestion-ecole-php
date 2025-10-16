<?php
    require_once('etudiant.php');
    $et=new etudiant();
    $et->code=$_POST['mem_id'];
    $et->firstname=$_POST['firstname'];
    $et->lastname=$_POST['lastname'];
    $et->username=$_POST['username'];
    $et->password=$_POST['password'];
    $ok=$et-> insert();
 if($ok==FALSE)
 echo "Insertion efectuée avec succes <br/>";
 
 else
 echo "Problème d'insertion <br/>";
?>