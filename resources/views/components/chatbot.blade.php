@auth
<!-- Add Interact.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

<style>
.draggable-handle {
    cursor: move;
    background: rgba(247, 148, 30, 0.1);
    border-radius: 9999px;
    padding: 4px;
    margin-bottom: 4px;
    opacity: 0;
    transition: opacity 0.2s;
}

#chatbot:hover .draggable-handle {
    opacity: 1;
}

#chatWindow, #chatForm, #messageInput, #closeChat {
    cursor: default;
    pointer-events: auto;
}

/* Animasi untuk chat window */
.chat-window-enter {
    opacity: 0;
    transform: scale(0.95) translateY(10px);
}

.chat-window-visible {
    opacity: 1;
    transform: scale(1) translateY(0);
}

/* Loading dots animation */
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-6px);
    }
    60% {
        transform: translateY(-3px);
    }
}

.animate-bounce {
    animation: bounce 1.4s infinite;
}

.animate-bounce:nth-child(2) {
    animation-delay: 0.2s;
}

.animate-bounce:nth-child(3) {
    animation-delay: 0.4s;
}
</style>

<div id="chatbot" class="fixed bottom-4 right-4 z-50">
    <!-- Drag handle -->
    <div id="dragHandle" class="draggable-handle flex justify-center">
        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
        </svg>
    </div>

    <!-- Chat toggle button -->
    <button id="chatToggle" class="bg-orange-500 hover:bg-orange-600 text-white rounded-full p-4 shadow-lg pointer-events-auto transition-colors duration-200">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
    </button>

    <!-- Chat window -->
    <div id="chatWindow" class="hidden absolute bottom-16 w-96 bg-white rounded-lg shadow-xl pointer-events-auto transition-all duration-300 ease-in-out">
        <div class="p-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold">Perpustakaan 40 Assistant</h3>
                <button id="closeChat" class="text-gray-500 hover:text-gray-700 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        <div id="chatMessages" class="p-4 h-96 overflow-y-auto space-y-4">
            <!-- Messages will be added here -->
        </div>
        <div class="p-4 border-t border-gray-200">
            <form id="chatForm" class="flex gap-2">
                <input type="text" 
                       id="messageInput"
                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                       placeholder="Ketik pesan..."
                       required>
                <button type="submit" 
                        id="sendButton"
                        class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="send-text">Kirim</span>
                    <div class="send-loading hidden">
                        <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </button>
            </form>
        </div>
    </div>
</div>
@endauth

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Element references
    const chatbot = document.getElementById('chatbot');
    const chatToggle = document.getElementById('chatToggle');
    const chatWindow = document.getElementById('chatWindow');
    const closeChat = document.getElementById('closeChat');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const chatMessages = document.getElementById('chatMessages');
    const sendButton = document.getElementById('sendButton');
    const sendText = sendButton.querySelector('.send-text');
    const sendLoading = sendButton.querySelector('.send-loading');
    
    // State variables
    let welcomeMessageShown = false;
    let isDragging = false;
    let isLoading = false;
    let dragStartTime = 0;

    // Initialize chatbot
    initializeChatbot();

    function initializeChatbot() {
        // Ensure chatbot starts at bottom position
        chatbot.style.transform = 'translate(0px, 0px)';
        chatbot.setAttribute('data-x', 0);
        chatbot.setAttribute('data-y', 0);
        
        setupDraggable();
        setupEventListeners();
        updateChatWindowPosition();
    }

    
    // Function to update chat window position
    function updateChatWindowPosition() {
        if (chatWindow.classList.contains('hidden')) return;

        const chatbotRect = chatbot.getBoundingClientRect();
        const windowWidth = window.innerWidth;
        const chatWindowWidth = 384; // w-96 = 24rem = 384px
        
        // Reset positioning
        chatWindow.style.left = '';
        chatWindow.style.right = '';
        chatWindow.style.top = '';
        chatWindow.style.bottom = '4rem'; // Always position above the chatbot
        
        // Calculate horizontal position
        const spaceRight = windowWidth - chatbotRect.right;
        const spaceLeft = chatbotRect.left;

        // Horizontal positioning
        if (spaceRight >= chatWindowWidth + 16) {
            // Position to the right
            chatWindow.style.left = '100%';
            chatWindow.style.marginLeft = '1rem';
            chatWindow.style.right = '';
        } else if (spaceLeft >= chatWindowWidth + 16) {
            // Position to the left
            chatWindow.style.right = '100%';
            chatWindow.style.marginRight = '1rem';
            chatWindow.style.left = '';
        } else {
            // Center above chatbot
            const centerOffset = (chatWindowWidth - chatbotRect.width) / 2;
            chatWindow.style.left = `-${centerOffset}px`;
            chatWindow.style.right = '';
        }
    }

    // Calculate movement constraints - only horizontal at bottom
    function calculateConstraints() {
        const viewportWidth = window.innerWidth;
        const chatbotWidth = chatbot.offsetWidth;
        const margin = Math.min(viewportWidth * 0.1, 40); // 10% or 40px max

        return {
            left: margin,
            right: viewportWidth - chatbotWidth - margin,
            top: 0, // Fixed at bottom
            bottom: 0 // Fixed at bottom
        };
    }

    // Setup draggable functionality - horizontal only
    function setupDraggable() {
        if (typeof interact === 'undefined') {
            console.warn('Interact.js not loaded. Dragging disabled.');
            return;
        }

        interact('#chatbot')
            .draggable({
                inertia: true,
                modifiers: [
                    interact.modifiers.restrictRect({
                        restriction: calculateConstraints(),
                        endOnly: true
                    })
                ],
                handle: '#dragHandle',
                lockAxis: 'x', // Lock to horizontal movement only
                listeners: {
                    start: (event) => {
                        isDragging = true;
                        dragStartTime = Date.now();
                        chatbot.style.cursor = 'grabbing';
                    },
                    move: (event) => {
                        const target = event.target;
                        const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                        // Y is always 0 for bottom positioning
                        
                        target.style.transform = `translate(${x}px, 0px)`;
                        target.setAttribute('data-x', x);
                        target.setAttribute('data-y', 0); // Always keep at bottom
                        
                        // Update chat window position while dragging
                        if (!chatWindow.classList.contains('hidden')) {
                            updateChatWindowPosition();
                        }
                    },
                    end: (event) => {
                        chatbot.style.cursor = '';
                        // Small delay to prevent click event after drag
                        setTimeout(() => {
                            isDragging = false;
                        }, 100);
                    }
                }
            });
    }

    // Setup event listeners
    function setupEventListeners() {
        // Chat toggle
        chatToggle.addEventListener('click', handleChatToggle);
        
        // Close chat
        closeChat.addEventListener('click', handleCloseChat);
        
        // Form submission
        chatForm.addEventListener('submit', handleFormSubmit);
        
        // Input focus management
        messageInput.addEventListener('focus', () => {
            if (!chatWindow.classList.contains('hidden')) {
                setTimeout(() => {
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 100);
            }
        });

        // Enter key handling
        messageInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey && !isLoading) {
                e.preventDefault();
                handleFormSubmit(e);
            }
        });

        // Window resize
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                // Reset position on resize - keep horizontal position, reset vertical to bottom
                const constraints = calculateConstraints();
                const currentX = parseFloat(chatbot.getAttribute('data-x')) || 0;
                
                // Check if current horizontal position is still valid
                const newX = Math.max(constraints.left, Math.min(currentX, constraints.right));
                
                // Always reset vertical position to bottom (y = 0)
                chatbot.style.transform = `translate(${newX}px, 0px)`;
                chatbot.setAttribute('data-x', newX);
                chatbot.setAttribute('data-y', 0);
                
                updateChatWindowPosition();
            }, 250);
        });
    }

    // Handle chat toggle
    function handleChatToggle(e) {
        e.preventDefault();
        
        // Prevent toggle if recently dragged
        if (isDragging || (Date.now() - dragStartTime < 200)) {
            return;
        }

        const isHidden = chatWindow.classList.contains('hidden');
        
        if (isHidden) {
            showChatWindow();
        } else {
            hideChatWindow();
        }
    }

    // Show chat window
    function showChatWindow() {
        chatWindow.classList.remove('hidden');
        chatWindow.classList.add('chat-window-enter');
        
        updateChatWindowPosition();
        
        // Trigger animation
        requestAnimationFrame(() => {
            chatWindow.classList.remove('chat-window-enter');
            chatWindow.classList.add('chat-window-visible');
        });

        // Show welcome message
        if (!welcomeMessageShown) {
            setTimeout(() => {
                addMessage('bot', 'Halo! Saya adalah Perpustakaan Assistant. Ada yang bisa saya bantu?');
                welcomeMessageShown = true;
            }, 300);
        }

        // Focus input
        setTimeout(() => {
            messageInput.focus();
        }, 400);
    }

    // Hide chat window
    function hideChatWindow() {
        chatWindow.classList.remove('chat-window-visible');
        chatWindow.classList.add('chat-window-enter');
        
        setTimeout(() => {
            chatWindow.classList.add('hidden');
            chatWindow.classList.remove('chat-window-enter');
        }, 300);
    }

    // Handle close chat
    function handleCloseChat(e) {
        e.preventDefault();
        hideChatWindow();
    }

    // Handle form submission
    async function handleFormSubmit(e) {
        e.preventDefault();
        
        if (isLoading) return;
        
        const message = messageInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage('user', message);
        messageInput.value = '';
        
        // Set loading state
        setLoadingState(true);
        const loadingId = addLoadingMessage();

        try {
            const response = await fetch('/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            removeLoadingMessage(loadingId);
            
            if (data.status === 'success') {
                addMessage('bot', data.reply);
            } else {
                throw new Error(data.message || 'Terjadi kesalahan');
            }
        } catch (error) {
            console.error('Chat error:', error);
            removeLoadingMessage(loadingId);
            
            let errorMessage = 'Maaf, saya sedang mengalami kesulitan. Silakan coba lagi nanti.';
            
            if (error.message.includes('500')) {
                errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.';
            } else if (error.message.includes('network') || error.message.includes('fetch')) {
                errorMessage = 'Koneksi bermasalah. Periksa koneksi internet Anda.';
            }
            
            addMessage('bot', errorMessage);
        } finally {
            setLoadingState(false);
        }
    }

    // Set loading state
    function setLoadingState(loading) {
        isLoading = loading;
        sendButton.disabled = loading;
        messageInput.disabled = loading;
        
        if (loading) {
            sendText.classList.add('hidden');
            sendLoading.classList.remove('hidden');
        } else {
            sendText.classList.remove('hidden');
            sendLoading.classList.add('hidden');
        }
    }

        // Modify the addMessage function to include typing animation
    function addMessage(type, text) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex ${type === 'user' ? 'justify-end' : 'justify-start'} mb-4 animate-in`;
        
        const avatar = type === 'bot' ? `
            <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white mr-2 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
        ` : '';
    
        const messageContent = document.createElement('div');
        messageContent.className = `${type === 'user' ? 'bg-orange-500 text-white ml-2' : 'bg-gray-100 text-gray-800'} rounded-lg px-4 py-2 max-w-[75%] break-words`;
        
        // For user messages, show immediately
        if (type === 'user') {
            messageContent.innerHTML = formatMessage(text);
            messageDiv.innerHTML = avatar;
            messageDiv.appendChild(messageContent);
            chatMessages.appendChild(messageDiv);
            scrollToBottom();
            return;
        }
    
        // For bot messages, add typing animation
        messageDiv.innerHTML = avatar;
        messageDiv.appendChild(messageContent);
        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    
        // Split text into characters and animate
        const characters = text.split('');
        let currentText = '';
        let index = 0;
    
                // Inside the addMessage function, update the typeNextCharacter function:
        function typeNextCharacter() {
            if (index < characters.length) {
                currentText += characters[index];
                messageContent.innerHTML = formatMessage(currentText);
                scrollToBottom();
                index++;
                
                // Faster typing speed (10-20ms delay instead of 30-50ms)
                const delay = Math.random() * 10 + 10; // Reduced delay
                setTimeout(typeNextCharacter, delay);
            }
        }
    
        // Start typing animation
        typeNextCharacter();
    }
    
    // Update the cursor style in the existing CSS
    function addStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .typing::after {
                content: '|';
                animation: blink 1s step-end infinite;
            }
            
            @keyframes blink {
                from, to { opacity: 1; }
                50% { opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Call addStyles when the document loads
    document.addEventListener('DOMContentLoaded', addStyles);

    // Format message text
    function formatMessage(text) {
        return text
            .split('\n')
            .map(line => line.trim())
            .filter(line => line.length > 0)
            .map(line => {
                // Simple URL detection and linking
                const urlRegex = /(https?:\/\/[^\s]+)/g;
                return line.replace(urlRegex, '<a href="$1" target="_blank" rel="noopener noreferrer" class="underline hover:no-underline">$1</a>');
            })
            .map(line => `<p class="mb-1 last:mb-0">${line}</p>`)
            .join('');
    }

    // Add loading message
    function addLoadingMessage() {
        const loadingDiv = document.createElement('div');
        const id = 'loading-' + Date.now();
        loadingDiv.id = id;
        loadingDiv.className = 'flex justify-start mb-4';
        loadingDiv.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white mr-2 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <div class="bg-gray-100 rounded-lg px-4 py-2">
                <div class="flex space-x-1">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                </div>
            </div>
        `;
        chatMessages.appendChild(loadingDiv);
        scrollToBottom();
        return id;
    }

    // Remove loading message
    function removeLoadingMessage(id) {
        const loadingDiv = document.getElementById(id);
        if (loadingDiv) {
            loadingDiv.remove();
        }
    }

    // Scroll to bottom of chat
    function scrollToBottom() {
        requestAnimationFrame(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        });
    }

    // Handle errors gracefully
    window.addEventListener('error', (e) => {
        console.error('Global error:', e.error);
    });

    // Handle unhandled promise rejections
    window.addEventListener('unhandledrejection', (e) => {
        console.error('Unhandled promise rejection:', e.reason);
        e.preventDefault();
    });
});
</script>
@endpush