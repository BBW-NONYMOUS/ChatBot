function appendMessage(container, text, className) {
	const message = document.createElement('div');
	message.className = className;
	message.textContent = text;
	container.appendChild(message);
	container.scrollTop = container.scrollHeight;
}

async function sendMessage() {
	const inputEl = document.getElementById('user-input');
	const chatBox = document.getElementById('chat-box');
	const userInput = inputEl.value.trim();

	if (userInput === '') {
		return;
	}

	appendMessage(chatBox, userInput, 'user-message');
	inputEl.value = '';

	try {
		const response = await fetch('./chatbot.php', {
			method: 'POST',
			headers: {'Content-Type': 'application/json'},
			body: JSON.stringify({message: userInput})
		});

		const rawBody = await response.text();
		let data = {};

		if (rawBody) {
			try {
				data = JSON.parse(rawBody);
			} catch (parseError) {
				throw new Error('Invalid server response.');
			}
		}

		if (!response.ok) {
			throw new Error(data.error || `Request failed with status ${response.status}`);
		}

		const botReply = data.response ?? data.error ?? 'Bot did not return a message.';
		appendMessage(chatBox, `Bot: ${botReply}`, 'bot-message');
	} catch (error) {
		appendMessage(chatBox, `Bot: ${error.message || 'Failed to fetch response.'}`, 'bot-message');
	}
}
