// Fungsi untuk memuat pesan dari server
function loadMessages() {
    fetch('get_messages.php')
        .then(response => response.json())
        .then(messages => {
            const chatContainer = document.querySelector('.chat-messages');
            
            // Kosongkan container chat (kecuali jika ingin menambahkan pesan baru saja)
            // chatContainer.innerHTML = '';
            
            // Simpan scroll position sebelum update
            const wasScrolledToBottom = isScrolledToBottom();
            const prevScrollHeight = chatContainer.scrollHeight;
            
            // Update messages
            messages.forEach(message => {
                // Cek apakah pesan sudah ada di DOM
                const existingMessage = document.querySelector(`.message[data-id="${message.id}"]`);
                if (!existingMessage) {
                    const messageElement = createMessageElement(message);
                    chatContainer.appendChild(messageElement);
                }
            });
            
            // Pertahankan scroll position
            if (wasScrolledToBottom) {
                scrollToBottom();
            } else {
                const newScrollHeight = chatContainer.scrollHeight;
                chatContainer.scrollTop += (newScrollHeight - prevScrollHeight);
            }
        })
        .catch(error => console.error('Error loading messages:', error));
}

// Fungsi untuk membuat elemen pesan
function createMessageElement(message) {
    const showEncrypted = new URLSearchParams(window.location.search).get('encrypted') === '1';
    const dekripsi = caesarDecrypt(message.pesan);
    const displayText = showEncrypted ? message.pesan : dekripsi;
    const infoText = ""; // Kosongkan info text
    
    const isCurrentUser = message.user_id == document.body.dataset.userId;
    const positionClass = isCurrentUser ? 'right' : 'left';
    
    const messageElement = document.createElement('div');
    messageElement.className = `message ${positionClass}`;
    messageElement.dataset.id = message.id;
    messageElement.innerHTML = `
        <div class="message-header">
            <span class="sender-name">${escapeHtml(message.pengirim)}</span>
            <span class="message-time">${message.waktu}</span>
        </div>
        <div class="message-content">${escapeHtml(displayText)}</div>
        <div class="message-footer">${escapeHtml(infoText)}</div>
    `;
    
    return messageElement;
}

// Fungsi untuk memeriksa apakah scroll berada di paling bawah
function isScrolledToBottom() {
    const chatContainer = document.querySelector('.chat-messages');
    return chatContainer.scrollHeight - chatContainer.clientHeight <= chatContainer.scrollTop + 1;
}

// Fungsi untuk scroll ke bawah
function scrollToBottom() {
    const chatContainer = document.querySelector('.chat-messages');
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Fungsi untuk mengirim pesan
function sendMessage(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Tampilkan pesan secara lokal sebelum dikirim ke server (optimistic UI)
    const tempMessage = {
        id: 'temp-' + Date.now(),
        user_id: document.body.dataset.userId,
        pengirim: formData.get('pengirim'),
        pesan: formData.get('pesan'),
        waktu: new Date().toLocaleTimeString()
    };
    
    const messageElement = createMessageElement(tempMessage);
    document.querySelector('.chat-messages').appendChild(messageElement);
    scrollToBottom();
    
    // Reset form
    form.querySelector('[name="pesan"]').value = '';
    
    // Kirim ke server
    fetch('proses_kirim.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to send message');
        }
        return response.text();
    })
    .then(() => {
        // Hapus pesan sementara
        document.querySelector(`.message[data-id="${tempMessage.id}"]`).remove();
        // Muat ulang pesan dari server
        loadMessages();
    })
    .catch(error => {
        console.error('Error sending message:', error);
        // Tampilkan pesan error
        const messageElement = document.querySelector(`.message[data-id="${tempMessage.id}"]`);
        messageElement.classList.add('error');
        messageElement.querySelector('.message-footer').textContent = 'Gagal mengirim pesan';
    });
}

// Fungsi dekripsi Caesar (sama dengan PHP)
function caesarDecrypt(encrypted, shift = 3) {
    let decrypted = '';
    for (let i = 0; i < encrypted.length; i++) {
        let charCode = encrypted.charCodeAt(i);
        if (charCode >= 65 && charCode <= 90) {
            decrypted += String.fromCharCode(((charCode - 65 - shift + 26) % 26) + 65);
        } else if (charCode >= 97 && charCode <= 122) {
            decrypted += String.fromCharCode(((charCode - 97 - shift + 26) % 26) + 97);
        } else {
            decrypted += encrypted.charAt(i);
        }
    }
    return decrypted;
}

// Fungsi untuk escape HTML
function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Fungsi untuk toggle tampilan enkripsi
function setupToggleButtons() {
    document.querySelectorAll('.toggle-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = this.href;
        });
    });
}

// Inisialisasi
document.addEventListener('DOMContentLoaded', function() {
    // Set user ID dari PHP ke dataset body
    document.body.dataset.userId = '<?= $_SESSION["user_id"] ?? 0 ?>';
    
    // Setup form submission
    const messageForm = document.querySelector('.message-form');
    if (messageForm) {
        messageForm.addEventListener('submit', sendMessage);
    }
    
    // Setup toggle buttons
    setupToggleButtons();
    
    // Muat pesan pertama kali
    loadMessages();
    
    // Polling untuk pembaruan pesan
    setInterval(loadMessages, 3000); // Update setiap 3 detik
    
    // Scroll ke bawah saat pertama kali dimuat
    scrollToBottom();
});