document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. CLOCK LOGIC ---
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
        const dateString = now.toLocaleDateString('en-US', { weekday: 'long', day: 'numeric', month: 'long' });

        const timeEl = document.getElementById('current-time');
        const dateEl = document.getElementById('current-date');

        if(timeEl) timeEl.textContent = timeString;
        if(dateEl) dateEl.textContent = dateString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // --- 2. SIDEBAR LOGIC ---
    window.toggleSubmenu = function(element) {
        // Prevent closing if we click the actual link inside the submenu
        // (Only toggle if we click the header part)
        if (event && event.target.closest('.submenu-item')) {
            return; 
        }

        // Simply toggle the 'open' class
        // The CSS we added above will handle the showing/hiding
        element.classList.toggle('open');
    };
    
    // --- 3. DARK MODE (Placeholder) ---
    window.toggleDarkMode = function() {
        alert("Dark mode coming soon!");
    };
});