(function() {
    'use strict';

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    function init() {
        var wrappers = document.querySelectorAll('.solar-system-widget-wrapper');
        wrappers.forEach(function(wrapper) {
            drawBackground(wrapper.querySelector('.stars-container'));
            initContainer(wrapper.querySelector('.solar-system-widget-container'));
        });
    }

    function initContainer(container) {
        if (!container) return;

        var planets = container.querySelectorAll('.planet');
        var sun = container.querySelector('.sun');
        var tooltip = container.querySelector('.solar-system-tooltip');

        if (!tooltip) return;

        // ツールチップ設定
        planets.forEach(function(planet) {
            var orbit = planet.closest('.orbit');
            planet.addEventListener('mouseover', function() {
                tooltip.textContent = planet.dataset.label;
                tooltip.style.display = 'block';
                if (orbit) {
                    orbit.style.borderColor = 'rgba(255,255,255,0.9)';
                    orbit.style.borderWidth = '2px';
                }
            });
            planet.addEventListener('mousemove', function(e) {
                tooltip.style.left = (e.clientX + 15) + 'px';
                tooltip.style.top = (e.clientY + 15) + 'px';
            });
            planet.addEventListener('mouseout', function() {
                tooltip.style.display = 'none';
                if (orbit) {
                    orbit.style.borderColor = '';
                    orbit.style.borderWidth = '';
                }
            });
        });

        if (sun) {
            sun.addEventListener('mouseover', function() {
                tooltip.textContent = sun.dataset.label || '太陽';
                tooltip.style.display = 'block';
            });
            sun.addEventListener('mousemove', function(e) {
                tooltip.style.left = (e.clientX + 15) + 'px';
                tooltip.style.top = (e.clientY + 15) + 'px';
            });
            sun.addEventListener('mouseout', function() {
                tooltip.style.display = 'none';
            });
        }

        // 惑星データ（日）
        var planetData = {
            'mercury': { period: 87.97 },
            'venus':   { period: 224.70 },
            'earth':   { period: 365.25 },
            'mars':    { period: 686.98 },
            'jupiter': { period: 4332.59 },
            'saturn':  { period: 10759.22 },
            'uranus':  { period: 30688.5 },
            'neptune': { period: 60182 }
        };

        var epoch = new Date('2000-01-01T12:00:00Z');
        var now = new Date();
        var daysSinceEpoch = (now - epoch) / (1000 * 60 * 60 * 24);

        for (var planetName in planetData) {
            var data = planetData[planetName];
            var orbitElement = container.querySelector('.orbit[data-planet="' + planetName + '"]');
            if (!orbitElement) continue;

            var duration = data.period * 86400; // 1日=86400秒
            var orbitalProgress = (daysSinceEpoch % data.period) / data.period;
            var delay = -orbitalProgress * duration;

            orbitElement.style.animationDuration = duration + 's';
            orbitElement.style.animationDelay = delay + 's';
        }
    }

    // --- 背景描画 ---
    function drawBackground(parent) {
        if (!parent) return;

        var canvas = document.createElement('canvas');
        canvas.className = 'stars-canvas';
        parent.appendChild(canvas);

        var ctx = canvas.getContext('2d');
        var width, height, stars = [];
        var animId = null;

        function initStars() {
            var rect = parent.parentElement.getBoundingClientRect();
            width = Math.max(Math.floor(rect.width), 1);
            height = Math.max(Math.floor(rect.height), 1);
            canvas.width = width;
            canvas.height = height;
            stars = [];
            var count = Math.min(600, Math.max(80, Math.floor(width * height / 800)));
            for (var i = 0; i < count; i++) {
                stars.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: Math.random() * 0.8,
                    alpha: 0.05 + Math.random() * 0.4,
                    dAlpha: (Math.random() * 0.006 - 0.003)
                });
            }
        }

        function animate() {
            ctx.fillStyle = "black";
            ctx.fillRect(0, 0, width, height);
            stars.forEach(function(star) {
                ctx.globalAlpha = star.alpha;
                ctx.beginPath();
                ctx.arc(star.x, star.y, star.r, 0, Math.PI * 2);
                ctx.fillStyle = "#c8c8d0";
                ctx.fill();
                star.alpha += star.dAlpha;
                if (star.alpha <= 0.05 || star.alpha >= 0.45) star.dAlpha *= -1;
            });
            animId = requestAnimationFrame(animate);
        }

        initStars();
        animate();

        // 画面外ではアニメーションを停止してリソースを節約
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        if (!animId) animate();
                    } else {
                        if (animId) {
                            cancelAnimationFrame(animId);
                            animId = null;
                        }
                    }
                });
            });
            observer.observe(parent.parentElement);
        }

        window.addEventListener('resize', initStars);
    }
})();
