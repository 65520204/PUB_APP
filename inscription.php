<?php
include("db.php");
$message = $messageok= NULL;
if (isset($_POST['cliquer'])) {
   $nom = $_POST['nom'];
   $email = $_POST['email'];
   $postname = $_POST['postnom'];
   $password = $_POST['password'];
   @$sexe = $_POST['sexe'];
   if (empty($nom) && empty($email) && empty($password) && empty($sexe))  {

    @$message = 'Veuillez remplir tous les champs!!!';
    
   }else {
    $select = "SELECT * FROM user WHERE email = ? AND mdp = ? ";
    $requete = $bdd->prepare($select);
    $requete->execute(array($email,$password));
    $row = $requete->rowCount();
    if ($row == 1) {
   

      $message = 'L\'email existe deja';
        
        
      }else {
        $profil = $_FILES['profil'];
        $profilname = $_FILES['profil']['name'];  
        $profilTmp = $_FILES['profil']['tmp_name'];  
        $profilError = $_FILES['profil']['error'];  
        $profiltype = $_FILES['profil']['type'];  
        $profilSize = $_FILES['profil']['size'];  
        
        $ExtAut= array('png','jpg','jpeg');
        $ext = explode('.',$profilname);
        $extActuel = strtolower(end($ext));

        if (in_array($extActuel,$ExtAut)) {

          if ($profilError == 0) {
            if ($profilSize < 2500000 ) {

              $profilNewName = uniqid('',true).''.$profilname;
              $destination = 'IMAGES_USERS/'.$profilNewName;
              $upload = move_uploaded_file($profilTmp,$destination);
              if($upload == true){
              $insert = "INSERT INTO user (profil,name,postname,email,sexe,mdp) VALUES(?,?,?,?,?,?)";
              $requete = $bdd->prepare($insert);
              $requete->execute(array($profilNewName,$nom,$postname,$email,$sexe,$password));
        if ($insert) {
          @$messageok = 'vema'.header("Location:connexion.php");
        }
        
              }


             
            }else {
          $message = 'VOTRE FICHIER EST VOLUMINEUX';
              
            }
          }else {
          $message = 'ERREUR DE L\'IMAGE';
            
          }
          
        }else {
          $message = 'Extension  invalide';
        }
      }
   }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREATION A L'APPLICATION</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
      
       <div class="form1">
       </div>
       <div class="form2">
       <div>
        <h1>Creation compte</h1>
        <?php  
         if ($message) {
          
        
        ?>
        <p><?php 
        echo $message;
        ?></p>
         <?php
 }
        ?>
         <?php  
         if ($messageok) {
          
        
        ?>
        <h5><?php 
        echo $messageok;
        ?></h5>
         <?php
 }
        ?>

       </div>
        <div>
          <label for="nom">Votre nom</label><br>
        <input class="input"  type="text" name="nom" id="nom">
        </div>
        <div>
          <label for="postnom">Votre postnom</label><br>
          <input class="input" type="text" name="postnom" id="postnom"><br>
        </div>
        <div>
         <label for="email">Votre email</label><br>
         <input class="input" type="email" name="email" id="email"><br>
        </div>
     <div>
      <label for="mtp">Votre mot de passe</label><br>
      <input class="input" type="password" name="password" id="mtp"><br>
      <label for="nom">sexe</label>
     </div>
    
     <div class="sexe">
       <label for="Homme">Homme:</label><input type="radio" name="sexe" id="Homme"  value="HOMME">
       <label for="Femme">Femme:</label><input type="radio" name="sexe" id="Femme" value="FEMME">
    </div>

      <div>
          <label for="image">image</label><br>
        <input type="file" name="profil" id="image">
        </div>
      
       <div>
        <button type="submit" name="cliquer" id="nom">Enregistrer</button>
       </div>
        <div class="notalready">
          vous avez déjà un compte?<a href="connexion.php">Connexion</a>
        </div>
       </div>
       
    </form>

</body>
</html>

<style>
  :root{

    --bg1:#7cb0a1;
    --bg2:#7cb9e8;
    --bg3:#b0bf1a;
    --bg4:#c9ffe5;
    --bg5:#714693;

  }
  body{
    background: #123456;
    font-family:  sans-serif;
    justify-content: center;
    align-items: center;
    display: flex;
    box-sizing: border-box;
    padding: 0;
    margin: 0;
    position:relative ;
  }
   form{
    display: flex;
    background: #1f031d;
    width: 60%;
    height: 590px;
    /* margin-top: 30PX; */
    border-left: #714693 5px solid;
    border-right: #714693 5px solid;
    gap: 2PX;
    border-radius: 5PX;
    
  }
  .form1{
    background: #1f031d;
    width: 60%;
    height: 500px;
    border-radius: 7px;
    display: block;
    position: relative;
    overflow: hidden;
  }
  .form1::before{
    content: "";
    position: absolute;
    background: #98afc7;
    width: 80%;
    height: 300px;
    border-radius: 50px;
    border-LEFT:5PX SOLID VIOLET;
    transform:ROTATE(336DEG);
    top: 0;
    left: -150px;
    box-shadow: 12px 10PX 30PX;
    transition:  0.2s;
  }
  .form1::after{
    content: "Welcome to our blog website, we do always the best, to approach your vison towards our knowledge";
    position: absolute;
    background: #98afc7;
    width: 100%;
    height:250px;
    border-radius: 7px;
    transform:  skew(320DEG);
    bottom: -120px;
    right: -10PX;
    text-align: left;
    padding: 5px;
  }
  
  
  .form2{
    width: 60%;
    height: 330px;
    display: block;
    justify-content: center;
    align-items:center;
    text-align: left;
    border-radius: 7px;

  }
  div{
    margin: 10px 15px;

  }
  div input{
    border-radius: 5px;
    border: none;
    outline: none;
    padding: 10px 4px;
    width: 100%;
    background-color: rgb(48, 42, 69);

  }
  input:focus{
    background-color: var(--bg1);
    transition: 0.4s ease-in-out;

  }
  label{
    text-transform: lowercase;
  }
  p{
    color: red;
    width: 100%;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgb(147, 136, 136);
    text-align: center;
    animation: pleft 3s;
    box-shadow: 3px 3px 30px red;

  }
  h5{
    color: red;
    width: 100%;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgb(4, 161, 56);
    text-align: center;
    animation: pleft 3s;
    box-shadow: 3px 3px 30px red;

  }
  input[type="radio"]{

    padding:15px;
  }
  .sexe{
    display: flex;
  }
  .sexe input{
  }
 input[type="file"]{
  background: #000;
 }
 input[type="file"]:hover{
  background: red;
 }

 button{
  padding:10px 26px;
  border-radius:10px;
 }
 button:hover{
  background:green;
 }
 h1,form label{
    color:white;
  }
  .notalready{
    font-size:16px;
    color:white;
  }
  .notalready a{
    font-size:16px;
    color:#fff;
    margin-left:7px;
  }

@keyframes rotate {
to{
    transform: rotate(360DEG);
  }
  from{
    transform: rotate(0DEG);
  }
}

@keyframes pleft {
  0%{
    transition: 4s ;
    transform: translateY(-19px);
    background: rgb(177, 81, 81);
  }10%{
    transition: 4s ;
    transform: translateY(-190px);
    background: rgb(233, 1, 1);
    box-shadow: 30px 30px 30px red;
    
  }
}

</style>