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
			<!--création zone de contenu-->
			<section>
				<h2>Contacts et liens utiles</h2>				
				<hr color='red'></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>					
				<h2>Contacts</h2>					
					Police cantonale - Bureau RTA
					<br>
					Pr&eacute;s-Roses
					<br>
					2800 Del&eacute;mont
					<br>
					T 032 420 68 04 ou 032 420 68 03
					<br>
					    <a href="mailto:poc.rta@jura.ch">poc.rta@jura.ch</a><br>
						<a href="mailto:christine.gigon@jura.ch">christine.gigon@jura.ch</a><br>
						<a href="mailto:philippe.vallat@jura.ch">philippe.vallat@jura.ch</a>
					<br><br>
					ECA-Jura
					<br>
					Rue de la Gare 14
					<br>
					2350 Saignel&eacute;gier
					<br>
					T 032 032 952 18 40
					<br>
					    <a href="mailto:info@eca-jura.ch">info@eca-jura.ch</a>
					<br>					
				<hr></hr>				
				<h2>Liens</h2>
					<table border="0">
						<tr><td><a href="https://www.jura.ch/DIN/POC/Operations-et-circulation/RTA-Jura/RTA-Jura-Reseau-de-Transmission-des-Alarmes-pour-le-Canton-du-Jura.html#" target="_blank">Site du Bureau RTA</a></td></tr>
						<tr><td><a href="http://www.eca-jura.ch/"target="_blank" >Site de l'ECA-Jura</a></td></tr>
						<tr><td><a href="http://www.jura.ch/"target="_blank" >Site de Canton du Jura</a></td></tr>
						<tr><td><a href="http://www.gestsis.ch/" target="_blank">Site du logiciel GestSIS</a></td></tr>
						<tr><td><a href="http://www.crisd.ch/" target="_blank">Site du CRISD</a></td></tr>						
						<tr><td><a href="http://www.pompiers-porrentruy.ch/" target="_blank">Site du CRISP</a></td></tr>
						<tr><td><a href="http://www.csp-tramelan.ch/" target="_blank">Site du CR Tramelan</a></td></tr>
						<tr><td><a href="http://www.sis-hs.ch/" target="_blank">Site du SIS Haute-Sorne</a></td></tr>
						<tr><td><a href="http://www.sis-regional-basse-allaine.ch/file/Accueil.html" target="_blank">Site du SIS Basse-Allaine</a></td></tr>
						<tr><td><a href="http://www.pompiers-mont-terri.ch/" target="_blank">Site du SIS Mont-Terri </a></td></tr>
						<tr><td><a href="http://www.sis-vendline.ch/" target="_blank">Site du SIS Vendline</a></td></tr>						
						<tr><td><a href="http://sisfmouest.ch/" target="_blank">Site du SIS FM Ouest</a></td></tr>						
					</table>
				</section><!--FIN de contenu-->
				<!--création zone pied de page-->
				<footer>
					<hr></hr>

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