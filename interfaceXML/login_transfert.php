<?php
session_start();
include "/../connexion.php";			
	// variables qui récupèrent ce l'utilisateur a saisi sur la pas index.php (login et password)
	$utilisateur = $_POST['utilisateur'];
	$password = $_POST['password'];	
	// requête qui compte le nombre d'utilisateur de la table tb_acces
	$requeteutilisateurexist = 
		"SELECT COUNT(*) AS nbreutilisateur 
		FROM tb_acces 
		WHERE utilisateur_acces = '$utilisateur' 
		AND password_acces = PASSWORD('$password')"; // la fonction PASSWORD permet de se loguer en cryptant le mot de passe
	$resultatSelectRequeteutilisateurexist = mysqli_query($GLOBALS["___mysqli_ston"], $requeteutilisateurexist);
	$lineSelectRequeteutilisateurexist = mysqli_fetch_array($resultatSelectRequeteutilisateurexist);
	$nbreutilisateur = $lineSelectRequeteutilisateurexist ['nbreutilisateur'];	
	// si le nombre d'utilisateur est de 1 l’utilisateur est redirigé sur la page accueil.php sinon il est renvoyé sur la page index.php et le message d’erreur sera affiché
	if ($nbreutilisateur == 1)
	{
		$_SESSION['login'] = $utilisateur;
		$_SESSION['mauvaislogin'] = 0;
		header("location: transfert.php");
		exit;
	}	
	else
	{
		$_SESSION['mauvaislogin'] = 1;
		header("location: index_transfert.php");
		exit;
	}	
?>