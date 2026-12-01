<?php
// Fonction pour supprimer les espaces et sécuriser l'affichage
function securite(string $valeur): string
{
    // Supprimer les espaces au début et à la fin
    $valeur = trim($valeur);
    // Protéger les caractères HTML spéciaux
    $valeur = htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
    // Retourner la valeur traitée
    return $valeur;
}

function verifierTelephoneSenegal(string $telephone): bool {
    // Supprime les espaces, tirets et points
    $nettoye = preg_replace('/[\s.-]+/', '', $telephone);
    
    // Vérifie le format (+221 ou 00221 optionnel + 9 chiffres valides)
    return (bool) preg_match('/^(?:(?:\+|00)221)?(?:7[05678]|33)[0-9]{7}$/', $nettoye);
}

function formatDate(string $date){
    $dt = new DateTime($date);
    echo $dt->format('d/m/Y à H:i:s'); 
}

function formaterTelephone(string $numero, string $format = 'senegal_9'): string
{
    // Supprime tout ce qui n'est pas un chiffre (ou un '+' au début)
    $chiffres = preg_replace('/[^\d+]/', '', $numero);
    $chiffresSeuls = preg_replace('/\D/', '', $chiffres);

    return match ($format) {
        // Exemple : 771234567 -> 77 123 45 67 (9 chiffres)
        'senegal_9' => preg_replace('/(\d{2})(\d{3})(\d{2})(\d{2})/', '$1 $2 $3 $4', $chiffresSeuls),

        // Exemple : 221771234567 -> +221 77 123 45 67
        'senegal_intl' => preg_replace('/^221(\d{2})(\d{3})(\d{2})(\d{2})/', '+221 $1 $2 $3 $4', $chiffresSeuls),

        // Exemple : 0123456789 -> 01 23 45 67 89 (groupes de 2 chiffres)
        'paires' => trim(chunk_split($chiffresSeuls, 2, ' ')),

        // Exemple : 1234567890 -> (123) 456-7890
        'us' => preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $chiffresSeuls),

        default => $numero,
    };
}

//echo formaterTelephone("774545454", );