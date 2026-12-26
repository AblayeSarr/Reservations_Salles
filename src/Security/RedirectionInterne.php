<?php

namespace App\Security;

/** Garantit qu'une redirection reste sur le site. */
final class RedirectionInterne
{
    /**
     * Ne garde que le chemin et la requête : « //autre-site/page » serait
     * interprété par le navigateur comme une adresse externe.
     */
    public static function nettoyer(string $url, string $defaut = '/'): string
    {
        $parties = parse_url($url);
        $chemin = is_array($parties) ? ($parties['path'] ?? '') : '';

        if (preg_match('#^/(?!/)[^\\\\[:cntrl:]]*$#D', $chemin) !== 1) {
            return $defaut;
        }

        return $chemin . (isset($parties['query']) ? '?' . $parties['query'] : '');
    }
}
