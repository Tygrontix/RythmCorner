// ------------------------------------- | Logare din overlay | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".form_login_overlay").forEach(form => {

        form.addEventListener("submit", function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            const error = form.closest(".login_input")
                            ?.querySelector(".login_error");

            fetch("login_ajax.php", {
                method: "POST",
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById("overlay_autentificare").style.display = "none";
                    document.getElementById("panou_autentificare").style.display = "none";
                    location.reload();
                } else {
                    if (error) error.style.display = "block";
                }
            });
        });

    });
});
