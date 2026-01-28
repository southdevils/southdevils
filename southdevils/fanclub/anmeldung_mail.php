<?
include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php';

foreach ($_REQUEST as $varname => $value)
    $formVars[$varname] = $value;

	
	$email = $formVars["email"];
	$plz = $formVars["plz"];
	$datum = $formVars["geburtsdatum"];
	

?>
<table border="1" class="table">
			<?
				
			If ( trim($formVars["email"]) ==  "") 
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Es wurde keine Emailadresse angegeben. <br>Diese wird zur Bestätigung benötigt!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				
				elseif (check_email($email) <> true)
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Die Emailadresse ist ungültig<br>Bitte geben Sie eine korrekte Emailadresse an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif (($formVars["vorname"] == "") OR ($formVars["nachname"] == ""))
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Der Name oder Vorname wurde nicht angegeben. <br>Bitte geben Sie Ihren Namen an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif (($formVars["plz"] == "") OR ($formVars["ort"] == ""))
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Die Ortsangabe ist nicht korrekt. <br>Bitte geben Sie Postleitzahl und Ort an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
					elseif (check_number($plz) == "false")
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Falsches Format der Postleitzahl <br>Bitte geben Sie eine korrekte Postleitzahl an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif (($formVars["strasse"] == ""))
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Die Straßenangabe fehlt. <br>Bitte geben Sie eine Straße an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif (($formVars["geburtsdatum"] == ""))
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Kein Geburtsdatum angegeben. <br>Bitte geben Sie ihr Geburtstdatum in der Form TT.MM.JJJJ an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif (checkdatum($datum) == "false")
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Falsches Geburtsdatum angegeben. <br>Bitte geben Sie ihr Geburtstdatum in der Form TT.MM.JJJJ an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				
				elseif (($formVars["telefon"] == "") AND ($formVars["handy"] == ""))
				{
					?>
					<tr id="tr_Col_Red">
						<td align="center" colspan="2"><font color="#FFFFFF">Fehler bei der Anmeldung</font></td>
					</tr>
					<tr>
						<td align="center">Es wurde keine Telefonnummer angegeben <br>Bitte geben Sie entweder eine Telefonnummer oder eine Handynummer an!</td>
						<td align="center"><input type="button" value="zurück zur Anmeldung" onClick="Javascript:history.back()"></td>
					</tr>
					<?
				}
				elseif ($formVars["checker"] == 1)
				{
					$user_regdate = date("Y-m-d H:i:s");
					$nachname = $formVars["nachname"];
					$vorname = $formVars["vorname"];
					$user_email = $formVars["email"];
					$strasse = $formVars["strasse"];
					$plz = $formVars["plz"];
					$ort = $formVars["ort"];
					$geburtsdatum = $formVars["geburtsdatum"];
					$telefon = $formVars["telefon"];
					$fax = $formVars["fax"];
					$handy = $formVars["handy"];
					$homepage = $formVars["homepage"];
					$geworben = $formVars["geworben"];
					$bemerkungen = $formVars["bemerkungen"];
					$dauerkarte = "nein";
					$mitglied = "nein";
					$freigabe = "nein";
					
					IF ($formVars["dauerkarte"] == "on")
					{
						$dauerkarte = "ja";
					}
					IF ($formVars["mitglied"] == "on")
					{
						$mitglied = "ja";
					}
					IF ($formVars["freigabe"] == "on")
					{
						$freigabe = "ja";
					}
			
									//Email versenden, wenn eingeloggt
					/* Empfänger */
					$empfaenger = array('Anmeldung<anmeldung@southdevils.de>');
					
					/* Empfänger CC */
					$empfaengerCC = array('Micha<rostin.michael@gmail.com>');
					
					/* Empfänger BCC */
					$empfaengerBCC = array('');
					
					/* Absender */
					$absender = 'Anmeldung<anmeldung@southdevils.de>';
					
					/* Rueckantwort */
					$reply = 'Anmeldung<anmeldung@southdevils.de>';
					
					/* Betreff */
					$subject = 'Anmeldung als Mitglied';
					
					/* Nachricht */
					$message  = "Vorname: $vorname <br>";
					$message .= "Nachname: $nachname <br>";
					$message .= "Email: $user_email <br>";
					$message .= "Straße: $strasse <br>";
					$message .= "Plz und Ort: $plz $ort <br>";
					$message .= "Geburtsdatum: $geburtsdatum <br>";
					$message .= "Telefon: $telefon <br>";
					$message .= "Fax: $fax <br>";
					$message .= "Handy: $handy <br>";
					$message .= "Homepage: $homepage <br>";
					$message .= "geworben von: $geworben <br>";
					$message .= "Bemerkungen: $Bemerkungen <br>";
					$message .= "Dauerkarte: $dauerkarte <br>";
					$message .= "Hertha-Mitglied: $mitglied <br>";
					$message .= "Freigabe der Daten: $freigabe <br>";
					$message .= "Registriert am: $user_regdate <br>";
					
					/* Baut Header der Mail zusammen */
					$headers .= 'From:' . $absender . "\n";
					$headers .= 'Reply-To:' . $reply . "\n"; 
					$headers .= 'X-Mailer: PHP/' . phpversion() . "\n"; 
					$headers .= 'X-Sender-IP: ' . $REMOTE_ADDR . "\n"; 
					$headers .= "Content-type: text/html\n";
					
					// Extrahiere Emailadressen
					$empfaengerString = implode(',', $empfaenger);
					$empfaengerCCString = implode(',', $empfaengerCC);
					$empfaengerBCCString = implode(',', $empfaengerBCC);
					
					$headers .= 'Cc: ' . $empfaengerCCString . "\n";
					$headers .= 'Bcc: ' . $empfaengerBCCString . "\n";
					
					/* Verschicken der Mail */
					mail($empfaengerString, $subject, $message, $headers);
					
					//Email an neuen User als Bestätigung !
					
					/* Empfänger */
					$empfaenger2 = array("$name <$user_email>");
					
					/* Empfänger CC */
					$empfaengerCC2 = array('');
					
					/* Empfänger BCC */
					$empfaengerBCC2 = array('');
					
					/* Absender */
					$absender2 = 'OFC South Devils <anmeldung@southdevils.de>';
					
					/* Rueckantwort */
					$reply2 = 'OFC South Devils <anmeldung@southdevils.de>';
					
					/* Betreff */
					$subject2 = 'Anmeldung als Mitglied vom OFC South Devils';
					
					/* Nachricht */
					$message2 = "Du hast Dich als Mitglied mit folgenden Daten am $user_regdate angemeldet.<br><br><br>";
					$message2 .= "Vorname: $vorname <br>";
					$message2 .= "Nachname: $nachname <br>";
					$message2 .= "Email: $user_email <br>";
					$message2 .= "Straße: $strasse <br>";
					$message2 .= "Plz und Ort: $plz $ort <br>";
					$message2 .= "Geburtsdatum: $geburtsdatum <br>";
					$message2 .= "Telefon: $telefon <br>";
					$message2 .= "Fax: $fax <br>";
					$message2 .= "Handy: $handy <br>";
					$message2 .= "Homepage: $homepage <br>";
					$message2 .= "geworben von: $geworben <br>";
					$message2 .= "Bemerkungen: $Bemerkungen <br>";
					$message2 .= "Dauerkarte: $dauerkarte <br>";
					$message2 .= "Hertha-Mitglied: $mitglied <br>";
					$message2 .= "Freigabe der Daten: $freigabe <br>";
					$message2 .= "Registriert am: $user_regdate <br><br><br><br>";
					$message2 .= "Du bekommst in Kürze eine Bestätigung von uns per Email.<br>";
					$message2 .= "Bei Fragen wende Dich bitte an micha@southdevils.de!<br><br><br>";
					$message2 .= "Wir freuen uns auf Dich und wünschen Dir viel Spaß bei uns!<br><br>";
					$message2 .= "Viele Grüße<br>Der OFC South Devils";
					
					/* Baut Header der Mail zusammen */
					$headers2 .= 'From:' . $absender2 . "\n";
					$headers2 .= 'Reply-To:' . $reply2 . "\n"; 
					$headers2 .= 'X-Mailer: PHP/' . phpversion() . "\n"; 
					$headers2 .= 'X-Sender-IP: ' . $REMOTE_ADDR . "\n"; 
					$headers2 .= "Content-type: text/html\n";
					
					// Extrahiere Emailadressen
					$empfaengerString2 = implode(',', $empfaenger2);
					$empfaengerCCString2 = implode(',', $empfaengerCC2);
					$empfaengerBCCString2 = implode(',', $empfaengerBCC2);
					
					$headers2 .= 'Cc: ' . $empfaengerCCString2 . "\n";
					$headers2 .= 'Bcc: ' . $empfaengerBCCString2 . "\n";
					
					/* Verschicken der Mail */
					mail($empfaengerString2, $subject2, $message2, $headers2);
				}
			
			?>
				<tr id="tr_Col_DBlue">
						<td align="center" colspan="2">Fanclub-Anmeldung</td>
				</tr>
				<tr>
					<td>Dein Vorname </td>
					<td><?=$vorname;?></td>
				</tr>
					<tr>
					<td>Dein Nachname </td>
					<td><?=$nachname;?></td>
				</tr>
				<tr>
					<td>Deine Adresse </td>
					<td><?=$strasse;?><br><?=$plz;?> <?=$ort;?>
					</td>
				</tr>
					<tr>
					<td>Deine Geburtsdatum</td>
					<td><?=$geburtsdatum;?></td>
				</tr>
				<tr>
					<td>Deine Email </td>
					<td><?=$user_email;?></td>
				</tr>
				<tr>
					<td>Deine Telefonnummer </td>
					<td><?=$telefon;?></td>
				</tr>
				<tr>
					<td>Deine Faxnummer </td>
					<td><?=$fax;?></td>
				</tr>
				<tr>
					<td>Deine Handynummer </td>
					<td><?=$handy;?></td>
				</tr>
				<tr>
					<td>Deine Homepage </td>
					<td><?=$homepage;?></td>
				</tr>
				<tr>
					<td>Dauerkartenbesitzer?</td>
					<td><?=$dauerkarte;?></td>
				</tr>
				<tr>
					<td>Hertha Mitglied?</td>
					<td><?=$mitglied;?></td>
				</tr>
				<tr>
					<td>Daten freigeben?</td>
					<td><?=$freigabe;?></td>
				</tr>
				<tr>
					<td>geworben von</td>
					<td><?=$geworben;?></td>
				</tr>
				<tr>
					<td>Bemerkungen</td>
					<td><?=$bemerkungen;?></td>
				</tr>
				
				<tr>
					<td>Anmeldedatum </td>
					<td><?=$user_regdate;?></td>
				</tr>
			<form action="../index.php">
				<tr id="tr_Col_Blue">
					<td colspan="2" align="center"><input type="submit" value="zurück zur Hauptseite"></input></td>
				</tr>
			</form>
			</table>
