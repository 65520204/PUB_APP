<?php
include("db.php");
if ($_GET['id']) {
   $id = $_GET['id'];
   $delete = $bdd->prepare("DELETE FROM `user` WHERE id_user = ? ");
   $delete->execute(array($id));
   if ($delete) {
    header("Location:user.php");
   }
//    
}

?>