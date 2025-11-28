# AI Chatbot with PHP, JavaScript & Google Gemini API

A lightweight AI chatbot that combines a PHP backend, vanilla JavaScript frontend, and the Google Gemini API. Users can send prompts from the browser and receive AI responses in real time.

## Features
- Browser-based chat interface with instant feedback
- Google Gemini API integration via a small PHP proxy
- Fetch API powered frontend with basic error handling
- Minimal HTML/CSS layout that is easy to restyle
- Works with any local PHP environment (XAMPP, WAMP, Laragon, etc.)

## Project Structure
- `index.php` – Chat UI entry point
- `script.js` – Frontend logic for sending/receiving messages
- `style.css` – Layout and visual styling
- `chatbot.php` – PHP endpoint that calls Google Gemini
- `README.md` – Project documentation

## Installation & Setup
1. Clone or download this repository into your local web server directory (e.g., `htdocs` for XAMPP).
2. Install and start a local PHP server environment.
3. Generate a Google Gemini API key from [AI Studio](https://aistudio.google.com/apikey).
4. Configure the key in `chatbot.php` (or load it from a `.env` file):
   ```php
   $api_key = 'your-api-key';
   ```
5. Open `http://localhost/AI-Chatbot-with-PHP-and-Gemini-API/index.php` in your browser.

## Usage
1. Type a message in the input field.
2. Click **Send** (or extend the script for Enter key support).
3. Wait for the AI response to appear in the chat window.

## License
This project is released under the MIT License. Contributions and stars are welcome!
