<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111116">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Marvin, the Paranoid Android</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased">
<svg xmlns="http://www.w3.org/2000/svg" class="absolute h-0 w-0 overflow-hidden" aria-hidden="true">
    <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 2.5c1.2 5.2 3.8 7.8 9 9.5-5.2 1.4-7.8 4.2-9 9.5-1.5-5.3-4.1-8.1-9-9.5 4.9-1.7 7.5-4.3 9-9.5Z" fill="currentColor" stroke="none"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20 11.5a8 8 0 0 1-8 8H5l1.5-3.5A8 8 0 1 1 20 11.5Z"/></symbol>
    <symbol id="i-pen" viewBox="0 0 24 24"><path d="m4 20 4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20ZM14.5 7l3 3"/></symbol>
    <symbol id="i-bulb" viewBox="0 0 24 24"><path d="M9 18h6m-5 3h4M8.5 15.5c0-2-3-3.3-3-7a6.5 6.5 0 0 1 13 0c0 3.7-3 5-3 7"/></symbol>
    <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5m8-10 5 5-5 5m-3-13-2 16"/></symbol>
    <symbol id="i-book" viewBox="0 0 24 24"><path d="M12 6c-3-2-6-2-9-1v13c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1Zm0 0v13"/></symbol>
    <symbol id="i-up" viewBox="0 0 24 24"><path d="M12 19V5m-6 6 6-6 6 6"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></symbol>
    <symbol id="i-copy" viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></symbol>
</svg>
<div class="app-shell">
    <div id="overlay" class="sidebar-overlay" hidden></div>
    <aside id="sidebar" class="sidebar">
        <div class="brand">
            <div class="brand-mark"><svg><use href="#i-spark"/></svg></div>
            <div><div class="brand-name">Marvin</div><div class="brand-caption">the Paranoid Android</div></div>
            <button id="close-sidebar" class="icon-button mobile-only ml-auto" aria-label="Закрыть меню"><svg><use href="#i-close"/></svg></button>
        </div>
        <button id="new-chat" class="new-chat"><svg><use href="#i-plus"/></svg><span>Новый чат</span><span class="new-shortcut">+</span></button>
        <button id="search-toggle" class="side-action"><svg><use href="#i-search"/></svg><span>Поиск по чатам</span></button>
        <div id="search-wrap" class="search-wrap" hidden><input id="chat-search" type="search" placeholder="Название чата" aria-label="Поиск по чатам"></div>
        <div class="history-heading">ИСТОРИЯ</div>
        <nav id="history" class="history" aria-label="История чатов"></nav>
        <div class="sidebar-footer">
            <div class="avatar">Г</div>
            <div><div class="profile-name">Гость</div><div class="profile-caption">Личное пространство</div></div>
        </div>
    </aside>
    <main class="main-panel">
        <header class="topbar">
            <div class="top-title"><button id="open-sidebar" class="icon-button mobile-only" aria-label="Открыть меню"><svg><use href="#i-menu"/></svg></button><span class="top-dot"></span><span>Чат с ассистентом</span></div>
            <div class="mode-pill"><span></span>Qwen 3 · 1.7B</div>
        </header>
        <section id="scroll-area" class="scroll-area">
            <div id="welcome" class="welcome">
                <div class="hero-mark"><svg><use href="#i-spark"/></svg></div>
                <div class="eyebrow">MARVIN AI</div>
                <h1>Чем займёмся сегодня?</h1>
                <p class="intro">Спрашивайте, исследуйте и создавайте вместе с ассистентом.</p>
                <div class="suggestions">
                    <button class="suggestion" data-prompt="Помоги написать текст на тему "><span class="suggest-icon violet"><svg><use href="#i-pen"/></svg></span><span><strong>Написать текст</strong><small>Письма, статьи и посты</small></span></button>
                    <button class="suggestion" data-prompt="Давай придумаем идеи для "><span class="suggest-icon amber"><svg><use href="#i-bulb"/></svg></span><span><strong>Придумать идеи</strong><small>Мозговой штурм и планы</small></span></button>
                    <button class="suggestion" data-prompt="Помоги разобраться с кодом: "><span class="suggest-icon blue"><svg><use href="#i-code"/></svg></span><span><strong>Помочь с кодом</strong><small>Примеры и объяснения</small></span></button>
                    <button class="suggestion" data-prompt="Объясни простыми словами "><span class="suggest-icon mint"><svg><use href="#i-book"/></svg></span><span><strong>Объяснить тему</strong><small>Сложное простыми словами</small></span></button>
                </div>
            </div>
            <div id="messages" class="messages" aria-live="polite" hidden></div>
        </section>
        <div class="composer-area">
            <form id="composer" class="composer">
                <textarea id="prompt" rows="2" maxlength="8000" placeholder="Напишите сообщение..." aria-label="Сообщение ассистенту"></textarea>
                <div class="composer-bottom"><span>Enter — отправить · Shift + Enter — новая строка</span><button id="send" type="submit" class="send-button" aria-label="Отправить сообщение" disabled><svg><use href="#i-up"/></svg></button></div>
            </form>
            <p class="disclaimer">Локальная модель · История хранится в этом браузере</p>
        </div>
    </main>
</div>
</body>
</html>

