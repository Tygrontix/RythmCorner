// ------------------------------------- | Slider | ---------------------------------------

document.addEventListener("DOMContentLoaded", () => {

    const banda = document.getElementById("banda_sliderID");
    const slideuri = banda.children;

    let index = 0;

    const card = 300;
    const gap = 20;

    function update_slider() {
    banda.style.transform =
        `translateX(-${index * (card + gap - 74)}px)`;
    }

    document.getElementById("slide_urm").addEventListener("click", () => {
        index = (index + 1) % slideuri.length;
        update_slider();
    });

    document.getElementById("slide_pre").addEventListener("click", () => {
        if(index > 0) {
            index = (index - 1 + slideuri.length) % slideuri.length;
            update_slider();
        }
    });

    /* Slider automat */
    setInterval(() => {
        index = (index + 2) % slideuri.length;
        update_slider();
    }, 4000);
});