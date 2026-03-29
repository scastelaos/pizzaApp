<html>
<body>
<?php
$extras = $_POST['extras'];
$extrasText = implode(", ", $extras); //Um die Werte aller Extras als Text anzuzeigen
$pizza = $_POST['pizza'];
$anrede = $_POST['anrede'];
$name = $_POST ['fname'];
$address = $_POST ['address'];

// Regeln für die Preisdefinitionen
if ($pizza == 'Margherita' || $pizza == 'Hawaii' || $pizza == 'Vegetarisch')
{ 
	$price = 20;
} 
else if ($pizza == 'Salami' || $pizza == 'Tuna')
{ 
	$price = 30;
}
// Um alle ausgewählten Extras zu durchlaufen und ihren Wert zum Gesamtpreis hinzuzufügen
$extrasTotal = 0;

foreach ($extras as $e) {
	if ($e == "Olive" || $e == "Tomate") {
		$extrasTotal += 2;
	}
	else if ($e == "Kase") {
		$extrasTotal += 3;
	}
	else if ($e == "Ananas") {
		$extrasTotal += 5;
	}
}
// Den Gesamtpreis berechnen: Preis der Pizza + Preis der Extras
$total = $price + $extrasTotal;

// Ich habe <br> zweimal eingefügt, um einen größeren Abstand zwischen den Zeilen zu erzeugen
echo "$anrede $name vielen Dank für Ihre Bestellung bei Pizza Bonita<br><br>
	  Wir liefern Ihre Pizza $pizza mit $extrasText in den nächsten 20 Minuten 
	  an folgende Adresse:<br><br> $address <br><br>
	  Der Preis beträgt: $total Euro<br><br>
	  Ihr Pizza Team<br><br>" 

?>
</body>
</html>

