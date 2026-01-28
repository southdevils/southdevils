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
    $Spieltaganzeige = 0;

    
    if ($Saison == "")
    {
       $Saison = getAktuelleSaison($DBConn1);
    }
    
    if (($Spieltagsauswahl == "") or ($Spieltagsauswahl == 0))
    {
    	$Spieltagsauswahl = 8; //Vorrunde
    }

?>


    <?  //alle spiele auslesen
	If ($Spieltagsauswahl > 0)
	{
		//Welche Spieltage sollen angezeigt werden
		$start = 1;
		$ziel = 8;
		$spalten= 12;
		$Spieltag =0;
	
	?>
        <table border="1" class="table" style="text-align:center;">
		<tr id="tr_Col_DBlue">
			<td colspan="<?=$spalten;?>" style="text-align:center; height:40px; font-size: 180%; vertical-align: middle;"  id="tr_col_DBlue">Aktueller Stand in der Vorrunde</td>
		</tr>  	
		<tr id="tr_Col_Blue" style="font-size: 180%; height:40px;">
			<th width="10%"  style="vertical-align: middle;">Pl.</th>
			<th width="20%"  style="vertical-align: middle;">Spielername</th>
			<th width="10%"  style="vertical-align: middle;">Pkt</th>
            <?
            for ($i=$start;$i<=$ziel;$i++)
            {
			?>
				<th style="width:40px; vertical-align: middle;"><a style="color: white;" href="index.php/europa-league/spieltagsuebersicht-el?spieltagsauswahl=<?php echo $i;?>"><?=$i;?></a></th>
			<?
			}
			?>
			<th width="10%" style="vertical-align: middle;">&Oslash;</th>
		</tr>
	<? 
				
		//Die maximale Punktzahl eines Spielers ermitteln:
		$SQL = "select username, sum(punkte) as maxpunkte from tippspieltipps where saison = $Saison and wettbewerb = '$Wettbewerb' group by username, spieltag order by maxpunkte desc limit 1";
		$result_Maxpunkte= $DBConn1->query($SQL);
		while ($row_Maxpunkte= $result_Maxpunkte->fetch_assoc())
		{
			$Maxpunkte = $row_Maxpunkte["maxpunkte"];
		}

		$platz = 0;
		$SQL = "select username as tippspieluser, tippspieluserID, sum(punkte) as gesamtpunkte from tippspieltipps where Spieltag < 9 AND Saison = $Saison and Wettbewerb = '$Wettbewerb' group by username order by gesamtpunkte desc;";		
		$result_Tipppunkte= $DBConn1->query($SQL);
		while ($row_Tipppunkte= $result_Tipppunkte->fetch_assoc())
		{
			$tippuserGesamtpunkte = 0;
			$platz++;
			$tippuserID = $row_Tipppunkte["tippspieluserID"];
			$tippspieluser =  $row_Tipppunkte["tippspieluser"];
			$tippuserGesamtpunkte = $row_Tipppunkte["gesamtpunkte"];
			$punkte = "";
			$CLASSID = "B_Col_Normal";

			if ($tippuserID == $userID)
			{
				$CLASSIDUSER = "tr_Col_VLBlue";
			}
			else
			{
				$CLASSIDUSER = "";
			}
		?>
            <tr>
            <? 
            if ($platz <= 16)
            {
            	$CLASSIDPLATZ = "tr_Col_Green";
            }
            else 
            {
                $CLASSIDPLATZ = "tr_Col_Blue";
            }
			?>
                    
            <td id="<?=$CLASSIDPLATZ;?>"><?=$platz;?></td>
            <td id="<?=$CLASSIDUSER;?>" style="text-align:left;"><?=$tippspieluser;?></td>
            <td id="B_Col_VLBlue"><?=$tippuserGesamtpunkte;?></td>
            <?
			$CLASSID = "B_Col_Normal";
			for($j=$start;$j<=$ziel;$j++)
			{
				$punkte = "";
				$CLASSID = "B_Col_Normal";
				//Punkte für jeden Spieltag und user ermitteln
				$SQL = "select username, tippspieluserID, sum(punkte) as spieltagspunkte from tippspieltipps where Saison = $Saison and Spieltag = $j AND tippspieluserID = $tippuserID and Wettbewerb = '$Wettbewerb' group by username, tippspieluserID order by spieltagspunkte desc;";
				$result_Spieltagspunkte= $DBConn1->query($SQL);
				while ($row_Spieltagspunkte= $result_Spieltagspunkte->fetch_assoc())
				{
					$punkte = 0;
					$punkte = $row_Spieltagspunkte["spieltagspunkte"];
					
						if ($punkte == "")
						{
							$CLASSID = "B_Col_Normal";
						}
						elseif ($punkte == $Maxpunkte)
						{
							$CLASSID = "B_Col_RED";
						}
						else
						{
							$CLASSID = "B_Col_Normal";
						}

				}								
                ?>
                <td id="<?=$CLASSID;?>"><?=$punkte;?></td>
                <?
			}
							
			$durchschnitt = 0;
			
			//Durchschnitt ermitteln
			$SQL = "select username, Sum(punkte) as durchschnittspunkte from tippspieltipps where saison = $Saison AND tippspieluserID = $tippuserID AND wettbewerb = '$Wettbewerb' group by username, tippspieluserID";
			$result_Durchschnittspunkte= $DBConn1->query($SQL);
			while ($row_Durchschnittspunkte= $result_Durchschnittspunkte->fetch_assoc())
			{
				If ($Spieltagsauswahl > 0)
				{
					$durchschnittspunkte = $row_Durchschnittspunkte["durchschnittspunkte"] / $Spieltagsauswahl;
				}
				else
				{
					$durchschnittspunkte = 0;
				}
			}
			?>
                           	<td id="B_Col_VLBlue"><?=round($durchschnittspunkte,2);?></td>
                    </tr>
                <?
		} //while ($row_Tipppunkte= $result_Tipppunkte->fetch_assoc())
		?>
        </table>
		<form action="../dashboard" method="post">
        <table class="table">
            <tr id="tr_Col_DBlue">
                <td><font color="#FF0000"><b>rot markiert = </b></font> Beste Spieltagswertung</td>
            </tr>
			<tr>
				<td id="tablefooter" colspan="6" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
		</table>
		</form>
        <? 
	} //If ($Spieltagsauswahl > 0 )
	
	echo "<p></p>";
	If ($Spieltagsauswahl > 8 )
	{
	?>
		<table border="1" class="table">
			<tr id="tr_Col_DBlue">
				<td colspan="5" style="text-align:center; height:40px; font-size: 180%; vertical-align: middle;"  id="tr_col_DBlue">KO-Runde</td>
			</tr>  	
	        <tr id="tr_Col_DBlue">
	            <th width="12%">Datum</th>
	            <th width="27%">Heim</th>
	            <th width="27%">Auswärts</th>
	            <th width="14%">Erg.</th>
	            <th width="10%">Erg. 90</th>
	        </tr>
	        
		<?php 
		$Spieltag = 9;
        if ($Spieltagsauswahl == 0)
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";   
        }
        else 
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Spieltag > 8 and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";
        }
        $result = $DBConn1->query($SQL);
        while ($row = $result->fetch_assoc())
        {
            // Datum ermitteln und überprüfen auf ersten Spieltag usw...
            $Datum_anzeige =  $row["Datum"] . " " . $row["Uhrzeit"]; 
            $Datum_anzeige = date("d.m.Y", strtotime($Datum_anzeige));
        
            //sobald ein neuer Spieltag beginnt Blaue Zeile mit oder ohne Tabellenlink einfügen
            if ($Spieltag != $row["Spieltag"])
            {
        
                if ($Spieltag == 0) 
                {
                    $Spieltag = $Spieltag; //dummy
                    $Spieltaganzeige = getEuropaRundenbezeichnung($row["Spieltag"], $Saison, $Wettbewerb);
                }
                else
                {
                	$Spieltaganzeige = getEuropaRundenbezeichnung($Spieltag+1, $Saison, $Wettbewerb);                           	
                }
            ?>
            <tr>
                <td colspan="5" id="tr_Col_Blue" style="height: 30px; text-align: center; vertical-align:middle; font-size: 150%;"><a style="color: white;" href="index.php/europa-league/spieltagsuebersicht-el?spieltagsauswahl=<?php echo $Spieltag+1;?>"><?php echo $Spieltaganzeige;?></a></td>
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
            $Heim_Team = mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');
            $Ausw_Team = mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');
            ?>	
                <tr>
                    <td style="text-align: center;"><?=$Datum_anzeige;?></td>
                    <td <?=$bgcolorheim;?>><?=mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');?></td>
                    <td <?=$bgcolorausw;?>><?=mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');?></td>
                    <td style="text-align: center;"><?=$row["Heim_Tore"];?> : <?=$row["Ausw_Tore"];?> <?=$row["Bemerkung"];?></td>
                    <td style="text-align: center;"><?=$row["Heim_Tore_90"];?> : <?=$row["Ausw_Tore_90"];?></td>
            <?
                    $Spieltag = $row["Spieltag"];
        } //while ($row = $result->fetch_assoc())
            ?>	
        </tr>
		<form action="../dashboard" method="post">
		<tr>
			<td id="tablefooter" colspan="6" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
		</tr>
		</form>
    </table>
    <?php 
	} //else
    
    ?>