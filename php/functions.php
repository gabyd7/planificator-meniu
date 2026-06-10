function calculeazaTotalCalorii($alimente) {
    $total = 0;

    foreach ($alimente as $aliment) {
        $total += $aliment['calorii'];
    }

    return $total;
}

function salutUtilizator() {
    return "Bine ai venit!";
}

function genereazaListaCumparaturi($meniu) {
    $lista = [];

    foreach ($meniu as $zi) {
        foreach ($zi as $masa) {
            $lista[] = $masa;
        }
    }

    return array_unique($lista);
}