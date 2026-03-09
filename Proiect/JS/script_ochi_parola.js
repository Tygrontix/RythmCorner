// ------------------------------------- | Toggle vizibilitate parola | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

    const parole_input = document.querySelectorAll(".input_parola");
    const ochi_parola = document.querySelectorAll(".ochi_parola");

    if (parole_input.length !== ochi_parola.length) {
        console.warn("Număr diferit de inputuri parolă și ochi!");
        return;
    }

    ochi_parola.forEach((ochi, index) => {

        ochi.addEventListener("click", () => {
            const parola_input = parole_input[index];
            const ascuns = parola_input.type === "password";

            parola_input.type = ascuns ? "text" : "password";

            ochi.classList.toggle("fa-eye");
            ochi.classList.toggle("fa-eye-slash");
            ochi.classList.toggle("fa-regular");
            ochi.classList.toggle("fa-solid");
        });

    });

});
