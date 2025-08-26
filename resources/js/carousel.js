document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit longer to ensure all elements are ready
    setTimeout(initCarousel, 100);
});

function initCarousel() {
    const slides = window.coverMedias || [];
    const slideElements = document.querySelectorAll('.slide');
    const progressBar = document.getElementById('progress-bar');
    
    if (!slideElements.length || !progressBar || !slides.length) {
        console.error('Carousel elements not found');
        return;
    }

    let currentSlide = 0;
    let progressInterval;
    let progress = 0;
    const SLIDE_DURATION = 5000; // Reduced for testing
    const PROGRESS_STEPS = 100;
    const PROGRESS_INTERVAL = SLIDE_DURATION / PROGRESS_STEPS;

    // Initialize captions
    const captions = slides.map(slide => 
        `${slide.title || ''}${slide.subtitle ? ' - ' + slide.subtitle : ''}`
    );
    
    // Set initial state
    slideElements.forEach((slide, index) => {
        slide.style.display = index === 0 ? 'block' : 'none';
        slide.style.opacity = index === 0 ? '1' : '0';
        slide.style.transition = 'opacity 500ms ease-in-out';
    });
    
    if (captions[0]) {
        document.getElementById('slide-caption').textContent = captions[0];
    }

    function showSlide(index) {
        // Hide all slides first
        slideElements.forEach(slide => {
            slide.style.opacity = '0';
        });
        
        setTimeout(() => {
            slideElements.forEach((slide, i) => {
                slide.style.display = i === index ? 'block' : 'none';
            });
            
            slideElements[index].style.opacity = '1';
            
            if (captions[index]) {
                document.getElementById('slide-caption').textContent = captions[index];
            }
        }, 300);
    }

    function resetProgress() {
        clearInterval(progressInterval);
        progress = 0;
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        // Force reflow
        void progressBar.offsetWidth;
        progressBar.style.transition = `width ${SLIDE_DURATION}ms linear`;
        startProgress();
    }

    function startProgress() {
        progressInterval = setInterval(() => {
            progress += 1;
            progressBar.style.width = `${progress}%`;
            
            if (progress >= 100) {
                clearInterval(progressInterval);
                nextSlide();
            }
        }, PROGRESS_INTERVAL);
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
        resetProgress();
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
        resetProgress();
    }

    // Initialize
    resetProgress();

    // Expose controls to window
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
}