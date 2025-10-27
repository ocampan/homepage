<?php
$pageTitle = 'Blackjack Counter';
$pageDescription = 'A basic tool to count an Eight Deck Uston SS Blackjack Strategy.';
include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
?>
    <section id="blackjack_calculator" class="container page-start mb-3">
        <div class="row justify-content-center text-center">
            <div class="row">
                <div class="col-md-2 col-3">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#strategyModal">
                        <i class="fa-solid fa-chess-board"></i> Basic Strategy
                    </button>
                </div>
                <div class="col text-center">
                    <h1 class="page-header">Blackjack Counter</h1>
                </div>
                <div class="col-md-2 col-3">
                    <button class="btn btn-danger" type="button" onclick="resetShoe()"><i
                                class="fa-solid fa-shuffle"></i> Shoe Change
                    </button>
                </div>
            </div>
            <div class="row mt-1">
                <p>An eight deck Blackjack calculator based on the Uston SS counting strategy.</p>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-4 g-4 card-group h-100">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Current Count</h5>
                                <h1 class="card-text"><span id="current-count"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Statistical Action</h5>
                                <h1 class="card-text" id="current-deck"><span id="action"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Aces Remaining</h5>
                                <h1 class="card-text"><span id="aces-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Tens Remaining</h5>
                                <h1 class="card-text"><span id="tens-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Cards Remaining</h5>
                                <h1 class="card-text"><span id="cards-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Deck Penetration</h5>
                                <h1 class="card-text" id="current-deck"><span id="deck-penetration"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Blackjack Odds</h5>
                                <h1 class="card-text" id="current-deck"><span id="blackjack-odds"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Insurance EV (Ace up)</h5>
                                <h1 class="card-text" id="current-deck"><span id="insurance-ev"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Suggested Bet</h5>
                                <h1 class="card-text"><span id="suggested-bet"></span></h1>
                                <p class="text-muted mb-0">Edge est.: <span id="edge-estimate"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-light">
                    <div class="card-body text-muted">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">True Count</h5>
                                <h1 class="card-text"><span id="true-count"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3 justify-content-center text-center">
            <div class="col alert alert-secondary">
                <?php for ($i = 2; $i <= 9; $i++) { ?>
                    <button id="button_<?= $i ?>" class="card-button btn btn-lg btn-primary" type="button"
                            onclick="count(<?= $i ?>)"><i class="fa-solid fa-<?= $i ?> fa-2x"></i></button>
                <?php } ?>
                <button id="button_10" class="card-button btn btn-lg btn-primary" type="button" onclick="count(10)"><i
                            class="fa-solid fa-1 fa-2x"></i><i class="fa-solid fa-0 fa-2x"></i></button>
                <button id="button_A" class="card-button btn btn-lg btn-primary" type="button" onclick="count(11)"><i
                            class="fa-solid fa-a fa-2x"></i></button>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-4 g-4 card-group mt-3 h-100">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Two's</h5>
                                <h1 class="card-text"><span id="twos-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Three's</h5>
                                <h1 class="card-text"><span id="threes-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Four's</h5>
                                <h1 class="card-text"><span id="fours-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Five's</h5>
                                <h1 class="card-text"><span id="fives-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Six's</h5>
                                <h1 class="card-text"><span id="sixes-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Seven's</h5>
                                <h1 class="card-text"><span id="sevens-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Eight's</h5>
                                <h1 class="card-text"><span id="eights-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h5 class="card-title">Nine's</h5>
                                <h1 class="card-text"><span id="nines-remaining"></span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="strategyModal" tabindex="-1" aria-labelledby="strategyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="strategyModalLabel">Blackjack Basic Strategy</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="../img/other/mini-blackjack-strategy-chart.webp" alt="Blackjack Basic Strategy"
                         class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script async src="../js/blackjack_calc.js"></script>
<?php
include '../inc/footer.php';
