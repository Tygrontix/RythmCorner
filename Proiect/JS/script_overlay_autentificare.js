// ------------------------------------- | overlay_autentificare logare | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

	const open_button_autentificare = document.querySelectorAll(".button_autentificare");
	const close_button_autentificare = document.getElementById("button_inchidere_panou_autentificare");
	const panel_autentificare = document.getElementById("panou_autentificare");
	const overlay_autentificare = document.getElementById("overlay_autentificare");

	open_button_autentificare.forEach(button => {
		button.addEventListener("click", () => {
			panel_autentificare.classList.add("active");
			overlay_autentificare.classList.add("active");
			});
	});

	close_button_autentificare.addEventListener("click", close_panel_autentificare);
	overlay_autentificare.addEventListener("click", close_panel_autentificare);

	function close_panel_autentificare() {
		panel_autentificare.classList.remove("active");
		overlay_autentificare.classList.remove("active");
	}

});