<?php
include "connexion.php";
session_start();
// récupération de l'ID de l'organisation concernée depuis la page accueil.php
$ID_org = $_SESSION["ID_org"];
// echo "organisation  $ID_org"; // testé ok !
if(isset($_SESSION["login"]))
{
	// Action 'autre_demande.php?envoyer' depuis la page autre_demande.php
	if (isset ($_GET['envoyer']))
	{
		// Variable permettant de récupérer la date et l'heure
		$maintenant=date("Y-m-d H:i:s",time());
		// echo "Nous sommes le $maintenant"; // testé OK !	
		// Récupération de l'ID de l'organisation concernée depuis le champ hidden
		$ID_org = $_POST['ID_org'];
		// echo "org est : $ID_org"; // testé ok !	
		// Variables permettant de récupérer les valeurs insérées par l'utilisateur				
		$ID_genre = $_POST['ID_genre'];
		$date_activation = $_POST['date_activation'];
		$localite = $_POST['ID_loc'];
		// $description = $_POST['description']; // champ remarque de la table tb_demande
		$description=(mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $_POST['description']));
		//$description_modif=str_replace("\r\n","<br />",$description);
		// echo "$description"; // testé ok !
		// echo "id genre : $ID_genre date activation : $date_activation remarque : $description"; //testé OK !
		// boucle qui test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($ID_genre == "" || $date_activation == "" || $description == "") 
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			echo"<script language=\"javascript\">";
			echo"alert('un ou plusieurs champs obligatoires ne sont pas remplis !')";
			echo"</script>";
		}
		else
		{
			// requête qui permet d'insérer une demande autre qu'une demande de modifications. Le statut de la demande est 2 car "envoyé le" - testé OK !
			$insertAutredemande = 
					"INSERT INTO tb_demande (date_dem, date_activation_dem, date_envoi_dem, statut_dem, remarque_dem, FK_ID_genre_dem, FK_ID_org_dem, FK_ID_loc_dem) 
					VALUES ('$maintenant', '$date_activation', '$maintenant', '2', '$description', '$ID_genre', '$ID_org', '$localite')";
			mysqli_query($GLOBALS["___mysqli_ston"], $insertAutredemande);					
			mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');				
			echo "<script type='text/javascript'>";
			echo "alert('Votre demande a bien été envoyée et sera taitée dès que possible par le bureau RTA !');";
			echo "window.location.href='accueil.php';";
			echo "</script>";
		}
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
		<link href="styles/styles_autre.css" rel="stylesheet" />		
	</head>	
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone de contenu-->		
			<section>
				<h2>Autre demande</h2>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="autre_demande.php?envoyer">
					<table border="0">
						<tr><td>Genre de demande<font color='red'>*</font></td> 
							<td>
								<!--liste déroulante proposant les genres de demande et sélectionnée sur aucun-->
								<select name="ID_genre"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									// Requête qui sélectionne tous les genres de demande autre que demande de modifications
									$selectGenredemande = 
										mysqli_query($GLOBALS["___mysqli_ston"], "SELECT ID_genre, nom_genre 
										FROM tb_genre_demande 
										WHERE nom_genre 
										NOT LIKE 'Demande de modifications' 
										ORDER BY nom_genre");									
									while ($lineselectGenredemande = mysqli_fetch_array($selectGenredemande))
									{
										$ID_genre = $lineselectGenredemande ["ID_genre"];
										$nom_genre = $lineselectGenredemande ["nom_genre"];
									
									echo "<option value=$ID_genre>$nom_genre</option>"; // récupération de l'ID du genre de demande de manière cachée
									}
									?>
								</select>
							</td>
						</tr>
						<tr><td>Date (format si pas Chrome AAAA-MM-JJ)<font color='red'>*</font></td> <td><input type="date" name="date_activation"></td></tr>
						<tr><td>Localit&eacute; concern&eacute;e</td> 
							<td>
								<!--liste déroulante proposant les localités et sélectionnée sur aucun-->
								<select name="ID_loc"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									$selectLocalite = 
										mysqli_query($GLOBALS["___mysqli_ston"], "SELECT ID_loc, npa_loc, nom_loc 
										FROM tb_localite ORDER BY nom_loc");									
									while ($lineselectlocalite = mysqli_fetch_array($selectLocalite))
									{
										$ID_loc = $lineselectlocalite ["ID_loc"];
										$npa_loc = $lineselectlocalite ["npa_loc"];
										$nom_loc = $lineselectlocalite ["nom_loc"];									
										echo "<option value=$ID_loc>$nom_loc</option>"; // récupération de l'ID de la localité de manière cachée
									}
									?>
								</select>
							</td>
						</tr>
						<tr><td>Description<font color='red'>*</font></td> <td><textarea name="description" id="description" maxlength="500"></textarea></td></tr>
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
								<!--bouton qui permet d'envoyer la demande-->
								<input type="submit" value="Envoyer ma demande">
								<input type="hidden" name="ID_org" value="<?php echo $ID_org; ?>"> <!--champ caché permettant de récupérer l'ID de l'organisation concernée-->
								</form>
							</td>				
							<td align="right">
								<form method="POST" action="accueil.php">
									<!--bouton qui renvoie sur la page d'accueil-->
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