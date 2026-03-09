// ------------------------------------- | Overlay categorii | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

	const open_button_categorii = document.querySelectorAll(".button_categorii");
	const close_button_categorii = document.getElementById("button_inchidere_panou_categorii");
	const panel_categorii = document.getElementById("panou_categorii");
	const overlay_categorii = document.getElementById("overlay_categorii");
	
	let panel_categorii_open = false;
	
	open_button_categorii.forEach(button => {
		button.addEventListener("click", () => {
			if (panel_categorii_open) return;
			
			panel_categorii_open = true;
			panel_categorii.classList.add("active");
			overlay_categorii.classList.add("active");
		});
	});

	close_button_categorii.addEventListener("click", closepanel_categorii);
	overlay_categorii.addEventListener("click", closepanel_categorii);

	function closepanel_categorii() {
	  	panel_categorii.classList.remove("active");
	  	overlay_categorii.classList.remove("active");

	  	setTimeout(() => {
    panel_categorii_open = false;
	}, 350);
}});