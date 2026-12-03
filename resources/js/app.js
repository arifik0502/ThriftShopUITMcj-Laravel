import './bootstrap';

let productTrigger = null;
let productRequest = null;

window.openProductPopup = async function (productId) {
    const modal = document.getElementById('productModal');
    const body = document.getElementById('productModalBody');
    if (!modal || !body) return;

    productRequest?.abort();
    const request = new AbortController();
    productRequest = request;
    if (!modal.classList.contains('open')) productTrigger = document.activeElement;
    body.textContent = 'Loading item…';
    modal.classList.add('open');
    modal.querySelector('.product-modal-close')?.focus();

    try {
        const res = await fetch(`/products/${productId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: request.signal,
        });
        if (!res.ok) throw new Error('Product could not be loaded');
        const html = await res.text();
        if (productRequest === request) body.innerHTML = html;
    } catch (error) {
        if (error.name !== 'AbortError' && productRequest === request) {
            body.textContent = 'Could not load this item. Close this window and try again.';
        }
    }
};

window.closeProductPopup = function () {
    productRequest?.abort();
    productRequest = null;
    document.getElementById('productModal')?.classList.remove('open');
    productTrigger?.focus();
    productTrigger = null;
};

const productModal = document.getElementById('productModal');
productModal?.addEventListener('click', (event) => {
    if (event.target === productModal) window.closeProductPopup();
});
document.addEventListener('keydown', (event) => {
    if (!productModal?.classList.contains('open')) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        window.closeProductPopup();
    }
    if (event.key !== 'Tab') return;
    const focusable = [...productModal.querySelectorAll('a[href], button, input:not([type="hidden"]), select, textarea, [tabindex="0"]')]
        .filter(element => !element.disabled && element.getClientRects().length > 0);
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (!first) return;
    if (event.shiftKey && (document.activeElement === first || !productModal.contains(document.activeElement))) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && (document.activeElement === last || !productModal.contains(document.activeElement))) {
        event.preventDefault();
        first.focus();
    }
});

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
