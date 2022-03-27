Fancybox.bind("[data-fancybox]", {
    closeButton: "top",
    Image: {
        zoom: true,
    },

    on: {
        initLayout: (fancybox) => {
            // Create top bar
            const top = document.createElement("div");
            top.classList.add("fancybox__top");

            // Create counter
            const counter = document.createElement("div");
            counter.classList.add("fancybox__counter");
            top.appendChild(counter);
            fancybox.$counter = counter;

            fancybox.$backdrop.after(top);
        },
        "initCarousel Carousel.change": (fancybox) => {
            // Update counter
            fancybox.$counter.innerHTML = `${fancybox.Carousel.page + 1} / ${
                fancybox.Carousel.pages.length
            }`;
        },
    },
});