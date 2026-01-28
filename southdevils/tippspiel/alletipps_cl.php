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
    $Spieltagsauswahl = $formVars["spieltagsauswahl"];  //Spieltagsauswahl auf Tippspiel-Seite
    $Spieltaganzeige = 0;

    
    if ($Saison == "")
    {
       $Saison = getAktuelleSaison($DBConn1);
    }
    
    if (($Spieltagsauswahl == "") or ($Spieltagsauswahl == 0))
    {
    	$Spieltagsauswahl = getAktuellenSpieltag($Saison, 0, $Wettbewerb, $DBConn2); //Vorrunde
    }

    
    
?>
     <table border="1" class="table">
     	<tr id="tr_Col_DBlue">
        	<th>Spiel</th>
            <th>Heim</th>
            <th>Auswärts</th>
            <th>Erg.</th>
            <th>Erg.90</th>		
        </tr>
        <tr>
        	<td colspan="5" style="text-align:center; height:30px; font-size: 130%; vertical-align: middle;"  id="B_Col_Blue"><?=$Spieltagsauswahl . ". Spieltag";?>:
            </td>
        </tr>
		<?  
		// Holt die Spiele für die ausgewählte Saison !
		// Anzeige der Paarungen und Ergebnisse
		$SQL = "SELECT * FROM saison WHERE Spieltag=$Spieltagsauswahl and Saison = $Saison and Wettbewerb = '$Wettbewerb' order by ID";
		$result_Spieltag= $DBConn1->query($SQL);
		while ($row = $result_Spieltag->fetch_assoc())
		{
			$SpielID = $row["ID"];
			$counter++;
			$team[$SpielID] = $row["Heim_Team"];
			$team2[$SpielID] = $row["Ausw_Team"];
			$tore[$SpielID] = $row["Heim_Tore_90"];
			$tore2[$SpielID] = $row["Ausw_Tore_90"];
			$tore_120[$SpielID] = $row["Heim_Tore"];
			$tore_120_2[$SpielID] = $row["Ausw_Tore"];
			$Bemerkung[$SpielID] = $row["Bemerkung"];
			?>	
			<tr>
				<td style="text-align:center;"><?=$counter;?></td>
				<td><?=mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');?></td>
				<td><?=mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');?></td>
				<td style="text-align:center;"><?=$row["Heim_Tore"];?> : <?=$row["Ausw_Tore"];?> <?=$row["Bemerkung"];?></td>
				<td style="text-align:center;"><?=$row["Heim_Tore_90"];?> : <?=$row["Ausw_Tore_90"];?> </td>
			<?			
				$Spieltag = $row["Spieltag"];
		}
		?>	
		</tr>
		</table>

        <table border="1">
			<tr>
				<td colspan="<?=$counter+2;?>" style="text-align:center; height:30px; font-size: 130%; vertical-align: middle;" id="B_Col_DBlue">Alle Tipps ( <?=$Spieltagsauswahl;?>. Spieltag )</td>
			</tr>  	
			<tr id="tr_Col_Blue">
				<th width="200px">Spielername</th>
				<th width="50px">Punkte</th>
			<?
				FOR($i=1; $i <= $counter; $i++)
				{	
			?>		
					<th style="width:35px;"><?=$i;?></th>
			<?
				}
			?>
			</tr>		
			<? 
			
		
		$SQL = "SELECT * FROM tippspieluser ";
		$SQL .= " WHERE aktiv <> 0 and clteilnahme= 1 and clrunde>= $Spieltagsauswahl order By username";

		
		$result_user= $DBConn1->query($SQL);
		while ($row_user= $result_user->fetch_assoc())
		{
			
			$tippspieluser = $row_user["ID"];
			
			//eigenen Spielernamen hervorheben
			if ($tippspieluser == $userID)
			{
				$CSSUserID = "tr_Col_LBlue";	
			}
			else
			{
				$CSSUserID = "";					
			}
			
			//Punkte summieren
			$SQL = "SELECT Sum(punkte) as tipppunkte FROM tippspieltipps WHERE tippspieluserID = $tippspieluser and tippspieltipps.aktiv <> 0 ";
			$SQL .= " AND spieltag = $Spieltagsauswahl AND saison = $Saison AND Wettbewerb = '$Wettbewerb'";
			
			$result_Tipppunkte= $DBConn1->query($SQL);
			while ($row_Tipppunkte= $result_Tipppunkte->fetch_assoc())
			{
				$tipppunkte = $row_Tipppunkte['tipppunkte'];
			}
			
			?>
			<tr>
				<td id="<?=$CSSUserID;?>"><?=$row_user['username'];?></td>
				<td id="<?=$CSSUserID;?>" style="text-align:center;"><?=$tipppunkte;?></td>
			
			<?
			// Ermitteln aller Tipps und Anzege aller Tipps der Spieler
			$SQL = "SELECT * FROM tippspieltipps WHERE tippspieluserID = $tippspieluser and tippspieltipps.aktiv <> 0 ";
			$SQL .= " AND spieltag = $Spieltagsauswahl AND saison = $Saison and Wettbewerb = '$Wettbewerb' order By username, SpielID";
			
			$result_Tipps= $DBConn1->query($SQL);
			while ($row_Tipps= $result_Tipps->fetch_assoc())
			{
				if ($tore[$row_Tipps['SpielID']] <> "")
				{
					//Ergebnis korrekt
					if (($row_Tipps['Heim_Tipp'] == $tore[$row_Tipps['SpielID']]) AND ($row_Tipps['Ausw_Tipp'] == $tore2[$row_Tipps['SpielID']]))
					{
						$CSSID = "tr_Col_DBlue";
					}
					//Differenz korrekt
					elseif (($row_Tipps['Heim_Tipp'] - $row_Tipps['Ausw_Tipp']) == ($tore[$row_Tipps['SpielID']] - $tore2[$row_Tipps['SpielID']]))
					{
						$CSSID = "tr_Col_LBlue";
					}
					//Wenn nur S/U/N korrekt
					elseif ( ( ($tore[$row_Tipps['SpielID']]>$tore2[$row_Tipps['SpielID']]) && ($row_Tipps['Heim_Tipp']>$row_Tipps['Ausw_Tipp']) ) OR ( ($tore[$row_Tipps['SpielID']]==$tore2[$row_Tipps['SpielID']]) && ($row_Tipps['Heim_Tipp']==$row_Tipps['Ausw_Tipp']) ) OR ( ($tore[$row_Tipps['SpielID']]<$tore2[$row_Tipps['SpielID']]) && ($row_Tipps['Heim_Tipp']<$row_Tipps['Ausw_Tipp']) ) )
					{
						$CSSID = "tr_Col_VLBlue";
					}
	
					//Falsch
					else
					{
						$CSSID = "";
					}
				}
				else
				{
					$CSSID = "";
				}
				$SpielID = $row_Tipps['SpielID'];
				$erlaubt = isTippabgabeFuerSpielErlaubt($SpielID, $DBConn1);
				
				
				if ($erlaubt == 0)
				{
					?>
					<td id="<?=$CSSID;?>" style="text-align:center;">{tip style="blue" title="Ergebnis" content="<?=mb_convert_encoding($team[$row_Tipps['SpielID']], 'UTF-8', 'ISO-8859-1');?>-<?=mb_convert_encoding($team2[$row_Tipps['SpielID']], 'UTF-8', 'ISO-8859-1');?> <?=$tore_120[$row_Tipps['SpielID']];?>:<?=$tore_120_2[$row_Tipps['SpielID']];?> <?=$Bemerkung[$row_Tipps['SpielID']];?> ( Nach 90 min: <?=$tore[$row_Tipps['SpielID']];?>:<?=$tore2[$row_Tipps['SpielID']];?> )"}<?=$row_Tipps['Heim_Tipp'];?>:<?=$row_Tipps['Ausw_Tipp'];?>{/tip}</td>
					<?php 
		   	    }
		   	    else 
		   	    {
		   	    	?>
					<td id="<?=$CSSID;?>" style="text-align:center;">{tip style="blue" title="Ergebnis" content="<?=mb_convert_encoding($team[$row_Tipps['SpielID']], 'UTF-8', 'ISO-8859-1');?>-<?=mb_convert_encoding($team2[$row_Tipps['SpielID']], 'UTF-8', 'ISO-8859-1');?> <?=$tore_120[$row_Tipps['SpielID']];?>:<?=$tore_120_2[$row_Tipps['SpielID']];?> <?=$Bemerkung[$row_Tipps['SpielID']];?> ( Nach 90 min: <?=$tore[$row_Tipps['SpielID']];?>:<?=$tore2[$row_Tipps['SpielID']];?> )"}<?php echo "?";?>:<?php echo "?";?>{/tip}</td>
					<?php 
		   	    	
		   	    }
				
			}
			?>			
			</tr>
			<?
		}
	?>
		</table>

		<table class="table">
		<form action="../champions-league/spieltagsuebersicht-cl" method="post">
		<tr>
			<td colspan="<?php echo $Spaltenzahl;?>" style="vertical-align: middle; text-align: <?php echo $alignment;?>;" >Spieltag: 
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
				<input type="hidden" name="liga" value="0" /></input>
				<input type="hidden" name="wettbewerb" value="cl" /></input>
				<input class="btn" style="width: 30px;<?php echo $styletext;?>" type="submit"  name="spieltagsauswahl" value="<?php echo $i;?>" /></input>
			<?php 
			}
			
			?>
			</td>
		</tr>
		</form>
	   	<form action="../champions-league" method="post">
			<tr>
				<td id="tablefooter"  style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
		</form>
		</table>