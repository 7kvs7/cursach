let currentSlide = 0;
window.cangeSlide = function(step) {
    const slides = document.querySelectorAll('.slide');
    if (slides.length === 0) return;

    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + step + slides.length) % slides.length;
    slides[CurrentSlide].classList.add('active');
}

setInterval(() => {
    window.changeSlide(1);
}, 5000);