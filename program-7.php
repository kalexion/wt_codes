<?php

$states = "Mississippi Alabama Texas Massachusetts Kansas";
$words = explode(" ", $states);
$statesList = array_fill(0, 4, "");

foreach ($words as $word) {
    if (str_ends_with($word, "xas")) {
        $statesList[0] = $word;
    }

    if (
        (str_starts_with($word, "K") || str_starts_with($word, "k")) &&
        str_ends_with($word, "s")
    ) {
        $statesList[1] = $word;
    }

    if (str_starts_with($word, "M") && str_ends_with($word, "s")) {
        $statesList[2] = $word;
    }

    if (str_ends_with($word, "a")) {
        $statesList[3] = $word;
    }
}

foreach ($statesList as $state) {
    echo $state . "\n\n";
}
