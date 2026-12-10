<div class="ai-chat-widget" data-endpoint="{{ route('ai.chat.message') }}">
    <button class="ai-chat-launcher" type="button" aria-expanded="false" aria-controls="ai-chat-panel">
        <span aria-hidden="true">✦</span>
        <span>ถามผู้ช่วย</span>
    </button>

    <section class="ai-chat-panel" id="ai-chat-panel" role="dialog" aria-labelledby="ai-chat-widget-title" hidden>
        <header class="ai-chat-widget-header">
            <div>
                <strong id="ai-chat-widget-title">ผู้ช่วย ClickFix</strong>
                <span>คอมพิวเตอร์และเทคโนโลยี</span>
            </div>
            <button class="ai-chat-close" type="button" aria-label="ปิดแชต">×</button>
        </header>

        <div class="ai-chat-widget-messages" role="log" aria-live="polite" aria-relevant="additions text" aria-label="ประวัติการสนทนา">
            <div class="ai-chat-widget-message assistant">สวัสดีครับ ถามเรื่องคอมพิวเตอร์ ฮาร์ดแวร์ ซอฟต์แวร์ หรือการแก้ปัญหาเบื้องต้นได้เลย</div>
        </div>
        <p class="ai-chat-widget-status" role="status" aria-live="polite"></p>

        <form class="ai-chat-widget-form">
            <label class="sr-only" for="ai-chat-widget-input">ข้อความของคุณ</label>
            <textarea id="ai-chat-widget-input" name="message" rows="2" maxlength="5000" placeholder="พิมพ์คำถาม..." required></textarea>
            <button class="ai-chat-send" type="submit">ส่ง</button>
        </form>
    </section>
</div>

<style>
    .ai-chat-widget { position: fixed; right: 24px; bottom: 24px; z-index: 1000; font-family: inherit; }
    .ai-chat-launcher { display: inline-flex; align-items: center; gap: 9px; min-height: 52px; padding: 0 20px; border: 0; border-radius: 999px; background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; font-weight: 800; box-shadow: 0 12px 30px rgba(37, 99, 235, .3); cursor: pointer; }
    .ai-chat-launcher span:first-child { font-size: 1.2rem; }
    .ai-chat-panel { position: absolute; right: 0; bottom: 66px; display: flex; flex-direction: column; width: min(380px, calc(100vw - 24px)); height: min(520px, calc(100dvh - 110px)); overflow: hidden; border: 1px solid rgba(148, 163, 184, .3); border-radius: 22px; background: #fff; box-shadow: 0 24px 70px rgba(15, 23, 42, .24); }
    .ai-chat-panel[hidden] { display: none; }
    .ai-chat-widget-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 18px; background: linear-gradient(135deg, #172554, #312e81); color: #fff; }
    .ai-chat-widget-header div { display: grid; gap: 2px; }
    .ai-chat-widget-header span { color: #c7d2fe; font-size: .88rem; }
    .ai-chat-close { width: 36px; height: 36px; border: 0; border-radius: 50%; background: rgba(255,255,255,.12); color: #fff; font-size: 1.5rem; cursor: pointer; }
    .ai-chat-widget-messages { display: flex; flex: 1; flex-direction: column; gap: 10px; overflow-y: auto; padding: 16px; background: #f8fafc; }
    .ai-chat-widget-message { max-width: 88%; padding: 10px 13px; border-radius: 16px; line-height: 1.55; white-space: pre-wrap; overflow-wrap: anywhere; }
    .ai-chat-widget-message.assistant { align-self: flex-start; border: 1px solid #e2e8f0; border-bottom-left-radius: 5px; background: #fff; color: #172033; }
    .ai-chat-widget-message.user { align-self: flex-end; border-bottom-right-radius: 5px; background: #2563eb; color: #fff; }
    .ai-chat-widget-status { min-height: 20px; margin: 0; padding: 0 16px; color: #64748b; font-size: .88rem; }
    .ai-chat-widget-status.is-typing::after { display: inline-block; width: 1.2em; overflow: hidden; vertical-align: bottom; content: '...'; animation: ai-chat-dots 1.2s steps(4, end) infinite; }
    .ai-chat-widget-form { display: flex; align-items: flex-end; gap: 8px; padding: 12px; border-top: 1px solid #e2e8f0; background: #fff; }
    .ai-chat-widget-form textarea { min-height: 44px; max-height: 120px; resize: vertical; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 14px; background: #fff; color: #0f172a; font: inherit; }
    .ai-chat-send { min-height: 44px; padding: 0 16px; border: 0; border-radius: 13px; background: #2563eb; color: #fff; font-weight: 800; cursor: pointer; }
    .ai-chat-send:disabled { cursor: wait; opacity: .6; }
    @keyframes ai-chat-dots { to { width: 0; } }
    @media (max-width: 480px) { .ai-chat-widget { right: 12px; bottom: 12px; } .ai-chat-panel { bottom: 62px; height: min(520px, calc(100dvh - 90px)); } }
</style>

<script>
(() => {
    const widget = document.querySelector('.ai-chat-widget');
    if (!widget) return;

    const launcher = widget.querySelector('.ai-chat-launcher');
    const panel = widget.querySelector('.ai-chat-panel');
    const closeButton = widget.querySelector('.ai-chat-close');
    const messagesElement = widget.querySelector('.ai-chat-widget-messages');
    const status = widget.querySelector('.ai-chat-widget-status');
    const form = widget.querySelector('.ai-chat-widget-form');
    const input = widget.querySelector('#ai-chat-widget-input');
    const sendButton = widget.querySelector('.ai-chat-send');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const history = [];

    function setOpen(isOpen) {
        panel.hidden = !isOpen;
        launcher.setAttribute('aria-expanded', String(isOpen));
        if (isOpen) input.focus();
    }

    function addMessage(role, text) {
        const message = document.createElement('div');
        message.className = 'ai-chat-widget-message ' + role;
        message.textContent = String(text);
        messagesElement.appendChild(message);
        messagesElement.scrollTop = messagesElement.scrollHeight;
        return message;
    }

    launcher.addEventListener('click', () => setOpen(panel.hidden));
    closeButton.addEventListener('click', () => setOpen(false));
    document.querySelectorAll('[data-open-ai-chat]').forEach(button => {
        button.addEventListener('click', () => setOpen(true));
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            launcher.focus();
        }
    });

    input.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message || sendButton.disabled) return;

        addMessage('user', message);
        input.value = '';
        sendButton.disabled = true;
        status.textContent = 'กำลังพิมพ์';
        status.classList.add('is-typing');

        try {
            const response = await fetch(widget.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message, history: history.slice(-10) })
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.reply || data.message || 'ขออภัย ระบบยังไม่พร้อมให้บริการ');
            }

            addMessage('assistant', data.reply || 'ขออภัย ยังไม่มีคำตอบจากระบบ');
            history.push(
                { role: 'user', content: message },
                { role: 'assistant', content: data.reply || '' }
            );
            history.splice(0, Math.max(0, history.length - 10));
        } catch (error) {
            addMessage('assistant', error.message || 'ส่งข้อความไม่สำเร็จ กรุณาลองอีกครั้ง');
        } finally {
            sendButton.disabled = false;
            status.textContent = '';
            status.classList.remove('is-typing');
            input.focus();
        }
    });
})();
</script>
