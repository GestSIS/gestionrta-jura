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
				<h2>Gestion des droits d'acc&egrave;s</h2>
				<hr color='red'></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br><br>
				<?php				
				include "connexion.php";
				session_start();
				if(isset($_SESSION["login"]))
				{
					// requête qui sélectionne tous les accès pour les placer dans un tableau
					$selectAcces = "SELECT ID_acces, nom_org, nom_acces, prenom_acces, remarque_acces FROM tb_acces, tb_organisation WHERE ID_org = FK_ID_org_acces ORDER BY nom_org";
					$resultatSelectAcces = mysqli_query($GLOBALS["___mysqli_ston"], $selectAcces);					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=2 bgcolor='#585858' style=color:white height=40><b>Liste des acc&egrave;s</b>";
					echo "<form method='POST' action='inserer_acces.php'>";
					echo "<td colspan=4 bgcolor='#585858' align='right'><input type='submit' value='Ins&eacute;rer un acc&egrave;s'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Organisation</th>";
					echo "<th>Nom</th>";
					echo "<th>Pr&eacute;nom</th>";
					echo "<th>Remarque</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectAcces = mysqli_fetch_array($resultatSelectAcces))
					{
						$ID_acces = $lineSelectAcces ['ID_acces'];
						$nom_org = $lineSelectAcces ['nom_org'];
						$nom_acces = $lineSelectAcces ['nom_acces'];
						$prenom_acces = $lineSelectAcces ['prenom_acces'];
						$remarque_acces = $lineSelectAcces ['remarque_acces'];						
						echo "<tr>";
						echo "<td>$nom_org</td>";
						echo "<td>$nom_acces</td>";
						echo "<td>$prenom_acces</td>";
						echo "<td>$remarque_acces</td>";
						echo "<form method='POST' action='modifier_acces.php'>";
						echo "<td align='right'><input type='submit' value='Modifier'></td>";
						echo "<input type='hidden' name='ID_acces_modifier' value='$ID_acces'>"; // champ caché permettant de récupérer l'ID de l'accès à modifier
						echo "</form>";
						echo "<form method='POST' action='supprimer_acces.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_acces_supprimer' value='$ID_acces'>"; // champ caché permettant de récupérer l'ID de l'accès à supprimer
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