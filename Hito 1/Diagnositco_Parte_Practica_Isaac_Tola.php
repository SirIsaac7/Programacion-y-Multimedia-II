<?php
echo "Ingrese el valor de N: ";
fscanf(STDIN, "%d", $N);

if($N == 0 or $N < 0 or $N > 10000000) {
    echo "Acabas de ingresar un 0 o un numero negativo en N O UN NUMERO GRANDE, no es valido\n";
    exit;
}
echo "Ingrese el valor de K: ";
fscanf(STDIN, "%d", $K);

if ($K == 0 or $K < 0 or $K > 1000000000) {
    echo "Acabas de ingresar un 0 o un numero negativo O UN NUMERO GRANDE, lo cual no es valido\n";
    exit;
}

$suma = ($N * ($N + 1)) / 2;

if ($suma % $K == 0) {
    echo "SI\n";
    echo "La suma de los primeros $N numeros es: $suma\n";
} else {
    echo "NO\n";
    echo "La suma de los primeros $N numeros es: $suma\n";
}
?>
