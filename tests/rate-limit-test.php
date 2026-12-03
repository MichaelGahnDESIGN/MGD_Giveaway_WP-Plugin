<?php
// Spam Bremse Test
define('ABSPATH', __DIR__);
$store = array();
function get_transient($k) { global $store; return isset($store[$k]) ? $store[$k] : false; }
function set_transient($k, $v, $t) { global $store; $store[$k] = $v; return true; }
function wp_salt($s = '') { return 'test-salt'; }
require dirname(__DIR__) . '/mgd-giveaway/includes/rate-limit.php';

function check($ok, $text) { if (!$ok) { fwrite(STDERR, "FAIL $text\n"); exit(1); } }

for ($i = 0; $i < 3; $i++) { check(mgd_giveaway_rate_ok('mail', 'a@example.test', 3, 3600, 1000 + $i), 'erlaubt ' . $i); }
check(!mgd_giveaway_rate_ok('mail', 'a@example.test', 3, 3600, 1010), 'vierter Versuch gebremst');
check(!mgd_giveaway_rate_ok('mail', 'A@Example.Test ', 3, 3600, 1011), 'Schreibweise egal');
check(mgd_giveaway_rate_ok('mail', 'b@example.test', 3, 3600, 1012), 'andere Adresse frei');
check(mgd_giveaway_rate_ok('mail', 'a@example.test', 3, 3600, 5000), 'nach Ablauf wieder frei');
check(false === strpos(implode(' ', array_keys($store)), 'example'), 'keine Adresse im Schluessel');
echo "PASS Spam-Bremse\n";
