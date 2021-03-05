<?php
include "../connexion.php";	
session_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="../styles/styles_accueil.css" rel="stylesheet" />		
	</head>
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone contenu-->
			<section>
				<h2>Liste des fichiers</h2>
					<hr color="red"></hr>
				<table>
					<tr>
						<td>
							<a href="#detection"><input type='submit' value='D&eacute;tection incendie'></a>
						</td>
						<td>
							<form method="POST" action="../accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr>							
				</table>
				<br><br><br>
				<?php
				if(isset($_SESSION["login"]))
				{
					// requête qui sélectionne tout les fichiers pour le bureau RTA (variable de session = organisation 2)
					$selectfichier = 
						"SELECT ID_fichier, date_fichier, url_fichier, type_fichier, nom_org 
						FROM tb_fichier, tb_organisation
						WHERE ID_org = FK_ID_org_fichier
						AND type_fichier NOT LIKE 'Détection incendie'
						ORDER BY nom_org ";
					$resultatselectFichier = mysqli_query($GLOBALS["___mysqli_ston"], $selectfichier);						
					echo "<table border='1' CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=5 bgcolor='#585858' style=color:white height=40><b>Liste des fichiers li&eacute;s aux organisations</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date t&eacute;l&eacute;chargement</th>";
					echo "<th>Nom du fichier</th>";
					echo "<th>Organisation</th>";
					echo "<th>Type de fichier</th>";
					echo "<th>Traitement</th>";
					echo "</tr>";							
					// résultat de la requête est placé dans un tableau 
					while ($lineselectFichier = mysqli_fetch_array($resultatselectFichier))
					{
						$ID_fichier = $lineselectFichier ["ID_fichier"];								
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineselectFichier ["date_fichier"]);						
						$annee = explode(" ", $tab[2]);						
						$date_fichier = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];					
						$url_fichier = $lineselectFichier ["url_fichier"];
						$nom_org = $lineselectFichier ["nom_org"];
						$type_fichier = $lineselectFichier ["type_fichier"];							
						echo "<tr>";
						echo "<td>$date_fichier</td>";
						echo '<td><a href="telechargement/'.$url_fichier.'"target="_blank">'.$url_fichier.'</a></td>'; // href permet de faire référence au fichier stocké sur le serveur à l'endroit fichier/telechargement/
						echo "<td>$nom_org</td>";							
						echo "<td>$type_fichier</td>";
						echo "<form method='POST' action='supprimer_fichier.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_fichier_supprimer' value='$ID_fichier'>"; // champ caché permettant de récupérer l'ID du fichier à supprimer
						echo "</form>";
						echo "</tr>";
					}						
					echo "</table>";			
					echo "<br><hr color='red'></hr>";
					// DETECTION INCENDIE
					$selectfichier = 
						"SELECT ID_fichier, date_fichier, url_fichier, type_fichier, nom_org 
						FROM tb_fichier, tb_organisation
						WHERE ID_org = FK_ID_org_fichier
						AND type_fichier LIKE 'Détection incendie'
						ORDER BY date_fichier DESC ";
					$resultatselectFichier = mysqli_query($GLOBALS["___mysqli_ston"], $selectfichier);					
					echo "<br><h3 id='detection'>D&eacute;tection incendie</h3><br>";
					echo "<table border='1' CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=4 bgcolor='#585858' style=color:white height=40><b>Liste des dossiers de d&eacute;tection incendie</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date t&eacute;l&eacute;chargement</th>";
					echo "<th>Nom du fichier</th>";
					echo "<th>Organisation</th>";
					echo "<th>Traitement</th>";
					echo "</tr>";							
					// résultat de la requête est placé dans un tableau 
					while ($lineselectFichier = mysqli_fetch_array($resultatselectFichier))
					{
						$ID_fichier = $lineselectFichier ["ID_fichier"];
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineselectFichier ["date_fichier"]);						
						$annee = explode(" ", $tab[2]);						
						$date_fichier = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];							
						$url_fichier = $lineselectFichier ["url_fichier"];
						$nom_org = $lineselectFichier ["nom_org"];
						$type_fichier = $lineselectFichier ["type_fichier"];							
						echo "<tr>";
						echo "<td>$date_fichier</td>";
						echo '<td><a href="telechargement/'.$url_fichier.'" target="_blank">'.$url_fichier.'</a></td>'; // href permet de faire référence au fichier stocké sur le serveur à l'endroit fichier/telechargement/
						echo "<td>$nom_org</td>";
						echo "<form method='POST' action='supprimer_fichier.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_fichier_supprimer' value='$ID_fichier'>"; // champ caché permettant de récupérer l'ID du fichier à supprimer
						echo "</form>";
						echo "</tr>";
					}						
					echo "</table>";				
					echo "<br><br>";
				}
				else
				{
					header("location: erreur.php");
					exit;
				}
				?>						
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<hr color="red"></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>					
						<td align="right"><form method="POST" action="../accueil.php">
						<input type="submit" value="Retour &agrave; la page d'accueil">
					</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>





