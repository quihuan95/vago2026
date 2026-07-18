<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pages = App\Support\ConferenceMenu::pageKeys();
foreach ($pages as $p) {
    if ($p === 'welcome') {
        continue;
    }
    if (! view()->exists('pages.'.$p)) {
        echo "MISSING {$p}\n";
    }
}
echo 'pages='.count($pages)."\n";

foreach (['en', 'vi'] as $loc) {
    app()->setLocale($loc);
    $g = __('conference.pages.guidelines');
    $pillars = __('conference.pages.committees.pillars');
    echo $loc.' guidelines_sections='.(is_array($g) ? count($g) : 'bad').' pillars='.(is_array($pillars) ? count($pillars) : 'bad')."\n";
}
