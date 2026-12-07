
document.addEventListener("DOMContentLoaded", function () {

    const mascot = document.querySelector(".contact-mascot");

    if (!mascot) {
        return;
    }

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                mascot.classList.add("is-visible");

                observer.unobserve(mascot);
            }

        });

    }, {
        threshold: 0.5
    });

    observer.observe(mascot);

});

document.addEventListener('DOMContentLoaded', () => {

    const slider = document.querySelector('.comingsoon');

    if (!slider) return;

    const track = slider.querySelector('.comingsoon-track');
    const slides = slider.querySelectorAll('.comingsoon-slide');
    const prev = slider.querySelector('.comingsoon-prev');
    const next = slider.querySelector('.comingsoon-next');
    const dotsContainer = slider.querySelector('.comingsoon-dots');
    const pause = slider.querySelector('.comingsoon-pause');

    let current = 0;
    let timer = null;
    let touchStartX = 0;

    let isPaused = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    // ドットを生成
    slides.forEach((slide, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';
        dot.setAttribute('aria-label', `企画${index + 1}を表示`);

        dot.addEventListener('click', () => {
            showSlide(index);
            startAutoSlide();
        });

        dotsContainer.appendChild(dot);

    });

    const dots = dotsContainer.querySelectorAll('button');

    // スライド表示
    function showSlide(index) {

        current = (index + slides.length) % slides.length;

        track.style.transform = `translateX(-${current * 100}%)`;

        slides.forEach((slide, i) => {
            slide.setAttribute('aria-hidden', String(i !== current));
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);

            if (i === current) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });

    }

    // 自動スライド
    function startAutoSlide() {

        clearInterval(timer);

        if (!isPaused) {
            timer = setInterval(() => {
                showSlide(current + 1);
            }, 5000);
        }

    }

    // 停止・再生ボタンの表示
    function updatePauseButton() {

        pause.textContent = isPaused ? '▶' : 'Ⅱ';

        pause.setAttribute(
            'aria-label',
            isPaused ? '自動スライドを再生' : '自動スライドを停止'
        );

    }

    // 左右の矢印
    prev.addEventListener('click', () => {
        showSlide(current - 1);
        startAutoSlide();
    });

    next.addEventListener('click', () => {
        showSlide(current + 1);
        startAutoSlide();
    });

    // 停止・再生
    pause.addEventListener('click', () => {
        isPaused = !isPaused;
        updatePauseButton();
        startAutoSlide();
    });

    // スマートフォンのスワイプ操作
    track.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].clientX;
    }, { passive: true });

    track.addEventListener('touchend', (e) => {

        const touchEndX = e.changedTouches[0].clientX;
        const distance = touchStartX - touchEndX;

        if (Math.abs(distance) > 50) {
            showSlide(current + (distance > 0 ? 1 : -1));
            startAutoSlide();
        }

    }, { passive: true });

    // 初期表示
    showSlide(0);
    updatePauseButton();
    startAutoSlide();

});
