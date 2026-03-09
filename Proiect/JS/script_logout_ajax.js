// ------------------------------------- | Logare din overlay | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".button_panou_autentificare").forEach(btn => {

    if (btn.textContent.trim().includes("Logout")) {

        btn.addEventListener("click", function () {

            fetch("logout_ajax.php")
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById("overlay_autentificare").style.display = "none";
                        document.getElementById("panou_autentificare").style.display = "none";
                        location.reload();
                    }
                });

        });
    }

    });

});
