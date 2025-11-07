<?php
// SELECT * FROM `likes` inner join posts on posts.id_post = likes.id_like;
require_once("db.php");
session_start();
$id_user = $_SESSION['email'];
echo $id_user;

if (isset($_GET['like'])) {
    $id_post = $_GET['like'];
    echo $id_user;
    $select = $bdd->prepare("SELECT * FROM `likes` WHERE `id_post` = ? AND id_user = ? ");
    $select->execute(array($id_post,$id_user));

    if ($row = $select->rowCount() == 0) {

        $likes = $bdd->prepare("INSERT INTO `likes`(id_post, id_user ) VALUES (?,?)");
        $likes->execute(array($id_post,$id_user));
        if ($likes) {
            header("Location:posts.php");
        }
    }elseif ($row = $select->rowCount() == 1) {
        $likes = $bdd->prepare("DELETE FROM `likes`  WHERE `id_post` = ? AND id_user  = ? ");
        $likes->execute(array($id_post,$id_user));
        header("Location:posts.php");
    }

}