@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<main class="ai-chat" aria-labelledby="ai-chat-title">
    <header class="ai-chat-header">
        <h1 id="ai-chat-title">ผู้ช่วย ClickFix</h1>
        <p>พิมพ์คำถามหรือรายละเอียดที่ต้องการความช่วยเหลือ</p>
    </header>

    <div id="chat-box" class="ai-chat-log" role="log" aria-live="polite" aria-relevant="additions text" aria-label="ประวัติการสนทนา" aria-busy="false">
        <p class="chat-status">เริ่มสนทนาได้เลย</p>
    </div>

    <form id="chat-form" class="chat-form">
        @csrf
        <label class="sr-only" for="message-input">ข้อความของคุณ</label>
        <textarea id="message-input" name="message" rows="2" maxlength="5000" required placeholder="พิมพ์ข้อความที่นี่..."></textarea>
        <button id="chat-submit" type="submit" class="button-primary">ส่งข้อความ</button>
        <p id="chat-status" class="chat-status" aria-live="polite"></p>
    </form>
</main>

<script>
(function(){
    const chatBox = document.getElementById('chat-box');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('message-input');
    const submitButton = document.getElementById('chat-submit');
    const status = document.getElementById('chat-status');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function appendMessage(role, text){
        const el = document.createElement('div');
        const label = document.createElement('strong');
        const content = document.createElement('div');
        const isUser = role === 'user';

        el.className = 'chat-message ' + (isUser ? 'chat-message-user' : 'chat-message-assistant');
        label.className = 'chat-message-label';
        label.textContent = isUser ? 'คุณ' : 'ผู้ช่วย';
        content.className = 'chat-message-content';
        content.textContent = String(text);
        el.append(label, content);
        chatBox.appendChild(el);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    form.addEventListener('submit', function(e){
        e.preventDefault();
        const msg = input.value.trim();
        if (!msg) return;
        appendMessage('user', msg);
        input.value = '';
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        chatBox.setAttribute('aria-busy', 'true');
        status.textContent = 'กำลังรอคำตอบ...';

        const loadingMessage = document.createElement('div');
        loadingMessage.className = 'chat-message chat-message-assistant chat-loading-skeleton';
        loadingMessage.setAttribute('aria-hidden', 'true');
        for (let index = 0; index < 3; index++) {
            const line = document.createElement('span');
            line.className = 'loading-skeleton-line';
            loadingMessage.appendChild(line);
        }
        chatBox.appendChild(loadingMessage);
        chatBox.scrollTop = chatBox.scrollHeight;

        fetch("/ai/chat/message", {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-XSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message: msg })
        }).then(async r => {
            const data = await r.json().catch(() => ({}));
            if (!r.ok) {
                throw new Error(data.reply || 'บริการไม่พร้อมใช้งาน (HTTP ' + r.status + ')');
            }
            return data;
        }).then(data => {
            if (data && data.reply) {
                appendMessage('assistant', data.reply);
            } else {
                appendMessage('assistant', 'ยังไม่มีคำตอบจากระบบ');
            }
        }).catch(err=>{
            appendMessage('assistant', 'ส่งข้อความไม่สำเร็จ: ' + err.message);
        }).finally(() => {
            loadingMessage.remove();
            submitButton.disabled = false;
            submitButton.setAttribute('aria-busy', 'false');
            chatBox.setAttribute('aria-busy', 'false');
            status.textContent = '';
            input.focus();
        });
    });
})();
</script>
@endsection
