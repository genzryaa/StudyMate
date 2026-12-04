<div class="chatbot-toggler" onclick="toggleChat()">
    <span class="material-icons-outlined">smart_toy</span>
    <span class="material-icons-outlined close-btn">close</span>
</div>

<div class="chatbot-window">
    <header>
        <div class="header-avatar">
            <span class="material-icons-outlined">smart_toy</span>
        </div>
        <div class="header-info">
            <h2>StudyMate Bot</h2>
            <span>Typically replies instantly</span>
        </div>
        <span class="material-icons-outlined close-icon" onclick="toggleChat()">expand_more</span>
    </header>
    
    <ul class="chatbox" id="chatbox">
        <li class="chat incoming">
            <span class="material-icons-outlined">smart_toy</span>
            <p>Hi there! 👋 I'm Beebo. How may I help you today?</p>
        </li>
        
        <div class="suggestion-card">
            <div class="suggestion-title">You may want to ask:</div>
            <ul class="suggestion-list">
                <li class="suggestion-item" onclick="sendQuickMsg('Check my tasks')">
                    <span class="material-icons-outlined" style="font-size:16px;">task</span> Check my tasks
                </li>
                <li class="suggestion-item" onclick="sendQuickMsg('Exam schedule')">
                    <span class="material-icons-outlined" style="font-size:16px;">event</span> Exam schedule
                </li>
                <li class="suggestion-item" onclick="sendQuickMsg('Start Focus Timer')">
                    <span class="material-icons-outlined" style="font-size:16px;">timer</span> Start Focus Timer
                </li>
                <li class="suggestion-item" onclick="sendQuickMsg('Change Password')">
                    <span class="material-icons-outlined" style="font-size:16px;">lock_reset</span> Reset Password
                </li>
            </ul>
        </div>
    </ul>
    
    <div class="chat-footer">
        <div class="quick-chips">
            <div class="chip" onclick="sendQuickMsg('I need motivation')">💪 Motivation</div>
            <div class="chip" onclick="sendQuickMsg('Help Center')">❓ Help</div>
            <div class="chip" onclick="sendQuickMsg('Dark Mode')">🌙 Dark Mode</div>
            <div class="chip" onclick="sendQuickMsg('Add Task')">➕ Add Task</div>
        </div>

        <div class="chat-input">
            <textarea id="chatInput" placeholder="Type a message..." required></textarea>
            <span id="sendBtn" class="material-icons-outlined send-btn">send</span>
        </div>
    </div>
</div>

<script src="<?php echo URL_ROOT; ?>/assets/js/chatbot.js"></script>
<script src="<?php echo URL_ROOT; ?>/assets/js/script.js"></script>
</body>
</html>

