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
                <h1 class="page-header">Inverse Exchange Rate:</h1>
                <p>A simple function to return the inverse of an exchange rate.</p>
            </div>
        </div>
        <?php
        if (isset($_POST['do'])) {
            $rate = filter_input(INPUT_POST, 'rate', FILTER_SANITIZE_STRING);
            $result = 1 / $rate;
            ?>
            <div class="row">
                <div class="col-6 offset-3 mx-auto text-center">
                    <p><strong>Result:</strong> <?= $result; ?></p>
                </div>
            </div>
            <?php
        } else {
            ?>
            <div class="row">
                <div class="col-6 offset-3 mx-auto">
                    <form name="calc" id="form" action="" method="POST">
                        <div class="form-group">
                            <label class="bold">Base Rate:</label>
                            <input type="text" placeholder="Base Rate" class="form-control" name="rate" id="rate" required>
                        </div>
                        <button class="margin-top-05 btn btn-lg btn-success btn-block">
                            <i class="fa fa-paper-plane"></i> Get
                        </button>
                        <input type="hidden" name="do" value="1">
                    </form>
                </div>
            </div>
            <?php
        }
        ?>
    </section>
<?php
include '../inc/footer.php';
