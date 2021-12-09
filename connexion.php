<?php
	/*
	 * Définition du charset de connexion
	 */
	//mysql_set_charset($mysqli,'UTF8');	
	// Local
	$host = "localhost";
	$user = "root";
	$password = "";
	$dbname = "gestionrtajura";
	
	@($GLOBALS["___mysqli_ston"] = mysqli_connect($host,  $user,  $password, $dbname, $port)) or die ("Impossible de se connecter au serveur Web !");	
	// Sélection de la BD :
	@mysqli_select_db($GLOBALS["___mysqli_ston"], $dbname) or die ("Impossible de sélectionner la BD !");	
	@((bool)mysqli_set_charset($GLOBALS["___mysqli_ston"], "UTF8"));	
?>