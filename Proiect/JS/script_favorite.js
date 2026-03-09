document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".button_wishlist").forEach(btn => {

        btn.addEventListener("click", () => {
            const produs_Id = btn.dataset.id;

            fetch("wishlist_ajax.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "produs_id=" + produs_Id
            })
            .then(r => r.json())
            .then(data => {

                if (data.error === "not_logged") {
                    document.getElementById("overlay_autentificare").style.display = "block";
                    document.getElementById("panou_autentificare").style.display = "block";
                    return;
                }

                btn.classList.toggle("active");
                const icon = btn.querySelector("i");
                icon.classList.toggle("fa-solid");
                icon.classList.toggle("fa-regular");
            });
        });

    });

});
