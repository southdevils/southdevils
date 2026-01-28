
<?

include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php';
include_once 'southdevils/klassen.php';

$user=JFactory::getUser(); #der aktuelle User
$userid=$user->get('id');
$usergruppe= $user->get('groups');

$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
if (mysqli_connect_errno())
{
    echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
    exit;
}
$DBConn2 = new MySQLi($hostname, $username, $password, $databasename);
if (mysqli_connect_errno())
{
    echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
    exit;
}

foreach ($_REQUEST as $varname => $value)
    $formVars[$varname] = $value;
    
    $isTippspieluser= 0;
    $isFanclubmitglied= 0;
    $isAdmin = 0;
    
    foreach ($usergruppe as $group)
    {
        if ($group == 3)
        {
            $isTippspieluser = 1;
        }
        if ($group == 4)
        {
            $isFanclubmitglied= 1;
        }
        if ($group == 7)
        {
            $isAdmin= 1; //Admin-gruppe
        }
    }
    
    $tippspielusername = get_TippspielUsernameFromCMSUserID($userid, $DBConn1);
    $tippspieluserID = get_TippspielUserIDFromCMSUserID($userid, $DBConn1);
    $tippspielbenutzer = new Tippspielbenutzer($tippspieluserID);
    
    //Sessionvariable USER mit objekt belegen.
    $_SESSION["tippspielbenutzer"] = $tippspielbenutzer;
    
    $Saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
    $Liga = $formVars['liga']; //kennzeichnet die Liga
    $Wettbewerb = $formVars['wettbewerb'];
    $Spieltagsauswahl = $formVars["Spieltagsauswahl"];  //Spieltagsauswahl auf Tippspiel-Seite
    $Einzelanzeige = $formVars["einzelanzeige"]; //Wenn nur ein Spieltag angezeigt werden soll  
    
    $Spieltaganzeige = 0;
    
    if ($Saison == "")
    {
        $Saison = getAktuelleSaison($DBConn1);
    }
    if ($Spieltagsauswahl == 0)
    {
        $Spieltagsauswahl = getAktuellenSpieltag($Saison, $Liga, $Wettbewerb, $DBConn1);
    }
    if ($Spieltagsauswahl == 0)
    {
        $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
    }

    //Test
    
    
    if (($Spieltagsauswahl == 0) or ($Spieltagsauswahl == 1))
    {
        $Spieltag = 1;
        $Spieltaganzeige = '1. Spieltag';
    }
    elseif ($Einzelanzeige == 1)
    {
        $Spieltag = $Spieltagsauswahl;
        $Spieltaganzeige = $Spieltag . '. Spieltag';}
    else 
    {
        $Spieltag = $Spieltagsauswahl;
        $Spieltaganzeige = $Spieltag . '. Spieltag';
        
    }
?>
	<table border="1" class="table">
        <tr id="tr_Col_DBlue">
            <th width="27%">Heim</th>
            <th width="27%">Ausw&auml;rts</th>
            <th width="14%">Erg.</th>
        </tr>
        <tr>
            <td colspan="5" id="tr_Col_Blue" style="height: 30px; text-align: center; vertical-align:middle; font-size: 150%;"><a style="color: white;" href="index.php/<?php echo $Liga;?>-liga/spieltagsdetails-<?php echo $Liga;?>-liga?spieltagsauswahl=<?php echo $Spieltag;?>"><?php echo $Spieltaganzeige;?></a></td>
        </tr>
    <?  //alle spiele auslesen
        
        if ($Spieltagsauswahl == 0)
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Liga = $Liga and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";   
        }
        elseif ($Einzelanzeige == 1)
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Liga = $Liga and Spieltag = $Spieltagsauswahl and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";
        }
        else 
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Liga = $Liga and Spieltag in (" . $Spieltagsauswahl ."," . $Spieltagsauswahl+1 . ") and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";
        }
        
        
        $result = $DBConn1->query($SQL);
        while ($row = $result->fetch_assoc())
        {
            //sobald ein neuer Spieltag beginnt Blaue Zeile mit oder ohne Tabellenlink einfügen
            if ($Spieltag != $row["Spieltag"])
            {
        
                if ($Spieltag == 0) 
                {
                    $Spieltag = $Spieltag; //dummy
                    $Spieltaganzeige = '1. Spieltag';
                }
                else
                {
                     $Spieltaganzeige = $Spieltag+1 . '. Spieltag';                           	
                }
            ?>
            <tr>
                <td colspan="5" id="tr_Col_Blue" style="height: 30px; text-align: center; vertical-align:middle; font-size: 150%;"><a style="color: white;" href="index.php/<?php echo $Liga;?>-liga/spieltagsdetails-<?php echo $Liga;?>-liga?spieltagsauswahl=<?php echo $Spieltag+1;?>"><?php echo $Spieltaganzeige;?></a></td>
            </tr>
            <?
            }
            
                    
            if ($row["Heim_Tore"] > $row["Ausw_Tore"])
            {
                $bgcolorheim = "ID=tr_Col_VLBlue";
                $bgcolorausw = "";
            }
            elseif ($row["Heim_Tore"] < $row["Ausw_Tore"])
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
                    <td <?=$bgcolorheim;?>><?=mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');?></td>
                    <td <?=$bgcolorausw;?>><?=mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');?></td>
                    <td style="text-align: center;"><?=$row["Heim_Tore"];?> : <?=$row["Ausw_Tore"];?> <?=$row["Bemerkung"];?></td>
            <?
                    $Spieltag = $row["Spieltag"];
                }
            ?>	
            </tr>
			<form action="../dashboard" method="post">
			<tr>
				<td id="tablefooter" colspan="3" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
			</form>
        </table>
        <h2 style="text-align: center;">Tabelle</h2>
        
        
        <table border="1" class="table">
						<tr id="tr_Col_Black">
							<th colspan="2">Platz</th>
							<th>Verein</th>
							<th>Spiele</th>
							<th>Punkte</th>
							<th colspan=2>Tore</th>
							<th>S</th>
							<th>U</th>
							<th>N</th>
						</tr>
					<?
						//Vereinsname einlesen
						$SQL2 = "SELECT distinct Heim_Team as Team_Name, Heim_Team_ID as Team_ID FROM tippspielsaison where Liga = $Liga AND Wettbewerb = '$Wettbewerb' AND saison = $Saison";
						
						$result_Tabelle = $DBConn1->query($SQL2);
						$Teamnummer = 0;
						$row_cnt = $result_Tabelle->num_rows; //Anzahl übergebener Spiele					
						while ($row2 = $result_Tabelle->fetch_assoc())
						{
							
							$TEAMNAME = $row2["Team_Name"];
							$TEAMID = $row2["Team_ID"];
							$Teamnummer++;
							
							//Heimspiele auswerten für aktuelles Team
							$SQL = "SELECT * FROM tippspielsaison WHERE Heim_Team='$TEAMNAME' AND Spieltag <= $Spieltagsauswahl AND Liga = $Liga AND Wettbewerb = '$Wettbewerb' AND saison = $Saison";
							$result_heim = $DBConn2->query($SQL);
							$heimpunkte=0;
							$heimS=0;
							$heimU=0;
							$heimN=0;
							$heimtore=0;
							$heimgegentore=0;
							$auswS=0;
							$auswU=0;
							$auswN=0;
							$auswtore=0;
							$auswgegentore=0;
							$auswpunkte=0;
							$punkte=0;
							$letztePlatzierung = 0;
							$letztePlatzierung2 = 0;
							
							$letztePlatzierung = getVorherigerPlatzFromTippspieluserID(get_TippspielUserIDFromTippspielusername($TEAMNAME, $DBConn1), 1, $DBConn1);
							$letztePlatzierung2 = getVorherigerPlatzFromTippspieluserID(get_TippspielUserIDFromTippspielusername($TEAMNAME, $DBConn1), 2, $DBConn1);
								
							while ($row = $result_heim->fetch_assoc())
							{
								// Alle fertigen Spieltage durchlaufen
								if ($row["Heim_Tore"] != NULL)
								{		
									if ($row["Heim_Tore"] > $row["Ausw_Tore"]) // Siege/UE/Niederlagen ermitteln
										$heimS++;
									else
										if ($row["Heim_Tore"] == $row["Ausw_Tore"])
											$heimU++;
										else 
											$heimN++;
					
								
									// Tore und Punkte addieren	
									if ($Saison >= 1995) // 3-Punkte-Regel
									{	
										$heimtore = $heimtore + $row["Heim_Tore"];
										$heimgegentore = $heimgegentore + $row["Ausw_Tore"];
										$heimpunkte = $heimS*3 + $heimU;
									}
									else // 2-Punkte-Regel
									{
										$heimtore = $heimtore + $row["Heim_Tore"];
										$heimgegentore = $heimgegentore + $row["Ausw_Tore"];
										$heimpunkte = $heimS*2 + $heimU;
									}
								
								}
								
								$punkte = $heimpunkte + $auswpunkte;
					
							} //($row = $result->fetch_assoc())
						
							//Auswärtsspiele auswerten
							$SQL = "SELECT * FROM tippspielsaison WHERE Ausw_Team='$TEAMNAME' AND Spieltag <= $Spieltagsauswahl AND Liga = $Liga AND Wettbewerb = '$Wettbewerb' AND saison = $Saison";
							$result_ausw = $DBConn2->query($SQL);
					
							while ($row = $result_ausw->fetch_assoc())
							{
								if ($row["Heim_Tore"] != NULL)
								{	
									if ($row["Heim_Tore"] < $row["Ausw_Tore"]) // Siege/UE/Niederlagen ermitteln
										$auswS++;
									else
										if ($row["Heim_Tore"] == $row["Ausw_Tore"])
											$auswU++;
										else 			
											$auswN++;
								
									if ($Saison >= 1995) 
									{	
										$auswtore = $auswtore + $row["Ausw_Tore"];
										$auswgegentore = $auswgegentore + $row["Heim_Tore"];
										$auswpunkte = $auswS*3 + $auswU;
									}
									else
									{
										$auswtore = $auswtore + $row["Ausw_Tore"];
										$auswgegentore = $auswgegentore + $row["Heim_Tore"];
										$auswpunkte = $auswS*2 + $auswU;
									}
								}
									
								$punkte = $heimpunkte + $auswpunkte;
							} //($row = $result_ausw->fetch_assoc())
						
							
							$data[] = array("Team" => $TEAMNAME, 
												"Platz" => 0,
												"Heimpunkte" => $heimpunkte,
												"Heimsiege" => $heimS,
												"Heimunentschieden" => $heimU,
												"Heimniederlagen" => $heimN,
												"Heimtore" => $heimtore,
												"Heimgegentore" => $heimgegentore,
												"Auswärtssiege" => $auswS,
												"Auswärtsunentschieden" => $auswU,
												"Auswärtsniederlagen" => $auswN,
												"Auswärtstore" => $auswtore,
												"Auswärtsgegentore" => $auswgegentore,
												"Auswärtspunkte" => $auswpunkte,
												"Gesamtpunkte" => $auswpunkte + $heimpunkte - $Abzug,
												"Tordifferenz" => ($heimtore + $auswtore)-($heimgegentore + $auswgegentore),
												"Toregesamt" => ($heimtore + $auswtore),
												"TeamID" => $TEAMID,
												"LetztePlatzierung" => $letztePlatzierung,
							                    "LetztePlatzierung2" => $letztePlatzierung2
											   );
					}
					
						// Hole eine Liste von Spalten
						foreach ($data as $key => $row) 
						{
							$Verein[$key]  = $row['Team'];
							$Gesamtpunkte[$key] = $row['Gesamtpunkte'];
							$Tordifferenz[$key] = $row['Tordifferenz'];
							$Toregesamt[$key] = $row['Toregesamt'];
						}
					
						// Die Daten mit band absteigend, Auflage aufsteigend sortieren
						// Geben Sie $data als letzten Parameter an, um nach dem gemeinsamen
						// Schlüssel zu sortieren.
						array_multisort($Gesamtpunkte, SORT_DESC, $Tordifferenz, SORT_DESC, $Toregesamt, SORT_DESC, $data);
					
							$Platz = 0;
							foreach ($data as $index2=>$wert2)
								{
								$Platz++;
								
							if (($Liga == 2) or ($Liga == 3)) // Saison mit Meister und 2 Absteigern bei 16 Teams
							{
					
								if ($Platz == 1 OR $Platz == 2 OR $Platz == 3)	
								{	$tab_id="id=tr_Col_Blue";
								}
								else 
										if (($Platz == 16 OR $Platz == 17 OR $Platz == 18))
										{
											$tab_id="id=tr_Col_LBlue";
										}
								else 
								{
									$tab_id="";
								}
							}
							
							
							elseif ($Liga == 1) // Saison mit Meister, 4 UEFA und 3 Absteigern
							{
								if ($Platz == 1)	
								{	
									$tab_id="id=tr_Col_DBlue";
								}
								elseif ($Platz == 2 OR $Platz == 3 OR $Platz == 4)
								{
									$tab_id="id=tr_Col_Blue";
								}
								elseif ($Platz == 5 Or $Platz == 6)
								{
									$tab_id="id=tr_Col_LBlue";
								}	
								elseif ($Platz == 16 OR $Platz == 17 OR $Platz == 18)
									{
										$tab_id="id=tr_Col_VLBlue";
									}
								else 
									{
										$tab_id="";
									}
							}
							
							else // Saison mit 18 Teams und 3 Absteigern, Meister, 1x CL, 1x CL-Q, 2x UEFA
							{
							// Einzelne Felder farbig markieren
							if ($Platz == 1 OR $Platz == 2)	
							{	$tab_id="id=tr_Col_DBlue";
							}
							else 
								if ($Platz == 3)	
								{	$tab_id="id=tr_Col_LBlue";
								}
								else 
									if ($Platz == 4 OR $Platz == 5 )	
									{
										$tab_id="id=tr_Col_Blue";
									}
									else 
										if (($Platz == 16 OR $Platz == 17 OR $Platz == 18 ) and ($Saison <> 1991) or ($Platz == 17 OR $Platz == 18 OR $Platz == 19 OR $Platz == 20 ) and ($Saison == 1991))
										{
											$tab_id="id=tr_Col_LBlue";
										}
										else 
										{
											$tab_id="";
										}
					
							}
					
							
							$Platzanzeiger = "";
							$PlatzanzeigergrafikUP = '<img src="images/southdevils/icons/up.png" alt="up">';
							$PlatzanzeigergrafikDOWN = '<img src="images/southdevils/icons/down.png" alt="up">';
							$PlatzanzeigergrafikEQ = '<img src="images/southdevils/icons/eq.png" alt="gleich">';
							
							if ($Liga == 1)
							{
							    $Platzanzeiger = $data[$index2]['LetztePlatzierung'] - $Platz;
							}
							else 
							{
							    $Platzanzeiger = $data[$index2]['LetztePlatzierung2'] - $Platz;
							}
							
							if ($Platzanzeiger < 0)
							{ 
								$Platzanzeiger = $PlatzanzeigergrafikDOWN . " " . abs($Platzanzeiger);
							}
							elseif ($Platzanzeiger > 0)
							{ 
								$Platzanzeiger = $PlatzanzeigergrafikUP . " " . abs($Platzanzeiger);
							}
							else
							{ 
								$Platzanzeiger = $PlatzanzeigergrafikEQ;
							}
							
							
							
						?>
						<tr <?=$tab_id;?>>
							<td style="text-align: center;"><?=$Platz;?></td>
							<td width="40px" style="border-left: none; none; font-size: 80%;"><?=$Platzanzeiger;?></td>
							<td><?=$data[$index2]['Team'];?></td>
							<td style="text-align: center;"><?=$data[$index2]['Heimsiege']+$data[$index2]['Heimunentschieden']+$data[$index2]['Heimniederlagen']+$data[$index2]['Auswärtssiege']+$data[$index2]['Auswärtsunentschieden']+$data[$index2]['Auswärtsniederlagen'];?></td>		
							<?
								if ($Saison < 1995) 
								{
							?>
								<td style="text-align: center;"><?=$data[$index2]['Gesamtpunkte'];?> : <?=($Spieltagsauswahl*2)-$data[$index2]['Gesamtpunkte'];?></td>
							<?
								}
								else
								{
							?>
								<td style="text-align: center;"><?=$data[$index2]['Gesamtpunkte'];?></td>
							<?
										
								}
							?>
							
							<td style="text-align: center;" colspan="2"><?=$data[$index2]['Heimtore'] + $data[$index2]['Auswärtstore'];?> : <?=$data[$index2]['Heimgegentore']+$data[$index2]['Auswärtsgegentore'];?></td>
							<td style="text-align: center;"><?=$data[$index2]['Heimsiege']+$data[$index2]['Auswärtssiege'];?></td>
							<td style="text-align: center;"><?=$data[$index2]['Heimunentschieden']+$data[$index2]['Auswärtsunentschieden'];;?></td>
							<td style="text-align: center;"><?=$data[$index2]['Heimniederlagen']+$data[$index2]['Auswärtsniederlagen'];;?></td>
						</tr>
					<?
						}
					?>
					</table>
        			<table>
        			<form action="../index.php/<?php echo $Liga;?>-liga" method="post">
                		<tr>
                    		<td colspan="<?php echo $Spaltenzahl;?>" style="vertical-align: middle; text-align: center;" >
                    			<?php 
                    			$maxspieltag = 0;
                    			$maxspieltag = getAnzahlSpieltage($Saison, $Liga, $Wettbewerb, $DBConn1);
                    			for ($i = 1; $i <= $maxspieltag; $i++) 
                    			{
                    				$styletext = '';
                    			    if ($i == 18)
                    			    {
                    			       echo "<br>";
                    			    }
                    			    if ($i == getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1))
                    			    {
                    			        $styletext = ' color:red ';
                    			    }
                    			?>
                    				<input type="hidden" name="liga" value="<?php echo $Liga;?>" /></input>
                    				<input type="hidden" name="wettbewerb" value="liga" /></input>
       								<input type="hidden" name="einzelanzeige" value="1" /></input>
                    				<input class="btn" style="width: 30px;<?php echo $styletext;?>" type="submit"  name="Spieltagsauswahl" value="<?php echo $i;?>" /></input>
                    			<?php 
                    			}
                    			
                    			?>
                    		</td>
                		</tr>
                	</form>
  					</table>

        
        
        