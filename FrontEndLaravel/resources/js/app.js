import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    /* =========================================================
       1. SIDEBAR DRAWER & MOBILE NAV (KEYBOARD + ESCAPE + ARIA)
       ========================================================= */
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    const isSidebarOpen = () => mobileSidebar && !mobileSidebar.classList.contains('-translate-x-full');

    const setSidebarState = (open) => {
        if (!mobileSidebar || !sidebarBackdrop) {
            return;
        }

        if (open) {
            mobileSidebar.classList.remove('-translate-x-full');
            mobileSidebar.setAttribute('aria-hidden', 'false');
            sidebarBackdrop.classList.remove('opacity-0', 'pointer-events-none');
            sidebarToggle?.setAttribute('aria-expanded', 'true');
        } else {
            mobileSidebar.classList.add('-translate-x-full');
            mobileSidebar.setAttribute('aria-hidden', 'true');
            sidebarBackdrop.classList.add('opacity-0', 'pointer-events-none');
            sidebarToggle?.setAttribute('aria-expanded', 'false');
        }
    };

    sidebarToggle?.addEventListener('click', () => {
        setSidebarState(!isSidebarOpen());
    });

    sidebarBackdrop?.addEventListener('click', () => {
        setSidebarState(false);
        sidebarToggle?.focus();
    });

    mobileMenuToggle?.addEventListener('click', () => {
        if (!mobileMenu) return;
        const willOpen = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !willOpen);
        mobileMenuToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    mobileMenu?.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenuToggle?.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (isSidebarOpen()) {
                setSidebarState(false);
                sidebarToggle?.focus();
            }
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                mobileMenuToggle?.setAttribute('aria-expanded', 'false');
                mobileMenuToggle?.focus();
            }
        }
    });

    /* =========================================================
       2. STAGGERED CARD SCROLL REVEAL (DESIGN.MD: 60ms stagger)
       ========================================================= */
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const revealItems = Array.from(document.querySelectorAll('.kn-reveal'));

    if (revealItems.length > 0) {
        if (prefersReducedMotion.matches || !('IntersectionObserver' in window)) {
            revealItems.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { rootMargin: '0px 0px -40px 0px', threshold: 0.08 }
            );

            revealItems.forEach((el, idx) => {
                const groupDelay = (idx % 6) * 60;
                el.style.transitionDelay = `${groupDelay}ms`;
                observer.observe(el);
            });
        }
    }

    /* =========================================================
       3. NEURAL NETWORK BACKGROUND CANVAS (60FPS + PAUSE + A11Y)
       ========================================================= */
    const canvas = document.getElementById('knNeuralCanvas');
    const motionToggle = document.getElementById('neuralMotionToggle');
    const motionLabel = document.getElementById('neuralMotionLabel');

    if (canvas && canvas.getContext) {
        const ctx = canvas.getContext('2d');
        let width = 0;
        let height = 0;
        let dpr = Math.min(window.devicePixelRatio || 1, 2);
        let nodes = [];
        let pulses = [];
        let rafId = null;

        let userPaused = false;
        try {
            userPaused = window.localStorage.getItem('kn_neural_paused') === '1';
        } catch (_) {
            userPaused = false;
        }

        const isPaused = () => userPaused || prefersReducedMotion.matches;

        const updateToggleUi = () => {
            if (!motionToggle) return;
            const paused = isPaused();
            motionToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
            motionToggle.setAttribute(
                'aria-label',
                paused
                    ? 'Putar animasi jaringan neural latar belakang'
                    : 'Jeda animasi jaringan neural latar belakang'
            );
            if (motionLabel) {
                motionLabel.textContent = paused ? 'Neural dijeda' : 'Neural aktif';
            }
        };

        const buildNodes = () => {
            const area = width * height;
            const count = Math.max(18, Math.min(46, Math.floor(area / 34000)));
            nodes = Array.from({ length: count }, (_, index) => ({
                x: ((index * 137.5) % Math.max(width, 320)),
                y: ((index * 241.3) % Math.max(height, 320)),
                vx: (((index % 7) - 3) || 1) * 0.09,
                vy: (((index % 5) - 2) || -1) * 0.08,
                radius: 1.6 + (index % 3) * 0.7,
                hue: index % 4 === 0 ? 'cyan' : 'green',
            }));
            pulses = [];
        };

        const resize = () => {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = Math.floor(width * dpr);
            canvas.height = Math.floor(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            buildNodes();
            drawFrame(false);
        };

        const drawFrame = (advance) => {
            ctx.clearRect(0, 0, width, height);

            const maxDist = Math.min(195, Math.max(130, width * 0.14));

            if (advance) {
                for (const node of nodes) {
                    node.x += node.vx;
                    node.y += node.vy;

                    if (node.x < -20) node.x = width + 20;
                    if (node.x > width + 20) node.x = -20;
                    if (node.y < -20) node.y = height + 20;
                    if (node.y > height + 20) node.y = -20;
                }
            }

            // Synaptic connections
            for (let i = 0; i < nodes.length; i += 1) {
                const a = nodes[i];
                for (let j = i + 1; j < nodes.length; j += 1) {
                    const b = nodes[j];
                    const dx = b.x - a.x;
                    const dy = b.y - a.y;
                    const dist = Math.hypot(dx, dy);

                    if (dist < maxDist) {
                        const alpha = (1 - dist / maxDist) * 0.16;
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.strokeStyle =
                            (i + j) % 3 === 0
                                ? `rgba(0, 227, 253, ${alpha.toFixed(3)})`
                                : `rgba(57, 255, 20, ${alpha.toFixed(3)})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();

                        if (advance && pulses.length < 6 && Math.random() < 0.0007) {
                            pulses.push({ a, b, t: 0, speed: 0.008 + Math.random() * 0.008 });
                        }
                    }
                }
            }

            // Travelling synaptic pulses
            if (advance) {
                pulses = pulses.filter((pulse) => {
                    pulse.t += pulse.speed;
                    if (pulse.t >= 1) return false;
                    const px = pulse.a.x + (pulse.b.x - pulse.a.x) * pulse.t;
                    const py = pulse.a.y + (pulse.b.y - pulse.a.y) * pulse.t;
                    ctx.beginPath();
                    ctx.arc(px, py, 2.2, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(0, 227, 253, 0.36)';
                    ctx.fill();
                    return true;
                });
            }

            // Neural nodes
            for (const node of nodes) {
                ctx.beginPath();
                ctx.arc(node.x, node.y, node.radius, 0, Math.PI * 2);
                ctx.fillStyle =
                    node.hue === 'cyan'
                        ? 'rgba(0, 227, 253, 0.30)'
                        : 'rgba(57, 255, 20, 0.32)';
                ctx.fill();
            }
        };

        const loop = () => {
            if (isPaused()) {
                rafId = null;
                drawFrame(false);
                return;
            }
            drawFrame(true);
            rafId = window.requestAnimationFrame(loop);
        };

        const syncPlayback = () => {
            updateToggleUi();
            if (rafId) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
            if (!isPaused()) {
                rafId = window.requestAnimationFrame(loop);
            } else {
                drawFrame(false);
            }
        };

        resize();
        syncPlayback();

        window.addEventListener('resize', resize, { passive: true });
        prefersReducedMotion.addEventListener?.('change', syncPlayback);

        motionToggle?.addEventListener('click', () => {
            userPaused = !userPaused;
            try {
                window.localStorage.setItem('kn_neural_paused', userPaused ? '1' : '0');
            } catch (_) {
                // Ignore storage restriction
            }
            syncPlayback();
        });
    }
});
