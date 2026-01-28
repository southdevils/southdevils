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
	
	
?>
<form action="../admin-eintragen" method="post">
	<table class="table" border="1">
		<tr id="tr_Col_Black">
			<th>Datum</th>
			<th>Uhrzeit</th>
			<th>Heim</th>
			<th>Auswärts</th>
			<th>Heim</th>
			<th>Ausw</th>
		<?php 
		if ($Wettbewerb <> 'liga')
		{
		?>	
			<th>Heim 90</th>
			<th>Ausw 90</th>	
			<th>Bemerk.</th>	
		<?php 	
		}
		?>
		</tr>
		<tr id="tr_Col_DBlue">
			<td colspan="9" style="vertical-align: middle; text-align: center;"><?=$Spieltagsauswahl;?>. Spieltag</td>
		</tr>
		<?
		
		If ($Wettbewerb == 'liga') 
		{
		    $SQL = "SELECT * FROM saison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' and Liga = $Liga AND Spieltag = $Spieltagsauswahl order by Datum, Uhrzeit";
		}
        else 
        {
            $SQL = "SELECT * FROM saison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' AND Spieltag = $Spieltagsauswahl order by Datum, Uhrzeit";
        }
        $erlaubt_count = 0;
		$result = $DBConn1->query($SQL);
		while ($row = $result->fetch_assoc())
		{
			// Datum ermitteln und überprüfen auf ersten Spieltag usw...
 			$Datum_anzeige =  $row["Datum"] . " " . $row["Uhrzeit"]; 
            $erlaubt = isTippabgabeErlaubt($row["Datum"], $row["Uhrzeit"]);
            
            
            $SpielID = $row['ID'];
						
			//Fürs merken der Tipps
			$ID = $row['ID']; // Erste ID des Spieltags
			$varheim = $ID . "_" . "Heim_Tore"; // Heimtore 1. Spiel
			$varausw = $ID . "_" . "Ausw_Tore"; // Auswtore 1. Spiel -> 604_Ausw_Tore



		?>	
		<tr>
			
			<td style="vertical-align: middle; text-align: center;"><input  id="input_tippen" size="7" name="<?=$row['ID'];?>_Datum"  type=text value="<?=$row['Datum'];?>"></td>
			<td style="vertical-align: middle; text-align: center;"><input  id="input_tippen" size="5" name="<?=$row['ID'];?>_Uhrzeit" type=text value="<?=$row['Uhrzeit'];?>"></td>
						
			
			<td style="vertical-align: middle;"><?=mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');?></td>
			<td style="vertical-align: middle;"><?=mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');?></td>
			<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Heim_Tore" size="1" type="text" value="<?=$row['Heim_Tore'];?>" /></input></td>
			<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Ausw_Tore" size="1" type="text" value="<?=$row['Ausw_Tore'];?>" /></input></td>		        
		<?php 
		if ($Wettbewerb <> 'liga')
		{
		?>	
			<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Heim_Tore_90" size="1" type="text" value="<?=$row['Heim_Tore_90'];?>" /></input></td>
			<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Ausw_Tore_90" size="1" type="text" value="<?=$row['Ausw_Tore_90'];?>" /></input></td>	
			<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Bemerkung" size="1" type="text" value="<?=$row['Bemerkung'];?>" /></input></td>	
				        
		<?php 	
		}
		?>
		
		
		
		</tr>
			<input name="<?=$row['ID'];?>_ID" size="1" type="hidden" value="<?=$row['ID'];?>" />
			<input name="<?=$row['ID'];?>_Spieltag" size="1" type="hidden" value="<?=$row['Spieltag'];?>" />
			<input name="<?=$row['ID'];?>_DATUM" size="7" type="hidden" value="<?=$Datum_anzeige;?>" />
			<input name="<?=$row['ID'];?>_Heim_Team" size="25" type="hidden" value="<?=$row['Heim_Team'];?>" />
			<input name="<?=$row['ID'];?>_Ausw_Team" size="25" type="hidden" value="<?=$row['Ausw_Team'];?>" />
            <input name="<?=$row['ID'];?>_Heim_Team_ID" size="25" type="hidden" value="<?=$row['Heim_Team_ID'];?>" />
			<input name="<?=$row['ID'];?>_Ausw_Team_ID" size="25" type="hidden" value="<?=$row['Ausw_Team_ID'];?>" />
			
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
			</td>
		</tr>
    	</form>
		<?php 
		$maxspieltag = 0;
	    $maxspieltag = getAnzahlSpieltage($Saison, $Liga, $Wettbewerb, $DBConn1);
		If ($Wettbewerb == 'liga') 
		{
		    ?>
		    <form action="../liga-<?php echo $Liga;?>/spieltag-bearbeiten-liga-<?php echo $Liga;?>" method="post">
		    <?php 
		}
		elseif ($Wettbewerb == 'dfb')
		{
		    ?>
		    <form action="../admin-dfb-pokal/spieltag-bearbeiten-dfb" method="post">
		    <?php
		}
		elseif ($Wettbewerb == 'cl')
		{
		    ?>
		    <form action="../admin-cl/spieltag-bearbeiten-cl" method="post">
		    <?php
		}
		elseif ($Wettbewerb == 'el')
		{
		    ?>
		    <form action="../admin-el/spieltag-bearbeiten-el" method="post">
		    <?php
		}
		else
		{
		    ?>
		     <form action="../liga-<?php echo $Liga;?>/spieltag-bearbeiten-liga-<?php echo $Liga;?>" method="post">
		    <?php
		}
		
		?>    	
			<tr>
				<td colspan="8" style="vertical-align: middle; text-align: center;" >
					<?php 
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
						<input class="btn" style="width: 30px;<?php echo $styletext;?>" type="submit"  name="Spieltagsauswahl_bearbeiten" value="<?php echo $i;?>" /></input>
					<?php 
					}
					
					?>
				</td>
			</tr>
		</form>
	</table> 
	<table class="table" border="1">
		<tr>
			<td id="tablefooter" style="vertical-align: middle; text-align: center; width: 20%;" >
				<form action="../admin-dashboard" method="post">
					<input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input>
				</form>
			</td>
			<td id="tablefooter" style="vertical-align: middle; text-align: center; width: 20%;" >
				<form action="../admin-auswerten" method="post">
					<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
					<input type="hidden" name="liga" value="<?php echo $Liga;?>" /></input>
					<input type="hidden" name="wettbewerb" value="<?php echo $Wettbewerb;?>" /></input>
					<input type="hidden" name="Spieltagsauswahl_bearbeiten" value="<?php echo $Spieltagsauswahl;?>" /></input>			
					<input class="btn" type="submit" value="Spieltag auswerten" /></input>
				</form>
			</td>
			<td id="tablefooter" style="vertical-align: middle; text-align: center; width: 20%;" >
				<form action="../admin-auswerten" method="post">
					<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
					<input type="hidden" name="liga" value="<?php echo $Liga;?>" /></input>
					<input type="hidden" name="wettbewerb" value="<?php echo $Wettbewerb;?>" /></input>
					<input type="hidden" name="Spieltagsauswahl_bearbeiten" value="<?php echo $Spieltagsauswahl;?>" /></input>	
					<input type="hidden" name="auswertungkomplett" value="1" /></input>
			
	<?php 
	if ((((strtolower($Wettbewerb) == 'cl') OR (strtolower($Wettbewerb) == 'el')) AND ($Spieltagsauswahl >= 8)) OR (strtolower($Wettbewerb) == 'dfb')) //Europapokal letzter Vorrundespieltag und folgende oder DFB-Pokal
	{
	?>
					<input class="btn" type="submit" value="Spieltag komplett auswerten" /></input>
	<?php 
	}
	else
	{
	?>
					<input class="btn" type="submit" disabled="disabled" value="Spieltag komplett auswerten" /></input>	
	<?php 	
	}
	?>		
				</form>
			</td>
			<td id="tablefooter" style="vertical-align: middle; text-align: center; width: 20%;" >
				<form action="../admin-auslosen" method="post">
					<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
					<input type="hidden" name="liga" value="<?php echo $Liga;?>" /></input>
					<input type="hidden" name="wettbewerb" value="<?php echo $Wettbewerb;?>" /></input>
					<input type="hidden" name="Spieltagsauswahl_bearbeiten" value="<?php echo $Spieltagsauswahl;?>" /></input>	
					<input type="hidden" name="auslosen" value="1" /></input>
			
	<?php 
	if (($tippspielpaarungen_ausgelost == 0) AND ((((strtolower($Wettbewerb) == 'cl') OR (strtolower($Wettbewerb) == 'el')) AND ($Spieltagsauswahl >= 8)) OR (strtolower($Wettbewerb) == 'dfb')))// Funktion ermittelt, ob für den auszulosenden Spieltag schon Paarungen existieren
	{
	?>
					<input class="btn" type="submit" value="Paarungen auslosen" /></input>
	<?php 
	}
	else
	{
	?>
					<input class="btn" type="submit" disabled="disabled" value="Paarungen auslosen" /></input>	
	<?php 	
	}
	?>		
				</form>
			</td>
			<td id="tablefooter" style="vertical-align: middle; text-align: center; width: 20%;" >
				<form action="../admin-neue-runde" method="post">
					<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
					<input type="hidden" name="liga" value="<?php echo $Liga;?>" /></input>
					<input type="hidden" name="wettbewerb" value="<?php echo $Wettbewerb;?>" /></input>
					<input type="hidden" name="Spieltagsauswahl_bearbeiten" value="<?php echo $Spieltagsauswahl;?>" /></input>	
					<input type="hidden" name="auslosen" value="1" /></input>
			
	<?php 
	if (($spieltagabgeschlossen <> 1) AND ($anzahlSpieltage == $Spieltagsauswahl) AND ((((strtolower($Wettbewerb) == 'cl') OR (strtolower($Wettbewerb) == 'el')) AND ($Spieltagsauswahl >= 8)) OR (strtolower($Wettbewerb) == 'dfb')))// Wenn Spieltag komplett und noch kein neuer angelegt
	{
	?>
					<input class="btn" type="submit" value="Neue Runde" /></input>
	<?php 
	}
	else
	{
	?>
					<input class="btn" type="submit" disabled="disabled" value="Neue Runde" /></input>	
	<?php 	
	}
	?>		
				</form>
			</td>
			
		</tr>
	</table>



	