<?php

include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 

	foreach ($_REQUEST as $varname => $value)
	$formVars[$varname] = $value;
		
	$saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
	$liga = $formVars['liga']; //Welche Liga
	$runde = $formVars['runde']; //Welche Liga
	$Spieltagsauswahl = $formVars["Spieltagsauswahl"]; //Spieltagsauswahl
	$HeimAusw = $formVars["HeimAusw"];	//Anzeige der Heim- oder Auswärts-tabelle
	$teamnamewurden = null;
	$wettbewerb = null;

	$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
	$DBConn2 = new MySQLi($hostname, $username, $password, $databasename);
	$DBConn3 = new MySQLi($hostname, $username, $password, $databasename);
	$DBConn4 = new MySQLi($hostname, $username, $password, $databasename);
	
	if (mysqli_connect_errno()) 
	{
	  echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	  exit;
	}

	$aktuelleSaison = getAktuelleSaison($DBConn1);
	
	If ($saison == "")
	{$saison = getAktuelleSaison($DBConn1);}
		
	If ($liga == "")
	{$liga = 1;}	
	
	If ($runde == "")
	{$runde = "rueck";}
	

    If ($wettbewerb == "")
	{$wettbewerb = 'Liga';}
	
	
	$aktuellerSpieltag = getAktuellenSpieltag($saison, $liga, $wettbewerb, $DBConn1);
	if ($aktuellerSpieltag == 0)
	{
		$aktuellerSpieltag = 1; //hier noch letzten Spieltag der Saison ermitteln
	}
	
	$spieltagsanzeige = $aktuellerSpieltag; 
	
	//Spieltagsauswahl holen --> wird von Spieltagen Ã¼bergeben
	if ($Spieltagsauswahl <> "")
	{
		// aktuellen Spieltag als Auswahl setzen
		$spieltagsanzeige = $Spieltagsauswahl;
	}
	
?>
	<table border="1" class="table" style="width: 100%;">
		<tr id="tr_Col_Black">
			<th>Datum</th>
			<th>Uhrzeit</th>
			<th>Heim</th>
			<th>AuswÃ¤rts</th>
			<th>Erg.</th>
			<th>Statistik</th>
		</tr>
<?php  
	
	//Alle Ligaspiele und Relegationsspiele suchen
 	//$SQL1 = SQL_getSpieltageFromSaisonAndLiga($saison, $liga);
 	$SQL1 = SQL_getSpieltagFromSaisonAndLiga($saison, $liga, $wettbewerb, $spieltagsanzeige);
 	$ZEIT = "";
 	$Extra = "";
	                        
	if ($stmt1 = $DBConn1->prepare($SQL1)) 
	{
	    $stmt1->execute(); /* execute statement */
	    $stmt1->bind_result($id, $datum, $uhrzeit, $spieltag, $heim_team, $ausw_team, $heim_team_id, $ausw_team_id, $heim_tore, $ausw_tore, $wettbewerb); /* bind result variables */
	    while ($stmt1->fetch())/* fetch values */ 
	    {
	        $heim_team = mb_convert_encoding($heim_team, 'UTF-8', 'ISO-8859-1');
	        $ausw_team = mb_convert_encoding($ausw_team, 'UTF-8', 'ISO-8859-1');
	    	$datum = $datum;
	    	$uhrzeit = $uhrzeit;
	    	 
			//Wenn fï¿½r einen Spieltag keine Ergebnisse vorliegen, dann soll der Lin zur aktuellen Tabelle nicht angezeigt werden
			if ($heim_tore == NULL)
				$show_link = 0;
			else 
				$show_link = 1;
						
			//Datum in Zeitstempel wandeln und dann ins korrekte Format umwandeln
			$DATUM= strtotime($datum);
			$DATUM= date("d.m.Y", $DATUM); 
			if ($uhrzeit <> "")
			{
				$zeit = strtotime($uhrzeit); // Aktuelle Zeit in Sekunden
				$zeit = getdate($zeit);
				$ZEIT = $zeit;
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
	
			//sobald ein neuer Spieltag beginnt Blaue Zeile mit oder ohne Tabellenlink einfï¿½gen
			if ($Spieltag != $spieltag)
			{
				if (($spieltag >= 35) and ($saison >= 2008))
				{
					?>	
						<tr id="tr_col_Blue">
							<td colspan="6" id="B_Col_Blue">Relegationsspiele um Auf- und Abstieg</td>
						</tr>
					<?php
								
				}
				else
				{
					?>	
						<tr id="tr_col_Blue">
							<td colspan="6" id="tr_Col_Blue" style="text-align:center;"><?php echo $spieltag;?>. Spieltag :</td>
						</tr>
					<?php 
				}
			}
					?>	
			<tr>
				<td style="vertical-align: middle; text-align: center;"><?php echo $DATUM;?></td>
				<td style="vertical-align: middle; text-align: center;"><?php echo $ZEIT;?></td>
				<td style="vertical-align: middle;" ><?php echo $heim_team;?></td>
				<td style="vertical-align: middle;"><?php echo $ausw_team;?></td>
				<td style="vertical-align: middle; text-align: center;"><?php echo $heim_tore;?> : <?php echo $ausw_tore;?></td>
				<td style="vertical-align: middle; line-height: 10px; padding: 0px; margin: 0px; text-align: center;"><a href="index.php/statistik?SpielID=<?php echo $id;?>"><img src="images/southdevils/icons/info.gif" border="0"></a></td>
		<?php
			$Spieltag = $spieltag;
		}
	    $stmt1->close();/* close statement */
    }
?>
	    </table>
<p></p>
		
		<table border="1" class="table" style="width: 100%;">
					<tr id="tr_Col_Black">
						<th>Platz</th>
						<th>Verein</th>
						<th>Spiele</th>
						<th>Punkte</th>
						<th colspan=2>Tore</th>
						<th>S</th>
						<th>U</th>
						<th>N</th>
					</tr>
<?
					//Tabelle errechnen und ausgeben
                    $SQL1 = SQL_getTabelleFromSaisonUndLiga($saison, $liga, $spieltagsanzeige);
					
					//Team-Counter					
					$Teamnummer = 0;
					$Platz = 0;

					if ($stmt1 = $DBConn1->prepare($SQL1)) 
					{
					    $stmt1->execute(); /* execute statement */
					    $stmt1->bind_result($Platz, $saison,$teamname,$gesamtpunkte,$gesamtgegenpunkte,$gesamtpunktemitabzug,$heimpunkte,$auswpunkte,$heimgegenpunkte,$auswgegenpunkte,$Toregesamt,$Gegentoregesamt,$Tordifferenz,$Siege,$Unentschieden,$Niederlagen,$heimsiege,$heimniederlagen,$heimunentschieden,$auswsiege,$auswniederlagen,$auswunentschieden); /* bind result variables */
					    while ($stmt1->fetch())/* fetch values */ 
					    {
                            //$Platz++;
					        
                            if ($liga == 1)
                            {
  					           if ($Platz == 1 OR $Platz == 2 OR $Platz == 3 OR $Platz == 4)	
								{	
									$tab_id="id=tr_Col_DBlue";
								}
								elseif ($Platz == 5 OR $Platz == 6 )	
								{
									$tab_id="id=tr_Col_Blue";
								}
								elseif ($Platz == 16)
								{
									$tab_id="id=tr_Col_VLBlue";
								}
								else
									if ($Platz == 17 OR $Platz == 18 ) 
									{
										$tab_id="id=tr_Col_LBlue";
									}
									else 
									{
										$tab_id="";
									}
                            }
                            else
                            {
                                if ($Platz == 1 OR $Platz == 2)
                                {
                                    $tab_id="id=tr_Col_DBlue";
                                }
                                elseif ($Platz == 3)
                                {
                                    $tab_id="id=tr_Col_LBlue";
                                }
                                elseif ($Platz == 16)
                                {
                                    $tab_id="id=tr_Col_VLBlue";
                                }
                                elseif ($Platz == 17 OR $Platz == 18 )
                                {
                                    $tab_id="id=tr_Col_LBlue";
                                }
                                else
                                {
                                    $tab_id="";
                                }
                            }
							 
							  
							 // Jetzt folgt die Ausgabe von allem
							 ?>
						<tr <?=$tab_id;?>>
						<td style="text-align: center;"><?=$Platz;?></td>
						<td><?php echo mb_convert_encoding($teamname, 'UTF-8', 'ISO-8859-1');?></td>
						<td style="text-align: center;"><?=$Siege+$Unentschieden+$Niederlagen;?></td>		
						<?
							if ($saison < 1995) //Alte 2-Punkte-Regel
							{
						?>
							<td style="text-align: center;"><?=$gesamtpunktemitabzug;?> : <?=$gesamtgegenpunkte;?></td>
						<?
							}
							else // 3-Punkte-Regel
							{
						?>
							<td style="text-align: center;"><?=$gesamtpunktemitabzug;?></td>
						<?
									
							}
						?>
						
						<td style="text-align: center;" colspan="2"><?=$Toregesamt;?> : <?=$Gegentoregesamt;?></td>
						<td style="text-align: center;"><?=$Siege;?></td>
						<td style="text-align: center;"><?=$Unentschieden;?></td>
						<td style="text-align: center;"><?=$Niederlagen;?></td>
					</tr>
				<?
							  
					       }
							
					    }
					    
						//Hier ist Platz für Abzüge  und Sonderbehandlungen etc.
						$Abzug = 0;
						If ($teamname== "Dynamo Dresden" AND $saison == 1993)
						{	
							$Abzug = 4;
							$Extra = 1;
							$Extratext = "* 4 Punkte Abzug für $teamname";
						}
						If ($teamname== "Arminia Bielefeld" AND $saison == 1971)
						{	
							$Extra = 1;
							$Extratext = "* $teamnamewurde die Lizenz entzogen und alle Spiele für den Verein nicht gewertet!";
						}
						
                        If ($teamname== "Eintracht Frankfurt" AND $saison == 1999)
						{	
							$Abzug = 2;
							$Extra = 1;
							$Extratext = "* $teamnamewurden am Saisonende 2 Punkte abgezogen!";
						}
						If ($teamname== "1. FC Kaiserslautern" AND $saison == 2003)
						{
							$Abzug = 3;
							$Extra = 1;
							$Extratext = "* $teamnamewurden vor der Saison wegen Lizenz-Verstößen 3 Punkte abgezogen!";
						}
						If ($teamname== "Arminia Bielefeld" AND $saison == 2010)
						{	
							$Extra = 1;
							$Abzug = 3;
							$Extratext = "* $teamnamewurden nach Inanspruchnahme des Sicherungsfonds des Ligaverbandes am 19. 4. 2011 drei Punkte abgezogen.";
						}
						If ($teamname== "TSV 1860 München" AND $saison == 2010)
						{	
							$Extra = 1;
							$Abzug = 2;
							$Extratext = $Extratext . "<br>* Dem $teamnamewurden am 19.10.2010 zwei Punkte wegen unzureichender Angaben im Lizenzierungsverfahren abgezogen.";
						}
						If (($HeimAusw <> '') AND ($Abzug <> 0))
						{
							$Abzug = 0;
							$Extratext = $Extratext . "<br>Ist hier aber nicht berücksichtigt!";
						}
				?>
				</table>
					<?
					//Extratext anzeigen, wenn vorhanden
					if ( $Extra == 1 )
						echo $Extratext;
					?>
				
					<form action="<?php echo $_SERVER['REQUEST_URI'];?>" method="post">
					<table align="center" style="width: 100%;">
					<tr id="tr_Col_VLBlue">
						<td style="text-align: center;">
							Spieltag anzeigen: 
							<select size="1" name="Spieltagsauswahl">
					<?
							//Dropdownliste füllen it allen schon erledigten Spieltagen, die angezeigt werden können
							
							for ($i = 1; $i <= 34; $i++)
							{
								$optiontext = $i;
							?>
								<option value="<?=$optiontext;?>"><?=$optiontext;?>.Spieltag</option>
							<?
							}
					
							$DBConn1->close();
							$DBConn2->close();
							$DBConn3->close();
							$DBConn4->close();
							$data_Vereine = null;
					?>
							</select>
							<input type="hidden" name="saison" value="<?=$saison;?>"/>
							<input type="hidden" name="liga" value="<?=$liga;?>"/>
							<input type="submit" value="Anzeigen"></input>
						</td>
					</tr>
					</table>	
					</form>
