<?php 
$haslo = "06291901970";
$licznik =strlen($haslo);

if($licznik < 5) {
    echo"Bardzo słabe";
}
elseif($licznik >= 5 && $licznik <=8 ) {
    echo"Słabe";
}
elseif($licznik >=9 && $licznik <=11 ) {
    echo"Silne";
}
else {
    echo"Bardzo Silne";
}
