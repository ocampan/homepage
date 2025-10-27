let card_count = 0;
let cards_remaining = 0;
let twos_remaining = 0;
let threes_remaining = 0;
let fours_remaining = 0;
let fives_remaining = 0;
let sixes_remaining = 0;
let sevens_remaining = 0;
let eights_remaining = 0;
let nines_remaining = 0;
let tens_remaining = 0;
let aces_remaining = 0;

// --- Live-play config & helpers ---
const IBJ_CONFIG = {
    decks: 8,
    bankroll: 1000,     // edit in UI later if desired
    unit: 10,           // table unit for rounding suggested bet
    edgeSlopePerTC: 0.005 // ~0.5% player edge per +1 TC (conservative)
};

function decksRemaining() {
    return cards_remaining / 52;
}

// Insurance EV assuming dealer shows Ace (call this info-only; only matters when Ace upcard is visible)
function insuranceEV() {
    if (cards_remaining <= 0) return 0; // undefined when shoe empty
    const T = tens_remaining;
    const N = cards_remaining;
    const p = T / N; // probability hole card is a ten-value after Ace is shown
    // EV per 1 unit of insurance: pays 2:1 on blackjack, otherwise -1
    return (2 * p - (1 - p)) * 100; // percentage
}

// Half-Kelly bet suggestion using approximate edge = slope * TC
function betSuggestion(true_count) {
    const edge = IBJ_CONFIG.edgeSlopePerTC * true_count; // may be negative
    const variance = 1.3; // rough hand variance in units^2
    const kellyFrac = Math.max(0, edge / variance);
    const stakeFrac = 0.5 * kellyFrac;
    const raw = IBJ_CONFIG.bankroll * stakeFrac;
    const rounded = Math.max(IBJ_CONFIG.unit, Math.floor(raw / IBJ_CONFIG.unit) * IBJ_CONFIG.unit);
    return { edgePct: edge * 100, suggested: rounded };
}

// Perfect Pairs (any pair) probability for your first two cards from current composition (no suits)
function anyPairProbNextTwo() {
    const N = cards_remaining;
    if (N < 2) return 0;
    const ranks = [twos_remaining, threes_remaining, fours_remaining, fives_remaining, sixes_remaining, sevens_remaining, eights_remaining, nines_remaining, tens_remaining, aces_remaining];
    let sum = 0;
    for (let i = 0; i < ranks.length; i++) {
        const c = ranks[i];
        if (c >= 2) {
            sum += (c / N) * ((c - 1) / (N - 1));
        }
    }
    return sum * 100; // percentage
}

function resetShoe() {
    // Confirm that the user wants to reset the shoe
    if (window.confirm("Really reset the shoe?")) {
        count('reset');
    }
}

function count(card) {
// Handle Card Submission

    let action;
    let action_icon;
    let true_count;
    let blackjack_odds;
    let penetration;

    function _clearButtons() {
        // Clears the active class from all elements
        let active = document.getElementsByClassName("card-button");
        for (let i = 0; i < active.length; i++) {
            active[i].classList.remove("btn-success");
        }
    }

    _clearButtons();
    if (card !== 'reset') {
        cards_remaining = cards_remaining - 1;
    }

    if (card === 2) {
        card_count = card_count + 2;
        twos_remaining = twos_remaining - 1;
        document.getElementById('button_2').classList.add('btn-success');
    } else if (card === 3) {
        card_count = card_count + 2;
        threes_remaining = threes_remaining - 1;
        document.getElementById('button_3').classList.add('btn-success');
    } else if (card === 4) {
        card_count = card_count + 2;
        fours_remaining = fours_remaining - 1
        document.getElementById('button_4').classList.add('btn-success');
    } else if (card === 5) {
        card_count = card_count + 3;
        fives_remaining = fives_remaining - 1;
        document.getElementById('button_5').classList.add('btn-success');
    } else if (card === 6) {
        card_count = card_count + 2;
        sixes_remaining = sixes_remaining - 1;
        document.getElementById('button_6').classList.add('btn-success');
    } else if (card === 7) {
        card_count = card_count + 1;
        sevens_remaining = sevens_remaining - 1;
        document.getElementById('button_7').classList.add('btn-success');
    } else if (card === 8) {
        eights_remaining = eights_remaining - 1;
        document.getElementById('button_8').classList.add('btn-success');
    } else if (card === 9) {
        card_count = card_count - 1;
        nines_remaining = nines_remaining - 1;
        document.getElementById('button_9').classList.add('btn-success');
    } else if (card === 10) {
        card_count = card_count - 2;
        tens_remaining = tens_remaining - 1;
        document.getElementById('button_10').classList.add('btn-success');
    } else if (card === 11) {
        card_count = card_count - 2;
        aces_remaining = aces_remaining - 1;
        document.getElementById('button_A').classList.add('btn-success');
    } else if (card === 'reset') {
        card_count = 0;
        cards_remaining = 52 * 8;
        twos_remaining = 4 * 8;
        threes_remaining = 4 * 8;
        fours_remaining = 4 * 8;
        fives_remaining = 4 * 8;
        sixes_remaining = 4 * 8;
        sevens_remaining = 4 * 8;
        eights_remaining = 4 * 8;
        nines_remaining = 4 * 8;
        tens_remaining = 16 * 8;
        aces_remaining = 4 * 8;
        console.log('Shoe Changed');
    }

    // Update the card count and statistics
    const decks_remaining = (cards_remaining / 52);
    true_count = (decks_remaining > 0 ? (card_count / decks_remaining) : 0);
    action = (true_count > 1 ? 'Bet' : 'Hold');
    if (action === 'Bet') {
        action_icon = 'sack-dollar';
    } else {
        action_icon = 'triangle-exclamation';
    }
    blackjack_odds = ((aces_remaining / cards_remaining) * (tens_remaining / (cards_remaining - 1)) + (tens_remaining / cards_remaining) * (aces_remaining / (cards_remaining - 1))) * 100;
    penetration = (1 - (cards_remaining / (52 * 8))) * 100;

    const ins_ev = insuranceEV();
    const pairs_any = anyPairProbNextTwo();
    const bet = betSuggestion(true_count);

    // Log Output
    if (card !== 'reset') {
        console.log('Card: ' + card);
    }
    console.log('Count: ' + card_count + ' | Action: ' + action + ' | Cards Remaining: ' + cards_remaining + ' | Deck Penetration: ' + penetration.toFixed(2) + '% | Aces Remaining: ' + aces_remaining + ' | Tens Remaining: ' + tens_remaining + ' | True Count: ' + true_count.toFixed(1) + ' | Blackjack Odds: ' + blackjack_odds.toFixed(2) + '% | Insurance EV (Ace up only): ' + ins_ev.toFixed(2) + '% | Any Pair (next two): ' + pairs_any.toFixed(2) + '% | Suggested Bet: $' + bet.suggested);

    // Update the DOM

    // Current Count
    $("#current-count").html(card_count);

    // Statistical Action
    $("#action").html('<i class="fa-solid fa-' + action_icon + '"></i> ' + action);
    if (action === 'Bet') {
        document.getElementById('action').classList.remove('text-danger');
        document.getElementById('action').classList.add('text-success');
        document.getElementById('current-count').classList.remove('text-danger');
        document.getElementById('current-count').classList.add('text-success');
    } else {
        document.getElementById('action').classList.remove('text-success');
        document.getElementById('action').classList.add('text-danger');
        document.getElementById('current-count').classList.remove('text-success');
        document.getElementById('current-count').classList.add('text-danger');
    }

    // Cards Remaining
    $("#cards-remaining").html(cards_remaining);

    // Aces Remaining
    $("#aces-remaining").html(aces_remaining);
    if ((aces_remaining / cards_remaining).toFixed(4) >= .0769) {
        document.getElementById('aces-remaining').classList.remove('text-danger');
        document.getElementById('aces-remaining').classList.add('text-success');
    } else {
        document.getElementById('aces-remaining').classList.remove('text-success');
        document.getElementById('aces-remaining').classList.add('text-danger');
    }

    // Tens Remaining
    $("#tens-remaining").html(tens_remaining);
    if ((tens_remaining / cards_remaining).toFixed(4) >= .3076) {
        document.getElementById('tens-remaining').classList.remove('text-danger');
        document.getElementById('tens-remaining').classList.add('text-success');
    } else {
        document.getElementById('tens-remaining').classList.remove('text-success');
        document.getElementById('tens-remaining').classList.add('text-danger');
    }

    // Deck Penetration
    $("#deck-penetration").html(penetration.toFixed(2) + '%');
    if (penetration >= 48) {
        document.getElementById('cards-remaining').classList.add('text-success');
        document.getElementById('deck-penetration').classList.add('text-success');
    } else {
        document.getElementById('cards-remaining').classList.remove('text-success');
        document.getElementById('deck-penetration').classList.remove('text-success');
    }

    // Blackjack Odds
    $("#blackjack-odds").html(blackjack_odds.toFixed(2) + '%');
    if (blackjack_odds.toFixed(2) >= 4.76) {
        document.getElementById('blackjack-odds').classList.remove('text-danger');
        document.getElementById('blackjack-odds').classList.add('text-success');
    } else {
        document.getElementById('blackjack-odds').classList.remove('text-success');
        document.getElementById('blackjack-odds').classList.add('text-danger');
    }

    // Insurance EV (only applies if dealer shows Ace)
    if (document.getElementById('insurance-ev')) {
        $("#insurance-ev").html(ins_ev.toFixed(2) + '%');
        if (ins_ev >= 0) {
            document.getElementById('insurance-ev').classList.add('text-success');
            document.getElementById('insurance-ev').classList.remove('text-danger');
        } else {
            document.getElementById('insurance-ev').classList.add('text-danger');
            document.getElementById('insurance-ev').classList.remove('text-success');
        }
    }

    // Any Pair probability for first two player cards
    if (document.getElementById('pairs-any')) {
        $("#pairs-any").html(pairs_any.toFixed(2) + '%');
    }

    // Suggested bet
    if (document.getElementById('suggested-bet')) {
        $("#suggested-bet").html('$' + bet.suggested);
        // Show current estimated edge
        if (document.getElementById('edge-estimate')) {
            $("#edge-estimate").html(bet.edgePct.toFixed(2) + '%');
        }
    }

    // True Count
    $("#true-count").html(true_count.toFixed(1));

    // Extra Cards Remaining
    $("#twos-remaining").html(twos_remaining);
    $("#threes-remaining").html(threes_remaining);
    $("#fours-remaining").html(fours_remaining);
    $("#fives-remaining").html(fives_remaining);
    $("#sixes-remaining").html(sixes_remaining);
    $("#sevens-remaining").html(sevens_remaining);
    $("#eights-remaining").html(eights_remaining);
    $("#nines-remaining").html(nines_remaining);

}

// Start the game
count('reset');
