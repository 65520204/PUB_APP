<?php

include("db.php");

    $select = "SELECT * FROM user ";
    $requete = $bdd->prepare($select);
    $requete->execute();
    $row = $requete->rowCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTE DES UTILISATEURS</title>
</head>
<body>

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTE DES UTILISATEURS</title>
</head>
<body>
    <header>
        <h1>APP_PUB</h1>
        <ul>
            <li><a href="#" >Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">FAQ</a></li>
        </ul>
    </header>
    <section>
        <table>
            <tr>
                <th>#</th>
                <th>profil</th>
                <th>nom</th>
                <th>postnom</th>
                <th>email</th>
                <th>sexe</th>
                <th>mdp</th>
                <th>created_at</th>
                <th>operations</th>
            </tr>
            <?php if ($row > 0) {
                foreach ($requete as $key) {
                    
             ?>
            <tr>
                <td><?php echo $key['id_user']  ?></td>
                <td><img src="IMAGES_USERS/<?php  echo $key['profil']  ?>" alt=""></td>
                <td><?php echo $key['name'] ?></td>
                <td><?php echo $key['postname'] ?></td>
                <td><?php echo $key['email'] ?></td>
                <td><?php echo $key['sexe'] ?></td>
                <td><?php echo $key['mdp'] ?></td>
                <td style="color:#4C4F56; background: #7CB0A1;"><?php echo $key['created_at'] ?></td>
                <td>
                <a  style="color: #4c0333; background: green;" href="edit.php?id=<?php echo $key['id_user'] ?>">Edit</a>
                <a style="color:rgb(162, 209, 31); background: red;" href="delete.php?id=<?php echo $key['id_user'] ?>">Delete</a>
            
                </td>
                
            </tr>
            <?php 
                
            
            }
        } else {
            echo "ZERO USER CREATED".'<a href="inscription.php">AJOUTER UN NOUVEAU UTILISATEUR</a>';
        } 
            ?>
        </table> 
    </section>
    
</body>
</html>
<style>
    body{
        overflow: hidden;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }
    header{
        width: 100%;
        height: 100px;
        display: flex;
        background: #1f031d;
        justify-content: space-between;
    }
    header ul{
        display: flex;
        gap: 42px;
        text-align: center;
        justify-content: center;
        align-items: center;
        list-style: none;
    }
    header ul:nth-last-child(1){
        margin-right: 22px;
    }
    h1{
        color: blueviolet;
        padding-left: 15px;
    }
    header ul li a{
        padding: 12px 15px;
        background: #f1f1;
        text-align: center;
        text-decoration: none;
        border-radius: 12px;
        color: white;
    }
    header ul li a:hover{
            background: #4c0333;
            transform: scaleX(2deg);
        }
        header ul li:hover{
            transition: 1.1s;
            transform: scale(1.2) skew(15deg);
        }
section{
    background-color: #4c0333;
    width: 100%;
    height: 500PX;
}
section table{
    width: 100%;
    height: auto;
}
section table th{
    color: rgb(255, 166, 0);
}
section table td{
    color: rgb(138, 102, 35);
    color: rgb(0, 162, 255);

}
section table tr{
    color: rgb(0, 162, 255);
    background-color: rgb(18, 28, 28);
    width: 5%;
    height: 10PX;
    text-align: center;
}

section table tr:nth-child(1){
    color: rgb(0, 162, 255);
    background-color: rgb(26, 28, 28);
    width: 5%;
    height: 10PX;
}

section table tr:nth-child(2){
    color: rgb(0, 162, 255);
    background-color: rgb(63, 66, 66);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(3){
    color: rgb(0, 162, 255);
    background-color: rgb(39, 104, 104);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(4){
    color: rgb(0, 162, 255);
    background-color: rgb(29, 16, 47);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(5){
    color: rgb(0, 162, 255);
    background-color: rgb(45, 49, 13);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(6){
    color: rgb(0, 162, 255);
    background-color: rgb(26, 28, 28);
    width: 5%;
    height: 10PX;
}

section table tr:nth-child(7){
    color: rgb(0, 162, 255);
    background-color: rgb(63, 66, 66);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(8){
    color: rgb(0, 162, 255);
    background-color: rgb(39, 104, 104);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(9){
    color: rgb(0, 162, 255);
    background-color: rgb(29, 16, 47);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(10){
    color: rgb(0, 162, 255);
    background-color: rgb(45, 49, 13);
    width: 5%;
    height: 10PX;
}
section table tr:nth-child(11){
    color: rgb(0, 162, 255);
    background-color: rgb(223, 139, 21);
    width: 5%;
    height: 10PX;
}
td img{
    border-radius: 50%;
    width: 50px;
    height: 50px;
}
td a{
    background: #000;
    padding-right: 15px;
    padding-left: 15px;
    padding-bottom: 7px;
    border-radius: 7px;
    text-decoration: none;
}
td a:hover{
    background:silver;
    padding-right: 15px;
    padding-left: 15px;
    padding-bottom: 7px;
    border-radius: 7px;
    text-decoration: none;
}

</style>
    
</body>
</html>