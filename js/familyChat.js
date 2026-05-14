let chatInterval;
let lastChatContent = "";

function fetchMessages() {
    if (document.hidden) return;

    const chatWindow = document.getElementById('chat-window');
    
    fetch('familyChat.php?action=fetch')
        .then(response => response.text())
        .then(data => {
            if (data === lastChatContent) return;
            
            lastChatContent = data;
            const isScrolledToBottom = chatWindow.scrollHeight - chatWindow.clientHeight <= chatWindow.scrollTop + 1;
            
            chatWindow.innerHTML = data;
            
            if (isScrolledToBottom) {
                chatWindow.scrollTop = chatWindow.scrollHeight;
            }
        })
        .catch(err => console.error("Connection lost or server busy."));
}

function startChat() {
    if (!chatInterval) {
        chatInterval = setInterval(fetchMessages, 5000);
    }
}

function stopChat() {
    clearInterval(chatInterval);
    chatInterval = null;
}

document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        stopChat();
        console.log("Chat paused: Tab is hidden to save server resources.");
    } else {
        startChat();
        fetchMessages();
        console.log("Chat resumed: Tab is active.");
    }
});

document.getElementById('chat-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const input = document.getElementById('msg-input');
    const msg = input.value;

    if (msg.trim() === '') return;

    const formData = new FormData();
    formData.append('message', msg);

    fetch('familyChat.php?action=send', {
        method: 'POST',
        body: formData
    }).then(() => {
        input.value = '';
        fetchMessages();
    });
});

window.onload = () => {
    fetchMessages();
    startChat();
};