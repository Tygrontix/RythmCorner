// ------------------------------------- | Whislist produse | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".card_button_adauga_cos").forEach(btn => {

    btn.addEventListener("click", () => {

        const produsId = btn.dataset.id;

        fetch("cos_ajax.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "produs_id=" + produsId
        })
        .then(r => r.json())
        .then(data => {

            if (data.error === "not_logged") {
                document.getElementById("overlay_autentificare").style.display = "block";
                document.getElementById("panou_autentificare").style.display = "block";
            } else {
                alert("Produs adăugat în coș");
            }

        });
    });

    });

});

// ------------------- Filtrare produse dupa categorie -------------------

document.addEventListener("DOMContentLoaded", () => {

    const categorie_checkbox = document.querySelectorAll(".categorie");
    const produse = document.querySelectorAll(".card_produs");

    categorie_checkbox.forEach(cb => {
        cb.addEventListener("change", filtreaza_produse);
    });

    function filtreaza_produse() {
        const categorii_selectate = Array.from(categorie_checkbox)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        produse.forEach(prod => {
            const categorie_produs = prod.dataset.categorie;

            if (categorii_selectate.length === 0 || categorii_selectate.includes(categorie_produs)) {
                prod.style.display = "block";
            } else {
                prod.style.display = "none";
            }
        });
    }
});
