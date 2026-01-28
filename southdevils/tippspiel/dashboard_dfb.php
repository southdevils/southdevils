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
?>
	<table border="1" class="table">
        <tr id="tr_Col_DBlue">
            <th width="12%">Datum</th>
            <th width="27%">Heim</th>
            <th width="27%">Auswärts</th>
            <th width="14%">Erg.</th>
            <th width="10%">Erg. 90</th>
        </tr>

    <?  //alle spiele auslesen
        
        if ($Spieltagsauswahl == 0)
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";   
        }
        else 
        {
            $SQL = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Spieltag = $Spieltagsauswahl and Wettbewerb = '$Wettbewerb' Order By Spieltag, ID";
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
                    $Spieltaganzeige = getDFBRundenbezeichnung(1, $Saison);
                }
                else
                {
                     $Spieltaganzeige = getDFBRundenbezeichnung($Spieltag+1, $Saison);                           	
                }
            ?>
            <tr>
                <td colspan="5" id="tr_Col_Blue" style="height: 30px; text-align: center; vertical-align:middle; font-size: 150%;"><a style="color: white;" href="index.php/dfb-pokal/spieltagsdetails-dfb?spieltagsauswahl=<?php echo $Spieltag+1;?>"><?php echo $Spieltaganzeige;?></a></td>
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
                }
            ?>	
            </tr>
			<form action="../dashboard" method="post">
			<tr>
				<td id="tablefooter" colspan="6" style="vertical-align: middle; text-align: center;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
			</form>
        </table>