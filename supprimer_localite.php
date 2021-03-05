<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action qui permet de supprimer une localité
	if (isset ($_GET["supprimer_loc"]))
	{
		// récupération d'ID de la localité à supprimer depuis page modifier_localite.php (champ hidden)
		$ID_loc = $_POST['ID_loc'];
		$selectLocalite_attacheSapeur = "SELECT DISTINCT FK_ID_loc_sap FROM tb_sapeur_concerne WHERE FK_ID_loc_sap = '$ID_loc'";
		$resultatselectLocalite_attacheSapeur = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalite_attacheSapeur);
		$lineresultatselectLocalite_attacheSapeur = mysqli_fetch_array($resultatselectLocalite_attacheSapeur);
		$Localite_attacheSapeur = $lineresultatselectLocalite_attacheSapeur ['FK_ID_loc_sap'];	
		// test si le groupe est attaché à une organisation si oui un message js s'affiche et on ne peut pas supprimer le groupe
		if ($Localite_attacheSapeur == "")
		{	
			// requête qui supprime la localité
			$deleteLocalite =
				"DELETE FROM tb_localite WHERE ID_loc='$ID_loc'";
			// echo "$deleteLocalite"; TESTER = OK mais changement dans BD ne se fait pas !!!!!!!!!!
			mysqli_query($GLOBALS["___mysqli_ston"], $deleteLocalite);
			mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		}
		else
		{
			echo "<script type='text/javascript'>";
			echo "alert('Cette localité est attachée à une ressource, vous ne pouvez pas la supprimer !');";
			echo "window.location.href='gestion_tables.php';";
			echo "</script>";
		}
		header("location: gestion_tables.php");
		exit;
	}
	// récupération d'ID de la localité à supprimer depuis la page gestion_tables.php
	$ID_loc = $_POST['ID_loc_supprimer'];
	// requête qui selectionne la localité à supprimer
	$selectLocalite = 
		"SELECT npa_loc, nom_loc
		FROM tb_localite
		WHERE ID_loc = '$ID_loc'";	
	$resultselectLocalite = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalite);
	$lineselectLocalite = mysqli_fetch_array($resultselectLocalite);
	$npa_loc = $lineselectLocalite ['npa_loc'];
	$nom_loc = $lineselectLocalite ['nom_loc'];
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
				<h2>Supprimer une localit&eacute;</h2>
				<br>
				<form method="POST" action="supprimer_localite.php?supprimer_loc">
					<table border="0">
						<?php
							echo "<tr><td>NPA</td> <td><input type='text' name='npa' size='68' value='$npa_loc'></td></tr>";
							echo "<tr><td>Localit&eacute;</td> <td><input type='text' name='localite' size='68' value='$nom_loc'></td></tr>";							
						?>
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'><tr>
						<td><font color='red'>Voulez-vous vraiment supprimer cette localit&eacute; ?</font></td>
						<td align="right">
								<input type="submit" value="supprimer la localit&eacute;">
								<input type="hidden" name="ID_loc" value="<?php echo $ID_loc ?>">
						</form></td>				
						<td align="right">
							<form method="POST" action="gestion_tables.php">
								<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form>
						</td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
			</div>
	</body>
</html>