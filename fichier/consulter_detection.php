<?php
	session_start();
	include "../connexion.php";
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
				<h2>Liste des dossiers de détection incendie</h2>
					<hr color="red"></hr>
							<table align='right'><tr>
								<td></td>
								<td></td>
								<td></td>					
								<td align="right"><form method="POST" action="../accueil.php">
								<input type="submit" value="Retour &agrave; la page d'accueil">
							</form></td>
						</tr></table>					
				<br><br><br>
				<?php
				if(isset($_SESSION["login"]))
				{
					// requête qui sélectionne les fichiers correspondants à l'organisation loguée (variable de session)
					$selectfichier = 
						"SELECT date_fichier, url_fichier, type_fichier 
						FROM tb_fichier 
						WHERE FK_ID_org_fichier = ". $_SESSION["ID_org"]." 
						AND type_fichier LIKE 'Détection incendie'
						ORDER BY date_fichier DESC ";
					$resultatselectFichier = mysqli_query($GLOBALS["___mysqli_ston"], $selectfichier);						
					echo "<table border='1' CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=3 bgcolor='#585858' style=color:white height=40><b>Liste des fichiers</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date t&eacute;l&eacute;chargement</th>";
					echo "<th>Nom du fichier</th>";
					echo "<th>Type de fichier</th>";
					echo "</tr>";							
					// résultat de la requête est placé dans un tableau 
					while ($lineselectFichier = mysqli_fetch_array($resultatselectFichier))
					{
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineselectFichier ["date_fichier"]);						
						$annee = explode(" ", $tab[2]);						
						$date_fichier = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];							
						$url_fichier = $lineselectFichier ["url_fichier"];
						$type_fichier = $lineselectFichier ["type_fichier"];							
						echo "<tr>";
						echo "<td>$date_fichier</td>";
						echo '<td><a href="telechargement/'.$url_fichier.'" target="_blank">'.$url_fichier.'</a></td>'; // href permet de faire référence au fichier stocké sur le serveur à l'endroit fichier/telechargement/
						echo "<td>$type_fichier</td>";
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





