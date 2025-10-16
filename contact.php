<?php
	session_start();
	require_once 'connexion.php';
 
	if(ISSET($_POST['envoyer'])){
		if($_POST['nom'] != "" || $_POST['prenom'] != "" || $_POST['email'] != ""|| $_POST['message'] != ""){
			try{
				$nom = $_POST['nom'];
				$prenom = $_POST['prenom'];
				$email = $_POST['email'];
				// md5 encrypted
				// $password = md5($_POST['password']);
				$message = $_POST['message'];
				$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				$sql = "INSERT INTO `contact` VALUES ('', '$nom', '$prenom', '$email', '$message')";
				$conn->exec($sql);
			}catch(PDOException $e){
				echo $e->getMessage();
			}
			$_SESSION['message']=array("text"=>"User successfully created.","alert"=>"info");
			$conn = null;
			echo"envoyer avec succés";
		}else{
			echo "
				<script>alert('Please fill up the required field!')</script>
				<script>window.location = 'contact.php'</script>
			";
		}}