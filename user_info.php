
<?php  
include("db.php");

$email = $_SESSION['email'];

$nombrePublications = $bdd->prepare("SELECT * FROM posts  WHERE  id_user = ?");
$nombrePublications->execute(array($email));
$totalPub = $nombrePublications->rowCount();

$nombreLikes = $bdd->prepare("SELECT * FROM likes  WHERE  id_user = ?");
$nombreLikes->execute(array($email));
$totalLikes_par_utilisateur = $nombreLikes->rowCount();

$nombrePublications = $bdd->prepare("SELECT * FROM posts  WHERE  id_user = ?");
$nombrePublications->execute(array($email));
$totalPublication_par_utilisateur  = $nombrePublications->rowCount();

$nombreCommentaires= $bdd->prepare("SELECT * FROM feedback  WHERE  id_user = ?");
$nombreCommentaires->execute(array($email));
$totalCommentaires_par_utilisateur = $nombreCommentaires->rowCount();
?>
<article>
    <h3>Utilisateur Connecté</h3>
    <img src="./IMAGES_USERS/Screenshot_20250324-141817_1.jpg" alt="">
    <p><?php  echo $_SESSION['email']; ?></p>
    
      <center>
        <button> pub-<?php echo $totalPublication_par_utilisateur?></button>
        <button> comment-<?php echo $totalCommentaires_par_utilisateur?></button>
        <button> Like-<?php echo $totalLikes_par_utilisateur?></button>
      </center>
      <form>PUB_APP</form>
      <footer><a href="deconnexion.php">Deconnexion</a></footer>
    
    
</article>

<style>
   article{
    background-color: blueviolet;
    width: 23%;
    height: 750px;
    display: block;
    margin-left: 20px;
    margin-top: 20px;
    text-align: center;
    justify-content:center;
    align-items:center;
    border-radius: 12px;
   }
   article img{
    width: 100px;
    height: 100px;
    border-radius: 50%;
   }
   center{
    display: flex;
    margin-left:25px;
   }
   center button{
    background: #2c0880;
    padding: 10px 35px;
    color:white;
    font-size: 10px;
    margin: 3px;
    border-radius: 5px;

   }
   footer{
    background: #000;
    color: white;
    width: 320px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-left: 30px;
    text-align: center;
    margin-top: 50px;
    border-radius: 7px;

   }
   form{
    background: cornflowerblue;
    background: cornflowerblue;
    opacity:0.4;
    color: white;
    width: 320px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    margin-top: 20px;
    margin-left: 30px;
    border-radius: 7px;
   }
   a{
    text-decoration:none;
    color:white;
   }
</style>