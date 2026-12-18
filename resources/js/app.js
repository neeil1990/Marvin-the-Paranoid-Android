const byId = id => document.getElementById(id);
const storageKey = 'astra-chat-v1';
let chats = [];
let active = null;
let generating = false;
try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
    if (Array.isArray(saved)) chats = saved.filter(c => c && typeof c.id === 'string' && Array.isArray(c.messages));
} catch {}
const save = () => { try { localStorage.setItem(storageKey, JSON.stringify(chats)); } catch {} };
const icon = name => {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    const use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
    use.setAttribute('href', '#i-' + name);
    svg.append(use);
    return svg;
};
function closeSidebar() {
    byId('sidebar').classList.remove('open');
    byId('overlay').hidden = true;
}
function renderHistory() {
    const nav = byId('history');
    nav.replaceChildren();
    const query = byId('chat-search').value.trim().toLowerCase();
    const filtered = chats.filter(c => String(c.title).toLowerCase().includes(query));
    if (!filtered.length) {
        const empty = document.createElement('p');
        empty.className = 'history-empty';
        empty.textContent = query ? 'Чаты не найдены.' : 'Здесь появятся ваши диалоги.';
        nav.append(empty);
    }
    for (const chat of filtered) {
        const button = document.createElement('button');
        button.className = 'history-item' + (chat.id === active ? ' active' : '');
        const title = document.createElement('span');
        title.textContent = chat.title;
        button.append(icon('chat'), title);
        button.onclick = () => { active = chat.id; render(); closeSidebar(); };
        nav.append(button);
    }
}
function render() {
    const chat = chats.find(c => c.id === active);
    byId('welcome').hidden = !!chat;
    const container = byId('messages');
    container.hidden = !chat;
    container.replaceChildren();
    if (chat) {
        for (const msg of chat.messages) {
            const item = document.createElement('div');
            item.className = 'message ' + (msg.role === 'user' ? 'user' : 'assistant');
            if (msg.role !== 'user') {
                const label = document.createElement('div');
                label.className = 'message-label';
                label.textContent = 'Marvin · Qwen 3';
                item.append(label);
            }
            item.append(document.createTextNode(String(msg.text)));
            container.append(item);
        }
        byId('scroll-area').scrollTop = byId('scroll-area').scrollHeight;
    }
    renderHistory();
}
function updateInput() {
    const input = byId('prompt');
    byId('send').disabled = generating || !input.value.trim();
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 180) + 'px';
}
byId('composer').addEventListener('submit', async event => {
    event.preventDefault();
    const input = byId('prompt');
    const text = input.value.trim();
    if (!text || generating) return;
    let chat = chats.find(c => c.id === active);
    if (!chat) {
        chat = { id: crypto.randomUUID(), title: text.slice(0, 42), messages: [] };
        chats.unshift(chat);
        active = chat.id;
    }
    chat.messages = chat.messages.filter(m => !String(m.text).startsWith('Сообщение сохранено. Сейчас включён демонстрационный режим.'));
    chat.messages.push({ role: 'user', text });
    const context = chat.messages.slice(-30).map(m => ({ role: m.role, content: String(m.text).slice(0, 8000) }));
    const reply = { role: 'assistant', text: '' };
    chat.messages.push(reply);
    generating = true;
    input.value = '';
    updateInput();
    save();
    render();
    try {
        const response = await fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ messages: context }),
        });
        if (!response.ok) {
            const error = await response.json().catch(() => ({}));
            throw new Error(error.error || 'Не удалось получить ответ от модели.');
        }
        const reader = response.body.getReader();
        const decoder = new TextDecoder();
        let pending = '';
        let done = false;
        const consume = line => {
            if (!line.trim()) return;
            const part = JSON.parse(line);
            if (part.error) throw new Error(part.error);
            reply.text += part.message?.content || '';
            if (part.done) done = true;
        };
        while (true) {
            const chunk = await reader.read();
            if (chunk.done) break;
            pending += decoder.decode(chunk.value, { stream: true });
            const lines = pending.split('\n');
            pending = lines.pop();
            lines.forEach(consume);
            if (active === chat.id) render();
        }
        pending += decoder.decode();
        if (pending.trim()) consume(pending);
        if (!done) throw new Error('Поток ответа прерван.');
    } catch (error) {
        reply.text += (reply.text ? '\n\n' : '') + 'Ошибка: ' + error.message;
    } finally {
        generating = false;
        save();
        updateInput();
        if (active === chat.id) render();
    }
});
byId('prompt').addEventListener('input', updateInput);
byId('prompt').addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
        event.preventDefault();
        byId('composer').requestSubmit();
    }
});
byId('new-chat').onclick = () => {
    active = null;
    byId('prompt').value = '';
    updateInput();
    render();
    closeSidebar();
    byId('prompt').focus();
};
document.querySelectorAll('[data-prompt]').forEach(button => {
    button.onclick = () => {
        byId('prompt').value = button.dataset.prompt;
        updateInput();
        byId('prompt').focus();
    };
});
byId('search-toggle').onclick = () => {
    byId('search-wrap').hidden = !byId('search-wrap').hidden;
    if (!byId('search-wrap').hidden) byId('chat-search').focus();
    else { byId('chat-search').value = ''; renderHistory(); }
};
byId('chat-search').addEventListener('input', renderHistory);
byId('open-sidebar').onclick = () => { byId('sidebar').classList.add('open'); byId('overlay').hidden = false; };
byId('close-sidebar').onclick = closeSidebar;
byId('overlay').onclick = closeSidebar;
document.addEventListener('keydown', event => { if (event.key === 'Escape') closeSidebar(); });
render();
