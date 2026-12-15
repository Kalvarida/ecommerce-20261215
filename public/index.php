<?php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../routes/front.php';
require __DIR__ . '/../routes/admin.php';
Flight::start();

