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
                    return;
                }

                if (data.count !== undefined) {
                    document.querySelectorAll(".cos_count").forEach(el => {
                        el.textContent = data.count;
                    });
                }

            });
        });

    });

});
