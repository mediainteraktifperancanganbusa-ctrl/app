<div
    x-data="{
        open: false,
        loading: false,
        messages: [],
        input: '',

        async loadHistory() {
            const res = await fetch('{{ route('chatbot.history') }}');
            const data = await res.json();

            if (data.length) {
                this.messages = data;
            } else {
                this.messages = [
                    { from: 'bot', text: 'Halo 👋 Ada yang bisa kami bantu hari ini?' }
                ];
            }

            this.$nextTick(() => {
                this.$refs.chat.scrollTop = this.$refs.chat.scrollHeight;
            });
        },

        async send() {
            if (this.input.trim() === '') return;

            const userMessage = this.input;

            this.messages.push({ from: 'user', text: userMessage });
            this.input = '';
            this.loading = true;

            try {
                const res = await fetch('{{ route('chatbot') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: userMessage })
                });

                const data = await res.json();

                this.messages.push({
                    from: 'bot',
                    text: data.reply
                });

            } catch {
                this.messages.push({
                    from: 'bot',
                    text: 'Terjadi kesalahan. Silakan coba lagi.'
                });
            }

            this.loading = false;

            this.$nextTick(() => {
                this.$refs.chat.scrollTop = this.$refs.chat.scrollHeight;
            });
        }
    }"

    class="fixed bottom-6 right-6 z-50"
>
    <!-- Floating Button -->
<button
    @click="open = !open; if(open) loadHistory()"
    class="w-14 h-14 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full
           flex items-center justify-center"
>

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
</svg>


    </button>

    <!-- Chat Window -->
    <div
        x-show="open"
        x-transition
        @click.outside="open = false"
        class="mt-4 w-80 h-[420px] bg-white rounded-2xl shadow-xl border flex flex-col overflow-hidden"
    >
        <!-- Header -->
        <div class="bg-yellow-500 text-white px-4 py-3 font-semibold flex justify-between items-center">
            <span>Customer Service</span>
            <button @click="open = false">✕</button>
        </div>

        <!-- Messages -->
        <div
            x-ref="chat"
            class="flex-1 p-4 space-y-3 overflow-y-auto text-sm"
        >
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.from === 'user' ? 'text-right' : 'text-left'">
                    <span
                        class="inline-block max-w-[80%] px-3 py-2 rounded-lg"
                        :class="msg.from === 'user'
                            ? 'bg-yellow-500 text-white'
                            : 'bg-gray-100 text-gray-800'"
                        x-text="msg.text"
                    ></span>
                </div>
            </template>

            <!-- Loading -->
            <div x-show="loading" class="text-gray-400 text-xs">
                Bot sedang mengetik...
            </div>
        </div>

        <!-- Input -->
        <div class="p-3 border-t flex gap-2">
            <input
                type="text"
                x-model="input"
                @keydown.enter="send"
                placeholder="Tulis pesan..."
                class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
            >
            <button
                @click="send"
                :disabled="loading"
                class="px-4 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 disabled:opacity-50"
            >
                Kirim
            </button>
        </div>
    </div>
</div>
