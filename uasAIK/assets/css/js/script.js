// Animasi untuk elemen
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk tombol
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 6px 12px rgba(0, 0, 0, 0.15)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Animasi untuk kartu level
    const levelCards = document.querySelectorAll('.level-card');
    levelCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Notifikasi XP
    if (window.location.search.includes('xp_earned=')) {
        const urlParams = new URLSearchParams(window.location.search);
        const xpEarned = urlParams.get('xp_earned');
        
        if (xpEarned) {
            showXpNotification(xpEarned);
        }
    }
    
    // Untuk halaman quiz.php - navigasi pertanyaan yang lebih baik
    if (document.querySelector('.quiz-screen')) {
        const questionSections = document.querySelectorAll('.question-section');
        let currentQuestion = 0;
        
        function showQuestion(index) {
            questionSections.forEach((section, i) => {
                if (i === index) {
                    section.style.display = 'block';
                    section.style.animation = 'fadeIn 0.5s ease';
                } else {
                    section.style.display = 'none';
                }
            });
            
            // Update progress bar
            const progress = ((index + 1) / questionSections.length) * 100;
            document.querySelector('.progress-fill').style.width = `${progress}%`;
            document.querySelector('.progress-text').textContent = `${index + 1}/${questionSections.length}`;
        }
        
        // Initialize progress bar
        if (questionSections.length > 0) {
            const progressContainer = document.createElement('div');
            progressContainer.className = 'progress-container';
            progressContainer.innerHTML = `
                <div class="progress-text">1/${questionSections.length}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: ${(1 / questionSections.length) * 100}%"></div>
                </div>
            `;
            document.querySelector('.quiz-screen').insertBefore(progressContainer, document.querySelector('#quizForm'));
        }
        
        document.querySelectorAll('.next-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const currentSection = questionSections[currentQuestion];
                const selectedOption = currentSection.querySelector('input[type="radio"]:checked');
                
                if (!selectedOption) {
                    alert('Silakan pilih jawaban terlebih dahulu!');
                    return;
                }
                
                if (currentQuestion < questionSections.length - 1) {
                    currentQuestion++;
                    showQuestion(currentQuestion);
                }
            });
        });
        
        document.querySelectorAll('.prev-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (currentQuestion > 0) {
                    currentQuestion--;
                    showQuestion(currentQuestion);
                }
            });
        });
        
        // Initialize first question
        showQuestion(0);
    }
});

function showXpNotification(xp) {
    const notification = document.createElement('div');
    notification.className = 'xp-notification';
    notification.innerHTML = `
        <div class="xp-notification-content">
            <i class="fas fa-star"></i>
            <span>+${xp} XP</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 500);
    }, 3000);
}