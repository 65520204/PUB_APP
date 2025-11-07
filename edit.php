<?php
include("db.php");
$message = $messageok= NULL;
if($_GET['id']) {
    $id = $_GET['id'];
    // $select = $bdd->prepare("SELECT * FROM `user` WHERE id_user = '$id' ");
    // $select->execute();
    // $row = $select->rowCount();
    $con = new mysqli('localhost','root','','publication');
    $select = mysqli_query($con,"SELECT * FROM user WHERE id_user = '$id'");
    $row =  $select->fetch_assoc();
    $nom = $row['name'];
    $email = $row['email'];
    $password = $row['mdp'];
    $postname  = $row['postname'];
    $sexe = $row['sexe'];
  

   }

if (isset($_POST['cliquer'])) {
   $nom = $_POST['nom'];
   $email = $_POST['email'];
   $postname = $_POST['postnom'];
   $password = $_POST['password'];
   @$sexe = $_POST['sexe'];
   $update = $bdd->prepare(" UPDATE `user` SET `name`='$nom',`postname`='$postname',`email`='$email',`sexe`='$sexe',`mdp`='$password' WHERE id_user = ? ");
   $update->execute(array($nom,$postname,$email,$sexe,$password,$id));
   if ($update==true) {
    header("Location:user.php");
   }
   

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODIFICATION DU COMPTE UTILISATEUR</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
      
       <div class="form1">
       </div>
       <div class="form2">
       <div>
        <h1>Modification du compte</h1>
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
        <input class="input"  type="text" name="nom" id="nom" value="<?php echo $nom;  ?>">
        </div>
       <div>
        <label for="email">Votre email</label><br>
        <input class="input" type="email" name="email" id="email"  value="<?php echo $email;  ?>"><br>
       </div>
       <div>
      <label for="postnom">Votre postnom</label><br>
      <input class="input" type="text" name="postnom" id="postnom"  value="<?php echo $postname;  ?>"><br>
     </div>
     <div>
      <label for="mtp">Votre mot de passe</label><br>
      <input class="input" type="password" name="password" id="mtp"  value="<?php echo $password;  ?>"><br>
     </div>
     <div>
    <label for="nom">Votre sexe</label><br>
      <label for="Homme">Homme:</label><input type="radio" name="sexe" id="Homme"  value="<?php echo $sexe; ?>"><br>
      <label for="Femme">Femme:</label><input type="radio" name="sexe" id="Femme"  value="<?php echo $sexe; ?>">
      </div>

      <div>
          <!-- <label for="image">image</label><br> -->
        <!-- <input type="file" name="profil" id="image"> -->
        </div>
      
       <div>
        <button type="submit" name="cliquer" id="nom">Modifier</button>
       </div>
        <div>
          Have already an account ?<a href="connexion.php">LOG IN</a>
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
    height: 550px;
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
    /* animation: rotate  5s  infinite forwards ; */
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
  div .input{
    border-radius: 5px;
    border: none;
    outline: none;
    padding: 10px 4px;
    width: 100%;
    background-color: rgb(48, 42, 69);
    background-color: silver;

  }
  input:focus{
    background-color: var(--bg1);
    transition: 0.4s ease-in-out;

  }
  h1,label{
    text-transform: lowercase;
    color:white;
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
 input[type="file"]{
  background: #000;
 }
 input[type="file"]:hover{
  background: red;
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