// resources/js/invitation.js

// Inisialisasi Lucide Icons
lucide.createIcons();

// Konfigurasi Gemini API
const apiKey = "AIzaSyBfk8A9OMnfLQEDKAp-RwWI_nguPxlOI8g"; // Ganti dengan API key Anda
const GEMINI_API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`;

// Utility Functions
async function fetchWithBackoff(url, options, maxRetries = 5) {
    for (let i = 0; i < maxRetries; i++) {
        try {
            const response = await fetch(url, options);
            if (response.ok) {
                return response;
            } else if (response.status === 429) {
                const delay = Math.pow(2, i) * 1000 + Math.random() * 1000;
                console.log(`Rate limit exceeded. Retrying in ${delay / 1000}s...`);
                await new Promise(resolve => setTimeout(resolve, delay));
                continue;
            } else {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        } catch (error) {
            if (i === maxRetries - 1) throw error;
            const delay = Math.pow(2, i) * 1000 + Math.random() * 1000;
            console.log(`Fetch error. Retrying in ${delay / 1000}s...`);
            await new Promise(resolve => setTimeout(resolve, delay));
        }
    }
}

// Main Invitation Logic
document.addEventListener('DOMContentLoaded', function() {
    // 1. Cover & Music Logic
    const coverOverlay = document.getElementById('cover-overlay');
    const mainContent = document.getElementById('main-content');
    const openBtn = document.getElementById('open-invitation-btn');
    const music = document.getElementById('background-music');
    const musicToggle = document.getElementById('music-toggle');
    const musicIcon = document.getElementById('music-icon');
    let isPlaying = false;

    openBtn.addEventListener('click', () => {
        coverOverlay.style.opacity = '0';
        setTimeout(() => {
            coverOverlay.classList.add('hidden');
            mainContent.classList.remove('hidden');
            
            music.play().then(() => {
                isPlaying = true;
                musicIcon.setAttribute('data-lucide', 'volume-2');
                lucide.createIcons();
            }).catch(error => {
                console.error("Autoplay gagal:", error);
            });
            
            checkFadeIns();
            window.addEventListener('scroll', checkFadeIns);
        }, 1000);
    });

    // 2. Music Toggle
    musicToggle.addEventListener('click', () => {
        if (isPlaying) {
            music.pause();
            musicIcon.setAttribute('data-lucide', 'volume-x');
        } else {
            music.play();
            musicIcon.setAttribute('data-lucide', 'volume-2');
        }
        lucide.createIcons();
        isPlaying = !isPlaying;
    });

    // 3. Countdown Timer
    const eventDate = new Date("March 11, 2026 11:00:00").getTime();

    const countdownFunction = setInterval(() => {
        const now = new Date().getTime();
        const distance = eventDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        const format = (num) => String(num).padStart(2, '0');

        document.getElementById("days").innerHTML = format(days);
        document.getElementById("hours").innerHTML = format(hours);
        document.getElementById("minutes").innerHTML = format(minutes);
        document.getElementById("seconds").innerHTML = format(seconds);

        if (distance < 0) {
            clearInterval(countdownFunction);
            document.getElementById("countdown").innerHTML = "<p class='text-2xl text-secondary-color'>Acara Sedang Berlangsung!</p>";
        }
    }, 1000);

    // 4. Fade In Animation
    const fadeElements = document.querySelectorAll('.fade-in-up');

    function checkFadeIns() {
        fadeElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (elementTop < windowHeight * 0.8) {
                element.classList.add('show');
            }
        });
    }

    // 5. RSVP Form Submission
    const rsvpForm = document.getElementById('rsvp-form');
    const responseMessage = document.getElementById('response-message');

    rsvpForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-rsvp-btn');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.innerHTML = '<div class="spinner"></div> Mengirim...';
        submitBtn.disabled = true;

        try {
            const formData = new FormData(this);
            
            const response = await fetch('/rsvp', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                responseMessage.className = 'mt-4 text-center text-green-400';
                responseMessage.textContent = result.message;
                responseMessage.classList.remove('hidden');
                rsvpForm.reset();
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    responseMessage.classList.add('hidden');
                }, 5000);
            }
        } catch (error) {
            console.error('Error:', error);
            responseMessage.className = 'mt-4 text-center text-red-400';
            responseMessage.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
            responseMessage.classList.remove('hidden');
        } finally {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });

    // 6. Gemini AI Integration
    const generateBtn = document.getElementById('generate-ucapan-btn');
    const messageTextarea = document.getElementById('message');
    const geminiLoading = document.getElementById('gemini-loading');
    const geminiButtonText = document.getElementById('gemini-button-text');

    generateBtn.addEventListener('click', generateUcapan);

    async function generateUcapan() {
        geminiLoading.classList.remove('hidden');
        geminiButtonText.textContent = 'Membuat...';
        generateBtn.disabled = true;

        const userQuery = `Buatkan ucapan selamat yang hangat, formal, dan penuh doa untuk acara Walimatul Khitan (sunatan) seorang anak bernama Fauzan. Batasi hanya 3 sampai 4 kalimat.`;
        const systemPrompt = `Anda adalah seorang kerabat yang ramah dan bijaksana yang bertugas membuat ucapan selamat untuk acara Khitanan. Ucapan harus sopan, menghormati tradisi, dan menyampaikan doa terbaik bagi masa depan anak.`;

        const payload = {
            contents: [{ parts: [{ text: userQuery }] }],
            systemInstruction: {
                parts: [{ text: systemPrompt }]
            },
            config: {
                temperature: 0.8,
                maxOutputTokens: 200,
            }
        };

        try {
            const response = await fetchWithBackoff(GEMINI_API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            
            const result = await response.json();
            const generatedText = result.candidates?.[0]?.content?.parts?.[0]?.text;

            if (generatedText) {
                let cleanText = generatedText.trim();
                if (cleanText.startsWith('"') && cleanText.endsWith('"')) {
                    cleanText = cleanText.substring(1, cleanText.length - 1);
                }
                messageTextarea.value = cleanText;
            } else {
                messageTextarea.value = "Maaf, gagal membuat ucapan. Silakan coba lagi atau tulis manual.";
            }

        } catch (error) {
            console.error("Error saat memanggil Gemini API:", error);
            messageTextarea.value = "Terjadi kesalahan koneksi. Silakan coba lagi.";
        } finally {
            geminiLoading.classList.add('hidden');
            geminiButtonText.textContent = '✨ Ide Ucapan Otomatis';
            generateBtn.disabled = false;
        }
    }
});