<?php
include("db.php");
include("temps_ecoule.php");
session_start();

$email = $_SESSION['email'];


if (isset($_SESSION['email'])) {
   
}else {
  @$messageok = header("Location:connexion.php");
  
}
$select = $bdd->prepare("SELECT * FROM posts  ORDER BY id_post DESC");
$select->execute();

// $selecte = $bdd->prepare("SELECT * FROM posts WHERE id_post = ? ");
// $selecte->execute(array($id_post));
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>posts</title>
</head>
<body>
<?php 
require_once("index.html");
?>
<!-- <hr> -->
  <main>
  <?php 
require_once("aside.html");
// echo date("Ymd_His");
?>
  <header >
    <strong>TOUTES PUBLICITES ET ACTUALITES</strong>
    <?php
if ($select->rowCount() > 0) {
    # code...
    foreach ($select as $key) {
    ?>
        <div class="div">
            <p class="voirplus"><a href="voirplus.php?voir=<?php echo $key['id_post']   ?>">voir plus</a></p>
            <p class="user"><img src="..//APP_PUB/IMAGES_USERS/Screenshot_20250324-141817_1.jpg" alt=""></p>
            <p class="userNom">
                <span class="name"><?php echo substr($key['id_user'],0,10) ?></span>
                <br><span ><?php echo temps_ecoule($key['post_at']); ?></span>
           </p>
            <h1 class="titre"><?php echo $key['title']  ?></h1>
            <img src="IMAGES_POST/<?php echo $key['image'] ?>" alt="">
            <button>
                <a href="LIKE.php?like=<?php echo $key['id_post']?>">Like(<?php
            $select = $bdd->prepare("SELECT * FROM likes WHERE id_post = ? ");
            $select->execute(array($key['id_post']));     
            $nombre_like_par_publication = $select->rowCount();       
            echo $nombre_like_par_publication;?>)</a>
            </button>
            <button>
                <a href="comment.php?comment=<?php echo $key['id_post']?>">comment(<?php
                $select = $bdd->prepare("SELECT * FROM feedback WHERE id_post = ? ");
                $select->execute(array($key['id_post'])); 
                $nombre_commentaire_par_publication = $select->rowCount();  
                 echo $nombre_commentaire_par_publication;
                   

                
                ?>)</a>
          </button>
        </div>
        <?php
}
}else {
    echo 'ZERO POST'.'<a href="pub.php">publier</a>';
    
}
?>
    </header>
    <?php
require_once("user_info.php");


?>
  </main>
  <!-- <marquee behavior="down" direction="down">Telechargement...</marquee> -->

    <script>

        let div  = document.querySelectorAll(".div");

        div.forEach(element => {

            element.style.cursor = "pointer";
            element.addEventListener("click",()=>{
                element.style.background = "red";

            });

    </script>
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
            overflow: hidden;
            box-sizing:border-box;
            padding:0;
            margin:0;

        }
    h1{
        color: #714693;
    }
    main{
        display:flex;
        background: #1f031d;


    }
    header{
        width: 50%;
        height:800px;
        display:block;
        padding-left: 20px;         
        // grid-template-rows: repeat(50 , 450PX);
        // grid-template-columns:repeat(1,600px) ;
        gap:52px;
        padding-bottom:20px;
        margin-left:40px;
        overflow-y: scroll;
        position:relative;
    }
    header p{
        font-size:10px;
    }
    div{
        width: 600px;
        height:auto;
        background-image: radial-gradient(circle at 44% 13%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 98%,transparent 98%, transparent 100%),radial-gradient(circle at 87% 84%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 46%,transparent 46%, transparent 100%),radial-gradient(circle at 84% 60%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 40%,transparent 40%, transparent 100%),radial-gradient(circle at 21% 32%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 28%,transparent 28%, transparent 100%),radial-gradient(circle at 57% 12%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 34%,transparent 34%, transparent 100%),radial-gradient(circle at 33% 60%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 29%,transparent 29%, transparent 100%),radial-gradient(circle at 3% 11%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 60%,transparent 60%, transparent 100%),radial-gradient(circle at 0% 74%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 87%,transparent 87%, transparent 100%),linear-gradient(45deg, rgb(99, 105, 190),rgb(99, 70, 205));
        background: cornflowerblue;
        background: silver;
        border-radius:7px;
        display:block;
        justify-content:center;
        align-items:center;
        overflow: hidden;
        text-align:center;
        margin-top:15px;
        margin-bottom:55px;
        padding-bottom:30px;
        // display:flex;
        // justify-content:center;
    }div img{
        width: 90%;
        height:299px;
        border-radius:10px;

    }
    div h1{
        color:red;
        margin-left:-290px;
        text-transform: Capitalize;

    }
    div a{
        color:black;
    }
      div  button {
        color:black;
        margin-top:39px;
        margin:0;
    }div  button:hover{
        background:coral;
        // outline: none;
        // border:none;
    }div  button a:hover{
        color:white;
    }
    .voirplus{
        color:crimson;
        font-size:20px;
        position: absolute;
        cursor:pointer;
        right:100px;
        margin-top:30px;
    }
    .user{
        background: #000;
        height:70PX;
        width:70PX;
        border-radius:50%;
        margin-left:12px;
    }
    .user img{
        height:70px;
        width:70px;
        border-radius:50%;
    }
    .userNom{
        color: rgb(45, 45, 77);
        font-size: 16px ;
        margin-top:-60px;
        margin-left:-250px;

    }
    .name{
        text-transform: uppercase;
        color:coral;
    }
    strong{
        color:white;
        position:fixed;
        margin-top:-15px;
    }
    .titre{
        margin-left:-200px;
        text-transform: lowercase;
    }
    .publie_a{
        margin-left:-124px;
        color:blue;

    }
   
</style>