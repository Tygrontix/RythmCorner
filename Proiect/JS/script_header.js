// ------------------------------------- | Face header sa apara dupa scroll | ---------------------------------------

window.addEventListener("scroll", function () {
    const header = document.getElementById("header_after_scroll");
     console.log(window.scrollY);

    if (window.scrollY > 250) {
        header.classList.add("show");
    }
    else {
        header.classList.remove("show");
    }
});