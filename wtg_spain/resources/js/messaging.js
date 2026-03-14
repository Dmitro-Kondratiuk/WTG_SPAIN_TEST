document.addEventListener('DOMContentLoaded', function () {
    const userId = window.userId;
    const userName = window.userName;
    let currentRecipientId = null;

    const usersList = document.getElementById('usersList');
    const messagesContainer = document.getElementById('messagesContainer');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const recipientIdInput = document.getElementById('recipientId');
    const chatHeader = document.getElementById('chatHeader');
    const chatTitle = document.getElementById('chatTitle');
    const noUserSelected = document.getElementById('noUserSelected');

    usersList.addEventListener('click', async (e) => {
        console.log('sdsadsadasdas')
        const userItem = e.target.closest('.user-item');
        if (!userItem) return;

        currentRecipientId = userItem.dataset.userId;
        const recipientName = userItem.dataset.userName;

        chatTitle.textContent = `Чат з ${recipientName}`;
        recipientIdInput.value = currentRecipientId;

        messagesContainer.style.display = 'block';
        messageForm.style.display = 'flex';
        noUserSelected.style.display = 'none';

        await loadMessages(currentRecipientId);

        subscribeToMessages();
    });

    async function loadMessages(recipientId) {
        try {
            const response = await fetch(`/api/messages/${recipientId}`);
            const data = await response.json();
            messagesContainer.innerHTML = '';

            data?.forEach(msg => {
                addMessageToChat(msg, msg.sender.id === parseInt(userId));
            });

            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        } catch (error) {
            console.error('Помилка завантаження повідомлень:', error);
        }
    }

    function addMessageToChat(message, isSent) {
        const messageEl = document.createElement('div');
        messageEl.className = `message-wrapper ${isSent ? 'sent' : 'received'}`;

        const date = message.created_at ? new Date(message.created_at) : new Date();
        const time = date.toLocaleTimeString('uk-UA', {hour: '2-digit', minute: '2-digit'});

        const text = message.body || 'Порожнє повідомлення';

        messageEl.innerHTML = `
        <div class="message-bubble">
            <div class="message-content">${escapeHtml(text)}</div>
            <div class="message-time">${time}</div>
        </div>
    `;

        messagesContainer.appendChild(messageEl);

        messagesContainer.scrollTo({
            top: messagesContainer.scrollHeight,
            behavior: 'smooth'
        });
    }

    messageForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const body = messageInput.value.trim();
        if (!body) return;

        try {
            const response = await fetch('/api/messages', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
                body: JSON.stringify({
                    recipient_id: currentRecipientId,
                    body: body,
                }),
            });

            if (response.ok) {
                messageInput.value = '';
            } else {
                console.error('Помилка відправки повідомлення');
            }
        } catch (error) {
            console.error('Помилка:', error);
        }
    });

    function subscribeToMessages() {
        window.currentChannelSubscription = window.Echo.channel(`user.${userId}`)
            .listen('.message.sent', (data) => {
                console.log('message.sent')
                console.log(data)
                if (
                    data.sender_id === parseInt(currentRecipientId) ||
                    (data.sender_id === parseInt(userId) && currentRecipientId)
                ) {
                    addMessageToChat(
                        {
                            id: data.id,
                            body: data.body,
                            created_at: data.created_at,
                            sender_id: data.sender_id,
                        },
                        data.sender_id === parseInt(userId)
                    );
                }
            });
    }

    async function loadUnreadMessages() {
        try {
            const response = await fetch('/api/messages/all');
            const messages = await response.json();

            console.log('Непрочитані повідомлення:', messages);
        } catch (error) {
            console.error('Помилка завантаження непрочитаних:', error);
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    loadUnreadMessages();
});
