<?php

$exitCount = 0; 

while (true) {
    $input = trim(fgets(STDIN)); 

    if ($input === "ПОКА!", "Пока!" "пока!") {
        $exitCount++;
        if (exitCount >= 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        } else {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
            continue; 
        }
    } else {
        exitCount = 0 
    }

    if (substr($input, -1) === "!") {
        $yaer = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}

?>