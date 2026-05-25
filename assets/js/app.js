document.addEventListener('DOMContentLoaded', function() {

    var mobileMenuBtn = document.getElementById('mobileMenuBtn');
    var mobileMenuClose = document.getElementById('mobileMenuClose');
    var mobileMenu = document.getElementById('mobileMenu');
    var overlay = document.getElementById('overlay');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.add('active');
            if (overlay) overlay.classList.add('active');
        });
    }
    if (mobileMenuClose && mobileMenu) {
        mobileMenuClose.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', function() {
            if (mobileMenu) mobileMenu.classList.remove('active');
            overlay.classList.remove('active');
        });
    }

    var faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(function(q) {
        q.addEventListener('click', function() {
            var answer = this.nextElementSibling;
            var isActive = this.classList.contains('active');
            faqQuestions.forEach(function(item) {
                item.classList.remove('active');
                item.nextElementSibling.classList.remove('active');
            });
            if (!isActive) {
                this.classList.add('active');
                answer.classList.add('active');
            }
        });
    });

    var slides = document.querySelectorAll('.slide');
    var dots = document.querySelectorAll('.dot');
    var thumbs = document.querySelectorAll('.thumbnail');
    var prevBtn = document.querySelector('.slider-prev');
    var nextBtn = document.querySelector('.slider-next');
    var currentSlide = 0;

    function showSlide(index) {
        slides.forEach(function(s) { s.classList.remove('active'); });
        dots.forEach(function(d) { d.classList.remove('active'); });
        thumbs.forEach(function(t) { t.classList.remove('active'); });
        if (slides[index]) slides[index].classList.add('active');
        if (dots[index]) dots[index].classList.add('active');
        if (thumbs[index]) thumbs[index].classList.add('active');
        currentSlide = index;
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            var next = currentSlide - 1;
            if (next < 0) next = slides.length - 1;
            showSlide(next);
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            var next = currentSlide + 1;
            if (next >= slides.length) next = 0;
            showSlide(next);
        });
    }
    dots.forEach(function(dot) {
        dot.addEventListener('click', function() {
            showSlide(parseInt(this.getAttribute('data-slide')));
        });
    });
    thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            showSlide(parseInt(this.getAttribute('data-slide')));
        });
    });

    setInterval(function() {
        var next = currentSlide + 1;
        if (next >= slides.length) next = 0;
        showSlide(next);
    }, 5000);

    var form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(form);
            var messageDiv = document.getElementById('formMessage');
            if (!messageDiv) {
                messageDiv = document.createElement('div');
                messageDiv.id = 'formMessage';
                form.parentNode.insertBefore(messageDiv, form);
            }
            messageDiv.innerHTML = '<p style="color:#2563eb;">Отправка...</p>';

            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/8/index.php?url=/api/application', true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.onload = function() {
                try {
                    var result = JSON.parse(xhr.responseText);
                    if (result.errors) {
                        var html = '<ul style="color:red;">';
                        for (var f in result.errors) html += '<li>' + result.errors[f] + '</li>';
                        html += '</ul>';
                        messageDiv.innerHTML = html;
                    } else if (result.success) {
                        messageDiv.innerHTML = '<p style="color:green;">Заявка отправлена!</p>' +
                            '<p><strong>Логин:</strong> ' + result.username + '</p>' +
                            '<p><strong>Пароль:</strong> ' + result.password + '</p>' +
                            '<p><a href="/8/login.php">Войти</a></p>';
                        form.reset();
                    } else {
                        messageDiv.innerHTML = '<p style="color:red;">' + (result.error || 'Ошибка') + '</p>';
                    }
                } catch(e) {
                    messageDiv.innerHTML = '<p style="color:red;">Ошибка ответа сервера.</p>';
                }
            };
            xhr.onerror = function() {
                messageDiv.innerHTML = '<p style="color:red;">Ошибка сети.</p>';
            };
            xhr.send(formData);
        });
    }
});