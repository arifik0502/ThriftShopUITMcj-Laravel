import './bootstrap';

// ---- Product detail popup (replaces the fetch('get-product-details.php')
// call in the original item.php) ----
window.openProductPopup = async function (productId) {
    const modal = document.getElementById('productModal');
    const body = document.getElementById('productModalBody');
    if (!modal || !body) return;

    body.innerHTML = '<p>Loading...</p>';
    modal.classList.add('open');

    const res = await fetch(`/products/${productId}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });
    body.innerHTML = await res.text();
};

window.closeProductPopup = function () {
    document.getElementById('productModal')?.classList.remove('open');
};

// ---- Chat polling (replaces the setInterval fetch to
// get-new-messages.php / get-conversations.php in the original chat.php) ----
const chatThread = document.getElementById('chatThread');
if (chatThread) {
    const productId = chatThread.dataset.productId;
    const otherUserId = chatThread.dataset.otherUserId;
    let lastMessageId = chatThread.dataset.lastMessageId || 0;

    setInterval(async () => {
        if (!productId || !otherUserId) return;

        const res = await fetch(`/chat/new-messages?product_id=${productId}&other_user_id=${otherUserId}&last_message_id=${lastMessageId}`);
        const data = await res.json();

        data.messages?.forEach((msg) => {
            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble ' + (String(msg.sender_id) === chatThread.dataset.userId ? 'mine' : 'theirs');
            bubble.textContent = msg.message;
            chatThread.appendChild(bubble);
            lastMessageId = msg.id;
        });

        if (data.messages?.length) {
            chatThread.scrollTop = chatThread.scrollHeight;
        }
    }, 4000);
}

// ---- Report type card selection (report-issue page) ----
window.selectReportType = function (element, value) {
    document.querySelectorAll('.report-type-card').forEach((card) => card.classList.remove('selected'));
    element.classList.add('selected');
    const input = document.getElementById('type-' + value);
    if (input) input.checked = true;
};

// ---- Auth panel toggle (login/register slide, kept from the original) ----
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('authContainer');
    document.getElementById('showRegister')?.addEventListener('click', () => container?.classList.add('right-panel-active'));
    document.getElementById('showLogin')?.addEventListener('click', () => container?.classList.remove('right-panel-active'));
});
