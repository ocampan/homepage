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

    cards_remaining = cards_remaining - 1;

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
        card_count = -16;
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
    action = (card_count / (cards_remaining / 52) > 1 ? 'Bet' : 'Hold');
    if (action === 'Bet') {
        action_icon = 'sack-dollar';
    } else {
        action_icon = 'triangle-exclamation';
    }
    true_count = card_count / (cards_remaining / 52);
    blackjack_odds = ((aces_remaining / cards_remaining) * (tens_remaining / (cards_remaining - 2)) + (tens_remaining / cards_remaining) * (aces_remaining / (cards_remaining - 2))) * 100;
    penetration = (((cards_remaining / ((52 * 8)) * 100 - 100) * -1) / 100) * 100

    // Log Output
    if (card !== 'reset') {
        console.log('Card: ' + card);
    }
    console.log('Count: ' + card_count + ' | Action: ' + action + ' | Cards Remaining: ' + cards_remaining + ' | Deck Penetration: ' + penetration + ' | Aces Remaining: ' + aces_remaining + ' | Tens Remaining: ' + tens_remaining + ' | True Count: ' + true_count + ' | Blackjack Odds: ' + blackjack_odds);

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

    // True Count
    $("#true-count").html(Math.round(true_count));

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
