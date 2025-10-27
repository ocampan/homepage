<?php
$pageTitle = 'BOC Rate';
$pageDescription = 'A simple tool to grab the Bank of Canada CAD/USD exchange rate for any given date';
include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
?>
    <section id="boc_rate" class="container page-start">
        <div class="row">
            <div class="col text-center">
                <h1 class="page-header">BOC USD/CAD Exchange Rate</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-6 mx-auto text-center alert alert-secondary">
                <div class="row">
                    <div class="col text-center">
                        <?php
                        if (isset($_GET['d'])) {
                        $date = filter_input(INPUT_GET, 'd');
                        $result = file_get_contents("https://www.bankofcanada.ca/valet/observations/FXUSDCAD?start_date=$date&end_date=$date");
                        $rate = json_decode($result, true);
                        @$rate = $rate["observations"][0]["FXUSDCAD"]["v"];
                        if (is_numeric($rate)) {
                            ?>
                            <p><strong>Rate on <?= $date; ?>:</strong><br><?= $rate; ?></p>
                            <?php
                        } else {
                            $date = date('Y-m-d', strtotime($date) - 1);
                            $result = file_get_contents("https://www.bankofcanada.ca/valet/observations/FXUSDCAD?start_date=$date&end_date=$date");
                            $rate = json_decode($result, true);
                            @$rate = $rate["observations"][0]["FXUSDCAD"]["v"];
                            if (is_numeric($rate)) {
                                ?>
                                <p><strong>Rate on <?= $date; ?>:</strong><br><?= $rate; ?></p>
                                <?php
                            } else {
                                $date = date('Y-m-d', strtotime($date) - 1);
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
                            }
                        } ?>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col text-center">
                    <button class="mt-3 btn btn-lg btn-primary btn-block" onclick="location='/tools/boc';">
                        <i class="fa fa-backward"></i> Back
                    </button>
                </div>
            </div>
            <?php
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
                                <input type="date" class="form-control" value="<?= $yesterday; ?>" name="d"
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
        </div>

        <?php
        }
        ?>
    </section>
<?php
include '../inc/footer.php';
