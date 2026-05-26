// ============================================
// KORLEGE TECHNICAL INSTITUTE - Advanced Script
// ============================================

// ============ 1. DARK MODE TOGGLE ============
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const isDarkMode = localStorage.getItem('darkMode') === 'enabled';
    
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
        if (darkModeToggle) darkModeToggle.checked = true;
    }
    
    if (darkModeToggle) {
        darkModeToggle.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', this.checked ? 'enabled' : 'disabled');
        });
    }
});

// Dark mode styles
const darkModeStyles = `
    body.dark-mode {
        background-color: #1a1a1a;
        color: #e0e0e0;
    }
    
    body.dark-mode .container {
        background-color: #2d2d2d;
    }
    
    body.dark-mode nav {
        background-color: #1a1a1a;
    }
    
    body.dark-mode section {
        background-color: #2d2d2d;
        color: #e0e0e0;
    }
    
    body.dark-mode .course-card,
    body.dark-mode .gallery-item,
    body.dark-mode .contact-form {
        background-color: #3a3a3a;
        color: #e0e0e0;
    }
    
    body.dark-mode h2,
    body.dark-mode h3,
    body.dark-mode h4,
    body.dark-mode label {
        color: #e0e0e0;
    }
    
    body.dark-mode input,
    body.dark-mode textarea,
    body.dark-mode select {
        background-color: #3a3a3a;
        color: #e0e0e0;
        border-color: #555;
    }
    
    body.dark-mode footer {
        background-color: #1a1a1a;
    }
`;

// Inject dark mode styles
const styleElement = document.createElement('style');
styleElement.textContent = darkModeStyles;
document.head.appendChild(styleElement);

// ============ 2. FORM VALIDATION (ENHANCED) ============
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.contact-form form');
    
    if (contactForm) {
        // Real-time validation
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const courseInput = document.getElementById('course');
        const messageInput = document.getElementById('message');
        
        if (nameInput) nameInput.addEventListener('blur', validateName);
        if (emailInput) emailInput.addEventListener('blur', validateEmail);
        if (phoneInput) phoneInput.addEventListener('blur', validatePhone);
        if (messageInput) messageInput.addEventListener('blur', validateMessage);
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = nameInput ? nameInput.value.trim() : '';
            const email = emailInput ? emailInput.value.trim() : '';
            const phone = phoneInput ? phoneInput.value.trim() : '';
            const course = courseInput ? courseInput.value : '';
            const message = messageInput ? messageInput.value.trim() : '';
            
            let isValid = true;
            
            if (!name || !isValidName(name)) {
                showAlert('Please enter a valid name (at least 2 characters)', 'error');
                isValid = false;
            } else if (!email || !isValidEmail(email)) {
                showAlert('Please enter a valid email address', 'error');
                isValid = false;
            } else if (phone && !isValidPhone(phone)) {
                showAlert('Please enter a valid phone number', 'error');
                isValid = false;
            } else if (!course) {
                showAlert('Please select a course', 'error');
                isValid = false;
            } else if (!message || message.length < 10) {
                showAlert('Message must be at least 10 characters long', 'error');
                isValid = false;
            }
            
            if (isValid) {
                showAlert('Thank you! We will contact you soon.', 'success');
                showNotification('Form submitted successfully!', 'success');
                contactForm.reset();
            }
        });
    }
});

function validateName() {
    const nameInput = document.getElementById('name');
    if (nameInput && nameInput.value.trim().length < 2) {
        nameInput.style.borderColor = '#e74c3c';
    } else if (nameInput) {
        nameInput.style.borderColor = '#2ecc71';
    }
}

function validateEmail() {
    const emailInput = document.getElementById('email');
    if (emailInput && !isValidEmail(emailInput.value)) {
        emailInput.style.borderColor = '#e74c3c';
    } else if (emailInput) {
        emailInput.style.borderColor = '#2ecc71';
    }
}

function validatePhone() {
    const phoneInput = document.getElementById('phone');
    if (phoneInput && phoneInput.value && !isValidPhone(phoneInput.value)) {
        phoneInput.style.borderColor = '#e74c3c';
    } else if (phoneInput) {
        phoneInput.style.borderColor = '#2ecc71';
    }
}

function validateMessage() {
    const messageInput = document.getElementById('message');
    if (messageInput && messageInput.value.trim().length < 10) {
        messageInput.style.borderColor = '#e74c3c';
    } else if (messageInput) {
        messageInput.style.borderColor = '#2ecc71';
    }
}

function isValidName(name) {
    return name.length >= 2 && /^[a-zA-Z\s]+$/.test(name);
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
    return /^[\d\s\-\+\(\)]+$/.test(phone) && phone.replace(/\D/g, '').length >= 10;
}

// ============ 3. INTERACTIVE NAVIGATION (ENHANCED) ============
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    window.addEventListener('scroll', updateActiveNav);
});

function updateActiveNav() {
    const navLinks = document.querySelectorAll('nav a');
    const sections = document.querySelectorAll('section[id]');
    
    let currentSection = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (window.pageYOffset >= sectionTop - 200) {
            currentSection = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href');
        if (href === `#${currentSection}`) {
            link.classList.add('active');
        }
    });
}

// ============ 4. SEARCH FUNCTIONALITY ============
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const courses = document.querySelectorAll('.course-card');
            
            courses.forEach(course => {
                const text = course.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    course.style.display = 'block';
                    course.style.animation = 'fadeIn 0.3s ease';
                } else {
                    course.style.display = 'none';
                }
            });
        });
    }
});

// ============ 5. IMAGE CAROUSEL ============
let carouselIndex = 0;

function showCarousel(index) {
    const slides = document.querySelectorAll('.carousel-slide');
    
    if (index >= slides.length) carouselIndex = 0;
    if (index < 0) carouselIndex = slides.length - 1;
    
    slides.forEach(slide => slide.style.display = 'none');
    if (slides[carouselIndex]) {
        slides[carouselIndex].style.display = 'block';
    }
}

function nextSlide() {
    carouselIndex++;
    showCarousel(carouselIndex);
}

function prevSlide() {
    carouselIndex--;
    showCarousel(carouselIndex);
}

document.addEventListener('DOMContentLoaded', function() {
    showCarousel(carouselIndex);
    
    // Auto-advance carousel every 5 seconds
    setInterval(nextSlide, 5000);
});

// ============ 6. DYNAMIC TIMETABLE ============
const timetableData = {
    monday: [
        { time: '9:00 AM - 10:30 AM', course: 'Building & Construction', room: 'Lab 1' },
        { time: '10:30 AM - 12:00 PM', course: 'Electrical Engineering', room: 'Lab 2' },
        { time: '1:00 PM - 2:30 PM', course: 'Fashion & Design', room: 'Studio A' },
        { time: '2:30 PM - 4:00 PM', course: 'Welding & Fabrication', room: 'Workshop' }
    ],
    tuesday: [
        { time: '9:00 AM - 10:30 AM', course: 'Mechanical Engineering', room: 'Lab 3' },
        { time: '10:30 AM - 12:00 PM', course: 'Automobile Engineering', room: 'Lab 4' },
        { time: '1:00 PM - 2:30 PM', course: 'Catering & Hospitality', room: 'Kitchen' },
        { time: '2:30 PM - 4:00 PM', course: 'Fashion & Design', room: 'Studio B' }
    ],
    wednesday: [
        { time: '9:00 AM - 10:30 AM', course: 'Electrical Engineering', room: 'Lab 2' },
        { time: '10:30 AM - 12:00 PM', course: 'Building & Construction', room: 'Lab 1' },
        { time: '1:00 PM - 2:30 PM', course: 'Mechanical Engineering', room: 'Lab 3' },
        { time: '2:30 PM - 4:00 PM', course: 'Automobile Engineering', room: 'Lab 4' }
    ],
    thursday: [
        { time: '9:00 AM - 10:30 AM', course: 'Welding & Fabrication', room: 'Workshop' },
        { time: '10:30 AM - 12:00 PM', course: 'Catering & Hospitality', room: 'Kitchen' },
        { time: '1:00 PM - 2:30 PM', course: 'Fashion & Design', room: 'Studio A' },
        { time: '2:30 PM - 4:00 PM', course: 'Building & Construction', room: 'Lab 1' }
    ],
    friday: [
        { time: '9:00 AM - 10:30 AM', course: 'Automobile Engineering', room: 'Lab 4' },
        { time: '10:30 AM - 12:00 PM', course: 'Electrical Engineering', room: 'Lab 2' },
        { time: '1:00 PM - 2:30 PM', course: 'Welding & Fabrication', room: 'Workshop' },
        { time: '2:30 PM - 4:00 PM', course: 'Mechanical Engineering', room: 'Lab 3' }
    ]
};

function displayTimetable(day) {
    const timetableContainer = document.getElementById('timetableContent');
    
    if (!timetableContainer) return;
    
    const classes = timetableData[day] || [];
    let html = `<h3>${day.charAt(0).toUpperCase() + day.slice(1)}'s Timetable</h3>`;
    
    if (classes.length === 0) {
        html += '<p>No classes scheduled</p>';
    } else {
        html += '<div class="timetable-grid">';
        classes.forEach(cls => {
            html += `
                <div class="timetable-item">
                    <div class="timetable-time">${cls.time}</div>
                    <div class="timetable-course">${cls.course}</div>
                    <div class="timetable-room">Room: ${cls.room}</div>
                </div>
            `;
        });
        html += '</div>';
    }
    
    timetableContainer.innerHTML = html;
}

document.addEventListener('DOMContentLoaded', function() {
    const timetableButtons = document.querySelectorAll('.timetable-btn');
    
    if (timetableButtons.length > 0) {
        displayTimetable('monday');
        
        timetableButtons.forEach(button => {
            button.addEventListener('click', function() {
                const day = this.dataset.day;
                timetableButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                displayTimetable(day);
            });
        });
    }
});

// ============ 7. ANNOUNCEMENT STICKER ============
document.addEventListener('DOMContentLoaded', function() {
    const announcements = [
        '📢 New courses available! Enroll now',
        '🎉 Scholarship applications open this month',
        '⏰ Campus event on Saturday at 2 PM',
        '📚 Library extended hours during exams'
    ];
    
    const announcementSticker = document.getElementById('announcementSticker');
    
    if (announcementSticker && announcements.length > 0) {
        let currentIndex = 0;
        
        function updateAnnouncement() {
            announcementSticker.textContent = announcements[currentIndex];
            currentIndex = (currentIndex + 1) % announcements.length;
        }
        
        updateAnnouncement();
        setInterval(updateAnnouncement, 5000);
    }
});

// ============ 8. INTERACTIVE CALENDAR ============
function generateCalendar() {
    const calendarContainer = document.getElementById('calendarContainer');
    
    if (!calendarContainer) return;
    
    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();
    
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const prevLastDay = new Date(year, month, 0).getDate();
    
    const daysArray = [];
    
    // Previous month days
    for (let i = firstDay.getDay() - 1; i >= 0; i--) {
        daysArray.push({ day: prevLastDay - i, isCurrentMonth: false });
    }
    
    // Current month days
    for (let i = 1; i <= lastDay.getDate(); i++) {
        daysArray.push({ day: i, isCurrentMonth: true });
    }
    
    // Next month days
    const remainingDays = 42 - daysArray.length;
    for (let i = 1; i <= remainingDays; i++) {
        daysArray.push({ day: i, isCurrentMonth: false });
    }
    
    let html = `<h3>${firstDay.toLocaleString('default', { month: 'long', year: 'numeric' })}</h3>`;
    html += '<div class="calendar-weekdays"><div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div></div>';
    html += '<div class="calendar-days">';
    
    daysArray.forEach(dayObj => {
        const isToday = dayObj.isCurrentMonth && dayObj.day === now.getDate();
        html += `<div class="calendar-day ${dayObj.isCurrentMonth ? 'current-month' : 'other-month'} ${isToday ? 'today' : ''}">${dayObj.day}</div>`;
    });
    
    html += '</div>';
    calendarContainer.innerHTML = html;
}

document.addEventListener('DOMContentLoaded', function() {
    generateCalendar();
});

// ============ 9. NOTIFICATIONS ============
const notificationQueue = [];

function showNotification(message, type = 'info') {
    notificationQueue.push({ message, type });
    displayNotification();
}

function displayNotification() {
    if (notificationQueue.length === 0) return;
    
    const { message, type } = notificationQueue.shift();
    
    const notificationDiv = document.createElement('div');
    notificationDiv.className = `notification notification-${type}`;
    notificationDiv.textContent = message;
    
    notificationDiv.style.cssText = `
        position: fixed;
        bottom: 20px;
        left: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        z-index: 999;
        animation: slideUp 0.3s ease-in-out;
        ${type === 'success' ? 'background-color: #2ecc71;' : type === 'error' ? 'background-color: #e74c3c;' : 'background-color: #3498db;'}
    `;
    
    const style = document.createElement('style');
    if (!document.querySelector('style[data-notification]')) {
        style.setAttribute('data-notification', 'true');
        style.textContent = `
            @keyframes slideUp {
                from {
                    transform: translateY(100px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notificationDiv);
    
    setTimeout(() => {
        notificationDiv.style.animation = 'slideUp 0.3s ease-in-out reverse';
        setTimeout(() => {
            notificationDiv.remove();
            displayNotification();
        }, 300);
    }, 4000);
}

// ============ 10. ALERT/TOAST NOTIFICATIONS ============
function showAlert(message, type) {
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        animation: slideIn 0.3s ease-in-out;
        ${type === 'success' ? 'background-color: #2ecc71;' : 'background-color: #e74c3c;'}
    `;
    
    const style = document.createElement('style');
    if (!document.querySelector('style[data-alert]')) {
        style.setAttribute('data-alert', 'true');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideIn 0.3s ease-in-out reverse';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

// ============ 11. SCROLL ANIMATIONS ============
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'all 0.6s ease';
        observer.observe(section);
    });
});

// ============ 12. INTERACTIVE COURSE CARDS ============
document.addEventListener('DOMContentLoaded', function() {
    const courseCards = document.querySelectorAll('.course-card');
    
    courseCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.15)';
            this.style.transition = 'all 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 5px rgba(0, 0, 0, 0.1)';
        });
    });
});

// ============ 13. PERFORMANCE MONITORING ============
document.addEventListener('DOMContentLoaded', function() {
    const loadTime = window.performance.timing.loadEventEnd - window.performance.timing.navigationStart;
    console.log(`✓ Page loaded in ${loadTime}ms`);
    console.log('✓ All features initialized successfully');
});
