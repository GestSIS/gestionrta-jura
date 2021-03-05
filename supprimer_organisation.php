<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action 'supprimer_organisation.php?supprimer_org' depuis la page supprimer_organisation.php
	if (isset ($_GET["supprimer_org"]))
	{
		// récupération d'ID de l'organisation à supprimer depuis page modifier_acces.php (champ hidden)
		$ID_org = $_POST["ID_org"];		
		$selectOrganisation_attacheAcces = "SELECT FK_ID_org_acces FROM tb_acces WHERE FK_ID_org_acces = '$ID_org'";
		$resultatselectOrganisation_attacheAcces = mysqli_query($GLOBALS["___mysqli_ston"], $selectOrganisation_attacheAcces);
		$lineresultatselectOrganisation_attacheAcces = mysqli_fetch_array($resultatselectOrganisation_attacheAcces);
		$Organisation_attacheAcces = $lineresultatselectOrganisation_attacheAcces ['FK_ID_org_acces'];
		// echo $Organisation_attacheAcces;
		// test si l'organisation est attachée à un accès ou à une demande, si oui un message js s'affiche et on ne peut pas supprimer l'organisation
			if ($Organisation_attacheAcces == "")
			{
				// requête qui supprime l'organisation
				$deleteOrganisation =
					"DELETE FROM tb_organisation WHERE ID_org='$ID_org'";
				mysqli_query($GLOBALS["___mysqli_ston"], $deleteOrganisation);
				mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
				header("location: gestion_organisations.php");
				exit;
			}
			else
			{	
				echo"<script language=\"javascript\">";
				echo"alert('Cette organisation est utilisée, vous ne pouvez pas la supprimer !')";
				echo"</script>";
			}				
	}
	// récupération d'ID de l'organisation à supprimer depuis la page gestion_organisations.php
	$ID_org = $_POST["ID_org_supprimer"];
	// echo "id de l'organisation recuperer depuis gestion_organisations.php = $ID_org "; testé OK !
	// requête qui selectionne l'organisation à supprimer testé Ok !
	$selectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT nom_org
		FROM tb_organisation
		WHERE ID_org = '$ID_org'");
	$lineselectOrganisation = mysqli_fetch_array($selectOrganisation);
	$nom_org = $lineselectOrganisation ['nom_org'];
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
				<h2>Supprimer une organisation</h2>
				<br>
				<form method="POST" action="supprimer_organisation.php?supprimer_org">
					<table border="0">
						<tr><td>Nom</td> <td><input type="text" name="nom_acces" size="68" value="<?php echo $nom_org ?>"></td></tr>
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
						<table align='right'><tr>
							<td><font color='red'>Voulez-vous vraiment supprimer cette organisation ?</font></td>
							<td align="right">
							<input type="submit" value="Supprimer l'organisation">
							<!--Champ caché permettant d'envoyer ID de l'organisation à supprimer à la page supprimer_organisation.php-->
							<input type="hidden" name="ID_org" value="<?php echo $ID_org ?>"> 
							</form></td>				
							<td align="right"><form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>