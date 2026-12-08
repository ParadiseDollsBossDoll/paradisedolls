<?php

// Explicit local-preview content update. Never invoked automatically during deployment.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (! in_array($app->environment(), ['local', 'testing'], true)) {
    throw new RuntimeException('This script is for local preview only.');
}
$settings = \App\Models\SiteSetting::get(\App\Support\MarketingContent::SETTINGS_KEY, []);
$backup = __DIR__.'/../storage/app/homepage-before-reference-'.date('Ymd-His').'.json';
if (file_put_contents($backup, json_encode($settings, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), LOCK_EX) === false) {
    throw new RuntimeException('Backup failed; content was not updated.');
}
$reference = require __DIR__.'/../database/content/homepage-reference.php';
if (! in_array('--sync-reference-images', $argv, true)) {
    foreach (['hero', 'intro'] as $section) {
        $reference[$section]['image'] = $settings['home'][$section]['image'] ?? $reference[$section]['image'];
    }
    foreach ($reference['lifestyle']['cards'] as $index => &$card) {
        $card['image'] = $settings['home']['lifestyle']['cards'][$index]['image'] ?? $card['image'];
    }
    unset($card);
}
$settings['home'] = array_replace_recursive($settings['home'] ?? [], $reference);
// Replace selected card lists exactly, rather than retaining trailing rows from an older layout.
foreach (['lifestyle', 'founder', 'system', 'grounded'] as $section) {
    $settings['home'][$section]['cards'] = $reference[$section]['cards'];
}
\App\Models\SiteSetting::set(\App\Support\MarketingContent::SETTINGS_KEY, $settings);
echo 'Local homepage copy updated. Backup: '.$backup.PHP_EOL;
