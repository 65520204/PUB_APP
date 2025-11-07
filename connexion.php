<?php
include("db.php");
$message = $messageok= NULL;
if (isset($_POST['check'])) {
   $email = $_POST['email'];
   $password = $_POST['password'];
   if (empty($email) && empty($password))  {

    @$message = 'Veuillez remplir tous les champs 🤦‍♂️';
    
   }else {
     
    $select = "SELECT * FROM user WHERE email = ? AND mdp = ? ";
    $requete = $bdd->prepare($select);
    $requete->execute(array($email,$password));
    $row = $requete->rowCount();
  

    if ($row == 1) {
      
      // header("Location:posts.php");
      header("Location:pub.php");
      session_start();
      $_SESSION['email'] = $_POST['email'];
      $_SESSION['mdp'] = $_POST['password'];
      
      
    }else {
      @$message = 'Email ou mot de passe Incorrect!!';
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
    <title>CONNEXION A L'APPLICATION</title>
</head>
<body>
    <form method="post">
      
      <div class="form1" >
        </div>
        <div class="form2">
          <div>
            <h1></h1>
            <h1>CONNEXION</h1>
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
          <label for="email">Votre email</label><br>
        <input type="email" name="email" id="email">
        </div>
       <div>
        <label for="password">Votre mot de passe</label><br>
        <input type="password" name="password" id="password"><br>
       </div>
       
       <div>
        <button type="submit" name="check" id="nom">connexion</button>
       </div>
        <div class="notalready">  
          Vous n'avez pas compte ?<a href="inscription.php">inscription</a>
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
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position:relative ;
  }
   form{
    display: flex;
    background: #1f031d;
    width: 60%;
    height: 400px;
    margin-top: 50PX;
    border-left: #714693 5px solid;
    border-right: #714693 5px solid;
    gap: 2PX;
    border-radius: 5PX;
    
  }
  .form1{
    background: #1f031d;
    width: 60%;
    height: 330px;
    border-radius: 7px;
    display: block;
    position: relative;
    overflow: hidden;
  }
  .form1::before{
    content: "";
    position: absolute;
    background: #98afc7;
    width: 65%;
    height: 170px;
    border-radius: 50px;
    transform:ROTATE(336DEG);
    top: 0;
    left: -75px;
    transition:  0.3s;
    animation: rotate  .1s  infinite forwards ;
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
  button{
    background: linear-gradient(to left ,var(--bg5),#565051,#0c090a);
    border-radius: 7px;
    padding:15px 35px;
    color:white;
    cursor:pointer;
  
  }
  form label{
    color:white;
  }
  
  h1{
    color:white;

    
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
    padding: 4px;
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
    font-size:30px;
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
  .notalready{
    font-size:15px;
    color:white;
  }
 .notalready a{
  color:white;
  font-size:20px;
  margin-left:12px;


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