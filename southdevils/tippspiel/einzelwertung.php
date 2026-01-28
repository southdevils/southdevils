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
    $Spieltagsauswahl = $formVars["spieltagsauswahl"];  //Spieltagsauswahl auf Tippspiel-Seite
    $Spieltaganzeige = "";
    
    
    if ($Saison == "")
    {
        $Saison = getAktuelleSaison($DBConn1);
    }
    if ($Spieltagsauswahl == "")
    {
        $Spieltagsauswahl = getAktuellenSpieltag($Saison, $Liga, $Wettbewerb, $DBConn1);
    }
    if ($Spieltagsauswahl == 0) // Gucken, ob es schon einen Spieltag gibt und wenn ja, wird der gesetzt
    {
        $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
    }
    // maximale Breite
    $breite= 900;

    
    //Erster und letzter Spieltag definieren
    if ($Spieltagsauswahl > 17)
    {
        $start = 18;
        $ziel = 34;
    }
    else
    {
        $start = 1;
        $ziel = 17;
        
    }
    
    $maxpunkte = getMaxPunkteFromSaison($Saison, $Liga, $DBConn1);
    
    $SQL  = "SELECT ROW_NUMBER() OVER (ORDER BY Gesamtpunkte desc, username, spieltag) AS Platz,";
    $SQL .= "username, SUM(punkte) as Gesamtpunkte,";
    for ($i=$start;$i<=$ziel;$i++)
    {
        $SQL .= "SUM(CASE WHEN spieltag = $i AND punkte > -1 THEN punkte ELSE 0 END) as Spieltag$i,";
    }
    $SQL .= "tippspieluserID ";
    $SQL .= "FROM tippspieltipps ";
    $SQL .= "WHERE Saison = $Saison AND Wettbewerb = '$Wettbewerb' AND Liga = $Liga AND Spieltag <= $ziel ";
    $SQL .= "GROUP BY username, tippspieluserID ";
    $SQL .= "ORDER BY Gesamtpunkte desc, username, spieltag";
    
    ?>
    
			<table border="1" class="table" style="text-align:center;">
				<tr id="tr_Col_DBlue">
					<td colspan="22" align="center" id="tr_col_DBlue">Aktueller Stand nach dem <?=$Spieltagsauswahl;?>. Spieltag</td>
				</tr>  	
				<tr id="tr_Col_Blue">
					<th>Pl.</th>
					<th>Spielername</th>
					<th>Pkt</th>
                    <?
                    for ($i=$start;$i<=$ziel;$i++)
					{
					?>
					<th style="width:35px;"><?=$i;?></th>
					<?
					}
					?>
					<th>Hin</th>
					<th >&Oslash;</th>
				</tr>
				<?php 
				$result_einzelwertung = $DBConn2->query($SQL);
				while ($row_einzelwertung= $result_einzelwertung->fetch_assoc())
				{
				    $userid_tippspiel = $row_einzelwertung['tippspieluserID'];
				    $hinrundenpunkte = 0;
				    $SQL2 = "select username, sum(punkte) as hinrundenpunkte from tippspieltipps where saison = $Saison and Liga = $Liga and spieltag <= 17 AND tippspieluserID = $userid_tippspiel AND wettbewerb = 'Liga' group by username, tippspieluserID";
				    $result_hinrundenpunkte= $DBConn3->query($SQL2);
				    while ($row_hinrundenpunkte= $result_hinrundenpunkte->fetch_assoc())
				    {
				        $hinrundenpunkte = $row_hinrundenpunkte["hinrundenpunkte"];
				    }
				    
				    $Gesamtpunkte= 0;
				    if ($row_einzelwertung['Gesamtpunkte'] > -1)
				    {				        
				        $Gesamtpunkte = $row_einzelwertung['Gesamtpunkte'];
				    }
				    if ($hinrundenpunkte == "")
				    {
				        $hinrundenpunkte = 0;
				    }
				    
				    if ($userid_tippspiel == $tippspieluserID)
				    {
				    	$CLASSIDUSER='tr_Col_LBlue';
				    }
				    else 
				    {
				    	$CLASSIDUSER='';
				    }
				    
				?>				    
				<tr>
					<td id="B_Col_DBlue"><?=$row_einzelwertung['Platz'];?></td>
                        <td id="<?=$CLASSIDUSER;?>" style="text-align:left;"><?=$row_einzelwertung['username'];?></td>
                        <td id="B_Col_VLBlue"><?=$Gesamtpunkte;?></td>
                        <?
                        for ($i=$start;$i<=$ziel;$i++)
    					{
    						if ($row_einzelwertung['Spieltag'.$i] == $maxpunkte)
    						{
    							$styletext = "color: red;";
    						}
    						else 
    						{
    							$styletext = "";
    						}
    						
    						
    					?>
    					<td style="width:30px; <?php echo $styletext;?>"><?=$row_einzelwertung['Spieltag'.$i];?></td>
    					<?
    					}
    					$Durchschnitt = ($row_einzelwertung['Gesamtpunkte'] / $Spieltagsauswahl); 
    					?>
    					<td style="width:40px;"><?php echo $hinrundenpunkte;?></td>
                        <td style="width:40px;"><?php echo round($Durchschnitt,2);?></td>
			    </tr>
				<?php     
				} //($row_einzelwertung= $result_einzelwertung->fetch_assoc())
				
				?>
				 <tr id="tr_Col_DBlue" >
                <td colspan="22"><font color="#FF0000"><b>rot markiert = </b></font> Beste Spieltagswertung</td>
            </tr>
			</table>
			</form>
