<?php
// test_api_dept_robust.php
// Récupérer par département en gérant "results" vs "records" et la pagination

$base = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/osm-france-healthcare/records";
$limit = 100; // par page
$departements = [
    "01","02","03","04","05","06","07","08","09","10",
    "11","12","13","14","15","16","17","18","19","21",
    "22","23","24","25","26","27","28","29","2A","2B",
    "30","31","32","33","34","35","36","37","38","39",
    "40","41","42","43","44","45","46","47","48","49",
    "50","51","52","53","54","55","56","57","58","59",
    "60","61","62","63","64","65","66","67","68","69",
    "70","71","72","73","74","75","76","77","78","79",
    "80","81","82","83","84","85","86","87","88","89",
    "90","91","92","93","94","95"
];

foreach ($departements as $dept) {
    echo "\n===== Département $dept =====\n";
    $offset = 0;
    $dept_total = 0;

    while (true) {
        // construire URL (refine sur meta_code_dep)
        // utiliser rawurlencode pour être safe si besoin
        $ref = rawurlencode("meta_code_dep:$dept");
        $url = $base . "?limit=$limit&offset=$offset&refine=$ref";

        // cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // pour test local : ignorer la vérif SSL ; en prod, configure CAINFO
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($ch);
        if (curl_errno($ch)) {
            echo "Erreur cURL pour $dept (offset $offset) : " . curl_error($ch) . "\n";
            curl_close($ch);
            break;
        }
        curl_close($ch);

        $data = json_decode($resp, true);
        if ($data === null) {
            echo "Réponse JSON invalide pour $dept (offset $offset)\n";
            break;
        }

        // déterminer où sont les enregistrements (results ou records)
        if (isset($data['results']) && is_array($data['results'])) {
            $page = $data['results'];
            $total_count = $data['total_count'] ?? null;
        } elseif (isset($data['records']) && is_array($data['records'])) {
            $page = $data['records'];
            $total_count = $data['total_count'] ?? null;
        } else {
            echo "Aucun enregistrement (structure inattendue) pour $dept (offset $offset)\n";
            break;
        }

        $retrieved = count($page);
        if ($retrieved === 0) {
            // plus rien à récupérer pour ce département
            break;
        }

        // parcourir la page et extraire les champs proprement
        foreach ($page as $item) {
            if (isset($item['fields']) && is_array($item['fields'])) {
                $fields = $item['fields'];
            } elseif (isset($item['record']['fields']) && is_array($item['record']['fields'])) {
                $fields = $item['record']['fields'];
            } else {
                // si les champs sont au premier niveau (format "results")
                $fields = $item;
            }

            // exemple d'utilisation : afficher quelques colonnes
            $name = $fields['name'] ?? 'N/A';
            $type = $fields['type'] ?? 'N/A';
            $commune = $fields['meta_name_com'] ?? 'N/A';
            $depName = $fields['meta_name_dep'] ?? 'N/A';

            echo "- $name ($type) — $commune / $depName\n";

            $dept_total++;
            // si tu veux stocker : fwrite dans un CSV ou inserer en BDD ici
        }

        echo "→ récupéré $retrieved (offset $offset)\n";

        // pagination defensive : si total_count disponible, on peut stopper si offset >= total_count
        if (isset($total_count) && $offset + $limit >= $total_count) {
            break;
        }

        // sécurité : ne pas dépasser offset=10000 (API limite)
        if ($offset + $limit > 10000) {
            // si besoin de plus, il faut scroller ou segmenter différemment
            echo "⚠️ offset dépassera 10000 ; arrêt pour ce département (penser à scroller ou segmenter plus finement)\n";
            break;
        }

        $offset += $limit;
    }

    echo "→ Total récupéré pour $dept : $dept_total\n";
}
?>
