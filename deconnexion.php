<?php
	include "connexion.php";
	session_start();	
	// fonction qui détruit la session
	session_destroy();
	// redirection sur la page index.php
	header("location: index.php");
	exit;		
?>