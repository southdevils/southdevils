<?php
include_once '../db.php';
include_once '../funktionen.php';
include_once '../sql/sql.php';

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

$aktuelleSaison = getAktuelleSaison($DBConn1);
$aktuellerSpieltag = getNaechstenSpielTag($aktuelleSaison, 'dfb', 0, $DBConn2);


$matchCount = 34;
$current = 1;
$error = false;
$import = true;

// Check and assign the current game day
if (!empty($_GET["spieltag"])) {
    $spieltag = (int) $_GET["spieltag"];
    if ($spieltag > 0 && $spieltag <= $matchCount) {
        $current = $spieltag;
    } else {
        $error = true;
    }
}

// Retrieve the data for the current matchday from the OpenLigaDB API
 echo $url = sprintf("https://api.openligadb.de/getmatchdata/dfb/$aktuelleSaison/$aktuellerSpieltag"  , $current);
//echo $url = sprintf("https://api.openligadb.de/getmatchdata/dfb/$aktuelleSaison/1"  , $current);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

$output = curl_exec($ch);

if ($output === false) {
    die("Error when requesting the API: " . curl_error($ch));
}

curl_close($ch);

// Decoding the API response
$matches = json_decode($output, true);

if ($matches === null) {
    die("Error processing API response: " . json_last_error_msg());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"/>
    <title>OpenLigaDB - PHP Sample</title>

    <style>
        body {
            font-family: Arial;
        }

        td {
            padding: 3px 5px 3px 5px;
        }

        table {
            margin-top: 30px;
        }

        .error {
            border: 1px solid red;
        }
    </style>
</head>

<body>
<div>
    <table>
        <thead>
        <tr>
            <th>Datum</th>
            <th>Uhrzeit</th>
            <th>Spieltag</th>
            <th>Erg (DB)</th>
            <th>Team1</th>
            <th>Team2</th>
            <th>Tore1 (90)</th>
            <th>Tore2 (90)</th>
            <th>Tore1 (n.V.)</th>
            <th>Tore2 (n.V.)</th>
            <th>Tore1 (n.E.)</th>
            <th>Tore2 (n.E.)</th>
            <th>Wettbewerb</th>
            <th>Liga</th>
            <th>SpielID</th>
            <th>MatchID</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $Wettbewerb = "dfb";
        $Liga = "0";
        $SpielID = 0;
        $betroffeneZeilen = 0;
     
        foreach ($matches as $match) 
        {
            
            $teile = explode("T", $match["matchDateTime"]);
            $Datum = $teile[0]; // Teil1
            $Uhrzeit =  $teile[1]; // Teil2
            
            $Spieltag = $match["group"]["groupOrderID"];
            $HeimTeam = $match["team1"]["teamName"];
            $AuswTeam = $match["team2"]["teamName"];
            $HeimTeamName= mb_convert_encoding($HeimTeam, 'cp1252', 'utf-8');
            $AuswTeamName= mb_convert_encoding($AuswTeam, 'cp1252', 'utf-8');
            
            //Namen bereinigen
           
            $HeimTeamName = TeamnamenErsetzen($HeimTeamName);
            $AuswTeamName = TeamnamenErsetzen($AuswTeamName);
           
            
            $HeimTeamID = getTeamID($HeimTeamName, $DBConn3);
            $AuswTeamID = getTeamID($AuswTeamName, $DBConn3);
            $MatchID = $match["matchID"];
            $HeimTore90 = $match["matchResults"][1]["pointsTeam1"]; //Endergebnis nach 90
            $AuswTore90 = $match["matchResults"][1]["pointsTeam2"];
            $HeimToreNV = $match["matchResults"][2]["pointsTeam1"]; //Ergebnis nach Verlängerung
            $AuswToreNV = $match["matchResults"][2]["pointsTeam2"];
            $HeimToreNE = $match["matchResults"][3]["pointsTeam1"]; //Ergebnis nach 11m
            $AuswToreNE = $match["matchResults"][3]["pointsTeam2"];
            $HeimTore = -1;
            $AuswTore = -1;
            
            $SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
            $SQL = $SQL . " FROM saison WHERE Wettbewerb = '$Wettbewerb' AND Saison = $aktuelleSaison AND Spieltag = $Spieltag ";
            $SQL = $SQL . " AND IDOpenDB = $MatchID ";

  //          $SQL . '<br>';
            
//            echo $SQL;

            
            if ($stmt1 = $DBConn1->prepare($SQL))
            {
                $stmt1->execute(); /* execute statement */
                $stmt1->bind_result($id, $datum, $uhrzeit, $spieltag, $heim_team, $ausw_team, $heim_team_id, $ausw_team_id, $heim_tore, $ausw_tore, $wettbewerb); /* bind result variables */
                while ($stmt1->fetch())/* fetch values */
                {

                    $SpielID = $id;
                    
                    //Wenn Ergebnis nach Verlängerung
                    ($HeimToreNV > -1 ? $HeimTore = $HeimToreNV : $HeimTore = -1);
                    ($AuswToreNV > -1 ? $AuswTore = $AuswToreNV : $AuswTore = -1);
                    
                    //Wenn Ergebnis nach Verlängerung 11er 
                    ($HeimToreNE > -1 ? $HeimTore = $HeimToreNE : $HeimTore = $HeimTore90);
                    ($AuswToreNE > -1 ? $AuswTore = $AuswToreNE : $AuswTore = $AuswTore90);

                    
                    
                    If (($HeimTore > -1 or $AuswTore > -1) AND ($heim_tore == "" or $ausw_tore == ""))
                    {
                    	
                        If ($HeimToreNE > -1 or $AuswToreNE > -1)
                        {
                            $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit', Heim_Tore = $HeimToreNE, Ausw_Tore = $AuswToreNE, Bemerkung = 'n.E.', Heim_Tore_90 = $HeimTore, Ausw_Tore_90 = $AuswTore where Saison = $aktuelleSaison AND IDOpenDB = $MatchID";
                        }
                        elseif ($HeimToreNV > -1 or $AuswToreNV > -1)
                        {
                            $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit', Heim_Tore = $HeimToreNV, Ausw_Tore = $AuswToreNV, Bemerkung = 'n.V.', Heim_Tore_90 = $HeimTore, Ausw_Tore_90 = $AuswTore where Saison = $aktuelleSaison AND IDOpenDB = $MatchID";
                        }
                        else 
                        {
                            $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit', Heim_Tore = $HeimTore, Ausw_Tore = $AuswTore, Heim_Tore_90 = $HeimTore, Ausw_Tore_90 = $AuswTore where Saison = $aktuelleSaison AND IDOpenDB = $MatchID";
                        }
                        
                        // echo $SQL2 . '<br>';                            
                        
                        
                    }
                    else 
                    {
                        $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit' where Saison = $aktuelleSaison AND IDOpenDB = $MatchID";
                        // echo $SQL2 . '<br>';
                    }
                    
                    $result = $DBConn2->query($SQL2);
                    $betroffeneZeilen += $DBConn2->affected_rows;
                    $import = false;
            ?>
            <tr>
                <td><?php echo $Datum ?></td>
                <td><?php echo $Uhrzeit ?></td>
                <td><?php echo $match["group"]["groupOrderID"]; ?></td>
                <td><?php echo $match["team1"]["teamName"]; ?></td>
                <td><?php echo $match["team2"]["teamName"]; ?></td>
                <td style="text-align: center;"><?php echo $heim_tore . " : " . $ausw_tore?></td>
                <td><?php echo $match["matchResults"][1]["pointsTeam1"] . "/" . $HeimTore90;  ?></td>
                <td><?php echo $match["matchResults"][1]["pointsTeam2"] . "/" . $AuswTore90; ?></td>
                <td><?php echo $match["matchResults"][2]["pointsTeam1"] . "/" . $HeimToreNV; ?></td>
                <td><?php echo $match["matchResults"][2]["pointsTeam2"] . "/" . $AuswToreNV; ?></td>
                <td><?php echo $match["matchResults"][3]["pointsTeam1"] . "/" . $HeimToreNE; ?></td>
                <td><?php echo $match["matchResults"][3]["pointsTeam2"] . "/" . $AuswToreNE; ?></td>
                <td><?php echo $Wettbewerb ?></td>
                <td><?php echo $Liga ?></td>
                <td><?php echo $SpielID ?></td>
                <td><?php echo $match["matchID"]?></td>
            </tr>
            <?php
                }
            } //IF ($stmt1 = $DBConn1->prepare($SQL))
            IF ($import == true) 
            { //Import
                
                //Hinterher IDs checken und ggf anpassen !

                $SQL2 = "insert into saison (Datum, Uhrzeit, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Wettbewerb, Saison, Spieltag, Liga, IDOpenDB) ";
                $SQL2 .=" values('$Datum', '$Uhrzeit', '$HeimTeamName', '$AuswTeamName', $HeimTeamID, $AuswTeamID, '$Wettbewerb', $aktuelleSaison, $aktuellerSpieltag, null, $MatchID);";
                
                //echo $SQL2 . '<br>';
                $result = $DBConn2->query($SQL2);
                $betroffeneZeilen += $DBConn2->affected_rows;
            }
         }
        ?>
        <tr>
        	<td colspan="13"><?php echo "Betroffene Zeilen: " . $betroffeneZeilen; ?></td>
        </tr>
        </tbody>
    </table>
</div>
</body>
</html>