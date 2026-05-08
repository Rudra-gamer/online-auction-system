document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('afTrack');
    const container = document.getElementById('afSliderContainer');
    
    if (!track || !container) return;

    // Configuration
    const SPEED_MS = 3000; // Time between slides
    const TRANSITION_SPEED = 0.5; // Animation speed in seconds
    
    let currentIndex = 0;
    let autoSlideInterval;
    let cardWidth;
    let visibleCards;
    
    // 1. Get original slides (before cloning)
    const originalCards = Array.from(track.children);
    const totalOriginal = originalCards.length;

    // 2. Clone cards for infinite loop
    // We clone the first 3 cards (max visible) and add them to the end
    // This allows us to slide FROM the last card TO the first card visually
    originalCards.slice(0, 3).forEach(card => {
        const clone = card.cloneNode(true);
        clone.classList.add('clone'); // Helper class if needed
        track.appendChild(clone);
    });

    const allCards = track.children; // Now includes clones

    // 3. Update Dimensions
    function updateLayout() {
        if (window.innerWidth <= 768) visibleCards = 1;
        else if (window.innerWidth <= 992) visibleCards = 2;
        else visibleCards = 3;

        // Calculate explicit pixel width for precision
        const containerWidth = container.offsetWidth;
        cardWidth = containerWidth / visibleCards;

        // Set width for all cards
        Array.from(allCards).forEach(card => {
            card.style.width = `${cardWidth}px`;
            card.style.minWidth = `${cardWidth}px`;
        });

        // Re-align track
        track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
    }

    // 4. Move Slider
    function moveNext() {
        // Enable smooth transition
        track.style.transition = `transform ${TRANSITION_SPEED}s ease-in-out`;
        
        currentIndex++;
        track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;

        // CHECK LOOP: If we have reached the clones...
        if (currentIndex >= totalOriginal) {
            // Wait for the animation to finish, then snap back
            setTimeout(() => {
                // Disable transition to make the jump invisible
                track.style.transition = 'none';
                
                // Reset index to start (0)
                currentIndex = 0;
                
                // Snap to start
                track.style.transform = `translateX(0px)`;
            }, TRANSITION_SPEED * 1000); // Wait 500ms (0.5s)
        }
    }

    // 5. Timer Controls
    function startAutoSlide() {
        clearInterval(autoSlideInterval);
        autoSlideInterval = setInterval(moveNext, SPEED_MS);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // 6. Listeners
    container.addEventListener('mouseenter', stopAutoSlide);
    container.addEventListener('mouseleave', startAutoSlide);
    
    window.addEventListener('resize', () => {
        // On resize, remove transition to prevent weird resizing animations
        track.style.transition = 'none';
        updateLayout();
        // Reset to 0 to be safe
        currentIndex = 0;
        track.style.transform = `translateX(0px)`;
    });

    // Initialize
    updateLayout();
    startAutoSlide();
});