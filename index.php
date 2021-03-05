<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_index.css" rel="stylesheet" />		
	</head>	
	<body>
		<div id="bloc_page">
			<!--création zone d'entête-->
			<header>
				<table border="0"><tr>
					<td width='450px'><img SRC="image/logo_ECA.png"></td>
					<td width='450px'><h1>&nbsp;GestionRTA-Jura</h1></td>
				</tr></table>
			</header><!--FIN de entête-->			
			<!--création zone contenu-->
			<section><div align="center">
					<h2>Bienvenue sur l'application GestionRTA-Jura</h2>
					<h3>Acc&egrave;s s&eacute;curis&eacute;</h3>
					<br>
					Merci de bien vouloir vous identifier pour acc&eacute;der &agrave; l'application
					<br><br>					
					<?php
					session_start();
					// message d'erreur lorsque l'utilisateur n'a pas utilisé le bon login
					if (isset($_SESSION["mauvaislogin"]))
					{
						if ($_SESSION['mauvaislogin'] == 1)
						{
							echo "<font color='red'>Votre nom d'utilisateur ou votre mot de passe est incorrect, merci de bien vouloir r&eacute;essayer ou vous adresser au bureau RTA !</font>";
						}
					}
					?>					
					<br><br>
					<form method="POST" action="login.php">
						<table border="0">	
							<tr><td>Nom d'utilisateur :</td> <td><input type="text" name="utilisateur" size="30"></td></tr>							
							<tr><td>Mot de passe : </td> <td><input type="password" name="password" size="30"></td></tr><!--le type "password" permet de rendre invisible ce qu'on tape à l'écran-->
						</table>
							<br>									
						<input type="submit" value="Connexion">				
					</form>
					<br><br>
					<font size=2>Se connecter implique le respect des <a href="pdf/CGUGestionRTAJura.pdf"target="_blank">CGU</a></font>
			</div></section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
			<br><br><br>
			<br><img SRC="image/google-chrome.jpg" height="5%" width="5%">
			<font size=2><br>Cette application est optimis&eacute;e pour le navigateur Google Chrome
			<br>© 2015 - Christine Gigon - Tous droits r&eacute;serv&eacute;s
			<br><font size=1>GestionRTA-Jura Version 1.0</font></font>
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>