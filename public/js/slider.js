(function () {
    document.querySelectorAll('[data-slider]').forEach(function (root) {
        var track = root.querySelector('.slider-track');
        var slides = root.querySelectorAll('.slide');
        var dots = root.querySelectorAll('[data-dot]');
        var interval = parseInt(root.dataset.interval, 10) || 5000;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var index = 0, timer = null, startX = null;

        function show(i) {
            index = (i + slides.length) % slides.length;
            track.style.transform = 'translateX(-' + index * 100 + '%)';
            slides.forEach(function (s, n) { s.setAttribute('aria-hidden', n === index ? 'false' : 'true'); });
            dots.forEach(function (d, n) { d.classList.toggle('active', n === index); d.setAttribute('aria-current', n === index ? 'true' : 'false'); });
        }
        function play() { stop(); if (!reduce && slides.length > 1) timer = setInterval(function () { show(index + 1); }, interval); }
        function stop() { clearInterval(timer); timer = null; }

        root.querySelector('[data-prev]').addEventListener('click', function () { show(index - 1); play(); });
        root.querySelector('[data-next]').addEventListener('click', function () { show(index + 1); play(); });
        dots.forEach(function (d) { d.addEventListener('click', function () { show(parseInt(d.dataset.dot, 10)); play(); }); });
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', play);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', play);
        root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; stop(); }, { passive: true });
        root.addEventListener('touchend', function (e) {
            if (startX !== null) {
                var dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
            }
            startX = null; play();
        });
        show(0); play();
    });
})();
