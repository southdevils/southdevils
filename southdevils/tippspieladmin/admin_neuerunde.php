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
	
	$DBConn3 = new MySQLi($hostname, $username, $password, $databasename);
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
	$Spieltagsauswahl = $formVars["Spieltagsauswahl_bearbeiten"];  //Spieltagsauswahl auf Tippspiel-Seite
	$Spieltagsauswahl++;
	
	
	if ($Saison == "")
	{
		$Saison = getAktuelleSaison($DBConn1);
	}
	
	if ($Spieltagsauswahl == 0)
	{
	    $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
	}

	//Prüfen, ob für die angezeigte Runde bereits Tippspielpaarungen ausgelost sind
	$tippspielpaarungen_ausgelost = checkTippspielrundeVorhanden($Wettbewerb, $Saison, $Spieltagsauswahl, $DBConn2); //Aktueller Spieltag bereits im Tippspiel ausgelost?
	$spieltagabgeschlossen = isSpieltagAbgeschlossen($Saison, 0, $Wettbewerb, $Spieltagsauswahl, $DBConn2); //Prüft, ob der aktuelle Spielatg im Pokal abgeschlossen ist
	$anzahlSpieltage = getAnzahlSpieltage($Saison, 0, $Wettbewerb, $DBConn2); //Anzahl vorhandener Pokalspieltage
	$anzahlpaarungen = 0;
	
	if ( (strtolower($Wettbewerb) == 'cl') OR (strtolower($Wettbewerb) == 'el'))
	{
		
		switch ($Spieltagsauswahl)
		{
			case 9:
				$anzahlpaarungen= "8";
				break;
			case 10:
				$anzahlpaarungen= "4";
				break;
			case 11:
				$anzahlpaarungen= "2";
				break;
			case 12:
				$anzahlpaarungen= "1";
				break;
	
		}
	}
	else //dfb
	{
		switch ($Spieltagsauswahl)
		{
			case 1:
				$anzahlpaarungen= "32";
				break;
			case 2:
				$anzahlpaarungen= "16";
				break;
			case 3:
				$anzahlpaarungen= "8";
				break;
			case 4:
				$anzahlpaarungen= "4";
				break;
			case 5:
				$anzahlpaarungen= "2";
				break;
			case 6:
				$anzahlpaarungen= "1";
				break;
				
		}
	}
	
?>
<form action="admin-eintragen" method="post">
	<table class="table" border="1">
		<tr id="tr_Col_Black">
			<th>Datum</th>
			<th>Uhrzeit</th>
			<th>Heim</th>
			<th>Auswärts</th>
			<th>IDOpenDB</th>
		</tr>
		<tr id="tr_Col_DBlue">
			<td colspan="9" style="vertical-align: middle; text-align: center;"><?=$Spieltagsauswahl;?>. Spieltag</td>
		</tr>
		<?
		
		
		for ($i = 1; $i <= ($anzahlpaarungen); $i++) 
		{
						
			//Fürs merken der Tipps
			$ID = $i; // Erste ID des Spieltags

		?>	
		<tr>
			
			<td style="vertical-align: middle; text-align: center;"><input  id="input_tippen" size="7" name="<?=$ID;?>_Datum"  type="text"></td>
			<td style="vertical-align: middle; text-align: center;"><input  id="input_tippen" size="5" name="<?=$ID;?>_Uhrzeit" type="text" value=""></td>
						
			
			<td><select size="1" name="<?=$ID;?>_Heim_Team">
				<?php 
				$SQL="SELECT * FROM team order by Teamname";
				$result_Teamauswahl= $DBConn1->query($SQL);
				while ($row_Teamauswahl= $result_Teamauswahl->fetch_assoc())
	            {
	            	$optiontext = mb_convert_encoding($row_Teamauswahl["Teamname"], 'UTF-8', 'ISO-8859-1');
					$value = $row_Teamauswahl["ID"];
			    ?>
					<option value="<?=$value;?>"><?=$optiontext;?></option>
			    <?		
	            }
			    ?>
				</select>
			</td>
			<td><select size="1" name="<?=$ID;?>_Ausw_Team">
			    <?php 
			    $result_Teamauswahl2= $DBConn1->query($SQL);
			    while ($row_Teamauswahl2 = $result_Teamauswahl2->fetch_assoc())
				{
					$optiontext = mb_convert_encoding($row_Teamauswahl2["Teamname"], 'UTF-8', 'ISO-8859-1');
					$value = $row_Teamauswahl2["ID"];
			    ?>
					<option value="<?=$value;?>"><?=$optiontext;?></option>
			    <?		
				}
			    ?>
				</select>
			</td>
			<td style="vertical-align: middle; text-align: center;"><input  id="input_tippen" size="7" name="<?=$ID;?>_IDOpenDB"  type="text"></td>
	    </tr>
	<?
		}
		
	?>	
    	</tr>
    	<tr id="tr_Col_LBlue">
			<td colspan="9" style="vertical-align: middle; text-align: center;">
				<input type="submit" class="btn" value="Eintragen" />
				<input type="hidden" name="Spieltagsauswahl_bearbeiten" value="<?=$Spieltagsauswahl;?>" />
				<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
				<input type="hidden"  name="liga" value="<?=$Liga;?>" /></input>
				<input type="hidden"  name="wettbewerb" value="<?=$Wettbewerb;?>" /></input>
				<input type="hidden"  name="neuerunde" value="1" /></input>
			</td>
		</tr>
	</table> 
	

	