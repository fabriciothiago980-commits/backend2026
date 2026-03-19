
 <?php
 echo "<h1>recebe</h1>";
 echo "<pre>"; print_r($_POST);echo "<pre>";

 $login=$_POST['login'];
 $senha=$_POST['senha'];

 echo "login: $login <br>";
 echo "senha: $senha <br>";
?>