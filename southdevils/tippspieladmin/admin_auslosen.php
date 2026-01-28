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
	    
	    $Saison = getAktuelleSaison($DBConn1);
	    
	    //Sessionvariable USER mit objekt belegen.
	    $_SESSION["tippspielbenutzer"] = $tippspielbenutzer;
	
	 $Saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
	 $Liga = $formVars['liga']; //kennzeichnet die Liga
	 $Wettbewerb = $formVars['wettbewerb'];
	 $Spieltagsauswahl = $formVars["Spieltagsauswahl_bearbeiten"];  //Spieltagsauswahl auf Tippspiel-Seite

	 
	 if ($Spieltagsauswahl == 0)
	 {
	     $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
	 }

?>
	 <table class="table" border="1">
	 	<tr id="tr_Col_Black">
	 		<th colspan="4">Auslosung für Spieltag <?=$Spieltagsauswahl;?></th>
	 	</tr>
	 	<tr id="tr_Col_DBlue">
			<th>ID</th>
			<th>Datum</th>
			<th>Heim</th>
			<th>Auswärts</th>
		</tr>

<?php 		

	
	$affected = 0;
	
	$DATUM =  date("Y-m-d ", getAnpfiffSpieltag($Saison, $Wettbewerb, 0, $Spieltagsauswahl, $DBConn1)); // Datum der nächsten Runde ermitteln
	
	
	if (strtolower($Wettbewerb) == 'cl')
	{
		$spaltenname1 = 'clrunde';
		$spaltenname2 = 'clteilnahme';
	}
	elseif (strtolower($Wettbewerb) == 'el')
	{
		$spaltenname1 = 'elrunde';
		$spaltenname2 = 'elteilnahme';
	}
	else
	{
		$spaltenname1 = 'dfbrunde';
		$spaltenname2 = 'dfbteilnahme';
	}
	
	
	IF ($Spieltagsauswahl == 1)
	{
		//Random-Order um ein RS zu erstellen in gewürfelter Reihenfolge
		//Nur 32 Teams ermitteln, danach gehen die schon ins Zufalls-Array
		$counter = 0;
		$SQL="SELECT ID, username FROM tippspieluser where aktiv = -1 AND $spaltenname1 = 1 and $spaltenname2 = 1 order by status, rand()";
		$result_auslosung= $DBConn1->query($SQL);
		while ($row_result_auslosung= $result_auslosung->fetch_assoc())
		{
			$counter = $counter +1;
			if ($counter <= 32)
			{
				$Team[$counter] = $row_result_auslosung['username'];
			}
			else
			{
				$TeamZufall[$counter-32] = $row_result_auslosung['username'];
			}
		}
		$counter = $counter-32;
		
		//WEnn Runde 1, dann die ganzen Zufallsteams als Gegner !
		$SQL2="SELECT ID, username FROM tippspieluser where aktiv = -1 AND $spaltenname1 = 1 and $spaltenname2 = 1 and status = 3";
		$result_auslosung= $DBConn1->query($SQL2);
		while ($row_result_auslosung= $result_auslosung->fetch_assoc())
		{
			$counter = $counter +1;
			$TeamZufall[$counter] = $row_result_auslosung['username'];
		}
		$counter = 0;
	}
	else
	{
		
		//Random-Order um ein RS zu erstellen in gewürfelter Reihenfolge
		$counter = 0;
		$SQL3="SELECT ID, username FROM tippspieluser where aktiv = -1 AND $spaltenname1 = $Spieltagsauswahl and $spaltenname2 = 1 order by rand()";
		$result_auslosung= $DBConn1->query($SQL3);
		while ($row_result_auslosung= $result_auslosung->fetch_assoc())
		{
			$counter = $counter +1;
			$Team[$counter] = $row_result_auslosung['username'];
		}
		$counter = 0;
		
	}

	//Nacheinander werden nun alle Spieler abwechselnd als Heim/Ausw-Team eingetragen
	$vorhanden2 = 0;
	
	// Hier dann jetzt die ersteRunde extra behandeln !!!
	IF ($Spieltagsauswahl == 1)
	{
		while (($counter < sizeof($Team)) and ($vorhanden2 == 0) )
		{
			$counter++;
			$Heim_Team = $Team[$counter];
			$Ausw_Team = $TeamZufall[$counter];
			
			$Heim_Team_ID = getUserID($Heim_Team, $connection);
			$Ausw_Team_ID = getUserID($Ausw_Team, $connection);
			
			$SQL = "INSERT INTO tippspielsaison (Spieltag, Datum, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Saison, Wettbewerb, Bemerkung, Heim_Tore_90, Ausw_Tore_90) values ($Spieltagsauswahl, '$DATUM', '$Heim_Team', '$Ausw_Team', $Heim_Team_ID, $Ausw_Team_ID, NULL, NULL, $Saison, '$Wettbewerb', NULL, NULL, NULL)";
			$result = $DBConn1->query($SQL);
			$affected += $DBConn1->affected_rows;
	
			
			?>
		<tr>
			<td align=center><?=$counter;?></td>
			<td align=center><?=$DATUM;?></td>
			<td><?=$Heim_Team;?> (<?=$Heim_Team_ID;?>)</td>
			<td><?=$Ausw_Team;?> (<?=$Ausw_Team_ID;?>)</td>
		</tr>
	<?
		}
	
	}
	else
	{
		while (($counter < sizeof($Team)) and ($vorhanden2 == 0))
		{
			$counter++;
			$Heim_Team = $Team[$counter];
			$counter++;
			$Ausw_Team = $Team[$counter];
			
			$Heim_Team_ID = get_TippspielUserIDFromTippspielusername($Heim_Team, $DBConn1);
			$Ausw_Team_ID = get_TippspielUserIDFromTippspielusername($Ausw_Team, $DBConn1);
			
			$SQL = "INSERT INTO tippspielsaison (Spieltag, Datum, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Saison, Wettbewerb, Bemerkung, Heim_Tore_90, Ausw_Tore_90) values ($Spieltagsauswahl, '$DATUM', '$Heim_Team', '$Ausw_Team', $Heim_Team_ID, $Ausw_Team_ID, NULL, NULL, $Saison, '$Wettbewerb', NULL, NULL, NULL)";
			$result = $DBConn1->query($SQL);
			$affected += $DBConn1->affected_rows;
			
	
	?>	
		<tr>
			<td align="center"><?=$counter;?></td>
			<td align="center"><?=$DATUM;?></td>
			<td><?=$Heim_Team;?> (<?=$Heim_Team_ID;?>)</td>
			<td><?=$Ausw_Team;?> (<?=$Ausw_Team_ID;?>)</td>
		</tr>
	<?
		}
	}

	$Text = "Es wurden " . ($affected) . " Paarungen ausgelost"; 
	
	?>	
		<tr id="tr_Col_LBlue">
			<td colspan="4" style="text-align: center;"><?php echo $Text;?>
			</td>
		</tr>
		<tr>
			<td colspan="4" style="text-align: center;">
				 <form action="admin-dashboard" method="post">
					<input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input>
		 		 </form>		 		 
			</td>
		</tr>
	</table>