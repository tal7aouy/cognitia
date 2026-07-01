import './bootstrap';

/**
 * Single Alpine entry: Livewire ships Alpine in @livewireScripts.
 * Do NOT import alpinejs here — a second Alpine.start() breaks wire: directives.
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('chatStream', (config) => ({
        streamUrl: config.streamUrl,
        messagesEl: null,
        sending: false,
        streamingText: '',
        pendingUserMessage: '',

        init() {
            this.messagesEl = this.$refs.messages;
        },

        async send(message) {
            if (! message?.trim() || this.sending) {
                return;
            }

            this.sending = true;
            this.pendingUserMessage = message.trim();
            this.streamingText = '';
            this.appendUserBubble(this.pendingUserMessage);
            this.appendAssistantBubble('');

            try {
                const response = await fetch(this.streamUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'text/event-stream',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message: this.pendingUserMessage }),
                });

                if (! response.ok) {
                    throw new Error('Stream request failed.');
                }

                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';

                while (true) {
                    const { done, value } = await reader.read();

                    if (done) {
                        break;
                    }

                    buffer += decoder.decode(value, { stream: true });
                    const lines = buffer.split('\n');
                    buffer = lines.pop() ?? '';

                    for (const line of lines) {
                        if (! line.startsWith('data: ')) {
                            continue;
                        }

                        const payload = line.slice(6).trim();

                        if (payload === '[DONE]') {
                            continue;
                        }

                        try {
                            const event = JSON.parse(payload);

                            if (event.type === 'text_delta' && event.delta) {
                                this.streamingText += event.delta;
                                this.updateAssistantBubble(this.streamingText);
                            }
                        } catch {
                            // Ignore malformed chunks
                        }
                    }
                }

                this.messagesEl.querySelectorAll('[data-temp-user], [data-temp-assistant]').forEach((node) => node.remove());
                this.$wire.call('refreshMessages');
            } catch (error) {
                this.updateAssistantBubble('Sorry, something went wrong while generating a response.');
                console.error(error);
            } finally {
                this.sending = false;
                this.pendingUserMessage = '';
                this.streamingText = '';
            }
        },

        appendUserBubble(content) {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex justify-end';
            wrapper.dataset.tempUser = 'true';
            wrapper.innerHTML = `
                <div class="max-w-[85%] rounded-2xl rounded-br-md bg-violet-600/80 px-4 py-3 text-sm text-white shadow-lg">
                    ${this.escapeHtml(content)}
                </div>
            `;
            this.messagesEl.appendChild(wrapper);
            this.scrollToBottom();
        },

        appendAssistantBubble(content) {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex justify-start';
            wrapper.dataset.tempAssistant = 'true';
            wrapper.innerHTML = `
                <div class="max-w-[85%] rounded-2xl rounded-bl-md border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-100">
                    <div class="prose-chat typing-cursor" data-stream-content>${content ? this.renderMarkdown(content) : '<span class="text-slate-500">Thinking...</span>'}</div>
                </div>
            `;
            this.messagesEl.appendChild(wrapper);
            this.scrollToBottom();
        },

        updateAssistantBubble(content) {
            const bubble = this.messagesEl.querySelector('[data-temp-assistant] [data-stream-content]');

            if (bubble) {
                bubble.innerHTML = this.renderMarkdown(content);
                bubble.parentElement.classList.add('typing-cursor');
            }

            this.scrollToBottom();
        },

        renderMarkdown(text) {
            return this.escapeHtml(text)
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>');
        },

        escapeHtml(text) {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        },

        scrollToBottom() {
            this.messagesEl.scrollTop = this.messagesEl.scrollHeight;
        },
    }));
});
