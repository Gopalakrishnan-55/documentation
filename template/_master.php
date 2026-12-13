<?php
// Universal layout. Caller: App::render('_master', ['title'=>..., 'page'=>'home', 'active'=>'home']).
// 'page' names the page's template, looked up in the page's own folder first
// (public/index.php -> template/index/home.php).
// $page names the page's template (template/<public file>/<page>.php). hx-boost makes every <a>/<form> an AJAX
// swap; head-support keeps <title> + assets in sync across boosted navigations.

/** @var string $title */
/** @var string $page */
/** @var string $active */
/** @var string $description */

use ZealPHP\App;


?>
<!doctype html>
<html lang="en">
<?php App::render('_head')  ?>

<body data-bs-theme='light' class="fg-light">


    <?php App::render($page)
    ?>
    <?php App::render('_footer')  ?>
</body>

</html>