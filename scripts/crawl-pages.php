<?php

$base = 'https://vago2026.test';
$pages = [
    '',
    'welcome',
    'about',
    'program',
    'speakers',
    'fees',
    'guidelines',
    'abstract-guidelines',
    'venue',
    'sponsorship',
    'travel',
    'register',
    'abstract',
];
$ctx = stream_context_create([
    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    'http' => ['ignore_errors' => true, 'timeout' => 30],
]);

$fail = 0;
foreach (['en', 'vi'] as $loc) {
    foreach ($pages as $p) {
        $path = $p === '' ? "/{$loc}" : "/{$loc}/{$p}";
        $html = @file_get_contents($base.$path, false, $ctx);
        $code = '?';
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $code = $m[1];
        }
        $snip = '';
        $err = false;
        if ($html === false) {
            $err = true;
            $snip = 'fetch fail';
        } elseif ((int) $code >= 400) {
            $err = true;
            $snip = 'http error';
        } elseif (preg_match('/class="exception-message"[^>]*>\s*([^<]+)/', $html, $mm)) {
            $err = true;
            $snip = trim(html_entity_decode($mm[1]));
        } elseif (preg_match('/(Whoops!|ErrorException|ViewException|Livewire\\\\|Undefined (variable|property|array key))/', $html, $mm)) {
            $err = true;
            $snip = $mm[1];
            if (preg_match('/<title>([^<]+)<\/title>/', $html, $t)) {
                $snip .= ' | '.html_entity_decode($t[1]);
            }
        }
        if ($err) {
            $fail++;
            echo "FAIL  {$path}  {$code}  {$snip}\n";
        } else {
            echo "OK    {$path}  {$code}  len=".strlen((string) $html)."\n";
        }
    }
}

foreach (['/', '/admin/login'] as $u) {
    $html = @file_get_contents($base.$u, false, $ctx);
    $code = '?';
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $code = $m[1];
    }
    echo (((int) $code >= 400) ? 'FAIL' : 'OK  ')."  {$u}  {$code}\n";
}

echo "\nFailures: {$fail}\n";
exit($fail > 0 ? 1 : 0);
