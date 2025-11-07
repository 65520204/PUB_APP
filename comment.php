<?php
require_once("db.php");
session_start();
$id_user = $_SESSION['email'];
$email = $_SESSION['email'];

$message = $messageok= NULL;
if (isset($_GET['comment'])) {
  $id_post = $_GET['comment'];
  $select = $bdd->prepare("SELECT * FROM `feedback` WHERE `id_post` = ?  ");
  $select->execute(array($id_post));
  // if ($row = $select->rowCount()) {

if (isset($_POST['check'])) {
    $feedback = $_POST['commentaire'];

    if (empty($feedback)){
        $message = "VEUILLEZ COMMENTER Svp!";
    }else {
                        
                            $commenter = $bdd->prepare("INSERT INTO `feedback`(id_post,id_user,feedback) VALUES (?,?,?)");
                            $commenter->execute(array($id_post,$id_user,$feedback));
                            if ($commenter == true) {
                                header("Location:posts.php");
                                # code...
                            }
                        }
            
                    }
    }
    
// }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMMENTAIRES</title>
</head>
<body>
    <form method="post">
      
       <div class="form1">
       </div>
       <div class="form2">
       <div><a href=""></a>
        <h1>COMMENTAIRES</h1>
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
        <label for="contenu">Votre commentaire</label><br>
        <textarea  name="commentaire" id="commentaire" placeholder="Ecrire votre avis..."></textarea>
            <br>
       </div>
        <button type="submit" name="check" id="nom">commenter</button>
       </div>
        
       </div>
       
    </form>

</body>
</html>
<?php





//     if (empty($feedback)){
//      $message = "VEUILLEZ COMMENTER Svp!";
//     }else {
//         if (isset($_GET['comment'])) {

//             $id_post = $_GET['comment'];
//             $select = $bdd->prepare("SELECT * FROM `feedback` WHERE `id_post` = ?  ");
//             $select->execute(array($id_post));
        
//             if ($row == true) {
//                 $commenter = $bdd->prepare("INSERT INTO `feedback`(id_post,id_user,feedback) VALUES (?,?,?)");
//                 $commenter->execute(array($id_post,$id_user,$feedback));
//             }

//         }
//    }




?>
<style>
  :root{

    --bg1:#7cb0a1;
    --bg2:#7cb9e8;
    --bg3:#b0bf1a;
    --bg4:#c9ffe5;
    --bg5:#714693;

  }
  body{
    background: var(--bg1);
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
    background-color: var(--bg4 );
    width: 60%;
    height: 450px;
    margin-top: 50PX;
    border-left: #714693 5px solid;
    border-right: #714693 5px solid;
    gap: 2PX;
    border-radius: 5PX;
    
  }
  .form1{
    background-color: var(--bg5 );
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
    background-color: var(--bg1);
    width: 65%;
    height: 170px;
    border-radius: 50px;
    transform:ROTATE(336DEG);
    top: 0;
    left: -75px;
    transition:  0.3s;
    animation: rotate  1s  infinite forwards ;
  }
  .form1::after{
    content: "Welcome to our blog website, we do always the best, to approach your vison towards our knowledge";
    position: absolute;
    background-color: var(--bg2 );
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
    background: linear-gradient(to left ,var(--bg5),rgb(194, 76, 76));
    border-radius: 7px;
    padding:  5px 150px;
    margin-top:12PX;
    CURSOR:POINTER;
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
  h1{
    font-size:12px;
  }
  div input{
    border-radius: 5px;
    border: none;
    outline: none;
    padding: 4px;
    width: 100%;
    background-color: rgb(48, 42, 69);
    CURSOR:POINTER;

  }
 textarea, input:focus{
    background-color: var(--bg1);
    transition: 0.4s ease-in-out;
  }
  label{
    text-transform: lowercase;
  }
  p{
    color:rgb(68, 0, 0);
    width: 100%;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgb(131, 119, 119);
    text-align: center;
    animation: pleft 3s;
    border-radius:2px;
    /* box-shadow: 3px 3px 30px red; */

  }
  textarea{
    width: 100%;
    height: 100px;
    display: flex;
    resize:none;
  }
 
@keyframes rotate {
to{
    transform: rotate(360DEG);
  }
  from{
    transform: rotate(30DEG);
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