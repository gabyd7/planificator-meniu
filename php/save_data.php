<?php

function salveazaDate($fisier, $date) {
    file_put_contents(
        $fisier,
        json_encode($date, JSON_PRETTY_PRINT)
    );
}