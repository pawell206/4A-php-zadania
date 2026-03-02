<?php 
$wiek = 2;
if ($wiek <11) {
    echo "Użytkownik jest dzieckiem";
}
elseif ($wiek >= 11 && $wiek <17) {
    echo"Użytkownik jest nastolatkiem";
}
else {
    echo"Uzytkownik jest dorosły";
}
?>