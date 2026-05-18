<template>
    <div v-if="isEnabled" class="chat-widget">
        <!-- Floating Chat Icon -->
        <button
            v-if="!isOpen"
            @click="openChat"
            class="fixed z-50 flex items-center justify-center w-14 h-14 rounded-full bg-brand-500 hover:bg-brand-600 text-white shadow-lg transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2"
            :class="[isRtl ? 'bottom-6 right-6' : 'bottom-6 left-6']"
            :aria-label="t('chatbot.openChat')"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-7 h-7"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                />
            </svg>
        </button>

        <!-- Chat Window -->
        <Transition name="chat-slide">
            <div
                v-if="isOpen"
                class="fixed z-50 flex flex-col w-[360px] max-w-[calc(100vw-2rem)] h-[500px] max-h-[calc(100vh-6rem)] rounded-2xl shadow-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 overflow-hidden"
                :class="[isRtl ? 'bottom-6 right-6' : 'bottom-6 left-6']"
                role="dialog"
                :aria-label="t('chatbot.chatWindow')"
            >
                <!-- Header -->
                <div
                    class="flex items-center justify-between px-4 py-3 bg-brand-500 text-white shrink-0"
                >
                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                            />
                        </svg>
                        <span class="font-semibold text-sm">{{
                            t("chatbot.title")
                        }}</span>
                    </div>
                    <button
                        @click="closeChat"
                        class="p-1 rounded-full hover:bg-white/20 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
                        :aria-label="t('chatbot.closeChat')"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Service Unavailable Message -->
                <div
                    v-if="serviceUnavailable"
                    class="flex-1 flex items-center justify-center p-6 text-center"
                >
                    <div>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-12 h-12 mx-auto text-gray-400 mb-3"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"
                            />
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">
                            {{ t("chatbot.serviceUnavailable") }}
                        </p>
                    </div>
                </div>

                <!-- Guest Info Form -->
                <div
                    v-else-if="!guestRegistered"
                    class="flex-1 flex flex-col justify-center p-5"
                >
                    <h3
                        class="text-base font-semibold text-gray-800 dark:text-gray-200 mb-4 text-center"
                    >
                        {{ t("chatbot.welcomeMessage") }}
                    </h3>
                    <form @submit.prevent="submitGuestInfo" class="space-y-4">
                        <div>
                            <label
                                for="guest-name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                {{ t("chatbot.guestName") }}
                            </label>
                            <input
                                id="guest-name"
                                v-model="guestForm.name"
                                type="text"
                                :placeholder="t('chatbot.guestNamePlaceholder')"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition-colors"
                                :class="{
                                    'border-red-500 dark:border-red-500':
                                        guestErrors.name,
                                }"
                                maxlength="50"
                            />
                            <p
                                v-if="guestErrors.name"
                                class="mt-1 text-xs text-red-500"
                            >
                                {{ guestErrors.name }}
                            </p>
                        </div>
                        <div>
                            <label
                                for="guest-phone"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                {{ t("chatbot.guestPhone") }}
                            </label>
                            <input
                                id="guest-phone"
                                v-model="guestForm.phone"
                                type="tel"
                                :placeholder="
                                    t('chatbot.guestPhonePlaceholder')
                                "
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition-colors"
                                :class="{
                                    'border-red-500 dark:border-red-500':
                                        guestErrors.phone,
                                }"
                                dir="ltr"
                            />
                            <p
                                v-if="guestErrors.phone"
                                class="mt-1 text-xs text-red-500"
                            >
                                {{ guestErrors.phone }}
                            </p>
                        </div>
                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 text-sm font-medium text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2"
                        >
                            {{ t("chatbot.startChat") }}
                        </button>
                    </form>
                </div>

                <!-- Chat Messages Area -->
                <template v-else>
                    <div
                        ref="messagesContainer"
                        class="flex-1 overflow-y-auto p-4 space-y-3"
                    >
                        <div
                            v-if="messages.length === 0"
                            class="flex items-center justify-center h-full"
                        >
                            <p class="text-sm text-gray-400 dark:text-gray-500">
                                {{ t("chatbot.noMessages") }}
                            </p>
                        </div>
                        <div
                            v-for="message in messages"
                            :key="message.id"
                            class="flex"
                            :class="[
                                message.sender_type === 'guest'
                                    ? isRtl
                                        ? 'justify-start'
                                        : 'justify-end'
                                    : isRtl
                                      ? 'justify-end'
                                      : 'justify-start',
                            ]"
                        >
                            <div
                                class="max-w-[80%] px-3 py-2 rounded-xl text-sm break-words"
                                :class="[
                                    message.sender_type === 'guest'
                                        ? 'bg-brand-500 text-white rounded-bl-sm'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 rounded-br-sm',
                                ]"
                            >
                                <p class="whitespace-pre-wrap">
                                    {{ message.body }}
                                </p>
                                <span
                                    class="block text-[10px] mt-1 opacity-70"
                                    :class="[
                                        message.sender_type === 'guest'
                                            ? 'text-white/70'
                                            : 'text-gray-500 dark:text-gray-400',
                                    ]"
                                >
                                    {{ formatTime(message.created_at) }}
                                </span>
                            </div>
                        </div>
                        <!-- Processing indicator -->
                        <div
                            v-if="isProcessing"
                            class="flex"
                            :class="[isRtl ? 'justify-end' : 'justify-start']"
                        >
                            <div
                                class="bg-gray-100 dark:bg-gray-800 px-3 py-2 rounded-xl rounded-br-sm"
                            >
                                <div class="flex items-center gap-1">
                                    <span
                                        class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                        style="animation-delay: 0ms"
                                    ></span>
                                    <span
                                        class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                        style="animation-delay: 150ms"
                                    ></span>
                                    <span
                                        class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                        style="animation-delay: 300ms"
                                    ></span>
                                </div>
                            </div>
                        </div>
                        <!-- Processing timeout message -->
                        <div
                            v-if="showProcessingMessage"
                            class="flex"
                            :class="[isRtl ? 'justify-end' : 'justify-start']"
                        >
                            <div
                                class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 px-3 py-2 rounded-xl text-xs text-yellow-700 dark:text-yellow-300"
                            >
                                {{ t("chatbot.processingMessage") }}
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div
                        class="border-t border-gray-200 dark:border-gray-700 p-3 shrink-0"
                    >
                        <form @submit.prevent="sendMessage" class="flex gap-2">
                            <div class="flex-1 relative">
                                <input
                                    v-model="messageInput"
                                    type="text"
                                    :placeholder="
                                        t('chatbot.messagePlaceholder')
                                    "
                                    :disabled="isSending"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition-colors disabled:opacity-50"
                                    :class="{
                                        'border-red-500 dark:border-red-500':
                                            messageError,
                                    }"
                                    maxlength="2000"
                                    :aria-label="
                                        t('chatbot.messagePlaceholder')
                                    "
                                />
                                <span
                                    v-if="messageInput.length > 1800"
                                    class="absolute text-[10px] top-0 end-2 -translate-y-full pb-0.5"
                                    :class="[
                                        messageInput.length > 2000
                                            ? 'text-red-500'
                                            : 'text-gray-400',
                                    ]"
                                >
                                    {{ messageInput.length }}/2000
                                </span>
                            </div>
                            <button
                                type="submit"
                                :disabled="isSending || !messageInput.trim()"
                                class="px-3 py-2 bg-brand-500 hover:bg-brand-600 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-brand-400"
                                :aria-label="t('chatbot.send')"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    :class="{ 'rotate-180': isRtl }"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                                    />
                                </svg>
                            </button>
                        </form>
                        <p
                            v-if="messageError"
                            class="mt-1 text-xs text-red-500"
                        >
                            {{ messageError }}
                        </p>
                    </div>
                </template>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick, watch } from "vue";
import { useI18n } from "vue-i18n";
import { getSavedDirection } from "@/utils/direction";
import axios from "axios";

const { t, locale } = useI18n();

// --- State ---
const isEnabled = ref(false);
const isOpen = ref(false);
const serviceUnavailable = ref(false);
const guestRegistered = ref(false);
const messages = ref([]);
const messageInput = ref("");
const messageError = ref("");
const isSending = ref(false);
const isProcessing = ref(false);
const showProcessingMessage = ref(false);
const conversationId = ref(null);
const messagesContainer = ref(null);
let pollingInterval = null;
let processingTimeout = null;

const guestForm = ref({
    name: "",
    phone: "",
});
const guestErrors = ref({
    name: "",
    phone: "",
});

// --- Computed ---
const isRtl = computed(() => {
    return getSavedDirection() === "rtl";
});

// --- Session Management ---
function getSessionId() {
    let sessionId = localStorage.getItem("chatbot_session_id");
    if (!sessionId) {
        sessionId = generateUUID();
        localStorage.setItem("chatbot_session_id", sessionId);
    }
    return sessionId;
}

function generateUUID() {
    return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(
        /[xy]/g,
        function (c) {
            const r = (Math.random() * 16) | 0;
            const v = c === "x" ? r : (r & 0x3) | 0x8;
            return v.toString(16);
        },
    );
}

function loadGuestInfo() {
    const saved = localStorage.getItem("chatbot_guest_info");
    if (saved) {
        try {
            const info = JSON.parse(saved);
            guestForm.value.name = info.name || "";
            guestForm.value.phone = info.phone || "";
            guestRegistered.value = true;
        } catch (e) {
            // ignore parse errors
        }
    }
}

function loadConversationId() {
    const saved = localStorage.getItem("chatbot_conversation_id");
    if (saved) {
        conversationId.value = parseInt(saved, 10);
    }
}

function saveConversationId(id) {
    conversationId.value = id;
    localStorage.setItem("chatbot_conversation_id", String(id));
}

// --- API Calls ---
async function checkStatus() {
    try {
        const response = await axios.get("/api/chatbot/status");
        if (response.data && response.data.data) {
            isEnabled.value = response.data.data.enabled === true;
        }
    } catch (e) {
        isEnabled.value = false;
    }
}

async function fetchMessages() {
    if (!conversationId.value) return;

    try {
        const params = {};
        if (messages.value.length > 0) {
            const lastMessage = messages.value[messages.value.length - 1];
            params.after = lastMessage.created_at;
        }

        const response = await axios.get(
            `/api/chatbot/messages/${conversationId.value}`,
            { params },
        );
        if (response.data && response.data.data) {
            const newMessages = response.data.data;
            if (newMessages.length > 0) {
                if (messages.value.length === 0 && !params.after) {
                    messages.value = newMessages;
                } else {
                    messages.value.push(...newMessages);
                }
                // If we received a bot reply, stop processing indicator
                const hasBotReply = newMessages.some(
                    (m) => m.sender_type === "bot",
                );
                if (hasBotReply) {
                    isProcessing.value = false;
                    showProcessingMessage.value = false;
                    clearProcessingTimeout();
                }
                await nextTick();
                scrollToBottom();
            }
        }
    } catch (e) {
        // silently fail on polling errors
    }
}

async function sendMessage() {
    const body = messageInput.value.trim();
    if (!body) return;

    // Validate message length
    if (body.length > 2000) {
        messageError.value = t("chatbot.messageTooLong");
        return;
    }

    messageError.value = "";
    isSending.value = true;

    try {
        const payload = {
            session_id: getSessionId(),
            guest_name: guestForm.value.name,
            guest_phone: guestForm.value.phone,
            body: body,
        };

        const response = await axios.post("/api/chatbot/send-message", payload);

        if (response.data && response.data.data) {
            const newConversationId = response.data.data.conversation_id;
            if (newConversationId) {
                saveConversationId(newConversationId);
            }
        }

        // Add message to local list immediately
        messages.value.push({
            id: Date.now(),
            sender_type: "guest",
            sender_name: guestForm.value.name,
            body: body,
            created_at: new Date().toISOString(),
        });

        messageInput.value = "";
        isProcessing.value = true;
        showProcessingMessage.value = false;
        startProcessingTimeout();

        await nextTick();
        scrollToBottom();

        // Start polling if not already
        startPolling();
    } catch (e) {
        if (e.response && e.response.status === 422) {
            const errors = e.response.data.errors || {};
            if (errors.body) {
                messageError.value = errors.body[0];
            }
        } else {
            // Show processing message on failure
            showProcessingMessage.value = true;
            isProcessing.value = false;
        }
    } finally {
        isSending.value = false;
    }
}

// --- Guest Form ---
function validateGuestForm() {
    let valid = true;
    guestErrors.value = { name: "", phone: "" };

    const name = guestForm.value.name.trim();
    if (!name || name.length < 2) {
        guestErrors.value.name = t("chatbot.nameMinError");
        valid = false;
    } else if (name.length > 50) {
        guestErrors.value.name = t("chatbot.nameMaxError");
        valid = false;
    }

    const phone = guestForm.value.phone.trim().replace(/[^0-9+]/g, "");
    const phoneDigits = phone.replace(/\D/g, "");
    if (!phoneDigits || phoneDigits.length < 7 || phoneDigits.length > 15) {
        guestErrors.value.phone = t("chatbot.phoneError");
        valid = false;
    }

    return valid;
}

function submitGuestInfo() {
    if (!validateGuestForm()) return;

    guestForm.value.name = guestForm.value.name.trim();
    guestForm.value.phone = guestForm.value.phone.trim();

    localStorage.setItem(
        "chatbot_guest_info",
        JSON.stringify({
            name: guestForm.value.name,
            phone: guestForm.value.phone,
        }),
    );

    guestRegistered.value = true;

    // Load existing messages if conversation exists
    if (conversationId.value) {
        fetchMessages();
        startPolling();
    }
}

// --- Chat Controls ---
function openChat() {
    isOpen.value = true;
    if (guestRegistered.value && conversationId.value) {
        fetchMessages();
        startPolling();
    }
}

function closeChat() {
    isOpen.value = false;
    stopPolling();
}

// --- Polling ---
function startPolling() {
    stopPolling();
    pollingInterval = setInterval(fetchMessages, 3000);
}

function stopPolling() {
    if (pollingInterval) {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }
}

// --- Processing Timeout ---
function startProcessingTimeout() {
    clearProcessingTimeout();
    processingTimeout = setTimeout(() => {
        if (isProcessing.value) {
            isProcessing.value = false;
            showProcessingMessage.value = true;
        }
    }, 30000);
}

function clearProcessingTimeout() {
    if (processingTimeout) {
        clearTimeout(processingTimeout);
        processingTimeout = null;
    }
}

// --- Utilities ---
function scrollToBottom() {
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop =
            messagesContainer.value.scrollHeight;
    }
}

function formatTime(dateStr) {
    if (!dateStr) return "";
    const date = new Date(dateStr);
    return date.toLocaleTimeString(isRtl.value ? "ar" : "en", {
        hour: "2-digit",
        minute: "2-digit",
    });
}

// --- Lifecycle ---
onMounted(async () => {
    await checkStatus();
    if (isEnabled.value) {
        loadGuestInfo();
        loadConversationId();

        // Check if webhook is configured
        try {
            const statusResp = await axios.get("/api/chatbot/status");
            if (statusResp.data && statusResp.data.data) {
                if (statusResp.data.data.webhook_configured === false) {
                    serviceUnavailable.value = true;
                }
            }
        } catch (e) {
            // ignore
        }
    }
});

onUnmounted(() => {
    stopPolling();
    clearProcessingTimeout();
});

// Watch for message input length validation
watch(messageInput, (val) => {
    if (val.length > 2000) {
        messageError.value = t("chatbot.messageTooLong");
    } else if (messageError.value === t("chatbot.messageTooLong")) {
        messageError.value = "";
    }
});
</script>

<style scoped>
.chat-slide-enter-active,
.chat-slide-leave-active {
    transition: all 0.3s ease;
}

.chat-slide-enter-from,
.chat-slide-leave-to {
    opacity: 0;
    transform: translateY(20px) scale(0.95);
}
</style>
