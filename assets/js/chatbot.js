const chatbotToggler = document.querySelector(".chatbot-toggler");
const chatbox = document.getElementById("chatbox");
const chatInput = document.getElementById("chatInput");
const sendChatBtn = document.getElementById("sendBtn");

let userMessage = null; 

// Helper: Send message when clicking a chip/menu item
window.sendQuickMsg = function(msg) {
    chatInput.value = msg;
    handleChat();
}

const createChatLi = (message, className) => {
    const chatLi = document.createElement("li");
    chatLi.classList.add("chat", className);
    
    let chatContent = className === "outgoing" 
        ? `<p></p>` 
        : `<span class="material-icons-outlined">smart_toy</span><p></p>`;
        
    chatLi.innerHTML = chatContent;
    chatLi.querySelector("p").innerHTML = message;
    return chatLi;
}

const generateResponse = (incomingChatLi) => {
    const messageElement = incomingChatLi.querySelector("p");

    fetch("chatbot_api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: userMessage })
    })
    .then(res => res.json())
    .then(data => {
        messageElement.textContent = data.reply;
        
        // Handle Links
        if(data.action_link) {
            const link = document.createElement('a');
            link.href = data.action_link;
            link.textContent = "Click here to go";
            link.style.display = "block";
            link.style.marginTop = "5px";
            link.style.color = "white"; // White because it's in a blue bubble? 
            // Actually incoming bubble is white in this new design.
            // Let's make the link blue.
            link.style.color = "var(--primary-blue)"; 
            link.style.fontWeight = "bold";
            link.style.textDecoration = "underline";
            
            messageElement.appendChild(document.createElement('br'));
            messageElement.appendChild(link);
        }
    })
    .catch(() => {
        messageElement.textContent = "Oops! Something went wrong.";
    })
    .finally(() => {
        chatbox.scrollTo(0, chatbox.scrollHeight);
    });
}

const handleChat = () => {
    userMessage = chatInput.value.trim();
    if (!userMessage) return;

    chatInput.value = "";
    chatInput.style.height = "auto";

    // Append User Message
    chatbox.appendChild(createChatLi(userMessage, "outgoing"));
    chatbox.scrollTo(0, chatbox.scrollHeight);

    // Thinking...
    setTimeout(() => {
        const incomingChatLi = createChatLi("Thinking...", "incoming");
        chatbox.appendChild(incomingChatLi);
        chatbox.scrollTo(0, chatbox.scrollHeight);
        generateResponse(incomingChatLi);
    }, 600);
}

// Event Listeners
chatInput.addEventListener("keydown", (e) => {
    if(e.key === "Enter" && !e.shiftKey && window.innerWidth > 800) {
        e.preventDefault();
        handleChat();
    }
});

sendChatBtn.addEventListener("click", handleChat);

function toggleChat() {
    document.body.classList.toggle("show-chatbot");
}