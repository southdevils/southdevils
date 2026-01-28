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
                    $Extra = 0;
                    $Extratext = "";
                    
                    if ($stmt1 = $DBConn1->prepare($SQL1))
                    {
                        $stmt1->execute(); /* execute statement */
                        $stmt1->bind_result($Platz, $saison,$teamname,$gesamtpunkte,$gesamtgegenpunkte,$gesamtpunktemitabzug,$heimpunkte,$auswpunkte,$heimgegenpunkte,$auswgegenpunkte,$Toregesamt,$Gegentoregesamt,$Tordifferenz,$Siege,$Unentschieden,$Niederlagen,$heimsiege,$heimniederlagen,$heimunentschieden,$auswsiege,$auswniederlagen,$auswunentschieden); /* bind result variables */
                        while ($stmt1->fetch())/* fetch values */ 
					    {
					        // $Platz++;
							
							// Saison mit Meister und 2 Absteigern bei 16 Teams
							if ($saison == 1963 or $saison == 1964) 
							{
					
								if ($Platz == 1)	
								{	$tab_id="id=tr_Col_DBlue";
								}
								else 
										if (($Platz == 15 OR $Platz == 16))
										{
											$tab_id="id=tr_Col_LBlue";
										}
								else 
								{
									$tab_id="";
								}
							}
							
							// Saison mit Meister und 2 Absteigern
							elseif ( ($saison >= 1965 and $saison <= 1976) OR ($saison == 1981) OR ($saison == 1983) or ($saison >= 1985 and $saison <= 1989))
							{
							if ($Platz == 1)	
							{	$tab_id="id=tr_Col_DBlue";
							}
							else 
								if ($Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister und 4 Absteigern und 20 Teams
							elseif ($saison == 1991) 
							{
							if ($Platz == 1)	
							{	$tab_id="id=tr_Col_DBlue";
							}
							else  
								if ($Platz == 17 OR $Platz == 18 OR $Platz == 19 OR $Platz == 20 )
									{
										$tab_id="id=tr_Col_LBlue";
									}
									else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister und 3 Absteigern
							elseif ($saison >= 1977 and $saison <= 1994) 
							{
							if ($Platz == 1)	
							{	$tab_id="id=tr_Col_DBlue";
							}
							else 
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister, 4 UEFA und 3 Absteigern
							elseif ($saison == 1995) 
							{
							if ($Platz == 1)	
								{	$tab_id="id=tr_Col_DBlue";
								}
							else
								if ($Platz == 2 OR $Platz == 3 OR $Platz == 4 Or $Platz == 5)	
									{
										$tab_id="id=tr_Col_Blue";
									}
								else
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister, 2x CL und 3 Absteigern und 4 UEFA
							elseif ($saison == 1996) 
							{
							if ($Platz == 1 OR $Platz == 2 or $Platz == 3)	
								{	$tab_id="id=tr_Col_DBlue";
								}
							else
								if ($Platz == 4 OR $Platz == 5 OR $Platz == 6 Or $Platz == 7)	
									{
										$tab_id="id=tr_Col_Blue";
									}
								else
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister, 1 CL und 3 UEFA und 3 Absteigern												
							elseif ($saison == 1997) 
							{
							if ($Platz == 1 or $Platz == 2)	
								{	$tab_id="id=tr_Col_DBlue";
								}
							else
								if ($Platz == 3 OR $Platz == 4 OR $Platz == 5)	
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister, 1 CL und 2CLQ, 2 UEFA und 3 Absteigern
							elseif ($saison == 1998 OR $saison == 1999 OR $saison == 2000) 
							{
							if ($Platz == 1 or $Platz == 2)	
								{	$tab_id="id=tr_Col_DBlue";
								}
							else
								if ($Platz == 3 OR $Platz == 4)	
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else
								if ($Platz == 5 OR $Platz == 6)	
									{
										$tab_id="id=tr_Col_Blue";
									}
								else
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							// Saison mit Meister, 1 CL, 1 CLQ und 3 UEFA und 3 Absteigern
							elseif ($saison == 2001) 
							{
							if ($Platz == 1 or $Platz == 2)	
								{	$tab_id="id=tr_Col_DBlue";
								}
							else
								if ($Platz == 3)	
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else
								if ($Platz == 4 OR $Platz == 5 OR $Platz == 6)	
									{
										$tab_id="id=tr_Col_Blue";
									}
								else
								if ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_LBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							// Saison mit 18 Teams und 3 Absteigern, Meister, 1x CL, 1x CL-Q, 2x UEFA
							elseif (($saison > 2001) and ($saison < 2008)) 
							{
								if ($Platz == 1 OR $Platz == 2)	
								{	
									$tab_id="id=tr_Col_DBlue";
								}
								elseif ($Platz == 3)	
								{	
									$tab_id="id=tr_Col_LBlue";
								}
								else 
									if ($Platz == 4 OR $Platz == 5 )	
									{
										$tab_id="id=tr_Col_Blue";
									}
									else 
										if (($Platz == 16 OR $Platz == 17 OR $Platz == 18 ) and ($saison <> 1991) or ($Platz == 17 OR $Platz == 18 OR $Platz == 19 OR $Platz == 20 ) and ($saison == 1991))
										{
											$tab_id="id=tr_Col_LBlue";
										}
										else 
										{
											$tab_id="";
										}
					
							}
							// Meister + 2x CL. 1x CL Quali, 2x EL
							elseif ($saison > 2011) 
							{
								if ($liga == 1)
								{
									if ($Platz == 1 OR $Platz == 2 OR $Platz == 3)	
									{	
										$tab_id="id=tr_Col_DBlue";
									}
									elseif ($Platz == 4)	
									{	
										$tab_id="id=tr_Col_LBlue";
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
							}
							
							// Saison mit 18 Teams und 3 Absteigern, Meister, 1x CL, 1x CL-Q, 2x UEFA und 1 Abstiegsrelagation
							else 
							{
							    if ($liga == 1)
							    {
							
    								if ($Platz == 1 OR $Platz == 2)	
    								{	
    									$tab_id="id=tr_Col_DBlue";
    								}
    								elseif ($Platz == 3)	
    								{	
    									$tab_id="id=tr_Col_LBlue";
    								}
    								elseif ($Platz == 4 OR $Platz == 5 )	
    								{
    									$tab_id="id=tr_Col_Blue";
    								}
    								elseif ($Platz == 16)
    								{
    									$tab_id="id=tr_Col_VLBlue";
    								}
    								else
    									if (($Platz == 17 OR $Platz == 18 ) and ($saison <> 1991) or ($Platz == 17 OR $Platz == 18 OR $Platz == 19 OR $Platz == 20 ) and ($saison == 1991))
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
					
					If ($saison == 1993)
					{
					    $Extra = 1;
					    $Extratext = "* 4 Punkte Abzug f&uuml;r Dynamo Dresden";
					}
					If ($saison == 1971)
					{
					    $Extra = 1;
					    $Extratext = "* Arminia Bielefeld wurde die Lizenz entzogen und alle Spiele f&uuml;r den Verein nicht gewertet!";
					}
					If ($saison == 1999)
					{
					    $Extra = 1;
					    $Extratext = "* Eintracht Frankfurt wurden am Saisonende 2 Punkte abgezogen!";
					}
					If ($saison == 2003)
					{
					    $Abzug = 3;
					    $Extra = 1;
					    $Extratext = "* Dem 1. FC Kaiserslautern wurden vor der Saison wegen Lizenz-Verst&ouml;ßen 3 Punkte abgezogen!";
					}
					If ($saison == 2010)
					{
					    $Extra = 1;
					    $Extratext = "* Arminia Bielefeld wurden nach Inanspruchnahme des Sicherungsfonds des Ligaverbandes am 19. 4. 2011 drei Punkte abgezogen.";
					}
					If ($saison == 2010)
					{
					    $Extra = 1;
					    $Extratext = $Extratext . "<br>* Dem TSV 1860 M&uuml;nchen wurden am 19.10.2010 zwei Punkte wegen unzureichender Angaben im Lizenzierungsverfahren abgezogen.";
					}
					If (($HeimAusw <> '') AND ($Abzug <> 0))
					{
					    $Extratext = $Extratext . "<br>Ist hier aber nicht ber&uuml;cksichtigt!";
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
							
					       IF ($saison == getAktuelleSaison($DBConn1))
					       {
					           $aktuellerSpieltag = 34;
					       }
					
							for ($i = 1; $i <= $aktuellerSpieltag; $i++)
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
