document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    if(menuToggle) {
        menuToggle.addEventListener('click', () => navLinks.classList.toggle('active'));
    }

    // 2. Dark/Light Mode
    const themeToggleBtn = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme') || 'dark';
    
    if (currentTheme === 'light') {
        document.body.setAttribute('data-theme', 'light');
        if(themeToggleBtn) themeToggleBtn.textContent = '🌙 Dark Mode';
    } else {
        document.body.removeAttribute('data-theme');
        if(themeToggleBtn) themeToggleBtn.textContent = '☀️ Light Mode';
    }

    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            if (document.body.getAttribute('data-theme') === 'light') {
                document.body.removeAttribute('data-theme');
                localStorage.setItem('theme', 'dark');
                themeToggleBtn.textContent = '☀️ Light Mode';
            } else {
                document.body.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
                themeToggleBtn.textContent = '🌙 Dark Mode';
            }
        });
    }

    // ==========================================
    // 3. TAMBAHKAN BAGIAN INI AGAR TOMBOL FILTER BERFUNGSI
    // ==========================================
    const filterBtns = document.querySelectorAll('.filter-btn');
    const serviceCards = document.querySelectorAll('.service-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Hapus class 'active' dari semua tombol, lalu pasang ke tombol yang diklik
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            serviceCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                if (filterValue === 'all' || cardCategory === filterValue) {
                    card.style.display = 'flex'; // Tampilkan kartu
                } else {
                    card.style.display = 'none'; // Sembunyikan kartu
                }
            });
        });
    });
    // ==========================================

    // 4. Kalkulator Estimasi Biaya
    const calcForm = document.getElementById('calcForm');
    const totalEstimate = document.getElementById('totalEstimate');
    if (calcForm && totalEstimate) {
        calcForm.addEventListener('change', () => {
            let total = 0;
            calcForm.querySelectorAll('input[type="checkbox"]:checked').forEach(cb => total += parseInt(cb.value));
            totalEstimate.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        });
    }

    // 5. Autoselect Service dari Tombol Kartu
    window.selectService = function(serviceName) {
        const selectElem = document.getElementById('layanan');
        if (selectElem) {
            selectElem.value = serviceName;
            document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
        }
    };

    // 6. Submit Booking Form & Redirect Otomatis ke Invoice (Kode aslimu)
    const bookingForm = document.getElementById('bookingForm');
    const successModal = document.getElementById('successModal');
    const successMessage = document.getElementById('successMessage');

    if (bookingForm) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(bookingForm);

            try {
                const response = await fetch('process-booking.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === 'success') {
                    successMessage.textContent = result.message;
                    successModal.style.display = 'flex';
                    bookingForm.reset();

                    // Pengalihan otomatis ke halaman bukti pendaftaran setelah 2.5 detik
                    setTimeout(() => {
                        window.location.href = `invoice.php?id=${result.booking_id}`;
                    }, 2500);
                } else {
                    alert(result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan koneksi.');
            }
        });
    }

    // 7. Cek Status Realtime
    const trackForm = document.getElementById('trackForm');
    const trackResult = document.getElementById('trackResult');
    if (trackForm) {
        trackForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const hp = document.getElementById('trackHp').value;
            const formData = new FormData();
            formData.append('hp', hp);

            try {
                const response = await fetch('check-status.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                trackResult.style.display = 'block';
                if (result.status === 'success') {
                    trackResult.innerHTML = `<strong>Kendaraan:</strong> ${result.data.kendaraan}<br><strong>Layanan:</strong> ${result.data.layanan}<br><strong>Tanggal:</strong> ${result.data.tanggal}<br><strong>Status Pengerjaan:</strong> <span style="color: var(--primary); font-weight: bold;">${result.data.status}</span>`;
                } else {
                    trackResult.innerHTML = `<span style="color: #f87171;">${result.message}</span>`;
                }
            } catch (err) {
                trackResult.style.display = 'block';
                trackResult.textContent = 'Gagal melacak data.';
            }
        });
    }
});