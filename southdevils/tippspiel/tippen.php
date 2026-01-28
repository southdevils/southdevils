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
	$Spieltagsauswahl = $formVars["Spieltagsauswahl_tippen"];  //Spieltagsauswahl auf Tippspiel-Seite
	
	
	if ($Saison == "")
	{
		$Saison = getAktuelleSaison($DBConn1);
	}
	
	if ($Spieltagsauswahl == 0)
	{
	    $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
	}

	$Hinweistext = "";
	If ($Wettbewerb == 'el' and $tippspielbenutzer->getElteilnahme() == 0)
	{
	  $Hinweistext = "Du nimmst nicht an der Europa League teil";
	}
	elseif ($Wettbewerb == 'el' and $tippspielbenutzer->getElrunde() <= getAnzahlSpieltage($Saison, 0, $Wettbewerb, $DBConn1) AND $tippspielbenutzer->getElteilnahme() == 1 and getAnzahlSpieltage($Saison, 0, $Wettbewerb, $DBConn1) > 8)
	{
	    $Hinweistext = "Du bist bereits ausgeschieden. (ELRunde = " . $tippspielbenutzer->getElrunde() . ", n. Spieltag = " . getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1)."" ;
	}
	elseif ($Wettbewerb == 'cl' and $tippspielbenutzer->getClteilnahme() == 0)
	{
	  $Hinweistext =  "Du nimmst nicht an der Champions League teil";
	}
	elseif ($Wettbewerb == 'cl' and $tippspielbenutzer->getClrunde() <= getAnzahlSpieltage($Saison, 0, $Wettbewerb, $DBConn1) AND $tippspielbenutzer->getClteilnahme() == 1 and getAnzahlSpieltage($Saison, 0, $Wettbewerb, $DBConn1) > 8)
	{
	    $Hinweistext = "Du bist bereits ausgeschieden. (CLRunde = " . $tippspielbenutzer->getClrunde() . ", n. Spieltag = " . getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1) ."" ;
	}
	elseif ($Wettbewerb == 'dfb' and $tippspielbenutzer->getDfbteilnahme() == 0)
	{
	    $Hinweistext =  "Du nimmst nicht am DFB-Poakl teil";
	}
	elseif ($Wettbewerb == 'dfb' and $tippspielbenutzer->getDfbrunde() < getAnzahlSpieltage($Saison, $Liga, $Wettbewerb, $DBConn1) AND $tippspielbenutzer->getDfbteilnahme() == 1)
	{
	    $Hinweistext = "Du bist bereits ausgeschieden. (DFBRunde = " . $tippspielbenutzer->getDfbrunde() . ", n. Spieltag = " . getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1) ."" ;
	}
	else 
	{
	    $Hinweistext = "";
	}
	 
	If ($Hinweistext == "")
    {
	 
?>
<form action="../tipps-eintragen" method="post">
	<table class="table" border="1">
		<tr id="tr_Col_Black">
			<th>Datum</th>
			<th>Heim</th>
			<th>Auswärts</th>
			<th>Heim</th>
			<th>Ausw</th>
			<th>Info</th>
		</tr>
		<tr id="tr_Col_DBlue">
			<td colspan="6" style="vertical-align: middle; text-align: center;"><?=$Spieltagsauswahl;?>. Spieltag</td>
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
			$Heim_Tipp  = $_SESSION[$varheim]; // Heimtore des 1. Spiels
			$Ausw_Tipp  = $_SESSION[$varausw]; // Auswtore des 1. Spiels

			if (($Heim_Tipp == "") AND ($Ausw_Tipp == ""))
				{
				    $result2 = $DBConn2->query("SELECT Heim_Tipp, Ausw_Tipp FROM tippspieltipps WHERE SpielID = $SpielID AND tippspieluserID = $tippspieluserID and aktiv = 1");
					
				    while ($row_Tipps= $result2->fetch_assoc())
					{
						$Heim_Tipp = $row_Tipps["Heim_Tipp"];
						$Ausw_Tipp = $row_Tipps["Ausw_Tipp"];
					}
				}
		?>	
		<tr>
			<td style="vertical-align: middle;"><? echo $Datum_anzeige . "  "; if ($erlaubt == 0) echo '&nbsp;<img width="12px" src="images/southdevils/icons/rot_kreuz.png">';?></td>
			<td style="vertical-align: middle;"><?=mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');?></td>
			<td style="vertical-align: middle;"><?=mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');?></td>
			
		<?php 
		    if ($erlaubt == 1) 
		    {
		        $erlaubt_count++;
		?>
				<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Heim_Tore" size="1" type="text" value="<?=$Heim_Tipp;?>" /></input></td>
				<td style="vertical-align: middle; text-align: center;"><input id="input_tippen" name="<?=$row['ID'];?>_Ausw_Tore" size="1" type="text" value="<?=$Ausw_Tipp;?>" /></input></td>		        
		<?php 
		    }
		    else 
		    {
		?>
		   		<td style="vertical-align: middle; text-align: center;"><? echo $Heim_Tipp;?></td>
				<td style="vertical-align: middle; text-align: center;"><? echo $Ausw_Tipp;?></td>
				<input name="<?=$row['ID'];?>_Heim_Tore" size="25" type="hidden" value="<?=$Heim_Tipp;?>" />
				<input name="<?=$row['ID'];?>_Ausw_Tore" size="25" type="hidden" value="<?=$Ausw_Tipp;?>" />
		        
		<?php
		    }
		?>			
			<td style="vertical-align: middle; text-align: center;"><a style="color:#FFFFFF;" target="_blank" href="index.php/statistik?SpielID=<?=$row["ID"];?>"><img src="images/southdevils/icons/info.gif" border="0" /></a></td>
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
			<td colspan="6" style="vertical-align: middle; text-align: center;">
				<input type="submit" class="btn" value="Eintragen" />
				<input type="hidden" name="Spieltagsauswahl_tippen" value="<?=$Spieltagsauswahl;?>" />
				<input type="hidden"  name="saison" value="<?=$Saison;?>" /></input>
				<input type="hidden"  name="liga" value="<?=$Liga;?>" /></input>
				<input type="hidden"  name="wettbewerb" value="<?=$Wettbewerb;?>" /></input>
				<input type="hidden"  name="erlaubt_count" value="<?=$erlaubt_count;?>" /></input>
			</td>
		</tr>
    	</form>
		<?php 
		$maxspieltag = 0;
	    $maxspieltag = getAnzahlSpieltage($Saison, $Liga, $Wettbewerb, $DBConn1);
		If ($Wettbewerb == 'liga') 
		{
		    ?>
		    <form action="../<?php echo $Liga;?>-liga/tipps-abgeben-<?php echo $Liga;?>-liga" method="post">
		    <?php 
		}
		elseif ($Wettbewerb == 'dfb')
		{
		    ?>
		    <form action="../dfb-pokal/tipps-abgeben-dfb" method="post">
		    <?php
		}
		elseif ($Wettbewerb == 'cl')
		{
		    ?>
		    <form action="../champions-league/tipps-abgeben-cl" method="post">
		    <?php
		}
		elseif ($Wettbewerb == 'el')
		{
		    ?>
		    <form action="../europa-league/tipps-abgeben-el" method="post">
		    <?php
		}
		else
		{
		    ?>
		     <form action="../<?php echo $Liga;?>-liga/tipps-abgeben-<?php echo $Liga;?>-liga" method="post">
		    <?php
		}
		
		?>    	
			<tr>
				<td colspan="6" style="vertical-align: middle; text-align: center;" >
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
						<input type="hidden" name="liga" value="1" /></input>
						<input type="hidden" name="wettbewerb" value="liga" /></input>
						<input class="btn" style="width: 30px;<?php echo $styletext;?>" type="submit"  name="Spieltagsauswahl_tippen" value="<?php echo $i;?>" /></input>
					<?php 
					}
					
					?>
				</td>
			</tr>
		</form>    	
		<form action="../dashboard" method="post">
			<tr>
				<td id="tablefooter" colspan="6" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
		</form>
</table>
<?php 
	}
    else 
    {
    ?>
    	<table class="table" border="1">
        <form action="../dashboard" method="post">
    		<tr id="tr_Col_Red">
    			<th>Hinweis</th>
    		</tr>
    		<tr>
    			<td><h3 style="text-align: center;"><?php echo $Hinweistext;?></h3></td>
    		</tr>
			<tr>
				<td id="tablefooter" colspan="6" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
		</form>
	</table>
    <?php         
    }
	
?>

	