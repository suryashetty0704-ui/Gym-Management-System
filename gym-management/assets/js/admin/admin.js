/* =========================
   KPI CARDS TOGGLE
========================= */
(function () {
    var INITIAL_SHOW = 8;
    var TOTAL = document.querySelectorAll('#kpiCardsWrapper .kpi-card').length;
    var _expanded = false;

    window.toggleKpiCards = function () {
        var cards = document.querySelectorAll('#kpiCardsWrapper .kpi-card');
        var label = document.getElementById('viewMoreLabel');
        var icon = document.getElementById('viewMoreIcon');
        var counter = document.getElementById('visibleCount');

        if (!_expanded) {
            cards.forEach(function (card) {
                card.classList.remove('hidden-card');
            });
            _expanded = true;
            label.textContent = 'View Less';
            icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            if (counter) counter.textContent = TOTAL;
        } else {
            cards.forEach(function (card) {
                var idx = parseInt(card.getAttribute('data-card-index'), 10);
                if (idx >= INITIAL_SHOW) card.classList.add('hidden-card');
            });
            _expanded = false;
            label.textContent = 'View More';
            icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            if (counter) counter.textContent = INITIAL_SHOW;

            document.getElementById('kpiCardsWrapper').scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    };
})();

/* =========================
   TRAINER TOGGLE
========================= */
(function () {
    var TRAINER_INITIAL = 6;
    var _trainerExpanded = false;

    window.toggleTrainers = function () {
        var cards = document.querySelectorAll('#trainerGrid .trainer-card');
        var label = document.getElementById('trainerMoreLabel');
        var icon = document.getElementById('trainerMoreIcon');
        var btn = document.getElementById('trainerMoreBtn');

        if (!_trainerExpanded) {
            cards.forEach(function (card) {
                card.classList.remove('trainer-hidden');
            });
            _trainerExpanded = true;

            if (cards.length <= TRAINER_INITIAL) {
                btn.style.display = 'none';
                return;
            }

            label.textContent = 'View Less';
            icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
        } else {
            cards.forEach(function (card) {
                var idx = parseInt(card.getAttribute('data-trainer-index'), 10);
                if (idx >= TRAINER_INITIAL) card.classList.add('trainer-hidden');
            });
            _trainerExpanded = false;

            label.textContent = 'View More';
            icon.classList.replace('fa-chevron-up', 'fa-chevron-down');

            document.getElementById('trainerGrid').scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    };
})();

window.addEventListener("load", function () {
    const labels = document.querySelectorAll(".kpi-label");

    labels.forEach(label => {
        let maxFont = 10;   // default size
        let minFont = 7;    // minimum limit

        label.style.fontSize = maxFont + "px";

        while (label.scrollWidth > label.clientWidth && maxFont > minFont) {
            maxFont -= 0.5;
            label.style.fontSize = maxFont + "px";
        }
    });
});