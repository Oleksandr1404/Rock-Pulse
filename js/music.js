document.addEventListener('DOMContentLoaded', () => {
    // Знаходимо всі кнопки Play
    const playButtons = document.querySelectorAll('.play-btn');

    playButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Знаходимо аудіо-елемент, який знаходиться в тому ж блоці track-item
            const audio = this.closest('.track-item').querySelector('audio');

            // Зупиняємо всі інші пісні, якщо вони грають (щоб не було каші)
            document.querySelectorAll('audio').forEach(otherAudio => {
                if (otherAudio !== audio) {
                    otherAudio.pause();
                    otherAudio.currentTime = 0; // Скидаємо на початок
                    // Міняємо значок іншої кнопки назад на Play
                    otherAudio.closest('.track-item').querySelector('.play-btn').textContent = '▶';
                }
            });

            // Логіка Play/Pause
            if (audio.paused) {
                audio.play();
                this.textContent = '⏸'; // Міняємо значок на паузу
            } else {
                audio.pause();
                this.textContent = '▶'; // Міняємо назад на play
            }
        });
    });
});

// Твоя функція для сердечок (залишаємо її нижче)
function saveTrack(trackId) {
    const btn = event.target;
    btn.classList.toggle('active');
    
    if (btn.classList.contains('active')) {
        console.log("Додано до бази трек №" + trackId);
    }
}