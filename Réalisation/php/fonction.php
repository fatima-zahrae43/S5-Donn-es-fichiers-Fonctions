
<?php
/**
 * Summary of git_activités
 * @return array
 */
function get_activités(){
 $fichier =__DIR__.'/../data/activité.json';

 if(!file_exists($fichier)){
     return [];
 }

$contenu_json=file_get_contents($fichier);
 $activités=json_decode($contenu_json, true);

 return is_array($activités) ? $activités :[];

}
