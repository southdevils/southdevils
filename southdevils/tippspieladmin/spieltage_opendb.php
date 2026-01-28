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

$aktuelleSaison = getAktuelleSaison($DBConn1);

$matchCount = 34;
$current = 1;
$error = false;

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
$url = sprintf("https://api.openligadb.de/getmatchdata/dfb/$aktuelleSaison/2"  , $current);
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
            <th>Team1</th>
            <th>Team2</th>
            <th>Tore1</th>
            <th>Tore2</th>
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
     
        foreach ($matches as $match) {
            
            $teile = explode("T", $match["matchDateTime"]);
            $Datum = $teile[0]; // Teil1
            $Uhrzeit =  $teile[1]; // Teil2
            
            $Spieltag = $match["group"]["groupOrderID"];
            $HeimTeam = $match["team1"]["teamName"];
            $AuswTeam = $match["team2"]["teamName"];
            $MatchID = $match["matchID"];
            $HeimTore = $match["matchResults"][0]["pointsTeam1"];
            $AuswTore = $match["matchResults"][0]["pointsTeam2"];
            
            
            $SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
            $SQL = $SQL . " FROM saison WHERE Wettbewerb = '$Wettbewerb' AND Saison = $aktuelleSaison AND Spieltag = $Spieltag ";
            $SQL = $SQL . " AND IDOpenDB = $MatchID ";

            // echo $SQL . '<br>';
            
            if ($stmt1 = $DBConn1->prepare($SQL))
            {
                $stmt1->execute(); /* execute statement */
                $stmt1->bind_result($id, $datum, $uhrzeit, $spieltag, $heim_team, $ausw_team, $heim_team_id, $ausw_team_id, $heim_tore, $ausw_tore, $wettbewerb); /* bind result variables */
                while ($stmt1->fetch())/* fetch values */
                {

                    $SpielID = $id;
                    
                    If ($HeimTore <> null && $AuswTore <> null)
                    {
                        $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit', Heim_Tore = $HeimTore, Ausw_Tore = $AuswTore where Saison = 2024 AND IDOpenDB = $MatchID";
                        // echo $SQL2 . '<br>';
                    }
                    else 
                    {
                        $SQL2 = "update saison set Datum = '$Datum', Uhrzeit = '$Uhrzeit' where Saison = $aktuelleSaison AND IDOpenDB = $MatchID";
                        // echo $SQL2 . '<br>';
                    }
                    
                    $result = $DBConn2->query($SQL2);
            ?>
            <tr>
                <td><?php echo $Datum ?></td>
                <td><?php echo $Uhrzeit ?></td>
                <td><?php echo $match["group"]["groupOrderID"]; ?></td>
                <td><?php echo $match["team1"]["teamName"]; ?></td>
                <td><?php echo $match["team2"]["teamName"]; ?></td>
                <td><?php echo $match["matchResults"][0]["pointsTeam1"]; ?></td>
                <td><?php echo $match["matchResults"][0]["pointsTeam2"]; ?></td>
                <td><?php echo $Wettbewerb ?></td>
                <td><?php echo $Liga ?></td>
                <td><?php echo $SpielID ?></td>
                <td><?php echo $match["matchID"]?></td>
            </tr>
            <?php
                }
            }
         }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>