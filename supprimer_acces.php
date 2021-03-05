<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{	
	// Action 'supprimer_acces.php?supprimer' depuis la page supprimer_acces.php
	if (isset ($_GET["supprimer_acces"]))
	{
		// récupération d'ID de l'accès à supprimer depuis page supprimer_acces.php (champ hidden)
		$ID_acces = $_POST["ID_acces"];
		
		// requête qui supprime l'accès
		$deleteAcces =
			"DELETE FROM tb_acces WHERE ID_acces='$ID_acces'";
		mysqli_query($GLOBALS["___mysqli_ston"], $deleteAcces);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		header("location: gestion_droits.php");
		exit;
	}
	// récupération d'ID de l'accès à supprimer depuis la page gestion_droits.php
	$ID_acces = $_POST["ID_acces_supprimer"];
	// echo "id de l'acces recuperer depuis gestion_droits.php = $ID_acces "; testé OK !
	// requête qui selectionne l'accès à supprimer testé Ok !
	$selectAcces = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT nom_acces, prenom_acces, nom_org
		FROM tb_acces, tb_organisation
		WHERE ID_acces = '$ID_acces'
		AND ID_org = FK_ID_org_acces");
	$lineselectAcces = mysqli_fetch_array($selectAcces);
	$nom_acces = $lineselectAcces ['nom_acces'];
	$prenom_acces = $lineselectAcces ['prenom_acces'];
	$nom_org = $lineselectAcces ['nom_org'];
}
else
{
header("location: erreur.php");
exit;
} 
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_AMS_sap.css" rel="stylesheet" />		
	</head>	
	<body>
		<div id="bloc_page">
			<!--création zone d'entête-->
			<!--impossible de mettre include("entete.php") sinon ne reprend pas l'ID de la ressource à supprimer-->
			<header>
				<table border="0"><tr>
					<td><img SRC="image/logo_ECA.png"></td>
					<td><h1>&nbsp;GestionRTA-Jura</h1></td>
				</tr></table>
			</header><!--FIN de entête-->			
			<!--création zone de contenu-->
			<section>
				<h2>Supprimer un acc&egrave;s</h2>
				<br>
				<form method="POST" action="supprimer_acces.php?supprimer_acces">
					<table border="0">
						<tr><td>Nom</td> <td><input type="text" name="nom_acces" size="68" value="<?php echo $nom_acces ?>"></td></tr>
						<tr><td>Pr&eacute;nom</td> <td><input type="text" name="prenom_acces" size="68" value="<?php echo $prenom_acces ?>"></td></tr>
						<tr><td>Organisation</td> <td><input type="text" name="nom_org" size="68" value="<?php echo $nom_org ?>"></td></tr>
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
						<table align='right'><tr>
							<td><font color='red'>Voulez-vous vraiment supprimer cet acc&egrave;s ?</font></td>
							<td align="right">
								<input type="submit" value="Supprimer l'acc&egrave;s">
								<!--Champ caché permettant d'envoyer ID de l'accès à supprimer à la page supprimer_acces.php-->
								<input type="hidden" name="ID_acces" value="<?php echo $ID_acces ?>"> 
							</form></td>				
							<td align="right"><form method="POST" action="gestion_droits.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
						</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->		
		</div>
	</body>
</html>