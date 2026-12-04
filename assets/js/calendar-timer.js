document.addEventListener("DOMContentLoaded", function() {
    
    // Run immediately
    updateTimelinePosition();

    // Update every 30 seconds
    setInterval(updateTimelinePosition, 30000);

    function updateTimelinePosition() {
        const now = new Date();
        const currentHour = now.getHours(); // 0-23
        const currentMin  = now.getMinutes(); // 0-59

        // 1. Find the slot for the current hour
        const currentSlot = document.getElementById(`slot-${currentHour}`);

        // If slot doesn't exist (e.g., viewing a different day), remove line and stop
        if (!currentSlot) {
            const existingLine = document.querySelector('.current-time-line');
            if (existingLine) existingLine.remove();
            return;
        }

        // 2. Check if line exists, if not create it
        let line = document.querySelector('.current-time-line');
        if (!line) {
            line = document.createElement('div');
            line.className = 'current-time-line';
            line.innerHTML = '<div class="time-badge"></div>';
            currentSlot.appendChild(line);
        } else {
            // Move it to the correct slot if hour changed
            if (line.parentNode !== currentSlot) {
                currentSlot.appendChild(line);
            }
        }

        // 3. Calculate Position (Percentage down the hour)
        const percent = (currentMin / 60) * 100;
        line.style.top = percent + "%";

        // 4. Update Time Badge Text (e.g., "10:45 AM")
        const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const badge = line.querySelector('.time-badge');
        if (badge) badge.innerText = timeString;
    }
});