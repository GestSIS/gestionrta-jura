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
		$adresse_sap = $_POST['adresse_sap'];
		$ID_loc = $_POST['ID_loc'];
		$datenaissance_sap = $_POST['datenaissance_sap'];
		
			if ($_POST['ID_fonction'] == 'Sapeur')
			{
				$ID_fonction = 5;						
			}
			else
			{
				$ID_fonction = $_POST['ID_fonction'];
			}
			
		//echo "variables sont : nom $nom_sap prénom $prenom_sap ID localité $ID_loc DN $datenaissance_sap fonction $ID_fonction"; // testé ok !!!

		// boucle qui test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($nom_sap == "" || $prenom_sap == "" || $ID_loc == "" || $datenaissance_sap == "") 
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			/*echo"<script language=\"javascript\">";
			echo"alert('un ou plusieurs champs obligatoires ne sont pas remplis !')";
			echo"</script>";*/
			echo "<script type='text/javascript'>";
			echo "alert('un ou plusieurs champs obligatoires ne sont pas remplis !');";
			echo "window.location.href='ajouter_sap.php';";
			echo "</script>";
		}
		else
		{					
			// boucle qui insère une nouvelle demande avec le statut "pas envoyé" SI il n'en existe pas et SINON insère le sapeur dans la demande existante // testé ok !!!	 
			if ($_SESSION["ID_dem_pasenvoyee"] == NULL)
			{
				// permet de récupérer les groupes cochés par la méthode POST
				if(isset($_POST['groupe_cocher']))
				{				
					$type_moyen_1 = $_POST['type_moyen_1'];
					$type_moyen_2 = $_POST['type_moyen_2'];
					$type_moyen_3 = $_POST['type_moyen_3'];
					$moyen_alarme_sap_1 = $_POST['moyen_alarme_sap_1'];
					$moyen_alarme_sap_2 = $_POST['moyen_alarme_sap_2'];
					$moyen_alarme_sap_3 = $_POST['moyen_alarme_sap_3'];
										
					if($type_moyen_1 != "(Aucun)" && $moyen_alarme_sap_1 != "" || $type_moyen_2 != "(Aucun)" && $moyen_alarme_sap_2 != "" || $type_moyen_3 != "(Aucun)" && $moyen_alarme_sap_3 != "")
					{
						// requête qui insère une nouvelle demande // testé ok !!!	
						$insertDemande = 
							"INSERT INTO tb_demande (date_dem, date_activation_dem, statut_dem, FK_ID_genre_dem, FK_ID_org_dem) 
							VALUES ('".$maintenant."', '".$maintenant."', '1', 1, '". $_SESSION["ID_org"]."')";
						mysqli_query($GLOBALS["___mysqli_ston"], $insertDemande);					
						
						$ID_nouvelle_dem = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res); // retourne l'ID du dernier champ (demande) inséré dans BD
											
						// requête qui insère le nouveau sapeur // testé ok !!!	
						$insertSapeur_concerne = 
							"INSERT INTO tb_sapeur_concerne (nom_sap, prenom_sap, datenaissance_sap, motif_dem_sap, adresse_sap, FK_ID_dem_sap, FK_ID_loc_sap, FK_ID_fonction_sap) 
							VALUES ('".$nom_sap."', '".$prenom_sap."', '".$datenaissance_sap."', 'A', '".$adresse_sap."', '".$ID_nouvelle_dem."', '".$ID_loc."', '".$ID_fonction."')";
						mysqli_query($GLOBALS["___mysqli_ston"], $insertSapeur_concerne);
						$ID_nouveau_sap = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res); // retourne l'ID du dernier champ (sapeur) inséré dans BD

						// Boucle permettant de récupérer les ID des groupes cochés par l'utilisateur et d'insérer dans BD
						foreach ($_POST['groupe_cocher'] as $ID_groupe_selectionne)	
						{
							//echo "AAA$ID_groupe_selectionne";
							// echo " groupe : $ID_groupe_selectionne";
							$insertAssignerGroupe = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO tb_assigner (FK_ID_sp_assigner, FK_ID_groupe_assigner) VALUES ('".$ID_nouveau_sap."', '".$ID_groupe_selectionne."')");	
						}
					
						// Boucle et requête qui insère les différents moyens // testé ok !!!	
						for($i=1;$i<=3;$i++)
						{
							$type_moyen = $_POST['type_moyen_'.$i];
							$moyen_alarme_sap = $_POST['moyen_alarme_sap_'.$i];
							
							if($type_moyen != "(Aucun)" && $moyen_alarme_sap != "")
							{							
							$insertMoyen = 
								"INSERT INTO tb_moyen_alarme (type_moyen, numero_moyen, FK_ID_sap_moyen) 
								VALUES ('".$type_moyen."', '".$moyen_alarme_sap."', '".$ID_nouveau_sap."')";
							mysqli_query($GLOBALS["___mysqli_ston"], $insertMoyen);	
							}
						}
					}
					else
					{
						/*echo"<script language=\"javascript\">";
						echo"alert('Vous devez indiquer au moins un moyen d alarme (type et numéro) !')";
						echo"</script>";*/
						echo "<script type='text/javascript'>";
						echo "alert('Dans la rubrique Moyen d alarme, vous devez indiquer type et numéro !');";
						echo "window.location.href='ajouter_sap.php';";
						echo "</script>";
					}
					mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
				}
				else
				{
					/*echo"<script language=\"javascript\">";
					echo"alert('Vous devez cocher au moins un groupe !')";
					echo"</script>";*/				
					echo "<script type='text/javascript'>";
					echo "alert('Vous devez cocher au moins un groupe !');";
					echo "window.location.href='ajouter_sap.php';";
					echo "</script>";
				}
			}
			else
			{
				// permet de récupérer les groupes cochés par la méthode POST
				if(isset($_POST['groupe_cocher']))
				{												
					$type_moyen_1 = $_POST['type_moyen_1'];
					$type_moyen_2 = $_POST['type_moyen_2'];
					$type_moyen_3 = $_POST['type_moyen_3'];
					$moyen_alarme_sap_1 = $_POST['moyen_alarme_sap_1'];
					$moyen_alarme_sap_2 = $_POST['moyen_alarme_sap_2'];
					$moyen_alarme_sap_3 = $_POST['moyen_alarme_sap_3'];
										
					if($type_moyen_1 != "(Aucun)" && $moyen_alarme_sap_1 != "" || $type_moyen_2 != "(Aucun)" && $moyen_alarme_sap_2 != "" || $type_moyen_3 != "(Aucun)" && $moyen_alarme_sap_3 != "")
					{
						// requête qui insère le nouveau sapeur // testé ok !!!	
						$insertSapeur_concerne = 
							"INSERT INTO tb_sapeur_concerne (nom_sap, prenom_sap, datenaissance_sap, motif_dem_sap, adresse_sap, FK_ID_dem_sap, FK_ID_loc_sap, FK_ID_fonction_sap) 
							VALUES ('".$nom_sap."', '".$prenom_sap."', '".$datenaissance_sap."', 'A', '".$adresse_sap."', '".$_SESSION["ID_dem_pasenvoyee"]."', '".$ID_loc."', '".$ID_fonction."')";
						mysqli_query($GLOBALS["___mysqli_ston"], $insertSapeur_concerne);
						
						$ID_nouveau_sap = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res); // retourne l'ID du dernier champ (sapeur) inséré dans BD

						// Boucle permettant de récupérer les ID des groupes cochés par l'utilisateur et d'insérer dans BD
						foreach ($_POST['groupe_cocher'] as $ID_groupe_selectionne)	
						{
							//echo "AAA$ID_groupe_selectionne";
							// echo " groupe : $ID_groupe_selectionne";
							$insertAssignerGroupe = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO tb_assigner (FK_ID_sp_assigner, FK_ID_groupe_assigner) VALUES ('".$ID_nouveau_sap."', '".$ID_groupe_selectionne."')");	
						}
					
						// Boucle et requête qui insère les différents moyens // testé ok !!!	
						for($i=1;$i<=3;$i++)
						{
							$type_moyen = $_POST['type_moyen_'.$i];
							$moyen_alarme_sap = $_POST['moyen_alarme_sap_'.$i];
							
							if($type_moyen != "(Aucun)" && $moyen_alarme_sap != "")
							{							
							$insertMoyen = 
								"INSERT INTO tb_moyen_alarme (type_moyen, numero_moyen, FK_ID_sap_moyen) 
								VALUES ('".$type_moyen."', '".$moyen_alarme_sap."', '".$ID_nouveau_sap."')";
							mysqli_query($GLOBALS["___mysqli_ston"], $insertMoyen);	
							}							
						}
					}
					else
					{
						/*echo"<script language=\"javascript\">";
						echo"alert('Vous devez indiquer au moins un moyen d alarme (type et numéro) !')";
						echo"</script>";*/
						echo "<script type='text/javascript'>";
						echo "alert('Dans la rubrique Moyen d alarme, vous devez indiquer type et numéro !');";
						echo "window.location.href='ajouter_sap.php';";
						echo "</script>";
					}
					mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
				}
				else
				{
					/*echo"<script language=\"javascript\">";
					echo"alert('Vous devez cocher au moins un groupe !')";
					echo"</script>";*/
					echo "<script type='text/javascript'>";
					echo "alert('Vous devez cocher au moins un groupe !');";
					echo "window.location.href='ajouter_sap.php';";
					echo "</script>";
				}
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
				<h2>Ajout d'une nouvelle ressource</h2>
				<hr></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br><br>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="ajouter_sap.php?ajouter">
					<table border="0">	
						<tr><td>Nom<font color='red'>*</font></td> <td><input type="text" name="nom_sap"></td></tr>
						<tr><td>Pr&eacute;nom<font color='red'>*</font></td> <td><input type="text" name="prenom_sap"></td></tr>
						<tr><td>Adresse (rue et no)</td> <td><input type="text" name="adresse_sap"></td></tr>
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
					<hr></hr>
					<h3>Moyen d'alarme</h3>
					<br>
					<table border="0">							
					<tr>
							<td><select name="type_moyen_1">
								<option>(Aucun)</option>
								<option>Mobile</option>
								<option>Priv&eacute;</option>
								<option>Prof.</option>
							</select></td> 
							<td><input type="text" name="moyen_alarme_sap_1"></td>
						</tr>
                        <tr>
							<td><select name="type_moyen_2">
								<option>(Aucun)</option>
								<option>Mobile</option>
								<option>Priv&eacute;</option>
								<option>Prof.</option>
							</select></td> 
							<td><input type="text" name="moyen_alarme_sap_2"></td>
						</tr>
                        <tr>
							<td><select name="type_moyen_3">
								<option>(Aucun)</option>
								<option>Mobile</option>
								<option>Priv&eacute;</option>
								<option>Prof.</option>
							</select></td> 
							<td><input type="text" name="moyen_alarme_sap_3"></td>
						</tr>                     
					</table>					
					<hr></hr>
					<h3>Fonction</h3>
					<br>
					<table border="0">	
						<tr><td>Fonction principale</td> 
							<td>
								<select name="ID_fonction"><option value='5'>Sapeur</option>
									<?php
									$selectFonction = "SELECT ID_fonction, nom_fonction FROM tb_fonction WHERE ID_fonction != 5 AND ID_fonction != 0 ORDER BY nom_fonction";
									$resultatselectFonction = mysqli_query($GLOBALS["___mysqli_ston"], $selectFonction);
									
									while ($lineselectFonction = mysqli_fetch_array($resultatselectFonction))
									{
										$ID_fonction = $lineselectFonction ["ID_fonction"];
										$nom_fonction = $lineselectFonction ["nom_fonction"];
									
									// l'ID de la fonction est récupéré de manière caché
									echo "<option value=$ID_fonction>$nom_fonction</option>";
									}
									?>
								</select>
							</td>
						</tr>
					</table>					
					<hr></hr>
					<h3>Assignation</h3>
					<br>
						<table border="1">	
							<tr>
								<th>Groupes</th>
							</tr>	
							<?php
							
							$selectGroupe = 
								"SELECT ID_groupe, nom_groupe, FK_ID_groupe_posseder 
								FROM tb_groupe, tb_posseder 
								WHERE ID_groupe = FK_ID_groupe_posseder 
								AND FK_ID_org_posseder = '".$_SESSION["ID_org"]."' 
								ORDER BY nom_groupe";
							$resultatselectGroupe = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupe);
											
							while ($lineselectGroupe = mysqli_fetch_array($resultatselectGroupe))
								{
									$ID_groupe = $lineselectGroupe ["ID_groupe"];
									$nom_groupe = $lineselectGroupe ["nom_groupe"];
											
								echo "<tr>";
								echo "<td>";
								// les ID des groupes sélectionnés dans les checkbox sont récupérés sous forme de tableau []
								echo "<input type='checkbox' name='groupe_cocher[]' value='$ID_groupe'>$nom_groupe";
								
								echo "</td>";
								echo "</tr>";
								}
							?>							
						</table>					
					<!-- <hr></hr>
					<h3>Autres informations</h3>
					<br>
					<table border="0">	
						<tr><td>Ce sapeur est-il d&eacute;ja incorpor&eacute; dans un autre SIS</td>
							<td>Oui <input type='checkbox' name='autreSIS_oui' value='Oui'>Non <input type='checkbox' name='autreSIS_non' value='Non'></td>
						</tr>					
						<tr><td>Si oui, lequel ?</td>
							<td>
								<select name="organisation"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									/*$selectOrganisation = "SELECT ID_org, nom_org FROM tb_organisation ORDER BY nom_org";
									$resultatselectOrganisation = mysql_query ($selectOrganisation);
									
									while ($lineselectOrganisation = mysql_fetch_array ($resultatselectOrganisation))
									{
										$ID_org = $lineselectOrganisation ["ID_groupe"];
										$nom_org = $lineselectOrganisation ["nom_org"];
									
									echo "<option value=$ID_org>$nom_org</option>";
									}*/
									?>
								</select>
							</td>
						</tr>
					</table>-->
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
			</footer><!--FIN de pied de page-->		
		</div>
	</body>
</html>