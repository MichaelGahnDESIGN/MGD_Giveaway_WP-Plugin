<?php
/* Spam Bremse für die Anmeldung */
if (!defined('ABSPATH')) {
    exit;
}

// true = noch erlaubt, zählt den Versuch gleich mit
function mgd_giveaway_rate_ok($bucket, $value, $max, $window, $now = 0)
{
    $now = $now ? $now : time();
    $key = 'mgd_gw_rl_' . substr(hash_hmac('sha256', $bucket . '|' . strtolower(trim((string) $value)), wp_salt('nonce')), 0, 32);
    $hits = get_transient($key);
    $hits = is_array($hits) ? $hits : array();
    $hits = array_values(array_filter($hits, function ($t) use ($now, $window) {
        return $t > $now - $window;
    }));
    if (count($hits) >= $max) {
        return false;
    }
    $hits[] = $now;
    set_transient($key, $hits, $window);
    return true;
}
