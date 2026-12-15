<?php

use ZealPHP\App;

$app = App::instance();

$app->route('/cp1', function () {
    return App::render('_master', ['page' => 'themes/copy/cp1/cp1']);
});

$app->route('/cp2', function () {
    return App::render('_master', ['page' => 'themes/copy/cp2/cp2']);
});
