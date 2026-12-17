<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

filament()->setCurrentPanel(filament()->getPanel('admin'));

$user = \App\Models\User::first();
auth()->login($user);

$panel = filament()->getCurrentPanel();
$nav = $panel->getNavigation();

echo "Navigation items:\n";
foreach ($nav as $group) {
    echo "Group: " . ($group->getLabel() ?: 'None') . "\n";
    foreach ($group->getItems() as $item) {
        echo "  - " . $item->getLabel() . " (" . $item->getUrl() . ")\n";
    }
}
