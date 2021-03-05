<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action 'ajouter_sap.php?ajouter' depuis la page ajouter_sap.php
	if (isset ($_GET["ajouter"]))
	{
		// Variable permettant de récupérer la date et l'heure
		$maintenant=date("Y-m-d H:i:s",time());
		// echo "Nous sommes le $maintenant"; // testé OK !
		// echo "l'organisation par session est : " . $_SESSION["ID_org"]; // testé ok !!!
		
		//Variables permettant de récupérer les valeurs insérées par l'utilisateur
		$nom_sap = $_POST['nom_sap'];
		$prenom_sap = $_POST['prenom_sap'];
		$ID_loc = $_POST['ID_loc'];
		$datenaissance_sap = $_POST['datenaissance_sap'];
		/*echo "variables sont : nom $nom_sap prénom $prenom_sap DN $datenaissance_sap";*/ // testé ok !!!

		// boucle qui test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($nom_sap == "" || $prenom_sap == "" || $ID_loc == "" || $ID_loc == 0 || $datenaissance_sap == "") 
		{
			/*echo"<script language=\"javascript\">";
			echo"alert('un ou plusieurs champs obligatoires ne sont pas remplis !')";
			echo"</script>";*/
			echo "<script type='text/javascript'>";
			echo "alert('un ou plusieurs champs obligatoires ne sont pas remplis !');";
			echo "window.location.href='supprimer_sap.php';";
			echo "</script>";
		}
		else
		{					
			// boucle qui insère une nouvelle demande avec le statut "pas envoyé" SI il n'en existe pas et SINON insère le sapeur dans la demande existante // testé ok !!!	 
			if ($_SESSION["ID_dem_pasenvoyee"] == NULL)
			{
				// requête qui insère une nouvelle demande // testé ok !!!	
				$insertDemande = 
					"INSERT INTO tb_demande (date_dem, date_activation_dem, statut_dem, FK_ID_genre_dem, FK_ID_org_dem) 
					VALUES ('".$maintenant."', '".$maintenant."', '1', 1, '". $_SESSION["ID_org"]."')";
				mysqli_query($GLOBALS["___mysqli_ston"], $insertDemande);					
				
				$ID_nouvelle_dem = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res); // retourne l'ID du dernier champ (demande) inséré dans BD
				
				// requête qui insère le nouveau sapeur // testé ok !!!	
				$insertSapeur_concerne = 
					"INSERT INTO tb_sapeur_concerne (nom_sap, prenom_sap, FK_ID_loc_sap, datenaissance_sap, motif_dem_sap, FK_ID_dem_sap) 
					VALUES ('".$nom_sap."', '".$prenom_sap."', '".$ID_loc."', '".$datenaissance_sap."', 'S', '".$ID_nouvelle_dem."')";
				mysqli_query($GLOBALS["___mysqli_ston"], $insertSapeur_concerne);
			}
			else
			{
				// requête qui insère le nouveau sapeur // testé ok !!!	
				$insertSapeur_concerne = 
					"INSERT INTO tb_sapeur_concerne (nom_sap, prenom_sap, FK_ID_loc_sap, datenaissance_sap, motif_dem_sap, FK_ID_dem_sap) 
					VALUES ('".$nom_sap."', '".$prenom_sap."', '".$ID_loc."', '".$datenaissance_sap."', 'S', '".$_SESSION["ID_dem_pasenvoyee"]."')";
				mysqli_query($GLOBALS["___mysqli_ston"], $insertSapeur_concerne);
				mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');	
			}
		}
	header("location: accueil.php");
	exit;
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
				<h2>Suppression d'une ressource</h2>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="supprimer_sap.php?ajouter">
										<table border="0">	
						<tr><td>Nom<font color='red'>*</font></td> <td><input type="text" name="nom_sap"></td></tr>
						<tr><td>Pr&eacute;nom<font color='red'>*</font></td> <td><input type="text" name="prenom_sap"></td></tr>
						<tr><td>Localit&eacute;<font color='red'>*</font></td> 
							<td>
								<select name="ID_loc"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									$selectLocalite = "SELECT ID_loc, npa_loc, nom_loc FROM tb_localite ORDER BY nom_loc";
									$resultatselectLocalite = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalite);
									
									while ($lineselectlocalite = mysqli_fetch_array($resultatselectLocalite))
									{
										$ID_loc = $lineselectlocalite ["ID_loc"];
										$npa_loc = $lineselectlocalite ["npa_loc"];
										$nom_loc = $lineselectlocalite ["nom_loc"];
									
									echo "<option value=$ID_loc>$nom_loc</option>";
									}
									?>
								</select>
							</td>
						</tr>
						<tr><td>Date de naissance (format si pas Chrome AAAA-MM-JJ)<font color='red'>*</font></td> <td><input type="date" name="datenaissance_sap"></td></tr>
					</table>

			</section><!--FIN de contenu-->
				
				<!--création zone pied de page-->
			<footer>
				<hr></hr>
						<table align='right'>
							<tr>
								<td></td>
								<td></td>
								<td></td>
								<td align="right">
									<input type="submit" value="Ajouter &agrave; ma demande">
									</form>                              
								</td>				
								<td align="right">
									<form method="POST" action="accueil.php">
										<input type="submit" value="Retour &agrave; la page d'accueil">
									</form>
								</td>
							</tr>
						</table>
					<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>