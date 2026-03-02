<?php 
$nr=18;
if($nr >= 1 && $nr <10) {
    echo "Liczba jest z przedziału pierwszego";
} 
elseif($nr >= 17 && $nr <21 ) {
    echo "Liczba jest z przedziału drugiego";
}
else {
    echo "Liczba nie należy do żadnego przedziału";
}