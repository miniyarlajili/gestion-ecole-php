<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" type="text/css" href="index.css"/>
	<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
</head>
<body>
	
			<?php if(isset($_SESSION['message'])): ?>
				<div class="alert alert-<?php echo $_SESSION['message']['alert'] ?> msg"><?php echo $_SESSION['message']['text'] ?></div>
			<script>
				(function() {
					// removing the message 3 seconds after the page load
					setTimeout(function(){
						document.querySelector('.msg').remove();
					},3000)
				})();
			</script>
			<?php 
				endif;
				// clearing the message
				unset($_SESSION['message']);
			?>
            <div class="container">
			<form  id="loginForm" action="login_query.php" method="POST">	
				<h4 class="text-success">Se connecter </h4>
				
				<div class="form-group">
					<label>Username</label>
                    <input type="text" id="username" name="username" required>
				</div>
				<div class="form-group">
					<label>Password</label>
                    <input type="password" id="password" name="password" required>
				</div>
				<br />
				<div class="form-group">
				<input type="submit" value="enregistrer" name="login">
				</div>
				<a href="registration.php">Registration</a>
			</form>
		</div>
	</div>
</body>
</html>