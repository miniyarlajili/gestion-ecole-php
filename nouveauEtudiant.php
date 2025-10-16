<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="sty.css">
    <link rel="stylesheet" href="st.css">
     
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <title>Admin Dashboard Panel</title>
    <style>
        /* Styles CSS */
        body {
          font-family: Arial, sans-serif;
        }
    
        .container {
          max-width: 400px;
          margin: 0 auto;
          padding: 20px;
          border: 1px solid #ccc;
          border-radius: 5px;
        }
    
        .form-group {
          margin-bottom: 15px;
        }
    
        label {
          display: block;
          font-weight: bold;
          margin-bottom: 5px;
        }
    
        input[type="text"],
        input[type="password"] {
          width: 100%;
          padding: 8px;
          border-radius: 3px;
          border: 1px solid #ccc;
        }
    
         input[type="submit"] {
          background-color: #4CAF50;
          color: white;
          border: none;
          padding: 10px 20px;
          cursor: pointer;
          margin-left: 50px;
        } 
    
        input[type="submit"]:hover {
          background-color: #45a049;
        }
    
        .error-message {
          color: red;
          margin-top: 5px;
        }
      </style>
</head>
<body>
    <nav>
        <!-- <div class="logo-name">
            <div class="logo-image">
               <img src="images/apple-touch-icon.png" >
            </div> -->

            <span class="logo_name">Grad School</span>
        </div>

        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="dashbord.html">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">tableau de bords</span>
                </a></li>
                <!-- <li><a href="#">
                    <i class="uil uil-files-landscapes"></i>
                    <span class="link-name">les enseignants</span>
                </a></li> -->
                <li><a href="liste etudiant.html">
                    <i class="uil uil-chart"></i>
                    <span class="link-name">liste eleve</span>
                </a></li>
                <li><a href="nouveauEtudiant.php">
                    <i class="uil uil-chart"></i>
                    <span class="link-name"> ajouter eleve</span>
                </a></li>
                <li><a href="liste enseignant.html">
                    <i class="uil uil-chart"></i>
                    <span class="link-name"> liste enseignants</span>
                </a></li>
                <li><a href="ajouterenseignant.html">
                    <i class="uil uil-chart"></i>
                    <span class="link-name"> ajouter enseignants</span>
                </a></li>
                
                <!-- <li><a href="#">
                    <i class="uil uil-comments"></i>
                    <span class="link-name">Comment</span>
                </a></li>
                <li><a href="#">
                    <i class="uil uil-share"></i>
                    <span class="link-name">Share</span>
                </a></li>
            </ul> -->
            
            <ul class="logout-mode">
                <li><a href="#">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">deconnecter</span>
                </a></li>

                <!-- <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                    <span class="link-name">Dark Mode</span>
                </a> -->

                <div class="mode-toggle">
                  <span class="switch"></span>
                </div>
            </li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>

            <div class="search-box">
                <i class="uil uil-search"></i>
                <input type="text" placeholder="Search here...">
            </div>
            
            <!--<img src="images/profile.jpg" alt="">-->
        </div>

    

    <div class="container">
      <h2>Inscription</h2>
      <form  method="POST" action=nouveauEtud_action.php>
        <div class="form-group">
          <label for="firstname">Nom :</label>
          <input type="text" id="firstname" name="firstname" required>
        </div>
        <div class="form-group">
          <label for="lastname">prenom :</label>
          <input type="text" id="lastname" name="lastname" required>
        </div>
        <div class="form-group">
          <label for="username">nom et prenom</label>
          <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">password</label>
            <input type="password" id="password" name="password" required>
          </div>
          
        
        <div class="form-group">
   
          <input type="submit" value="ajouter">
          
        </div>
      
        <a href="nouveauEtudiant.php"
                class="form-group">Add Student</a>
 
    </div>
  
</body>

</html>  