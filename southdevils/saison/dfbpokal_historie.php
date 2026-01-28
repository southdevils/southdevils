<?php


include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 

	foreach ($_REQUEST as $varname => $value)
	$formVars[$varname] = $value;

	$saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
	$runde = $formVars['runde']; //Welche Liga
	
	$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);								 
	if (mysqli_connect_errno()) 
	{
	  echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	  exit;
	}

	If ($saison == "")
	{$saison = getAktuelleSaison($DBConn1);}
	
	$aktuelleSaison = getAktuelleSaison($DBConn1);
	
	If ($runde == "")
	{$runde = "1";}
	
	If ($wettbewerb == "")
	{$wettbewerb = 'dfb';}
	
	$liga = 0; //da Pokal
	
	$aktuellerSpieltag = getAktuellenSpieltag($saison, $liga, $wettbewerb, $DBConn1);
	if ($aktuellerSpieltag == 0)
	{
		$aktuellerSpieltag = 1; //hier noch letzten Spieltag der Saison ermitteln
	}
	
	$spieltagsanzeige = $aktuellerSpieltag; 
	
	//Spieltagsauswahl holen --> wird von Spieltagen übergeben
	if ($Spieltagsauswahl <> "")
	{
		// aktuellen Spieltag als Auswahl setzen
		$spieltagsanzeige = $Spieltagsauswahl;
	}
?>
	<h2>Saison <?php echo $saison;?></h2>
	<table border="1" class="table" style="width: 100%;">
		<tr id="tr_Col_DBlue">
			<th>Datum</th>
			<th>Zeit</th>
			<th>Heim</th>
			<th>Ausw&auml;rts</th>
			<th>Erg.</th>
			<th>Bem.</th>
			<th>Statistik</th>
		</tr>
		<? 
		$SQL1 = SQL_getSpieltageFromSaisonAndWettbewerb($saison, "DFB", 0);

		if ($stmt1 = $DBConn1->prepare($SQL1)) 
		{
		    $stmt1->execute(); /* execute statement */
		    $stmt1->bind_result($id, $datum, $uhrzeit, $spieltag, $heim_team, $ausw_team, $heim_team_id, $ausw_team_id, $heim_tore, $ausw_tore, $wettbewerb, $bemerkung); /* bind result variables */
		    while ($stmt1->fetch())/* fetch values */ 
		    {
	    	
				//Datum in Zeitstempel wandeln und dann ins korrekte Format umwandeln
				$datum = strtotime($datum);
				$datum= date("d.m.Y", $datum); 
				
				if ($uhrzeit <> "")
				{
					$zeit = strtotime($uhrzeit); // Aktuelle Zeit in Sekunden
					$zeit = getdate($zeit);
					$ZEIT = $zeit['hours'] . ":" ;
					if ($zeit['minutes'] == 0)
					{
						$ZEIT = $ZEIT . $zeit['minutes'] . "0";
					}
					else
					{
						$ZEIT = $ZEIT . $zeit['minutes'];
					}
				}
				else
				{
					$ZEIT = "";
				}		
			
				//sobald ein neuer Spieltag beginnt Blaue Zeile mit oder ohne Tabellenlink einfügen
				if ($Spieltag != $spieltag)
				{
					switch ($spieltag) 
					{
						case 1:
							$Spieltaganzeige = "1. Runde";
							break;
						case 2:
							$Spieltaganzeige = "2. Runde";
							break;
						case 3:
							$Spieltaganzeige = "Achtelfinale";
							break;
						case 4:
							$Spieltaganzeige = "Viertelfinale";
							break;
						case 5:
							$Spieltaganzeige = "Halbfinale";
							break;
						case 6:
							$Spieltaganzeige = "Finale";
							break;
					}
				
		?>	
			<tr>
				<td colspan="7" align="center" id="tr_Col_Blue"><?=$Spieltaganzeige;?></td>
			</tr>
		<?	
				}
				
				if ($heim_tore > $ausw_tore)
				{
					$bgcolorheim = "ID=tr_Col_VLBlue";
					$bgcolorausw = "";
				}
				elseif ($heim_tore < $ausw_tore)
				{
					$bgcolorausw = "ID=tr_Col_VLBlue";
					$bgcolorheim = "";
				}
				else
				{
					$bgcolorheim = "";
					$bgcolorausw = "";
					
				}
		?>	
			<tr>
				<td style="vertical-align: middle; text-align: center;"><?=$datum;?></td>
				<td style="vertical-align: middle; text-align: center;"><?=$ZEIT;?>&nbsp;</td>
				<td style="vertical-align: middle;" <?=$bgcolorheim;?>><?=utf8_encode($heim_team);?></td>
				<td style="vertical-align: middle;" <?=$bgcolorausw;?>><?=utf8_encode($ausw_team);?></td>
				<td style="vertical-align: middle; text-align: center;"><?=$heim_tore;?> : <?=$ausw_tore;?></td>
				<td style="vertical-align: middle; text-align: center;"><?=$bemerkung;?>&nbsp;</td>
				<td style="vertical-align: middle; text-align: center;"><a href="index.php?option=com_content&amp;view=article&amp;id=2710&amp;catid=19&amp;Itemid=105&SpielID=<?=$id;?>&Saison=<?=$Saison;?>&DFB=True"><img src="images/southdevils/icons/info.gif" border="0"></a></td>
				
		<?
				$Spieltag = $spieltag;
			}
		}
		?>	
			</tr>
		</table>
		
		<form action="<?php echo $_SERVER['REQUEST_URI'];?>" method="post">
					<table align="center" style="width: 100%;">
					<tr id="tr_Col_VLBlue">
						<td style="text-align: center;">
							Saison: 
							<select size="1" name="saison">
					<?
							//Dropdownliste fÃ¼llen it allen schon erledigten Spieltagen, die angezeigt werden kÃ¶nnen
							for ($i = 1963; $i <= ($aktuelleSaison); $i++)
							{
								$optiontext = $i;
								if ($i == $saison)
								{
									$selected = "selected";
								}
								else
								{
									$selected = "";
								}
							?>
								<option value="<?=$optiontext;?>" <?=$selected;?>><?=$optiontext;?></option>
							<?
							}

					?>
							</select>
							<input type="hidden" name="liga" value="<?=$liga;?>"/>
							<input type="submit" value="Anzeigen"></input>
						</td>
					</tr>
					</table>	
					</form>
