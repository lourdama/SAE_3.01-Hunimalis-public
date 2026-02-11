<div id="chatbot-btn-container" class="fixed bottom-8 right-8 z-40 print:hidden transition-all duration-500 ease-in-out">
    <button onclick="toggleChat()" 
            aria-label="Ouvrir l'assistant de discussion"aria-label="Ouvrir l'assistant de discussion"
            class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-full shadow-2xl transition-all duration-300 transform hover:scale-110 active:scale-95 flex items-center justify-center w-16 h-16 group ring-4 ring-white/50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
    </button>
</div>

<div id="chatbot-window" 
     class="fixed bottom-28 right-8 w-[380px] h-[600px] bg-white rounded-3xl shadow-2xl hidden flex-col z-50 border border-gray-100 overflow-hidden font-sans transition-all duration-300 transform origin-bottom-right scale-95 opacity-0">
    
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-5 text-white flex justify-between items-center shadow-lg shrink-0">
        <div class="flex items-center gap-4">
            <div class="bg-white/20 backdrop-blur-md rounded-full p-2.5 shadow-inner">
                <span class="text-xl">🤖</span>
            </div>
            <div>
                <h3 class="font-bold text-base tracking-wide text-white">Assistant Hunimalis</h3>
                <div class="flex items-center gap-2 opacity-90 mt-0.5">
                    <span class="relative flex h-2.5 w-2.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400 border border-white/20"></span>
                    </span>
                    <p class="text-[11px] font-medium tracking-wider text-indigo-100">Toujours là pour vous</p>
                </div>
            </div>
        </div>
        <button onclick="toggleChat()" class="hover:bg-white/20 rounded-full p-2 transition duration-200 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="chat-messages" class="flex-1 px-5 py-6 overflow-y-auto bg-slate-50 space-y-6 scroll-smooth">
        <div class="flex gap-4">
            <div class="w-10 h-10 rounded-full bg-white border border-indigo-100 flex items-center justify-center text-lg shadow-sm shrink-0">
                🤖
            </div>
            <div class="bg-white p-5 rounded-3xl rounded-tl-none shadow-sm text-[14px] text-slate-700 border border-slate-100 leading-7 max-w-[90%]">
                <p class="mb-3">
                Bonjour <strong>
                    {{ Auth::check()
                        ? (data_get(Auth::user(), 'prenom')
                            ?: data_get(Auth::user(), 'name')
                            ?: data_get(Auth::user(), 'nomclient')
                            ?: 'Utilisateur')
                        : 'Visiteur'
                    }}
                </strong> ! 👋

                </p>
                <p class="mb-2">Je suis l'IA connectée à votre espace. Je peux :</p>
                <ul class="space-y-2 pl-1">
                    <li class="flex items-center gap-2"><span class="text-indigo-500">•</span> Trouver un produit 🦴</li>
                    <li class="flex items-center gap-2"><span class="text-indigo-500">•</span> Vérifier vos RDV 📅</li>
                    <li class="flex items-center gap-2"><span class="text-indigo-500">•</span> Lister vos animaux 🐶</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="p-5 bg-white border-t border-slate-100 shrink-0">
        <form onsubmit="sendMessage(event)" class="relative flex items-center shadow-sm rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-indigo-500 focus-within:ring-4 focus-within:ring-indigo-500/10 transition-all duration-300">
            <input type="text" id="chat-input" 
                   class="w-full bg-transparent text-slate-700 text-sm pl-5 pr-14 py-4 focus:outline-none placeholder:text-slate-400" 
                   placeholder="Posez votre question ici..." required autocomplete="off">
            
            <button type="submit" 
                    class="absolute right-2 bg-indigo-600 hover:bg-indigo-700 text-white p-2.5 rounded-xl transition-all shadow-md hover:scale-105 active:scale-95 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-rotate-12 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
        </form>
        <div class="text-center mt-3">
            <span class="text-[10px] font-medium text-slate-300 tracking-wide uppercase">Hunimalis AI • Sécurisé</span>
        </div>
    </div>
</div>

<script>
    // --- LOGIQUE JS ---

    function toggleChat() {
        const win = document.getElementById('chatbot-window');
        if (!win) return;

        if (win.classList.contains('hidden')) {
            win.classList.remove('hidden');
            win.classList.add('flex');
            setTimeout(() => {
                win.classList.remove('scale-95', 'opacity-0');
            }, 10);
            document.getElementById('chat-input')?.focus();
        } else {
            win.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                win.classList.add('hidden');
                win.classList.remove('flex');
            }, 300);
        }
    }

    async function sendMessage(e) {
        e.preventDefault();

        const input = document.getElementById('chat-input');
        const chatBox = document.getElementById('chat-messages');
        if (!input || !chatBox) return;

        const message = input.value;
        if (!message.trim()) return;

        // 1) BULLE UTILISATEUR
        const userHtml = `
            <div class="flex justify-end gap-4 animate-fade-in-up">
                <div class="bg-indigo-600 text-white p-5 rounded-3xl rounded-tr-none shadow-md text-[14px] leading-relaxed max-w-[85%] break-words">
                    ${escapeHtml(message)}
                </div>
            </div>`;
        chatBox.insertAdjacentHTML('beforeend', userHtml);

        input.value = '';
        scrollToBottom();

        // 2) INDICATEUR DE FRAPPE
        const loadingId = 'loading-' + Date.now();
        const loadingHtml = `
            <div id="${loadingId}" class="flex gap-4 animate-fade-in-up">
                <div class="w-10 h-10 rounded-full bg-white border border-indigo-100 flex items-center justify-center text-lg shadow-sm shrink-0">🤖</div>
                <div class="bg-white px-6 py-5 rounded-3xl rounded-tl-none shadow-sm border border-slate-100 flex items-center gap-1.5 w-fit">
                    <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce delay-100"></div>
                    <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce delay-200"></div>
                </div>
            </div>`;
        chatBox.insertAdjacentHTML('beforeend', loadingHtml);
        scrollToBottom();

        // 3) APPEL AJAX
        try {
            const res = await fetch("{{ route('chatbot.ask') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
                },
                body: JSON.stringify({ message })
            });

            if (!res.ok) throw new Error("Erreur réseau");

            const data = await res.json();
            document.getElementById(loadingId)?.remove();

            // 4) CONTENU BOT
            let botContent = data.content || data.message || "Je n'ai pas compris.";

            // Fallback (si jamais une ancienne réponse 'redirect' arrive encore)
            if (data.type === 'redirect' && data.url) {
                const safePath = (data.url || '/').trim();
                const finalUrl = /^https?:\/\//i.test(safePath)
                    ? safePath
                    : new URL(safePath.startsWith('/') ? safePath : `/${safePath}`, window.location.origin).toString();

                botContent = `
                    <p>${escapeHtml(botContent)}</p>
                    <div class="chatbot-actions">
                        <button type="button" class="chatbot-btn chatbot-btn-primary"
                                onclick="window.location.href='${finalUrl}'">
                            Ouvrir la page
                        </button>
                    </div>
                `;
            }

            // ✅ Cas principal : actions (boutons)
            else if (data.type === 'action') {
                // data.content est déjà du HTML (<p>, <ul>...) -> ne pas le re-wrappper
                botContent = `${data.content ?? ''}`;

                if (Array.isArray(data.actions) && data.actions.length > 0) {
                    botContent += `<div class="chatbot-actions">`;

                    data.actions.forEach(action => {
                        const style = action.style || 'default';
                        const label = escapeHtml(action.label || 'Ouvrir');

                        // ✅ Nouveau : bouton qui envoie un message au bot
                        if (action.send_message) {
                            const msg = String(action.send_message);
                            botContent += `
                                <button type="button"
                                        class="chatbot-btn chatbot-btn-${style}"
                                        onclick="sendProgrammaticMessage('${escapeHtml(msg).replace(/'/g, "\\'")}')">
                                    ${label}
                                </button>
                            `;
                            return;
                        }

                        // ✅ Comportement existant : bouton de redirection
                        const safePath = (action.url || '/').trim();
                        const finalUrl = /^https?:\/\//i.test(safePath)
                            ? safePath
                            : new URL(safePath.startsWith('/') ? safePath : `/${safePath}`, window.location.origin).toString();

                        botContent += `
                            <button type="button"
                                    class="chatbot-btn chatbot-btn-${style}"
                                    onclick="window.location.href='${finalUrl}'">
                                ${label}
                            </button>
                        `;
                    });

                    botContent += `</div>`;
                }
            }

            // Si c'est du HTML (cas normal)
            else if (data.type === 'html') {
                botContent = data.content || botContent;
            }

            // Sinon: texte simple
            else {
                botContent = `<p>${escapeHtml(botContent)}</p>`;
            }

            // 5) BULLE BOT
            const botHtml = `
                <div class="flex gap-4 animate-fade-in-up">
                    <div class="w-10 h-10 rounded-full bg-white border border-indigo-100 flex items-center justify-center text-lg shadow-sm shrink-0 self-start mt-1">🤖</div>
                    <div class="bg-white p-5 rounded-3xl rounded-tl-none shadow-sm text-[14px] text-slate-700 border border-slate-100 leading-7 max-w-[90%] break-words overflow-hidden">
                        ${botContent}
                    </div>
                </div>`;
            chatBox.insertAdjacentHTML('beforeend', botHtml);

        } catch (error) {
            document.getElementById(loadingId)?.remove();
            chatBox.insertAdjacentHTML('beforeend',
                `<div class="flex gap-4 animate-fade-in-up">
                    <div class="w-10 h-10 rounded-full bg-red-50 text-red-500 flex items-center justify-center text-lg border border-red-100 shrink-0">⚠️</div>
                    <div class="bg-red-50 p-4 rounded-2xl rounded-tl-none text-red-600 text-sm border border-red-100 font-medium">
                        Oups, une erreur technique est survenue.
                    </div>
                 </div>`
            );
            console.error('Chatbot error:', error);
        }

        scrollToBottom();
    }

    function sendProgrammaticMessage(text) {
        const input = document.getElementById('chat-input');
        if (!input) return;

        input.value = text;

        // appelle sendMessage avec un faux event
        sendMessage({ preventDefault: () => {} });
    }

    function scrollToBottom() {
        const chatBox = document.getElementById('chat-messages');
        if (!chatBox) return;
        setTimeout(() => {
            chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
        }, 100);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = String(text ?? '');
        return div.innerHTML;
    }
</script>


<style>
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fade-in-up 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    
    #chat-messages::-webkit-scrollbar { width: 6px; }
    #chat-messages::-webkit-scrollbar-track { background: transparent; }
    #chat-messages::-webkit-scrollbar-thumb { background-color: rgba(203, 213, 225, 0.5); border-radius: 20px; }
    #chat-messages::-webkit-scrollbar-thumb:hover { background-color: rgba(148, 163, 184, 0.8); }

    .chatbot-actions{
    margin-top: 10px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    }

    .chatbot-btn{
    appearance: none;
    border: 0;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    line-height: 1;
    box-shadow: 0 1px 2px rgba(0,0,0,.06);
    }

    .chatbot-btn-primary{
    background: #2563eb;
    color: #fff;
    }

    .chatbot-btn-primary:hover{
    background: #1d4ed8;
    }

    .chatbot-btn-secondary{
    background: #f3f4f6;
    color: #111827;
    border: 1px solid #e5e7eb;
    }

    .chatbot-btn-secondary:hover{
    background: #e5e7eb;
    }

    .chatbot-btn:focus{
    outline: 3px solid rgba(37, 99, 235, .35);
    outline-offset: 2px;
    }
</style>