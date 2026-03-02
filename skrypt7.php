<?php
$rok = 1586;
if($rok % 4 == 0 && $rok % 100 !== 0 ) {
    echo"Jest to rok przestępny";
}
elseif ($rok % 100 == 0 && $rok % 400 == 0) {
    echo"Jest to rok przestępny";
}
elseif ($rok % 100 == 0 & $rok % 400 !== 0) {
    echo"Ten rok nie jest przestępny";
}
elseif ($rok % 4 !== 0) {
    echo"Ten rok ne jest przestępny";
}
?>
