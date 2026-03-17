# Discord Profile LookUp 🔍✨

A modern, fullstack web application to effortlessly search and view high-resolution Discord Avatars and Profiles using simple User IDs.

![Discord Profile LookUp App Showcase](screenshots/preview.png)
![Discord Profile LookUp App Showcase](screenshots/preview1.png)

## 🌟 Features
- **Glassmorphism UI**: Beautiful, dark neon-themed aesthetic powered by Tailwind CSS.
- **High-Res Avatars**: Fetch and preview full 4096px HD Avatars (supports both static `.png` and animated `.gif`).
- **One-Click Download**: Integrated feature to easily download user avatars directly to your device.
- **Secure Architecture**: Strictly separated Frontend (Vue 3 SPA) and Backend API (Laravel 11). The Bot Token is never exposed to the client.
- **Real-Time Validations**: Handles 404 errors, invalid IDs, and missing user avatars gracefully.

---

## 🏗️ Architecture Stack
The project is built fully separated to avoid server port-conflicts, maximizing scalability:
- **Backend (`/backend`)**: Laravel 11.x, acts as the secure proxy fetching data from the Discord v10 API via the `Http` facade.
- **Frontend (`/frontend`)**: Vue 3 (Composition API) + Vite + Tailwind CSS.

---

## 🚀 Getting Started (Installation)

### 1. Clone the Repository
```bash
git clone https://github.com/AnandaGalangSaputra/discord-profile-lookup.git
cd discord-profile-lookup
```

### 2. Backend Setup (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```
**CRITICAL**: Open the `backend/.env` file and append your Discord application bot token at the very bottom:
```env
DISCORD_BOT_TOKEN=your_bot_token_here
```
Run the local backend server (Starts at `http://localhost:8000`):
```bash
php artisan serve
```

### 3. Frontend Setup (Vue 3)
Open a new terminal session.
```bash
cd frontend
npm install
```
Start the local development server (Starts at `http://localhost:5173`):
```bash
npm run dev
```

### 4. Use the Application
Open `http://localhost:5173` in your web browser. 
Enter any valid Discord User ID (e.g., `123456789012345678`) to test it out!

---

## 📝 License
This project is open-source and available under the MIT License.
