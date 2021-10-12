<?php
$pageTitle = 'Inverse Calculator';
$pageDescription = 'A simple tool to calculate the inverse of an exchange rate by';
include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
?>
    <section id="calc" class="container page-start">
        <div class="row">
            <div class="col text-center">
                <h1 class="page-header">Inverse Exchange Rate</h1>
                <p>A simple function to return the inverse of an exchange rate.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-6 mx-auto text-center alert alert-secondary">
                <?php
                if (isset($_POST['do'])) {
                    $rate = filter_input(INPUT_POST, 'rate', FILTER_SANITIZE_STRING);
                    $result = 1 / $rate;
                    ?>
                    <p><strong>Inverse of <?= $rate; ?>:</strong><br><?= $result; ?></p>
                    <?php
                } else {
                    ?>
                    <form name="calc" id="form" action="" method="POST">
                        <div class="row">
                            <div class="col-auto mx-auto">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="col-form-label" for="date">Base Rate</label>
                                    </div>
                                    <div class="col">
                                        <input type="text" placeholder="Base Rate" class="form-control" name="rate"
                                               id="rate"
                                               required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col text-center">
                                        <button class="mt-3 btn btn-lg btn-success btn-block">
                                            <i class="fa fa-paper-plane"></i> Get
                                        </button>
                                        <input type="hidden" name="do" value="1">
                                    </div>
                                </div>
                    </form>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
<?php
include '../inc/footer.php';
