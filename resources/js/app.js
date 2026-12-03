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

const labelSwitch = document.querySelector('.scene-switch');
if (labelSwitch) {
    labelSwitch.hidden = false;
    labelSwitch.addEventListener('click', () => {
        const show = labelSwitch.getAttribute('aria-pressed') !== 'true';
        labelSwitch.setAttribute('aria-pressed', String(show));
        labelSwitch.closest('.scene').classList.toggle('labels-off', !show);
    });
}

const viewSwitch = document.querySelector('.view-switch');
const catalog = document.getElementById('catalog-results');
if (viewSwitch && catalog) {
    const applyLayout = (layout) => {
        catalog.classList.toggle('catalog-list', layout === 'list');
        viewSwitch.querySelectorAll('button').forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.layout === layout));
        });
    };

    viewSwitch.hidden = false;
    try {
        if (localStorage.getItem('catalog-layout') === 'list') applyLayout('list');
    } catch { /* Storage may be disabled in private browsing. */ }

    viewSwitch.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        applyLayout(button.dataset.layout);
        try {
            localStorage.setItem('catalog-layout', button.dataset.layout);
        } catch { /* The selection still applies to this page. */ }
    });
}
