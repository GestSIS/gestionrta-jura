<?php
include "connexion.php";
session_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_autre.css" rel="stylesheet" />		
	</head>
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone contenu-->
			<section>
				<h2>Statistiques</h2>
				<hr color='red'></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br><br>
				<div align="center">
					<h3><IMG SRC="pdf/StatGestionRTA.JPG"></h3>
				</div>
			</section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
				<hr color="red"></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>	
					<td align="right"><form method="POST" action="accueil.php">
						<input type="submit" value="Retour &agrave; la page d'accueil">
					</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>