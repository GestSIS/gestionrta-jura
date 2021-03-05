<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action qui permet de supprimer une fonction
	if (isset ($_GET["supprimer_fonction"]))
	{
		// récupération d'ID de la fonction à supprimer depuis page modifier_fonction.php (champ hidden)
		$ID_fonction = $_POST['ID_fonction'];
		$selectFonction_attacheSapeur = "SELECT DISTINCT FK_ID_fonction_sap FROM tb_sapeur_concerne WHERE FK_ID_fonction_sap = '$ID_fonction'";
		$resultatselectFonction_attacheSapeur = mysqli_query($GLOBALS["___mysqli_ston"], $selectFonction_attacheSapeur);
		$lineresultatselectFonction_attacheSapeur = mysqli_fetch_array($resultatselectFonction_attacheSapeur);
		$Fonction_attacheSapeur = $lineresultatselectFonction_attacheSapeur ['FK_ID_fonction_sap'];	
		// test si le groupe est attaché à une organisation si oui un message js s'affiche et on ne peut pas supprimer le groupe
		if ($Fonction_attacheSapeur == "")
		{	
			// requête qui supprime la fonction
			$deletefonction =
				"DELETE FROM tb_fonction WHERE ID_fonction='$ID_fonction'";
			mysqli_query($GLOBALS["___mysqli_ston"], $deletefonction);
			mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		}
		else
		{
			echo"<script language=\"javascript\">";
			echo"alert('Cette fonction est attachée à une ressource, vous ne pouvez pas la supprimer !')";
			echo"</script>";
		}
		header("location: gestion_tables.php");
		exit;
	}		
	// récupération de l'ID de la fonction à supprimer depuis la page gestion_tables.php
	$ID_fonction = $_POST['ID_fonction_supprimer'];
	// requête qui selectionne la fonction à supprimer
	$selectfonction = 
		"SELECT nom_fonction
		FROM tb_fonction
		WHERE ID_fonction = '$ID_fonction'";
	$resultselectfonction = mysqli_query($GLOBALS["___mysqli_ston"], $selectfonction);
	$lineselectfonction = mysqli_fetch_array($resultselectfonction);
	$nom_fonction = $lineselectfonction ['nom_fonction'];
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
				<h2>Supprimer une fonction</h2>
				<br>
				<form method="POST" action="supprimer_fonction.php?supprimer_fonction">
					<table border="0">
						<?php
							echo "<tr><td>Nom de la fonction</td> <td><input type='text' name='fonction' size='68' value='$nom_fonction'></td></tr>";							
						?>
					</table>
			</section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'><tr>
						<td><font color='red'>Voulez-vous vraiment supprimer cette fonction ?</font></td>
						<td align="right">
								<input type="submit" value="supprimer la fonction">
								<input type="hidden" name="ID_fonction" value="<?php echo $ID_fonction ?>">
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