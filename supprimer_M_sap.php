<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	$ID_dem = $_SESSION["ID_dem"];
	// echo "demande : $ID_dem"; testé ok !
	// récupération d'ID du sapeur A à supprimer depuis la page recapitulatif.php 
	$ID_sap = $_POST['ID_sap_supprimer_M'];
	// echo "id du sapeur est $ID_sap"; // testé OK !
	// requête  qui selectionne le sapeur sélectionné
	$selectSapeur_A = mysqli_query($GLOBALS["___mysqli_ston"], 
		"SELECT nom_sap, prenom_sap, datenaissance_sap
		FROM tb_sapeur_concerne
		WHERE ID_sap = '".$ID_sap."'");
	$lineselectSapeur_A = mysqli_fetch_array($selectSapeur_A);
	$nom_sap = $lineselectSapeur_A ['nom_sap'];
	$prenom_sap = $lineselectSapeur_A['prenom_sap'];
	$datenaissance_sap = $lineselectSapeur_A['datenaissance_sap'];										
	// action 'supprimer_A_sap.php?actualiser' depuis la supprimer_A_sap.php
	if (isset ($_GET["actualiser"]))
	{
		// récupération d'ID du sapeur à supprimer depuis page supprimer_acces.php (champ hidden)
		$ID_sap = $_POST["ID_sap"];
		$ID_dem_visualiser = $_POST["ID_dem_visualiser"];
		// echo "sap$ID_sap"; // testé Ok!
		// echo "dem$ID_dem_visualiser"; // testé Ok!
		// requête qui supprime le sapeur
		$deleteSapeur =
			"DELETE FROM tb_sapeur_concerne WHERE ID_sap='$ID_sap'";
		mysqli_query($GLOBALS["___mysqli_ston"], $deleteSapeur);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
	}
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
		<?php include("entete.php"); ?>		
			<!--création zone de contenu-->
			<section>
				<h2>Supprimer la modification d'une ressource</h2>
				<br>
				<form method="POST" action="supprimer_M_sap.php?actualiser">
					<table border="0">	
						<tr><td>Nom</td> <td><input type="text" name="nom_sap" size="68" value="<?php echo $nom_sap; ?>"></td></tr>
						<tr><td>Pr&eacute;nom</td> <td><input type="text" name="prenom_sap" size="68" value="<?php echo $prenom_sap; ?>"></td></tr>
						<tr><td>Date de naissance</td> <td><input type="date" name="datenaissance_sap" size="68" value="<?php echo $datenaissance_sap; ?>"></td></tr>
					</table>
			</section><!--FIN de contenu-->				
				<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'>
						<tr>
							<td><font color='red'>Voulez-vous vraiment supprimer cette modification de ressource ?</font></td>
							<td align="right">
								<input type="submit" value="Actualiser ma demande">
								<!--Champ caché permettant d'envoyer ID du sapeur à modifier à la page modifier_A_sap.php-->
								<input type="hidden" name="ID_sap" value="<?php echo $ID_sap ?>">
								<input type="hidden" name="ID_dem_visualiser" value="<?php echo $ID_dem ?>">
								</form>                              
							</td>				
							<td align="right">
								<form method="POST" action="recapitulatif.php">
									<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
									<!--Champ caché permettant d'envoyer ID du sapeur à modifier à la page modifier_A_sap.php-->
									<input type="hidden" name="ID_dem_visualiser" value="<?php echo $_SESSION["ID_dem"]; ?>"> 
								</form>
							</td>
						</tr>
					</table>
					<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>