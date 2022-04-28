<?php
$pageTitle = 'BOC Rate';
$pageDescription = 'A simple tool to grab Bank of Canada exchange for a date';
include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
?>
    <section id="boc_rate" class="container page-start">
        <div class="row">
            <div class="col text-center">
                <h1 class="page-header">BOC USD/CAD Exchange Rate</h1>
                <p>A simple function to return the exchange rate on a given date.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-6 mx-auto text-center alert alert-secondary">
                <?php
                if (isset($_GET['date'])) {
                    $date = filter_input(INPUT_GET, 'date', FILTER_SANITIZE_STRING);
                    $result = file_get_contents("https://www.bankofcanada.ca/valet/observations/FXUSDCAD?start_date=$date&end_date=$date");
                    $rate = json_decode($result, true);
                    @$rate = $rate["observations"][0]["FXUSDCAD"]["v"];
                    if (is_numeric($rate)) {
                        ?>
                        <p><strong>Rate on <?= $date; ?>:</strong><br><?= $rate; ?></p>
                        <?php
                    } else {
                        ?>
                        <p><strong>ERROR!</p>
                        <?php
                    }
                } else {
                    $yesterday = date('Y-m-d', strtotime("-1 days"));
                    ?>
                    <form name="calc" id="form" action="" method="GET">
                        <div class="row">
                            <div class="col-auto mx-auto">
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label" for="date">Date</label>
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control" value="<?= $yesterday; ?>" name="date"
                                               id="date"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col text-center">
                                <button class="mt-3 btn btn-lg btn-success btn-block">
                                    <i class="fa fa-paper-plane"></i> Get
                                </button>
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
