<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_accueil.css" rel="stylesheet" />		
	</head>	
	<body>		
		<div id="bloc_page">
			<?php include("entete.php"); ?>					
			<!--création zone section-->
			<section>
					<h2>Gestion des tables</h2>
					<hr color='red'></hr>	
				<table>
					<tr>
						<td>
							<a href="#localite"><input type='submit' value='Localit&eacute;'></a>
							<a href="#groupe"><input type='submit' value='Groupe'></a>
							<a href="#fonction"><input type='submit' value='Fonction'></a>
						</td>
						<td>
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr>							
				</table>
				<?php				
				include "connexion.php";
				session_start();
				if(isset($_SESSION["login"]))
				{
				// requêtes qui sélectionnent les informations concernant les différentes tables pour les placer dans un tableau			
				// TABLE LOCALITE					
					$selectLocalites = 
						"SELECT ID_loc, npa_loc, nom_loc, nom_district, nom_org
						FROM tb_localite, tb_district, tb_organisation
						WHERE ID_district = FK_ID_district_loc
						AND ID_org = FK_ID_org_loc
						ORDER BY nom_loc";
					$resultatSelectLocalites = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalites);					
					echo "<br><h3 id='localite'>Table Localit&eacute;</h3><br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=2 bgcolor='#585858' style=color:white height=40><b>Liste des localit&eacute;s</b>";
					echo "<form method='POST' action='inserer_localite.php'>";
					echo "<td colspan=4 bgcolor='#585858' align='right'><input type='submit' value='Ins&eacute;rer une localit&eacute;'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>NPA</th>";
					echo "<th>Localit&eacute;</th>";
					echo "<th>District</th>";
					echo "<th>Organisation</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectLocalites = mysqli_fetch_array($resultatSelectLocalites))
					{
						$ID_loc = $lineSelectLocalites ['ID_loc'];
						$npa_loc = $lineSelectLocalites ['npa_loc'];
						$nom_loc = $lineSelectLocalites ['nom_loc'];
						$nom_district = $lineSelectLocalites ['nom_district'];
						$nom_org = $lineSelectLocalites ['nom_org'];										
						echo "<tr>";
						echo "<td>$npa_loc</td>";
						echo "<td>$nom_loc</td>";
						echo "<td>$nom_district</td>";
						echo "<td>$nom_org</td>";
						echo "<form method='POST' action='modifier_localite.php'>";
						echo "<td align='right'><input type='submit' value='Modifier'></td>";
						echo "<input type='hidden' name='ID_loc_modifier' value='$ID_loc'>"; // champ caché permettant de récupérer l'ID de la localité à modifier
						echo "</form>";
						echo "<form method='POST' action='supprimer_localite.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_loc_supprimer' value='$ID_loc'>"; // champ caché permettant de récupérer l'ID de la localité à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}					
					echo "</table>";					
					echo "<br><hr color='red'></hr>";					
				// TABLE GROUPE					
					$selectGroupes = 
						"SELECT ID_groupe, nom_groupe
						FROM tb_groupe
						WHERE nom_groupe NOT LIKE 'Aucun'
						ORDER BY nom_groupe";
					$resultatSelectGroupes = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupes);					
					echo "<br><h3 id='groupe'>Table Groupe</h3><br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=2 bgcolor='#585858' style=color:white height=40><b>Liste des groupes</b>";
					echo "<form method='POST' action='inserer_groupe.php'>";
					echo "<td colspan=4 bgcolor='#585858' align='right'><input type='submit' value='Ins&eacute;rer un groupe'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectGroupe = mysqli_fetch_array($resultatSelectGroupes))
					{
						$ID_groupe = $lineSelectGroupe ['ID_groupe'];
						$nom_groupe = $lineSelectGroupe ['nom_groupe'];						
						echo "<tr>";
						echo "<td>$nom_groupe</td>";
						echo "<form method='POST' action='modifier_groupe.php'>";
						echo "<td align='right'><input type='submit' value='Modifier'></td>";
						echo "<input type='hidden' name='ID_groupe_modifier' value='$ID_groupe'>"; // champ caché permettant de récupérer l'ID du groupe à modifier
						echo "</form>";
						echo "<form method='POST' action='supprimer_groupe.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_groupe_supprimer' value='$ID_groupe'>"; // champ caché permettant de récupérer l'ID du groupe à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}				
					echo "</table>";					
					echo "<br><hr color='red'></hr>";						
				// TABLE FONCTION					
					$selectFonctions = 
						"SELECT ID_fonction, nom_fonction
						FROM tb_fonction
						WHERE nom_fonction NOT LIKE 'Aucun'
						ORDER BY nom_fonction";
					$resultatSelectFonctions = mysqli_query($GLOBALS["___mysqli_ston"], $selectFonctions);					
					echo "<br><h3 id='fonction'>Table Fonction</h3><br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=2 bgcolor='#585858' style=color:white height=40><b>Liste des fonctions</b>";
					echo "<form method='POST' action='inserer_fonction.php'>";
					echo "<td colspan=4 bgcolor='#585858' align='right'><input type='submit' value='Ins&eacute;rer une fonction'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectFonction = mysqli_fetch_array($resultatSelectFonctions))
					{
						$ID_fonction = $lineSelectFonction ['ID_fonction'];
						$nom_fonction = $lineSelectFonction ['nom_fonction'];						
						echo "<tr>";
						echo "<td>$nom_fonction</td>";
						echo "<form method='POST' action='modifier_fonction.php'>";
						echo "<td align='right'><input type='submit' value='Modifier'></td>";
						echo "<input type='hidden' name='ID_fonction_modifier' value='$ID_fonction'>"; // champ caché permettant de récupérer l'ID de la fonction à modifier
						echo "</form>";
						echo "<form method='POST' action='supprimer_fonction.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_fonction_supprimer' value='$ID_fonction'>"; // champ caché permettant de récupérer l'ID de la fonction à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}					
					echo "</table>";
				}
				else
				{
					header("location: erreur.php");
					exit;
				}
				?>
			</section><!--FIN de section-->
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr color='red'></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>				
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