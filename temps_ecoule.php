<?php

function temps_ecoule($time){
    $time = strtotime($time);
    $diff_temps = time() - $time; 
    if ($diff_temps < 1) {
        return 'à l\'instant';
    }
    $seconde = array( 
        31556926    => 'an',
        2592000     => 'mois',
        86400       => 'jour',
        3600        => 'heure',
        60          => 'minute',
        1          => 'seconde'
);
foreach ($seconde as $sec => $value) {
    $div = $diff_temps / $sec;
    if ($div >= 1) {
        $time_ago = round($div);
        $temps_type =  $value;
        if ($time_ago >1 && $temps_type != "mois") {
            $temps_type .= "s";
        }
        return  'il y a '.$time_ago.' '.$temps_type;
    }
}

}

?>