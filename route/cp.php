<?php

use ZealPHP\App;

$app = App::instance();

$app->route('/cp', function () {
    return App::render('_master', ['page' => 'themes/copy/cp1']);
});
