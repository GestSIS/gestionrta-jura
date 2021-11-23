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
	$port = "3306";
	
	@($GLOBALS["___mysqli_ston"] = mysqli_connect($host,  $user,  $password, $dbname, $port)) or die (mysqli_connect_error()."Impossible de se connecter au serveur Web !");	
	// Sélection de la BD :
	@mysqli_select_db($GLOBALS["___mysqli_ston"], $dbname) or die ("Impossible de sélectionner la BD !");	
	@((bool)mysqli_set_charset($GLOBALS["___mysqli_ston"], "UTF8"));	
?>