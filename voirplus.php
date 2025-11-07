<?php
include("db.php");
include("temps_ecoule.php");
session_start();

$email = $_SESSION['email'];
$id_post = $_GET['voir'];

if (isset($_SESSION['email'])) {
   
}else {
  @$messageok = header("Location:connexion.php");
  
}
if ($_GET['voir']) {
    $select = $bdd->prepare("SELECT * FROM posts WHERE id_post = '$id_post'");
     $select->execute();

}



// $selecte = $bdd->prepare("SELECT * FROM posts WHERE id_post = ? ");
// $selecte->execute(array($id_post));
 
?>

<header >
    <strong>TOUTES PUBLICITES ET ACTUALITES</strong>
    <?php
if ($select->rowCount()>0) {
    # code...
    foreach ($select as $key) {
    
    ?>
        <div class="div">
            <p class="user"><img src="..//APP_PUB/IMAGES_USERS/Screenshot_20250324-141817_1.jpg" alt=""></p>
            <!-- 2025-05-26 23:23:25-->
            <p class="userNom"><span class="name"><?php echo $key['id_user'] ?></span><br><span class="publie_a"><?php echo temps_ecoule($key['post_at']); ?></span></p>
            <h1><?php echo $key['title']  ?></h1>
            <img src="IMAGES_POST/<?php echo $key['image'] ?>" alt="">
            <button><a href="LIKE.php?like=<?php echo $key['id_post']?>">Like(<?php
            $select = $bdd->prepare("SELECT * FROM likes WHERE id_post = ? ");
            $select->execute(array($key['id_post']));     
            $nombre_like_par_publication = $select->rowCount();       
            echo $nombre_like_par_publication;?>)</a></button>

            <button>comment(<a href="posts.php?id=<?php
           
              echo $key['id_post']?>"><?php echo $key['id_post']?>)</a></button>
        </div>
        <?php
}
}else {
    echo 'ZERO POST'.'<a href="pub.php">publier</a>';
    
}
?>
    <div class="partie2">
    <h1><?php echo $key['description']  ?></h1>
    </div>
    </header>

    <style>
    :root{

--bg1:#7cb0a1;
--bg2:#7cb9e8;
--bg3:#b0bf1a;
--bg4:#c9ffe5;
--bg5:#714693;

}
        body{

        }
    h1{
        color: #714693;
    }
    main{
        display:flex;
        background: #1f031d;


    }
    header{
        width: 95%;
        height:557px;
        display:flex;
        padding-left: 20px;         
        background: #123456;
        gap:52px;
        padding-bottom:20px;
        margin-left:40px;

        position:relative;
    }
    header p{
        font-size:10px;
    }
    div{
        width: 600px;
        height:520px;
        background-image: radial-gradient(circle at 44% 13%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 98%,transparent 98%, transparent 100%),radial-gradient(circle at 87% 84%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 46%,transparent 46%, transparent 100%),radial-gradient(circle at 84% 60%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 40%,transparent 40%, transparent 100%),radial-gradient(circle at 21% 32%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 28%,transparent 28%, transparent 100%),radial-gradient(circle at 57% 12%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 34%,transparent 34%, transparent 100%),radial-gradient(circle at 33% 60%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 29%,transparent 29%, transparent 100%),radial-gradient(circle at 3% 11%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 60%,transparent 60%, transparent 100%),radial-gradient(circle at 0% 74%, hsla(237,0%,100%,0.05) 0%, hsla(237,0%,100%,0.05) 87%,transparent 87%, transparent 100%),linear-gradient(45deg, rgb(99, 105, 190),rgb(99, 70, 205));
        background: cornflowerblue;
        border-radius:7px;
        display:block;
        justify-content:center;
        align-items:center;
        overflow: hidden;
        text-align:center;
        margin-top:15px;
        margin-bottom:55px;
        padding-bottom:30px;
    }div img{
        width: 90%;
        height:350px;
        border-radius:10px;
        margin-bottom:25px;

    }
    div h1{
        color:red;
        margin-left:-290px;
        text-transform: Capitalize;

    }
    div a{
        color:black;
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
        margin-left:-190px;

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
    .publie_a{
        margin-left:-124px;
        color:blue;

    }
    .partie2{
        width: 40%;
        height:500px;
        background: cornflowerblue;
        padding-right:50px;
    }
    .partie2 h1{
        margin-left:50px;
        text-align:left;
        color:#000;
        text-transform:lowercase;
    }
   
</style>