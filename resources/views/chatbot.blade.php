<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chatbot Kepuasan Pelanggan</title>
    <style>
        body {
            background-color: #f4f4f9;
        }

        .chat-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 80vh;
            /* Menggunakan persentase viewport height */
        }

        .chat-header {
            background-color: #0d6efd;
            color: white;
            padding: 1rem;
            text-align: center;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .messages {
            flex-grow: 1;
            padding: 1rem;
            overflow-y: auto;
            background-color: #f9f9fc;
        }

        .message {
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-end;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.bot {
            justify-content: flex-start;
        }

        .message-bubble {
            max-width: 75%;
            padding: 0.75rem 1rem;
            border-radius: 1.25rem;
            word-wrap: break-word;
        }

        .message.user .message-bubble {
            background-color: #0d6efd;
            color: white;
        }

        .message.bot .message-bubble {
            background-color: #e9ecef;
            color: #212529;
        }

        .input-group {
            padding: 1rem;
            background-color: #ffffff;
            border-top: 1px solid #dee2e6;
        }

        #message-input {
            border-radius: 20px;
            padding-left: 1rem;
        }

        #send-button {
            border-radius: 20px;
        }

        /* Styling untuk pesan AI */
        .message-container.ai {
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            margin-bottom: 15px;
        }

        .message.ai {
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            margin-bottom: 15px;
        }

        .ai-icon {
            font-size: 20px;
            margin-right: 10px;
        }

        .message-bubble {
            background-color: #f0f0f0;
            padding: 10px 15px;
            border-radius: 20px;
            max-width: 70%;
            word-wrap: break-word;
        }
    </style>
</head>

<body>

    @extends('layout.navbar')

    <div class="d-flex justify-content-center align-items-center mt-2">
        <div class="chat-container">
            <div class="chat-header">
                <h4>Chatbot Kepuasan Pelanggan</h3>
            </div>
            <div class="messages" id="chat-box">
                <div class="message bot">
                    <div class="message-bubble">Hallo!<br>Silahkan tanya nama konsumen untuk mengetahui tingkat
                        kepuasannya.</div>
                </div>
            </div>
            <form id="chat-form" class="input-group">
                <input type="text" id="message-input" class="form-control" placeholder="Ketik pesan Anda...">
                <button type="submit" id="send-button" class="btn btn-primary">Kirim</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const chatBox = document.getElementById('chat-box');

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const userMessage = messageInput.value.trim();
            if (userMessage === '') {
                return;
            }

            // Tampilkan pesan pengguna
            displayMessage(userMessage, 'user');

            // Kirim pesan ke backend
            fetch('/chat/send-message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: userMessage
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.response) {
                        // Perbaikan: Ganti 'bot' menjadi 'ai'
                        displayMessage(data.response, 'ai');
                    } else {
                        // Perbaikan: Ganti 'bot' menjadi 'ai'
                        displayMessage('Maaf, terjadi kesalahan.', 'ai');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Perbaikan: Ganti 'bot' menjadi 'ai'
                    displayMessage('Maaf, terjadi kesalahan.', 'ai');
                });

            messageInput.value = '';
        });


        function displayMessage(message, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message', sender);

            // Cek apakah pengirimnya adalah AI (sekarang cocok dengan logika fetch)
            if (sender === 'ai') {
                const iconDiv = document.createElement('div');
                iconDiv.classList.add('ai-icon');
                iconDiv.textContent = '🤖';
                messageDiv.appendChild(iconDiv);
            }

            const bubbleDiv = document.createElement('div');
            bubbleDiv.classList.add('message-bubble');
            bubbleDiv.textContent = message;

            messageDiv.appendChild(bubbleDiv);
            chatBox.appendChild(messageDiv);
            chatBox.scrollTop = chatBox.scrollHeight;
        }
        // function displayMessage(message, sender) {
        //     const messageDiv = document.createElement('div');
        //     messageDiv.classList.add('message', sender);
        //     const bubbleDiv = document.createElement('div');
        //     bubbleDiv.classList.add('message-bubble');
        //     bubbleDiv.textContent = message;
        //     messageDiv.appendChild(bubbleDiv);
        //     chatBox.appendChild(messageDiv);
        //     chatBox.scrollTop = chatBox.scrollHeight;
        // }
    </script>
</body>

</html>
