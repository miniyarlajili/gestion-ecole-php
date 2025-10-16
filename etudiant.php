<?php
class etudiant
{
  public $code;
  public $firstname;
  public $lastname;
  public $username;
  public $password;

  function __construct()
  {
  }

  function insert()
  {
    require_once 'config.php';
   
    $pdo=$cnx->Cnx();
    $req = "insert into member(mem_id,firstname,lastname,username,password) values ($this->code,'$this->firstname','$this->lastname','$this->username','$this->password')";
    $res=$pdo->exec($req);
    return $res;
  }
  function recherche_etud($champ,$valeur)
  {
   require_once('config.php');
   $cnx=new connexion();
   $pdo=$cnx->Cnx();
   $req= "SELECT * FROM etudiant WHERE $champ='$valeur'" ;
   $res=$pdo->query($req);
     return $res;
  }
  function supprimer_etud($code)
  {
  require_once('config.php');
   $cnx=new connexion();
   $pdo=$cnx->Cnx();
   $req="DELETE FROM etudiant WHERE CodeEtudiant=$code"; 
   $pdo->exec($req);
  }
 
 function modifier_etud($code,$nom,$prenom,$adresse,$classe)
  {
 require_once('config.php');
$cnx=new connexion();
$pdo=$cnx->Cnx();
       require_once('config.php');
   $req="UPDATE etudiant SET Nom='$nom' WHERE CodeEtudiant=$code ";
 $pdo->exec($req);
}
function listetudiant()
            {
              require_once 'connexion.php';
              //  $conn=new connexion();
               $pdo=$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
               $req="SELECT * FROM member";
               $res=$pdo->query($req);
               return $res;
            }
            function getuser($id)
{
require_once('connexion.php');
// $conn=new connexion();
$pdo=$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$req="SELECT mem_id,firstnom FROM member where mem_id=$id";
$res=$pdo->query($req);
$row =$res->fetch() ;
return $row;
}
function getetud($code)
         {
          require_once 'connexion.php';
            //  $conn=new connexion();
          $pdo=$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           $req="SELECT* FROM member where mem_id=$code";
               $res=$pdo->query($req);
             $row =$res->fetch() ;
                return $row;
              }
}

?>
  
