<?php

$head = '
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bootstrap demo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>';
$master = '
<?php
// Universal layout. Caller: App::render("_master", ["title"=>..., "page"=>"home", "active"=>"home"]).
// \'page\' names the page\'s template, looked up in the page\'s own folder first
// (public/index.php -> template/index/home.php).
// $page names the page\'s template (template/<public file>/<page>.php). hx-boost makes every <a>/<form> an AJAX
// swap; head-support keeps <title> + assets in sync across boosted navigations.

/** @var string $title */
/** @var string $page */
/** @var string $active */
/** @var string $description */

use ZealPHP\App;

?>
<!doctype html>
<html lang="en">
<?php App::render("_head")  ?>
<body data-bs-theme="light">
    <?php App::render($page, [])  ?>
    <?php App::render("_footer")  ?>
</body>
</html>';
$footer = '
<footer class="foot">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</footer>';


?>
<?php
$arr = ['head' => $head, 'master' => $master, 'footer' => $footer];


foreach ($arr as $key => $value) {

?>
    <div>
        <div class="py-5">
            <h4 class="py-3">templates/_<?= htmlspecialchars($key ?? '') ?> </h4>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <span class="font-monospace text-uppercase fs-xs fg-3 d-flex align-items-center">php</span>
                        <button class="btn btn-xs btn-icon bg-transparent">
                            <i class="bi bi-copy fs-md" id="<?= htmlspecialchars($key ?? '') ?>" data-bs-toggle="tooltip" data-bs-title="Copy"></i>
                        </button>

                    </div>
                </div>
                <div class="card-body  p-0" id="<?= htmlspecialchars($key ?? '') ?>Body">
                    <pre><code class="language-php">
                    <?php echo htmlspecialchars($value) ?>
                </code></pre>
                </div>
            </div>

        </div>
    </div>

<?php

}
?>