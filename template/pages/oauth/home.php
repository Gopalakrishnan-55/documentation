    <?php

    use ZealPHP\App;

    ?>
    <style>
        .list-group-item {
            border: 0 !important;
        }
    </style>

    <div class="container-fluid py-5">
        <div class="row">
            <div class="col-3 lg:col-2 border-end">
                <ul class="list-group list-group-flush pe-4 " id="myTab" role="tablist">

                    <li class="list-group-item">
                        <div class="text-capitalize d-flex justify-content-between" data-bs-toggle="collapse" href="#collapseExample" aria-expanded="true" aria-controls="collapseExample">
                            <span>installation</span>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                        <div class="collapse show" id="collapseExample">
                            <ul class="list-group list-group-flush fw-normal pb-1 small">
                                <li class="list-group-item list-group-item-action text-capitalize rounded-pill btn btn-sm " data-bs-toggle="tab" data-bs-target="#zealphp">zealphp</li>
                                <li class="list-group-item list-group-item-action active  text-capitalize rounded-pill" data-bs-toggle="tab" data-bs-target="#workspace">workspace</li>
                                <li class="list-group-item list-group-item-action text-capitalize rounded-pill" data-bs-toggle="tab" data-bs-target="#bootstrap">bootstrap</li>
                            </ul>
                        </div>

                    </li>
                    <li class="list-group-item list-group-item-action text-capitalize rounded-pill" data-bs-toggle="tab" data-bs-target="#changes">
                        default changes
                    </li>
                    <li
                        class="list-group-item list-group-item-action text-capitalize rounded-pill" data-bs-toggle="tab" data-bs-target="#signup">
                        signup
                    </li>
                    <li class="list-group-item list-group-item-action text-capitalize rounded-pill" data-bs-toggle="tab" data-bs-target="#signin">
                        signin
                    </li>

                </ul>
            </div>
            <!-- Content -->
            <div class="col-9 lg:col-10">
                <div class="tab-content p-3">
                    <?php
                    $installation = "/pages/oauth/nav/installation/";
                    ?>
                    <div class="tab-pane fade " id="zealphp">
                        <?= App::component($installation . 'zealphp') ?>
                    </div>

                    <div class="tab-pane fade show active" id="workspace">
                        <?= App::component($installation . 'workspace') ?>
                    </div>

                    <div class="tab-pane fade" id="bootstrap">
                        <?= App::component($installation . 'bootstrap') ?>
                    </div>

                    <div class="tab-pane fade " id="changes">
                        <?= App::component('/pages/oauth/nav/changes') ?>
                    </div>

                    <div class="tab-pane fade" id="signup">
                        <?= App::component('/pages/oauth/nav/signup') ?>
                    </div>

                    <div class="tab-pane fade" id="signin">
                        <?= App::component('/pages/oauth/nav/signin') ?>
                    </div>

                </div>
            </div>
        </div>
    </div>