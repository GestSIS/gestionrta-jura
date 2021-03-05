<?php
include "connexion.php";
// initialise la session
session_start();
if(isset($_SESSION["login"]))
{	
	// récupération de l'ID de la demande depuis le champs hidden de la page accueil.php : TESTE OK !!!
	$ID_dem = $_POST['ID_dem_visualiser_autredemande'];
	// echo "id autre demande est : $ID_dem"; // testé OK !
	// sélectionner le nom de l'organisation qui a envoyé la demande (quand interface bureau RTA)
	$SelectOrg_dem = "SELECT ID_org, nom_org FROM tb_organisation, tb_demande WHERE FK_ID_org_dem = ID_org AND ID_dem = $ID_dem";
	$resultSelectOrg_dem = mysqli_query($GLOBALS["___mysqli_ston"], $SelectOrg_dem);						
	$lineSelectOrg_dem = mysqli_fetch_array($resultSelectOrg_dem);
	$nom_org_dem = $lineSelectOrg_dem ["nom_org"];
	// echo "org dema : $nom_org_dem"; // testé ok !
	// sélectionner le nom de l'organisation qui est loguée
	$SelectOrganisation = "SELECT nom_org FROM tb_organisation WHERE ID_org = '".$_SESSION["ID_org"]."'";
	$resultSelectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $SelectOrganisation);						
	$lineSelectOrganisation = mysqli_fetch_array($resultSelectOrganisation);
	$nom_org = $lineSelectOrganisation ["nom_org"];
	// echo "nom org :$nom_org "; // testé ok !
	// requête qui sélectionne l'id de l'autre demande 
	$selectAutreDemande = mysqli_query($GLOBALS["___mysqli_ston"], 
			"SELECT nom_genre, ID_dem, date_envoi_dem, date_activation_dem, remarque_dem
			FROM tb_genre_demande, tb_demande
			WHERE ID_genre = FK_ID_genre_dem
			AND ID_dem = $ID_dem");
	$lineSelectAutreDemande = mysqli_fetch_array($selectAutreDemande);
	$nom_genre = $lineSelectAutreDemande ['nom_genre'];
	$ID_dem = $lineSelectAutreDemande ['ID_dem'];
	// permet de découper la chaine date_dem et de changer l'odre d'affichage 
	$tab=explode("-",$lineSelectAutreDemande['date_envoi_dem']);						
	$annee = explode(" ", $tab[2]);						
	$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
	// permet de découper la chaine date_dem et de changer l'odre d'affichage 
	$tab=explode("-",$lineSelectAutreDemande['date_activation_dem']);						
	$annee = explode(" ", $tab[2]);						
	$date_activation_dem = $annee[0].".".$tab[1].".".$tab[0].$annee[1];
	$remarque_dem = $lineSelectAutreDemande ['remarque_dem'];
	// echo "$remarque_dem"; // testé ok !
	$selectLocalite = mysqli_query($GLOBALS["___mysqli_ston"], 
			"SELECT nom_loc
			FROM tb_localite, tb_demande
			WHERE ID_loc = FK_ID_loc_dem
			AND ID_dem = $ID_dem");
	$lineselectLocalite = mysqli_fetch_array($selectLocalite);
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
		<link href="styles/styles_autre.css" rel="stylesheet" />		
	</head>
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone de contenu-->
			<section>
				<h2>Récapitulatif de la demande (autre) envoyée le  
					<?php
						$SelectDate_demande = "SELECT date_envoi_dem FROM tb_demande WHERE ID_dem = $ID_dem";
						$resultSelectDate_demande = mysqli_query($GLOBALS["___mysqli_ston"], $SelectDate_demande);						
						$lineSelectDate_demande = mysqli_fetch_array($resultSelectDate_demande);					
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectDate_demande['date_envoi_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						echo $date_envoi_dem;
					?>
					<br>
					<?php
						if ($nom_org == 'Bureau RTA')
						{
							echo $nom_org_dem;
						}
						else
						{ 
							echo $nom_org;
						}
					?>
				</h2>
				<br>					
					<table border="0">
							<!--<tr><td>Demande envoyée le</td><td><input type='text' name='dem_envoyee' size='68' value='<?php //echo $date_envoi_dem ?>' readonly='readonly'></td></tr>-->
							<tr><td>Genre de demande</td><td><input type='text' name='genre_dem' size='69' value='<?php echo $nom_genre ?>' readonly='readonly'></td></tr>
							<tr><td>Date</td> <td><input type='text' name='date' size='69' value='<?php echo $date_activation_dem ?>' readonly='readonly'></td></tr>
							<tr><td>Localité</td><td><input type='text' name='localite' size='69' value='<?php echo $nom_loc ?>' readonly='readonly'></td></tr>		
							<tr><td></td></tr>
							<tr><td>Description</td> <td><textarea name='description' cols ='53' rows='12' readonly='readonly'><?php echo $remarque_dem ?></textarea></td></tr>
							<tr><td></td></tr>
					</table>				
			</section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr color='red'></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
							<!--<form method="POST" action="pdf/DocumentPDF_DemandeModif.pdf">
							<input type="submit" value="Visualiser ma demande en pdf">
							</form>-->
							<form><INPUT type="button" value="Imprimer" onCLick="window.print()"></form>
						</td>				
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>