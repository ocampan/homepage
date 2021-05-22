<?php
$pageTitle = 'BOC Rate';
$pageDescription = 'A simple tool to grab Bank of Canada exchange for a date';
include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
?>
    <section id="calc" class="container page-start">
        <div class="row">
            <div class="col text-center">
                <h1 class="page-header">BOC USD/CAD Exchange Rate</h1>
                <p>A simple function to return the exchange rate on a given date.</p>
            </div>
        </div>
        <?php
        if (isset($_GET['date'])) {
            $date = filter_input(INPUT_GET, 'date', FILTER_SANITIZE_STRING);
            $result = file_get_contents("https://www.bankofcanada.ca/valet/observations/FXUSDCAD?start_date=$date&end_date=$date");
            $rate = json_decode($result, true);
            @$rate = $rate["observations"][0]["FXUSDCAD"]["v"];
            if (is_numeric($rate)) {
                ?>
                <div class="row">
                    <div class="col-6 offset-3 mx-auto text-center">
                        <p><strong>Rate on <?= $date; ?>:</strong><br><?= $rate; ?>
                        </p>
                    </div>
                </div>
                <?php
            } else {
                ?>
                <div class="row">
                    <div class="col-6 offset-3 mx-auto text-center">
                        <p><strong>ERROR!</p>
                    </div>
                </div>
                <?php
            }
        } else {
            $yesterday = date('Y-m-d', strtotime("-1 days"));
            ?>
            <div class="row">
                <div class="col-6 offset-3 mx-auto">
                    <form name="calc" id="form" action="" method="GET">
                        <div class="form-group">
                            <input type="text" class="form-control" value="<?= $yesterday; ?>" name="date" id="date"
                                   required>
                        </div>
                        <button class="margin-top-05 btn btn-lg btn-success btn-block">
                            <i class="fa fa-paper-plane"></i> Get
                        </button>
                    </form>
                </div>
            </div>
            <?php
        }
        ?>
    </section>
<?php
include '../inc/footer.php';
