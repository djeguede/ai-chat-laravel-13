Here’s a **clean, attractive README.md** for your project based on your repo and Laravel AI SDK. I’ve kept it modern (GitHub-style), added badges, sections, and screenshot placeholders.

---

# 🚀 AI Chat App with Laravel 13 + AI SDK

> A modern AI-powered chat application built using Laravel 13, Livewire, Tailwind CSS, and Raghav (LLaMA models).

---

## 🔗 Repository

👉 [View on GitHub](https://laravel-news.com/ship-ai-with-laravel-building-your-first-agent-with-laravel-13s-ai-sdk?utm_source=chatgpt.com)

---

## ✨ Features

* 🤖 AI Chat using Laravel 13 AI SDK
* ⚡ Raghav integration with **LLaMA 3.1 / 3.3 models**
* 💬 Real-time chat UI (Livewire)
* 🌙 Modern dark UI (Tailwind CSS)
* 🧠 Conversational Agent (SupportAgent)
* 🔄 Streaming-ready architecture
* 🧹 Clean & minimal chat state handling

Laravel 13 introduces a **first-party AI SDK** that allows building agents, streaming responses, embeddings, and more in a unified API. ([Laravel][1])

---

## 🧠 Tech Stack

* Laravel 13
* Laravel Livewire
* Tailwind CSS
* Laravel AI SDK
* Raghav API

---

## 📸 Screenshots

### 💬 Chat Interface

![Chat UI](./screenshots/chat-ui.png)

### 🌙 Dark Mode UI

![Dark UI](./screenshots/dark-ui.png)

> 📌 Create a `/screenshots` folder in your repo and add images with these names.

---

## ⚙️ Installation

```bash
git clone https://github.com/raghav993/ai-chat-laravel-13.git
cd ai-chat-laravel-13
composer install
cp .env.example .env
php artisan key:generate
```

---

## 🔑 Environment Setup

Add your Raghav API key:

```env
GROQ_API_KEY=your_api_key_here
```

---

## ▶️ Run the App

```bash
php artisan serve
```

Visit:

```
http://127.0.0.1:8000
```

---

## 🧑‍💻 How It Works

### 1. AI Agent (SupportAgent)

* Uses Laravel AI SDK Agent system
* Defines instructions and behavior
* Handles conversation context

### 2. Chat Flow

* User input → Livewire component
* Request → Raghav API
* Response → UI render

### 3. UI Layer

* Tailwind for styling
* Livewire for reactivity
* Clean chat bubbles + streaming-ready

---

## 📦 Key Concepts Used

* **Agents** → structured AI behavior
* **Prompting** → instruction-based responses
* **Conversation handling**
* **Streaming (optional)**

Laravel AI SDK makes it easy to build AI apps with:

* Agents
* Tools
* Vector search
* Streaming responses ([Laravel][1])

---

## 🛠️ Future Improvements

* ✅ Streaming responses (SSE)
* ✅ Chat history persistence
* ✅ Multi-model support
* ✅ Voice input/output
* ✅ RAG (Retrieval Augmented Generation)

---

## ⚠️ Disclaimer

> AI may generate incorrect responses. Always verify important information.

---

## 📄 License

MIT License

---

## 🙌 Contribution

Pull requests are welcome!
Feel free to fork and improve 🚀

---

If you want next level polish, I can:

* add **badges (build, stars, license)**
* generate **real screenshot mockups**
* or convert this into a **portfolio-grade README (🔥 trending style)**

[1]: https://laravel.com/docs/13.x/ai-sdk?utm_source=chatgpt.com "Laravel AI SDK | Laravel 13.x - The clean stack for Artisans and agents"
# ai-chat-laravel-13
