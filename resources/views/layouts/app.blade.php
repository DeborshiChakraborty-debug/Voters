<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- AOS Library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script>
            // Load theme immediately to prevent flashing
            (function() {
                try {
                    const htmlRoot = document.documentElement || document.querySelector('html');
                    const saved = localStorage.getItem('theme');
                    if (saved === 'dark') {
                        htmlRoot.classList.add('dark');
                    } else {
                        htmlRoot.classList.remove('dark');
                    }
                } catch(e) {}
            })();
        </script>
    </head>
    <body class="font-sans antialiased dark:bg-gray-900 dark:text-gray-100" id="app">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Vibe Coder Chat Widget -->
        <div id="vibe-coder-widget" class="fixed bottom-6 right-6 w-96 h-96 bg-white dark:bg-gray-800 rounded-lg shadow-lg flex flex-col hidden z-50">
            <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
                <h3 class="font-semibold">Vibe Coder - Election Assistant</h3>
                <button id="close-chat" class="text-white hover:bg-blue-700 px-2 py-1 rounded">✕</button>
            </div>
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 dark:text-gray-200"></div>
            <form id="chat-form" class="border-t dark:border-gray-700 p-4 flex gap-2">
                <input type="text" id="chat-input" placeholder="Ask me anything..." class="flex-1 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded px-3 py-2 text-sm" required>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Send</button>
            </form>
        </div>

        <!-- Chat Bubble Button -->
        <button id="vibe-coder-btn" class="fixed bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 flex items-center justify-center text-2xl z-50">
            💬
        </button>

    </body>
    
    <!-- Theme Toggle Handler -->
    <script>
        (function() {
            const htmlRoot = document.documentElement;
            const themeToggle = document.getElementById('theme-toggle');
            const sunIcon = document.getElementById('sun-icon');
            const moonIcon = document.getElementById('moon-icon');

            function updateThemeIcons() {
                const isDark = htmlRoot.classList.contains('dark');
                if (isDark) {
                    sunIcon?.classList.remove('hidden');
                    moonIcon?.classList.add('hidden');
                } else {
                    sunIcon?.classList.add('hidden');
                    moonIcon?.classList.remove('hidden');
                }
            }

            if (themeToggle) {
                themeToggle.addEventListener('click', () => {
                    htmlRoot.classList.toggle('dark');
                    const isDark = htmlRoot.classList.contains('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    updateThemeIcons();
                });
                setTimeout(() => updateThemeIcons(), 100);
            }
        })();
    </script>
    
    <!-- Language Toggle Handler -->
    <script>
        (function() {
            const languageSelect = document.getElementById('language-select');
            if (languageSelect) {
                // Set current locale
                const currentLocale = '{{ app()->getLocale() }}';
                languageSelect.value = currentLocale || 'en';
                
                languageSelect.addEventListener('change', (e) => {
                    const lang = e.target.value;
                    localStorage.setItem('language', lang);
                    // Redirect to change locale
                    const currentUrl = window.location.href;
                    const separator = currentUrl.includes('?') ? '&' : '?';
                    const newUrl = currentUrl.split('?')[0] + separator + 'locale=' + lang;
                    window.location.href = newUrl;
                });
            }
        })();
    </script>
    
    <!-- Vibe Coder Chat Handler -->
    <script>
        (function() {
            const vibeCoder = document.getElementById('vibe-coder-btn');
            const chatWidget = document.getElementById('vibe-coder-widget');
            const closeChat = document.getElementById('close-chat');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatMessages = document.getElementById('chat-messages');

            if (vibeCoder) {
                vibeCoder.addEventListener('click', () => {
                    chatWidget?.classList.toggle('hidden');
                    vibeCoder?.classList.toggle('hidden');
                });
            }

            if (closeChat) {
                closeChat.addEventListener('click', () => {
                    chatWidget?.classList.add('hidden');
                    vibeCoder?.classList.remove('hidden');
                });
            }

            if (chatForm) {
                chatForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const message = chatInput?.value || '';
                    if (!message) return;

                    // Display user message
                    const userMsg = document.createElement('div');
                    userMsg.className = 'text-right';
                    userMsg.innerHTML = `<div class="bg-blue-600 text-white rounded px-3 py-2 inline-block text-sm max-w-xs">${message}</div>`;
                    chatMessages?.appendChild(userMsg);

                    chatInput.value = '';
                    chatMessages?.scrollTop = chatMessages?.scrollHeight;

                    try {
                        const response = await fetch('{{ route("chat.send") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message })
                        });

                        const data = await response.json();
                        const botMsg = document.createElement('div');
                        botMsg.className = 'text-left';
                        botMsg.innerHTML = `<div class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded px-3 py-2 inline-block text-sm max-w-xs">${data.response}</div>`;
                        chatMessages?.appendChild(botMsg);
                        chatMessages?.scrollTop = chatMessages?.scrollHeight;
                    } catch (error) {
                        console.error('Error sending message:', error);
                    }
                });
            }
        })();
        
        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
