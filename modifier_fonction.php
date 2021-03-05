<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{			
	// Action qui permet de modifier une fonction
	if (isset ($_GET["modifier_fonction"]))
	{
		// récupération d'ID de la fonction à modifier depuis page modifier_localite.php (champ hidden)
		$ID_fonction = $_POST['ID_fonction'];
		// récupération des variables à modifier depuis modifier_fonction.php
		$nom_fonction = $_POST['nom_fonction'];
		// requête qui modifie la fonction
		$updatefonction = 
			"UPDATE tb_fonction 
			SET nom_fonction='$nom_fonction'
			WHERE ID_fonction='$ID_fonction'";
		
		mysqli_query($GLOBALS["___mysqli_ston"], $updatefonction);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		header("location: gestion_tables.php");
		exit;
	}
	// récupération d'ID de la fonction à modifier depuis la page gestion_tables.php
	$ID_fonction = $_POST['ID_fonction_modifier'];
	// requête qui selectionne la fonction à modifier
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
				<h2>Modifier une fonction</h2>
				<br>
				<form method="POST" action="modifier_fonction.php?modifier_fonction">
					<table border="0">
						<?php
							echo "<tr><td>Nom de la fonction</td> <td><input type='text' name='nom_fonction' size='68' value='$nom_fonction'></td></tr>";
						?>
					</table>
			</section><!--FIN de contenu-->	
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
								<input type="submit" value="actualiser la fonction">
								<!--Champ caché permettant d'envoyer ID de la fonction à modifier à la page gestion_tables.php-->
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