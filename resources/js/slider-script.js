document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('inventory-slider');

    if (!slider) return;

    const slides = slider.querySelectorAll('.slider-slide');
    const dots = slider.querySelectorAll('.slider-dot');

    const prevButton = document.getElementById('slider-prev');
    const nextButton = document.getElementById('slider-next');

    let currentSlide = 0;
    let autoPlay;

    const interval = 5000;


    function showSlide(index) {

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {

            const isActive = i === currentSlide;

            slide.classList.toggle('opacity-100', isActive);
            slide.classList.toggle('opacity-0', !isActive);
            slide.classList.toggle('pointer-events-none', !isActive);

            slide.setAttribute('aria-hidden', String(!isActive));

        });

        dots.forEach((dot, i) => {

            const isActive = i === currentSlide;

            dot.classList.toggle('w-7', isActive);
            dot.classList.toggle('w-2.5', !isActive);

            dot.classList.toggle('bg-white', isActive);
            dot.classList.toggle('bg-white/50', !isActive);

            dot.setAttribute('aria-current', isActive ? 'true' : 'false');

        });
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }


    function prevSlide() {
        showSlide(currentSlide - 1);
    }


    function startAutoPlay() {

        stopAutoPlay();

        autoPlay = setInterval(nextSlide, interval);
    }


    function stopAutoPlay() {

        clearInterval(autoPlay);
    }


    nextButton.addEventListener('click', function () {

        nextSlide();
        startAutoPlay();

    });

    prevButton.addEventListener('click', function () {

        prevSlide();
        startAutoPlay();

    });


    dots.forEach((dot, index) => {

        dot.addEventListener('click', function () {

            showSlide(index);
            startAutoPlay();

        });

    });


    slider.addEventListener('mouseenter', stopAutoPlay);

    slider.addEventListener('mouseleave', startAutoPlay);

    slider.addEventListener('focusin', stopAutoPlay);

    slider.addEventListener('focusout', function (event) {

        if (!slider.contains(event.relatedTarget)) {
            startAutoPlay();
        }

    });

    showSlide(0);
    startAutoPlay();

});
