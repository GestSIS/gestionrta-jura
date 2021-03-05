<?php
include "../connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	if (isset ($_GET["supprimer_fichier"]))
	{
		// récupération d'ID du fichier à supprimer depuis page supprimer_fichier.php (champ hidden)
		$ID_fichier = $_POST['ID_fichier'];
		$url_fichier = $_POST['url_fichier'];
		// echo "$url_fichier";
		// requête qui supprime le fichier
		$deleteFichier =
			"DELETE FROM tb_fichier WHERE ID_fichier='$ID_fichier'";
		mysqli_query($GLOBALS["___mysqli_ston"], $deleteFichier);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		$chemin_fichier = "/telechargement/$url_fichier";
		// echo "$chemin_fichier";
		if(file_exists($chemin_fichier))
		{
			unlink($chemin_fichier);
			echo"<script language=\"javascript\">";
			echo"alert('Le fichier a été supprimé !')";
			echo"</script>";
		}
		else
		{
			echo"<script language=\"javascript\">";
			echo"alert('Erreur, le fichier n'a pas été supprimé !')";
			echo"</script>";
		}
	}
	// récupération d'ID de l'accès à supprimer depuis la page gestion_droits.php
	$ID_fichier = $_POST['ID_fichier_supprimer'];
	//echo "id du fichier recuperer depuis consulter_bureauRTA.php = $ID_fichier"; // testé OK !
	// requête qui selectionne le fichier à supprimer
	$selectFichier = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT date_fichier, url_fichier FROM tb_fichier WHERE ID_fichier = $ID_fichier");
	$lineselectFichier = mysqli_fetch_array($selectFichier);
	//echo "AAA $lineselectFichier";
	$date_fichier = $lineselectFichier ['date_fichier'];
	$url_fichier = $lineselectFichier ['url_fichier'];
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
		<link href="../styles/styles_AMS_sap.css" rel="stylesheet" />		
	</head>	
	<body>	
		<div id="bloc_page">
			<?php include("entete.php"); ?>			
			<section>
				<h2>Supprimer un fichier</h2>
				<br>
				<form method="POST" action="supprimer_fichier.php?supprimer_fichier">
					<table border="0">
						<tr><td>Date</td> <td><input type="text" name="nom_acces" size="68" value="<?php echo $date_fichier ?>"></td></tr>
						<tr><td>Nom</td> <td><input type="text" name="url_fichier" size="68" value="<?php echo $url_fichier ?>"></td></tr>
					</table>
			</section>				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
						<table align='right'><tr>
							<td><font color='red'>Voulez-vous vraiment supprimer ce fichier ?</font></td>
							<td align="right">
								<input type="submit" value="Supprimer le fichier">
								<!--Champ caché permettant d'envoyer ID de l'accès à supprimer à la page supprimer_acces.php-->
								<input type="hidden" name="ID_fichier" value="<?php echo $ID_fichier ?>"> 
						</form></td>				
						<td align="right"><form method="POST" action="consulter_bureauRTA.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
						</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>