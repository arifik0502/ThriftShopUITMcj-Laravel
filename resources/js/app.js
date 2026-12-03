import './bootstrap';

const menuToggle = document.querySelector('.menu-toggle');
menuToggle?.addEventListener('click', () => {
    const open = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!open));
});

const modal = document.getElementById('productModal');
let currentRequest;
modal?.addEventListener('close', () => currentRequest?.abort());

window.openProductPopup = async function (productId) {
    const body = document.getElementById('productModalBody');
    if (!modal || !body) return;

    currentRequest?.abort();
    currentRequest = new AbortController();
    body.textContent = 'Loading listing…';
    modal.showModal();

    try {
        const response = await fetch(`/products/${productId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: currentRequest.signal,
        });
        if (!response.ok) throw new Error('Listing unavailable');
        body.innerHTML = await response.text();
    } catch (error) {
        if (error.name !== 'AbortError') body.textContent = 'Could not load this listing. Please try again.';
    }
};

window.closeProductPopup = () => modal?.close();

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
