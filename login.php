<?php
session_start();
include "connexion.php";		
	// variables qui récupèrent ce l'utilisateur a saisi sur la pas index.php (login et password)
	$utilisateur = $_POST['utilisateur'];
	$password = $_POST['password'];	
	// requête qui compte le nombre d'utilisateur de la table tb_acces
	$requeteutilisateurexist = "SELECT COUNT(*) AS nbreutilisateur FROM `tb_acces` WHERE `utilisateur_acces` = ? AND `password_acces` = CONCAT('*', UPPER(SHA1(UNHEX(SHA1(?)))))";

	$stmt = mysqli_stmt_init($GLOBALS["___mysqli_ston"]);
	mysqli_stmt_prepare($stmt, $requeteutilisateurexist);
	mysqli_stmt_bind_param($stmt, "ss", $utilisateur, $password);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt, $nbreutilisateur);
    mysqli_stmt_fetch($stmt);

    /* close statement */
    mysqli_stmt_close($stmt);

	// si le nombre d'utilisateur est de 1 l’utilisateur est redirigé sur la page accueil.php sinon il est renvoyé sur la page index.php et le message d’erreur sera affiché
	if ($nbreutilisateur == 1)
	{
		$_SESSION['login'] = $utilisateur;
		//$_SESSION['type'] = $utilisateur; //Stocker le type (info SF)
		$_SESSION['mauvaislogin'] = 0;
		header("location: accueil.php");
		exit;
	}
	else
	{
		//echo "UTILISATEUR $utilisateur PASSWORD $password";
		$_SESSION['mauvaislogin'] = 1;
		header("location: index.php");
		exit;
	}
?>