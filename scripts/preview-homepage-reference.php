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
$settings['home'] = array_replace_recursive($settings['home'] ?? [], $reference);
$cards = $settings['home']['lifestyle']['cards'] ?? [];
$copy = [
    ['Your Business. Your Lifestyle', 'Build your online business around your lifestyle, goals and personal boundaries.'],
    ['Get Creator Ready', 'Equipment guidance, account setup, specialist training and multi-streaming support.'],
    ['Your Boss Doll Community', 'Connect with fellow creators, share your wins, ask questions and receive ongoing support.'],
];
foreach ($cards as $index => &$card) {
    if (isset($copy[$index])) {
        [$card['title'], $card['body']] = $copy[$index];
    }
}
unset($card);
if ($cards !== []) {
    $settings['home']['lifestyle']['cards'] = $cards;
}
\App\Models\SiteSetting::set(\App\Support\MarketingContent::SETTINGS_KEY, $settings);
echo 'Local homepage copy updated. Backup: '.$backup.PHP_EOL;
