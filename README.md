# 🍽️ Dishcovery

**Dishcovery** is a web app that generates recipes with AI, letting you discover new dishes and save the ones you like.

## 🚀 Features

- ✨ AI Recipe Generation
- 💾 Save Your Favourite Recipes
- 📚 Saved Recipes Page
- 📖 Individual Recipe Pages
- 🏠 Introductory Home Page

## 🛠️ Tech Stack

- **Frontend:** HTML, SCSS, JavaScript
- **Backend:** PHP (Laravel)
- **Database:** MySQL
- **AI:** Groq API

## 🧰 Installation

1. **Clone the repository:**

   ```bash
   git clone https://github.com/PaulosMpou/Dishcovery-Web-Application.git
   cd Dishcovery-Web-Application
   ```

2. **Install dependencies:**

   ```bash
   composer install
   npm install
   ```

3. **Set up the environment:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure `.env`:** create an empty MySQL database, then add its details and your Groq API key.

5. **Run the migrations:**

   ```bash
   php artisan migrate
   ```

6. **Start the app** (in two terminals):

   ```bash
   npm run dev
   ```

   ```bash
   php artisan serve
   ```
