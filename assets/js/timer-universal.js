document.addEventListener('DOMContentLoaded', function() {

    // --- 1. CONFIGURATION ---
    const RADIUS_MINI = 42;
    const CIRC_MINI = 2 * Math.PI * RADIUS_MINI; // ~264
    
    const RADIUS_MAIN = 120;
    const CIRC_MAIN = 2 * Math.PI * RADIUS_MAIN; // ~754

    // --- 2. DOM ELEMENTS ---
    const ui = {
        // Dashboard (Mini)
        mini: {
            display: document.getElementById('mini-timer-display'),
            circle: document.getElementById('mini-progress-circle'),
            btn: document.getElementById('mini-toggle-btn'),
            icon: document.getElementById('mini-icon'),
            status: document.getElementById('mini-status-text'),
            reset: document.getElementById('mini-reset-btn')
        },
        // Timer Page (Main)
        main: {
            display: document.getElementById('main-timer-display'),
            circle: document.getElementById('main-progress-circle'),
            btn: document.getElementById('main-toggle-btn'),
            icon: document.getElementById('main-icon'),
            status: document.getElementById('main-status-text'),
            reset: document.getElementById('resetBtn'),
            skip: document.getElementById('skipBtn'),
            // Visual Indicators
            dotFocus: document.getElementById('dot-focus'),
            dotBreak: document.getElementById('dot-break'),
            labelFocus: document.getElementById('label-focus'),
            labelBreak: document.getElementById('label-break'),
            // Settings
            sliderFocus: document.getElementById('customFocusSlider'),
            sliderBreak: document.getElementById('customBreakSlider'),
            valFocus: document.getElementById('focusTimeValue'),
            valBreak: document.getElementById('breakTimeValue'),
            btnApply: document.getElementById('applyCustomBtn'),
            selector: document.getElementById('presetSelector')
        }
    };

    // --- 3. INITIAL SETUP ---
    if(ui.mini.circle) {
        ui.mini.circle.style.strokeDasharray = `${CIRC_MINI} ${CIRC_MINI}`;
        ui.mini.circle.style.strokeDashoffset = 0;
    }
    if(ui.main.circle) {
        ui.main.circle.style.strokeDasharray = `${CIRC_MAIN} ${CIRC_MAIN}`;
        ui.main.circle.style.strokeDashoffset = 0;
    }

    // --- 4. STATE MANAGEMENT ---
    let mode = localStorage.getItem('sm_timer_mode') || 'focus';
    let focusDuration = parseInt(localStorage.getItem('sm_timer_focus_dur')) || 25;
    let breakDuration = parseInt(localStorage.getItem('sm_timer_break_dur')) || 5;
    
    // Calculate total time
    let totalTime = (mode === 'focus' ? focusDuration : breakDuration) * 60;

    // --- 5. CORE FUNCTIONS ---

    function getTimerState() {
        return {
            endTimestamp: localStorage.getItem('sm_timer_end'),
            pausedLeft: localStorage.getItem('sm_timer_left'),
            isRunning: localStorage.getItem('sm_timer_running') === 'true'
        };
    }

    function updateAllDisplays() {
        const state = getTimerState();
        let displaySeconds = totalTime;
        let isRunning = state.isRunning;

        // A. Calculate Time Left
        if (state.isRunning) {
            const now = Date.now();
            const end = parseInt(state.endTimestamp);
            const left = Math.round((end - now) / 1000);

            if (left <= 0) {
                displaySeconds = 0;
                finishTimer(); 
                isRunning = false;
            } else {
                displaySeconds = left;
            }
        } else {
            if (state.pausedLeft) displaySeconds = parseInt(state.pausedLeft);
        }

        // B. Format Time
        const m = Math.floor(displaySeconds / 60);
        const s = displaySeconds % 60;
        const timeStr = `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        
        const iconName = isRunning ? 'pause' : 'play_arrow';
        const modeLabel = (mode === 'focus') ? "Focus Time" : "Short Break";
        const statusMsg = isRunning ? "Focusing..." : modeLabel;

        // C. Update Dashboard (Mini)
        if(ui.mini.display) {
            ui.mini.display.innerText = timeStr;
            if(ui.mini.icon) ui.mini.icon.innerText = iconName;
            if(ui.mini.status) ui.mini.status.innerText = statusMsg;
            
            if(ui.mini.circle) {
                // FIXED: Use actual totalTime instead of hardcoded 25
                const safeTotal = totalTime > 0 ? totalTime : 1;
                const percent = displaySeconds / safeTotal;
                const offset = CIRC_MINI - (percent * CIRC_MINI);
                ui.mini.circle.style.strokeDashoffset = offset;
            }
        }

        // D. Update Main Page
        if(ui.main.display) {
            ui.main.display.innerText = timeStr;
            document.title = `${timeStr} - StudyMate`;
            
            if(ui.main.icon) ui.main.icon.innerText = iconName;
            if(ui.main.status) ui.main.status.innerText = modeLabel;

            if(ui.main.circle) {
                const safeTotal = totalTime > 0 ? totalTime : 1; 
                const percent = displaySeconds / safeTotal;
                const offset = CIRC_MAIN - (percent * CIRC_MAIN);
                ui.main.circle.style.strokeDashoffset = offset;
                
                // Colors
                ui.main.circle.style.stroke = (mode === 'focus') ? '#0d3b66' : '#4CAF50';
            }
            if(ui.main.btn) ui.main.btn.style.background = (mode === 'focus') ? '#0d3b66' : '#4CAF50';
            
            updateMainVisuals();
        }
    }

    function updateMainVisuals() {
        if(ui.main.dotFocus && ui.main.dotBreak) {
            if(mode === 'focus') {
                ui.main.dotFocus.classList.add('active-dot');
                ui.main.dotBreak.classList.remove('active-dot');
            } else {
                ui.main.dotFocus.classList.remove('active-dot');
                ui.main.dotBreak.classList.add('active-dot');
            }
        }
        if(ui.main.labelFocus && ui.main.labelBreak) {
            if(mode === 'focus') {
                ui.main.labelFocus.classList.add('active-label');
                ui.main.labelBreak.classList.remove('active-label');
            } else {
                ui.main.labelFocus.classList.remove('active-label');
                ui.main.labelBreak.classList.add('active-label');
            }
        }
    }

    function toggleTimer() {
        const state = getTimerState();
        if (state.isRunning) {
            // PAUSE
            const now = Date.now();
            const end = parseInt(state.endTimestamp);
            let left = Math.round((end - now) / 1000);
            if (left < 0) left = 0;

            localStorage.setItem('sm_timer_running', 'false');
            localStorage.setItem('sm_timer_left', left);
        } else {
            // START
            let timeLeft = totalTime;
            const state = getTimerState();
            if (state.pausedLeft) timeLeft = parseInt(state.pausedLeft);

            const now = Date.now();
            const endTimestamp = now + (timeLeft * 1000);

            localStorage.setItem('sm_timer_end', endTimestamp);
            localStorage.setItem('sm_timer_running', 'true');
            localStorage.removeItem('sm_timer_left');
        }
        updateAllDisplays();
    }

    function resetTimer() {
        localStorage.setItem('sm_timer_running', 'false');
        localStorage.removeItem('sm_timer_end');
        
        // Ensure totalTime is current
        totalTime = (mode === 'focus' ? focusDuration : breakDuration) * 60;
        localStorage.setItem('sm_timer_left', totalTime);
        
        updateAllDisplays();
    }
    
    function switchMode() {
        mode = (mode === 'focus') ? 'break' : 'focus';
        localStorage.setItem('sm_timer_mode', mode);
        resetTimer();
    }

    function finishTimer() {
        const sound = document.getElementById('timerEndSound');
        if(sound) sound.play();
        alert((mode === 'focus') ? "Focus session complete!" : "Break over! Ready to focus?");
        switchMode();
    }

    // --- 6. EVENT LISTENERS ---
    if(ui.mini.btn) ui.mini.btn.addEventListener('click', toggleTimer);
    if(ui.mini.reset) ui.mini.reset.addEventListener('click', resetTimer);
    if(ui.main.btn) ui.main.btn.addEventListener('click', toggleTimer);
    if(ui.main.reset) ui.main.reset.addEventListener('click', resetTimer);
    if(ui.main.skip) ui.main.skip.addEventListener('click', switchMode);

    // Settings
    if(ui.main.btnApply) {
        ui.main.btnApply.addEventListener('click', () => {
            if(ui.main.sliderFocus) focusDuration = parseInt(ui.main.sliderFocus.value);
            if(ui.main.sliderBreak) breakDuration = parseInt(ui.main.sliderBreak.value);
            localStorage.setItem('sm_timer_focus_dur', focusDuration);
            localStorage.setItem('sm_timer_break_dur', breakDuration);
            mode = 'focus';
            localStorage.setItem('sm_timer_mode', 'focus');
            resetTimer();
        });
    }

    if(ui.main.selector) {
        ui.main.selector.addEventListener('change', function() {
            const val = this.value; 
            let f = 25, b = 5;
            if(val.includes('-')) {
                const parts = val.split('-');
                f = parseInt(parts[0]); b = parseInt(parts[1]);
            } else { f = parseInt(val); }
            
            focusDuration = f; breakDuration = b;
            if(ui.main.sliderFocus) {
                ui.main.sliderFocus.value = f;
                if(ui.main.valFocus) ui.main.valFocus.innerText = f + " min";
            }
            if(ui.main.sliderBreak) {
                ui.main.sliderBreak.value = b;
                if(ui.main.valBreak) ui.main.valBreak.innerText = b + " min";
            }
            if(ui.main.btnApply) ui.main.btnApply.click();
        });
    }

    if(ui.main.sliderFocus) {
        ui.main.sliderFocus.addEventListener('input', function() {
            if(ui.main.valFocus) ui.main.valFocus.innerText = this.value + " min";
        });
    }
    if(ui.main.sliderBreak) {
        ui.main.sliderBreak.addEventListener('input', function() {
            if(ui.main.valBreak) ui.main.valBreak.innerText = this.value + " min";
        });
    }

    // --- 7. RUN ---
    setInterval(updateAllDisplays, 1000);
    
    // Set Sliders on Load
    if(ui.main.sliderFocus) {
        ui.main.sliderFocus.value = focusDuration;
        if(ui.main.valFocus) ui.main.valFocus.innerText = focusDuration + " min";
    }
    if(ui.main.sliderBreak) {
        ui.main.sliderBreak.value = breakDuration;
        if(ui.main.valBreak) ui.main.valBreak.innerText = breakDuration + " min";
    }

    updateAllDisplays();
});