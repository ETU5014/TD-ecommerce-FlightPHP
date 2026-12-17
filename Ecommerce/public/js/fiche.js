    let quantite = 1;
    let prix = parseFloat(document.getElementById('total').dataset.prix);

    const affichageQuantite = document.getElementById('quantite');
    const affichageTotal = document.getElementById('total');

    function actualiserTotal() {
        affichageQuantite.textContent = quantite;
        affichageTotal.textContent = '$' + (prix * quantite).toFixed(2);
    }

    document.getElementById('plus').addEventListener('click', function () {
        quantite++;
        actualiserTotal();
    });

    document.getElementById('moins').addEventListener('click', function () {
        if (quantite > 1) {
            quantite--;
            actualiserTotal();
        }
    });

    actualiserTotal();