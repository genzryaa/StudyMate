document.addEventListener('DOMContentLoaded', () => {
    
    // --- Variables ---
    let timerInterval;
    let isRunning = false;
    let mode = 'focus'; // 'focus' or 'break'
    
    // Default Times (in minutes)
    let focusDuration = 25;
    let breakDuration = 5;
    
    let timeLeft = focusDuration * 60; // in seconds
    let totalTime = focusDuration * 60; // for calculating progress %

    // --- DOM Elements ---
    const timeDisplay = document.getElementById('timeDisplay');
    const timerLabel = document.getElementById('timerLabel');
    const playBtn = document.getElementById('main-toggle-btn');
    const playIcon = document.getElementById('playPauseIcon');
    const resetBtn = document.getElementById('resetBtn');
    const skipBtn = document.getElementById('skipBtn');
    const progressCircle = document.getElementById('js-progress-circle');
    const timerSound = document.getElementById('timerEndSound');

    // Visual Indicators
    const dotFocus = document.getElementById('dot-focus');
    const dotBreak = document.getElementById('dot-break');
    const labelFocus = document.getElementById('label-focus');
    const labelBreak = document.getElementById('label-break');

    // Settings Elements
    const presetSelector = document.getElementById('presetSelector');
    const customFocusSlider = document.getElementById('customFocusSlider');
    const customBreakSlider = document.getElementById('customBreakSlider');
    const focusValDisplay = document.getElementById('focusTimeValue');
    const breakValDisplay = document.getElementById('breakTimeValue');
    const applyBtn = document.getElementById('applyCustomBtn');

    // SVG Math (Circumference = 2 * PI * r) -> 2 * 3.14 * 45 = ~283
    const circumference = 283;
    progressCircle.style.strokeDasharray = `${circumference} ${circumference}`;
    progressCircle.style.strokeDashoffset = 0;

    // --- Main Functions ---

    function updateDisplay() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timeDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Update document title for visibility in browser tabs
        document.title = `${minutes}:${seconds.toString().padStart(2, '0')} - StudyMate`;
        
        // Update Circle Progress
        const percent = timeLeft / totalTime;
        const offset = circumference - (percent * circumference);
        progressCircle.style.strokeDashoffset = offset;
    }

    function toggleTimer() {
        if (isRunning) {
            // Pause
            clearInterval(timerInterval);
            isRunning = false;
            playIcon.textContent = 'play_arrow';
        } else {
            // Start
            isRunning = true;
            playIcon.textContent = 'pause';
            timerInterval = setInterval(() => {
                if (timeLeft > 0) {
                    timeLeft--;
                    updateDisplay();
                } else {
                    // Timer Finished
                    clearInterval(timerInterval);
                    isRunning = false;
                    playIcon.textContent = 'play_arrow';
                    timerSound.play();
                    alert(mode === 'focus' ? "Focus time over! Take a break." : "Break over! Back to work.");
                    switchMode(); // Auto-switch mode
                }
            }, 1000);
        }
    }

    function switchMode() {
        // Toggle Mode Variable
        mode = (mode === 'focus') ? 'break' : 'focus';
        
        // Reset Logic based on new mode
        clearInterval(timerInterval);
        isRunning = false;
        playIcon.textContent = 'play_arrow';

        if (mode === 'focus') {
            timeLeft = focusDuration * 60;
            totalTime = focusDuration * 60;
            timerLabel.textContent = "Focus";
            
            // Visuals (Blue)
            progressCircle.style.stroke = "var(--primary-blue)";
            dotFocus.classList.add('active-dot');
            dotBreak.classList.remove('active-dot');
            labelFocus.classList.add('active-label');
            labelBreak.classList.remove('active-label');
        } else {
            timeLeft = breakDuration * 60;
            totalTime = breakDuration * 60;
            timerLabel.textContent = "Short Break";
            
            // Visuals (Green)
            progressCircle.style.stroke = "#4CAF50"; // Green for break
            dotBreak.classList.add('active-dot');
            dotFocus.classList.remove('active-dot');
            labelBreak.classList.add('active-label');
            labelFocus.classList.remove('active-label');
        }
        updateDisplay();
    }

    function resetTimer() {
        clearInterval(timerInterval);
        isRunning = false;
        playIcon.textContent = 'play_arrow';
        
        // Reset time based on current mode
        timeLeft = (mode === 'focus') ? focusDuration * 60 : breakDuration * 60;
        totalTime = timeLeft;
        updateDisplay();
    }

    // --- Settings & Sliders ---

    // Update Slider Text dynamically
    customFocusSlider.addEventListener('input', function() {
        focusValDisplay.textContent = this.value + " min";
    });
    customBreakSlider.addEventListener('input', function() {
        breakValDisplay.textContent = this.value + " min";
    });

    // Apply Custom Settings
    applyBtn.addEventListener('click', () => {
        focusDuration = parseInt(customFocusSlider.value);
        breakDuration = parseInt(customBreakSlider.value);
        
        // Reset timer to apply changes
        mode = 'focus'; // Always reset to focus when settings change
        timeLeft = focusDuration * 60;
        totalTime = timeLeft;
        
        // Reset Visuals
        progressCircle.style.stroke = "var(--primary-blue)";
        dotFocus.classList.add('active-dot');
        dotBreak.classList.remove('active-dot');
        timerLabel.textContent = "Focus";
        
        resetTimer();
    });

    // Preset Selector Logic
    presetSelector.addEventListener('change', function() {
        const val = this.value.split('-'); // e.g., "25-5" -> ["25", "5"]
        
        // Update Slider UI to match preset
        customFocusSlider.value = val[0];
        customBreakSlider.value = val[1];
        focusValDisplay.textContent = val[0] + " min";
        breakValDisplay.textContent = val[1] + " min";
        
        // Trigger Apply
        applyBtn.click();
    });

    // --- Event Listeners ---
    playBtn.addEventListener('click', toggleTimer);
    resetBtn.addEventListener('click', resetTimer);
    skipBtn.addEventListener('click', switchMode);

    // Initialize
    updateDisplay();
});