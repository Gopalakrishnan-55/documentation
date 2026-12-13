    <?php

    use ZealPHP\App;

    ?>

    <div class="container py-5">

        <!-- <div class="d-flex"> -->
        <!-- Sidebar -->
        <div class="row">
            <div class="col-2 border-end">
                <ul class="list-group list-group-flush pe-4 " id="myTab" role="tablist">

                    <li class="list-group-item list-group-item-action active" data-bs-toggle="tab" data-bs-target="#installation">
                        Installation
                    </li>
                    <li
                        class="list-group-item list-group-item-action" data-bs-toggle="tab" data-bs-target="#signup">
                        Signup
                    </li>
                    <li class="list-group-item list-group-item-action " data-bs-toggle="tab" data-bs-target="#signin">
                        Signin
                    </li>

                </ul>
            </div>
            <!-- Content -->
            <div class="col-8">
                <div class="tab-content p-3 rounded flex-grow-1 ">

                    <div class="tab-pane fade show active " id="installation">

                        <p><?php App::render('_master', ['page' => 'oauth/nav/installation',]); ?>
                        </p>
                    </div>

                    <div class="tab-pane fade" id="signup">
                        <p><?php App::render('_master', ['page' => 'oauth/nav/signup',]); ?>
                        </p>
                    </div>

                    <div class="tab-pane fade" id="signin">
                        <p><?php App::render('_master', ['page' => 'oauth/nav/signin',]); ?>
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </div>
    <!-- </div> -->