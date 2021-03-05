<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// récupération d'ID de l'organisation à modifier depuis la page gestion_organisations.php champ hidden
	$ID_org = $_POST["ID_org_visualiser"];
	//echo "id de l'org recuperer depuis gestion_organisations.php = $ID_org "; //testé OK !
	// requête qui selectionne l'organisation à modifier // testé Ok
	$selectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT nom_org, type_org
		FROM tb_organisation
		WHERE ID_org = '$ID_org'");
	$lineselectOrganisation = mysqli_fetch_array($selectOrganisation);	
	$nom_org = $lineselectOrganisation ['nom_org'];
	$type_org = $lineselectOrganisation ['type_org'];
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
				<h2>Visualiser une organisation</h2>
				<hr></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form>
						</td>
					</tr></table>
				<br><br><br><br>
					<table border="0">
						<tr><td>Nom</td> <td><input type="text" name="nom_org" size="68" value="<?php echo $nom_org ?>" readonly='readonly'></td></tr>
						<tr><td>Type</td> 
							<td>
								<input type="text" name="type_org" size="68" value="<?php echo $type_org ?>" readonly='readonly'>
							</td> 
						</tr>
					</table>
					<br>
					<hr></hr>
					<h3>Groupes assignés à l'organisation</h3>
					<br>			
						<?php						
							$selectGroupes = ("SELECT ID_groupe, nom_groupe
								FROM tb_posseder, tb_groupe
								WHERE FK_ID_org_posseder = '$ID_org'
								AND FK_ID_groupe_posseder = ID_groupe
								ORDER BY nom_groupe");
							$resultatselectGroupes = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupes);							
							echo "<table border='1'>";						
							while ($lineselectGroupe = mysqli_fetch_array($resultatselectGroupes))
							{
								$ID_groupe = $lineselectGroupe ["ID_groupe"];
								$nom_groupe = $lineselectGroupe ["nom_groupe"];								
								echo "<tr>";
								echo "<td>$nom_groupe</td>";
								echo "</tr>";
							}					
							echo "</table>";					
						?>						
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
						<table align='right'><tr>
							<td></td>
							<td></td>
							<td></td>		
						<td align="right"><form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
						</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>