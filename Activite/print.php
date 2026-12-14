<?php
	include('../variables.php');
	
	setlocale(LC_TIME, 'fr_FR.utf8', 'fra');
	$bdd = new PDO($dsn, $user, $password);
	$id = $_GET['Id'];
	$activite = $bdd->query("SELECT tblActivites.actNom,tblActivites.actLieu,tblActivites.actTheme,
  Responsable.conNom as responsableN ,  Responsable.conPrenom as responsableP ,
  CoResponsable.conNom as  coResponsableN,CoResponsable.conPrenom as  coResponsableP,
  infirmier.conNom as infirmierN, infirmier.conPrenom as infirmierP,
  Cuisinier.conNom as cuisinierN, Cuisinier.conPrenom as cuisinierP,
   actDebut, actDec, Responsable.conTel1 as telephone, actType
FROM tblActivites
  LEFT JOIN tblContact as Responsable on actResponsable = Responsable.conId
  LEFT JOIN tblContact as CoResponsable on actCoResponsable = CoResponsable.conId
  LEFT JOIN tblContact as Cuisinier on actCuisiniere = Cuisinier.conId
  LEFT JOIN tblContact as infirmier on actInfirmier = infirmier.conId
WHERE actId = '$id' ");
	$activite = $activite->fetch();
	
	
	$desActivite = $bdd->query("SELECT * FROM tblActivites
 LEFT JOIN tblTypeActivite on actType = tActId WHERE actId = $id");
	$desActivite = $desActivite->fetch();
	
	$participant = $bdd->query("SELECT
acc.conNom as accN, acc.conPrenom as accP,
part.conNom as partN, part.conPrenom as partP,
doub.conNom as doubN, doub.conPrenom as doubP FROM tblParticipants
  LEFT JOIN tblContact as acc on conIdA = acc.conId
  LEFT JOIN tblContact as part on conIdP = part.conId
  LEFT JOIN tblContact as doub on conIdD = doub.conId where actId =$id");
	
	
	$aller1 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 1 and feuAller = 0 ORDER BY feuOrdre ASC");
	$aller2 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 2 and feuAller = 0 ORDER BY feuOrdre ASC");
	$aller3 = $bdd->query("SELECT * FROM tblAloFeuilleRout where  actId = $id and busId = 3 and feuAller = 0 ORDER BY feuOrdre ASC");
	$aller4 = $bdd->query("SELECT * FROM tblAloFeuilleRout where  actId = $id and busId = 4 and feuAller = 0 ORDER BY feuOrdre ASC");
	
	$retour1 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 1 and feuAller = 1 ORDER BY feuOrdre ASC");
	$retour2 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 2 and feuAller = 1 ORDER BY feuOrdre ASC");
	$retour3 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 3 and feuAller = 1 ORDER BY feuOrdre ASC");
	$retour4 = $bdd->query("SELECT * FROM tblAloFeuilleRout where actId = $id and busId = 4 and feuAller = 1 ORDER BY feuOrdre ASC");
	
	$Chauffeuraller1 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 1 and feuAller = 0  ");
	$Chauffeuraller1 = $Chauffeuraller1->fetch();
	$Chauffeuraller2 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 2 and feuAller = 0  ");
	$Chauffeuraller2 = $Chauffeuraller2->fetch();
	$Chauffeuraller3 = $bdd->query("SELECT * FROM tblchauffeur where  actId = $id and busId = 3 and feuAller = 0 ");
	$Chauffeuraller3 = $Chauffeuraller3->fetch();
	$Chauffeuraller4 = $bdd->query("SELECT * FROM tblchauffeur where  actId = $id and busId = 4 and feuAller = 0 ");
	$Chauffeuraller4 = $Chauffeuraller4->fetch();
	
	
	$Chauffeurretou1 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 1 and feuAller = 1   ");
	$Chauffeurretou1 = $Chauffeurretou1->fetch();
	$Chauffeurretou2 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 2 and feuAller = 1 ");
	$Chauffeurretou2 = $Chauffeurretou2->fetch();
	$Chauffeurretou3 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 3 and feuAller = 1 ");
	$Chauffeurretou3 = $Chauffeurretou3->fetch();
	$Chauffeurretou4 = $bdd->query("SELECT * FROM tblchauffeur where actId = $id and busId = 4 and feuAller = 1 ");
	$Chauffeurretou4 = $Chauffeurretou4->fetch();
	
	use Spipu\Html2Pdf\Html2Pdf;
	
	ob_start();
?>
	<style>
		* {
			
			margin: 0;
			padding: 0;
			color: #000;
			font-family: "helvetica", sans-serif;
			font-size: 14px;
		}
		
		table {
			
			margin-top: 10px;
			width: 100%;
			color: #9A0000;
			
		}
		
		td {
			
			padding-left: 1mm;
			vertical-align: top;
			text-align: left;
			
		}
		
		th {
			
			padding-left: 2mm;
			vertical-align: top;
			text-align: left;
			font-style: normal;
			font-weight: bold;
			
		}
		
		.footer td {
			vertical-align: bottom
		}
		
		h2 {
			background-color: #00AA00;
			color: #fff;
			margin-top: 10mm;
			width: 25mm;
			font-size: 14px;
		}
		
		h1 {
			
			
			font-size: 28px;
		}
		
		.footer td {
			border: 0;
		}
		
		.paire {
			
			background-color: #FFE4C4;
		}
		
		.impaire {
			
			background-color: #DEB887;
		}
		
		.affichage {
			margin-left: 2mm;
			width: 100%;
			
		}
		
		.affichage td {
			padding-left: 2mm;
		}
		
		.affichage th {
			padding-left: 2mm;
		}
		
		.footer {
			border-top: solid 1px;
		}
		
		p {
			padding-top: -3mm;
			padding-left: 2mm;
			padding-bottom: -3mm;
			margin: 0;
		}

	</style>

	<page backtop="10mm" backleft="5mm" backright="10mm">
		<page_header>
			<table style="margin-top: -2mm">
				<tr>
					<td rowspan="2" style=" width:90mm; margin-left: 10mm; border: 0; vertical-align: top;  padding: 0">
						<?php
							if ($desActivite['tActId'] == 4) // logo La Parantese
							{
								?>
								<img style="height:20mm;margin-left: 2mm" src="../img/logoParentheseAdresse.jpg" alt="">
							<?php } else // logo Cerebral
							{ ?>
								<img style="height:20mm;margin-left: 2mm" src="../img/logoAdresse.jpg" alt="">
							<?php }
						
						?>

					</td>
					<td style="text-align: right;width:95mm;  border: 0; vertical-align: middle"> <?php
							$debut = new DateTime($desActivite['actDebut']);
							$fin   = new DateTime($desActivite['actFin']);

							$titre = htmlspecialchars($desActivite['tActNom'] . ' ' . $desActivite['actNom']);

							if ($debut->format('Y-m-d') === $fin->format('Y-m-d')) { // during one day
								
								$periode = 'du ' . formaterDateFr($desActivite['actDebut']);
							} elseif ($debut->format('Y-m') === $fin->format('Y-m')) { // in the same month
								$periode = 'du ' . formaterDateFr($desActivite['actDebut'], 'd') . ' au ' . formaterDateFr($desActivite['actFin']);
							} else { // in different month
								$periode = 'du ' . formaterDateFr($desActivite['actDebut']) . ' au ' . formaterDateFr($desActivite['actFin']);
							}
							echo '<strong>' . $titre . ' ' . $periode . '</strong>';




							/*
							if(formaterDateFr($desActivite['actDebut'], 'm'	) === formaterDateFr($desActivite['actFin'], 'm')){		
								$Date1 = formaterDateFr($desActivite['actDebut'], 'd');
							}else{
								$Date1 = formaterDateFr($desActivite['actDebut']);		
							}
							$Date2 = formaterDateFr($desActivite['actFin']);

							if ($Date1 != $Date2) {		
								echo '<strong>' . $desActivite['tActNom'] . ' ' . $desActivite['actNom'] . ' du ' . ($Date1) . ' au ' . ($Date2) . '</strong>';
							} else {
								echo '<strong>' . $desActivite['tActNom'] . ' ' . $desActivite['actNom'] . ' du ' . ($Date2) . '</strong>';
								
							} */
						?> </td>
				</tr>
				<tr>
					<td style="border-top:solid 1px; text-align: right; vertical-align: middle ">
						Sion, le <?php echo date('d.m.Y'); ?>
					</td>

				</tr>
			</table>
		</page_header>

		<div style="margin-top: 55mm; text-align: justify">
			<?php if (file_exists("img/$id-photo1.jpg")) {
				?>
				<img style="max-height: 55mm; max-width:  80mm; float: left; margin-right: 3mm;margin-bottom: 3mm; margin-left: 2mm"
				     src="img/<? echo $id ?>-photo1.jpg">
			<?php } ?>
			
			<?php echo nl2br($activite['actDec']) ?>
			<p style="text-align: right; margin-top: 5mm">
				
				<?php if ($desActivite['tActId'] == 4) // signature La Parantese
				{ ?>
					Amicalement, <?php echo $activite['responsableP'] ?>
				<?php } else // signature Cerebral
				{
					if(!$activite['coResponsableP']){ 
						echo "Amicalement, ".$activite['responsableP']; 
					}else{ 
						echo "Amicalement, ".$activite['responsableP'] . ' et ' . $activite['coResponsableP']; 
					}
				}	
				?>
			</p>
			<p style="padding-top: 20px;">
				<?php
					// Le contact factice "vide" sert de valeur "aucun" : on ne l'affiche pas
					$infirmier = trim($activite['infirmierP'] . ' ' . $activite['infirmierN']);
					$cuisinier = trim($activite['cuisinierP'] . ' ' . $activite['cuisinierN']);
					if (strcasecmp($infirmier, 'vide') == 0) $infirmier = '';
					if (strcasecmp($cuisinier, 'vide') == 0) $cuisinier = '';

					if ($infirmier != '') {
						echo '<strong>Responsable de soins ' . $infirmier . '</strong>';
					}

					if ($cuisinier != '') {
						if ($infirmier != '') echo "<br>";
						echo '<strong>Responsable de cuisine ' . $cuisinier . '</strong>';
					}
				?>

			</p>

		</div>

		<table style="margin-top: 10mm">
			<tr>
				<th style=" padding-bottom: 3mm; width: 37.5%;"><strong style="font-size: 4mm">Participants</strong>
				</th>
				<th style=" padding-bottom: 3mm; font-size: 25mm ; width: 37.5%;">
					<strong style="font-size: 4mm">Accompagnants</strong></th>
				<th style=" padding-bottom: 3mm; font-size: 25mm ; width: 25%;">
					<strong style="font-size: 4mm">Doublure(s)</strong></th>
			</tr>
			<?php
				$numero = 1;
				while ($row = $participant->fetch()) {
					?>
					<tr>
						<td style="width: 37.5%; border-bottom: dotted #00AA33; padding-bottom: 1mm; padding-top: 1mm"><?php echo $numero . '. ' . $row['partN'] . ' ' . $row['partP'] ?></td>
						<td style="width: 37.5%; border-bottom: dotted #00AA33; padding-bottom: 1mm; padding-top: 1mm"><?php echo $numero . '. ' . $row['accN'] . ' ' . $row['accP'] ?></td>
						<td style="width: 25%; border-bottom: dotted #00AA33; padding-bottom: 1mm; padding-top: 1mm"><?php echo $row['doubN'] . ' ' . $row['doubP'] ?></td>
					</tr>
					<?php $numero++;
				} ?>
		</table>
		<page_footer>
			
			<?php
				if ($desActivite['tActId'] == 4) // footer la parantese
				{
					include '../footerPrintPar.php';
				} else // footer cerebrale
				{
					
					include '../footerPrint.php';
				}
			
			?>

		</page_footer>


	</page>
	<page backtop="0mm" backleft="5mm" backright="10mm">
		<h1 style="text-align: center">Feuille de route </h1>
		<p style="margin-top: 5mm; text-align: center">
			<strong>
				Afin de faciliter le respect des horaires,
				nous vous prions de bien vouloir être prêts sur le lieu de rendez-vous.
				Merci à tous de votre compréhension. 
			</strong>
		</p>
		<h1 style="font-size: 19px; margin-top: 5mm">Aller - <?php echo formaterDateFr($desActivite['actDebut']) ?></h1>
		<table>
			<tr>
				<td><strong style="font-size: 4mm;">
					<?= isset($Chauffeuraller1['busIdNom']) && isset($bus[$Chauffeuraller1['busIdNom']]) ? $bus[$Chauffeuraller1['busIdNom']] : '' ?>
				</strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeuraller1['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right"><strong><?php echo $Chauffeuraller1['chauAide'] ?? '' ?></strong></td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			<?php while ($depA = $aller1->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $depA['feuLieu'] ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $depA['feuPart'] ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $depA['feuAcc'] ?></td>
				</tr>
			<? } ?>
			<tr>
				<td style="height: 2mm"></td>
			</tr>

			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeuraller2['busIdNom']) && isset($bus[$Chauffeuraller2['busIdNom']]) ? $bus[$Chauffeuraller2['busIdNom']] : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeuraller2['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right"><strong><?php echo $Chauffeuraller2['chauAide'] ?? '' ?></strong></td>
			</tr>

			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			<?php while ($depB = $aller2->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $depB['feuLieu'] ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $depB['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $depB['feuAcc'] ?? '' ?></td>
				</tr>
			<? } ?>
			<tr>
				<td colspan="3" style="height: 2mm"></td>
			</tr>
			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeuraller3['busIdNom']) && isset($bus[$Chauffeuraller3['busIdNom']]) ? $bus[$Chauffeuraller3['busIdNom']] : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeuraller3['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right"><strong><?php echo $Chauffeuraller3['chauAide'] ?? '' ?></strong></td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			
			<?php while ($depC = $aller3->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $depC['feuLieu'] ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $depC['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $depC['feuAcc'] ?? ''  ?></td>
				</tr>
			<? } ?>
			<tr>
				<td colspan="4" style="height: 2mm"></td>
			</tr>

			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeuraller4['busIdNom']) && isset($bus[$Chauffeuraller4['busIdNom']]) ? $bus[$Chauffeuraller4['busIdNom']] : ''  ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeuraller4['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right"><strong><?php echo $Chauffeuraller4['chauAide'] ?? '' ?></strong></td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			<tr>
				<td><strong></strong></td>

			</tr>
			<?php while ($depD = $aller4->fetch()) { ?>
				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 58mm"
					    colspan="2"><?php echo $depD['feuLieu'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 57mm"><?php echo $depD['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 57mm"><?php echo $depD['feuAcc'] ?? '' ?></td>
				</tr>
			<? } ?>
		</table>
		<h1 style="font-size: 19px; margin-top: 1mm">Retour - <?php echo formaterDateFr($desActivite['actFin']) ?></h1>
		<table>

			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeurretou1['busIdNom']) && isset($bus[$Chauffeurretou1['busIdNom']]) ? $bus[$Chauffeurretou1['busIdNom']]  : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeurretou1['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right">
					<strong><?php echo $Chauffeurretou1['chauAide'] ?? '' ?></strong>
				</td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			
			<?php while ($retA = $retour1->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $retA['feuLieu'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $retA['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $retA['feuAcc'] ?? '' ?></td>
				</tr>
			<? } ?>
			<tr>
				<td style="height: 2mm"></td>
			</tr>

			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeurretou2['busIdNom']) && isset($bus[$Chauffeurretou2['busIdNom']]) ? $bus[$Chauffeurretou2['busIdNom']] : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeurretou2['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right">
					<strong><?php echo $Chauffeurretou2['chauAide'] ?? ''  ?></strong>
				</td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			
			<?php while ($retB = $retour2->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $retB['feuLieu'] ?? ''  ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $retB['feuPart'] ?? ''  ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $retB['feuAcc'] ?? ''  ?></td>
				</tr>
			<? } ?>
			<tr>
				<td style="height: 2mm"></td>
			</tr>

			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeurretou3['busIdNom']) && isset($bus[$Chauffeurretou3['busIdNom']]) ? $bus[$Chauffeurretou3['busIdNom']] : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeurretou3['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right">
					<strong><?php echo $Chauffeurretou3['chauAide'] ?? '' ?></strong>
				</td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			
			<?php while ($retC = $retour3->fetch()) { ?>

				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $retC['feuLieu'] ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $retC['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $retC['feuAcc'] ?? '' ?></td>
				</tr>
			<? } ?>
			<tr>
				<td style="height: 2mm"></td>
			</tr>
			<tr>
				<td><strong style="font-size: 4mm;"><?= isset($Chauffeurretou4['busIdNom']) && isset($bus[$Chauffeurretou4['busIdNom']]) ? $bus[$Chauffeurretou4['busIdNom']] : '' ?></strong></td>
				<td colspan="2"><strong>Conducteur
						: <?php echo $Chauffeurretou4['chauPrinc'] ?? '' ?>  </strong>
				</td>
				<td style="text-align: right">
					<strong><?php echo $Chauffeurretou4['chauAide'] ?? '' ?></strong>
				</td>
			</tr>
			<tr>
				<th style="background-color:#999999; border: solid; width: 56mm" colspan="2">Rendez-vous</th>
				<th style="background-color:#999999; border: solid; width: 56mm">Participants</th>
				<th style="background-color:#999999; border:solid; width: 56mm">Accompagnants</th>
			</tr>
			<tr>
				<td><strong></strong></td>
			</tr>
			<?php while ($retD = $retour4->fetch()) { ?>
				<tr>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"
					    colspan="2"><?php echo $retD['feuLieu'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; width: 56mm"><?php echo $retD['feuPart'] ?? '' ?></td>
					<td style="border-bottom: dotted; border-left: solid; border-right: solid; width: 56mm"><?php echo $retD['feuAcc'] ?? '' ?></td>
				</tr>
			<?php } ?>

		</table>
		<p style="text-align: center; margin-top: 5mm">Si un rendez-vous ne vous convient pas,<br> n'hésitez pas à
			m'appeler
			<?
				if ($desActivite['tActId'] == 4) echo " au +41 79 296 93 97"; // numero La Parantese
				else echo "au bureau +41 27 346 70 44 ou au " . ' ' . $activite['telephone']; // numero Cerebral
			?>
		</p>


	</page>


<?php
	
	try {
		$content = ob_get_clean();
		require _('../vendor/autoload.php');
		$family = 'coucou';
		$style = 'regular';
		$file = '../vendor/tecnickcom/tcpdf/fonts/helvetica.php';
		$pdf = new HTML2PDF('P', 'A4', 'fr');
		$pdf->pdf->SetDisplayMode('fullwidth', 'tworight');
		
		$pdf->writeHTML($content);
		
		$pdf->addFont($family, $style, $file);
		ob_get_clean();
		$pdf->output('feuilleDeRoute.pdf');
	} catch (\Spipu\Html2Pdf\Exception\Html2PdfException $e) {
		die($e);
	};
