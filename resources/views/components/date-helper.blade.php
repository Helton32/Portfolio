@php
    // Helper function pour formater les dates en toute sécurité
    function safeFormatDate($date, $format = 'M Y') {
        if (!$date) return null;
        
        try {
            // Si c'est déjà un objet Carbon/DateTime
            if ($date instanceof \Carbon\Carbon || $date instanceof \DateTime) {
                return $date->format($format);
            }
            
            // Si c'est une string, essayer de la parser
            if (is_string($date)) {
                return \Carbon\Carbon::parse($date)->format($format);
            }
            
            return $date;
        } catch (Exception $e) {
            return $date; // Retourner la valeur originale en cas d'erreur
        }
    }
@endphp
