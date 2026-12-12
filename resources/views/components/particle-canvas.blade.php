@props(['mode' => 'public'])

<canvas id="alya-particle-canvas"
        data-mode="{{ $mode }}"
        class="fixed inset-0 w-full h-full pointer-events-none"
        style="z-index: 1;"
        aria-hidden="true"></canvas>
<div class="fixed inset-0 pointer-events-none"
     style="z-index: 2; background: radial-gradient(circle at center, rgba(253, 248, 246, 0.72) 0%, rgba(253, 248, 246, 0.25) 55%, rgba(253, 248, 246, 0) 100%);"
     aria-hidden="true"></div>

<script>
    (function () {
        const init = () => {
            const canvas = document.getElementById('alya-particle-canvas');
            if (!canvas || canvas.dataset.initialized === '1') {
                return;
            }
            canvas.dataset.initialized = '1';

            const ctx = canvas.getContext('2d');
            if (!ctx) {
                return;
            }

            const mode = canvas.dataset.mode === 'workspace' ? 'workspace' : 'public';
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const config = mode === 'workspace'
                ? {
                    desktopCount: 45,
                    mobileCount: 24,
                    threadCount: 5,
                    threadAlphaScale: 0.65,
                    particleAlphaScale: 0.65,
                    cursorRadius: 165,
                    speed: 0.16,
                    shadowBlur: 4,
                }
                : {
                    desktopCount: 80,
                    mobileCount: 40,
                    threadCount: 8,
                    threadAlphaScale: 1.0,
                    particleAlphaScale: 1.0,
                    cursorRadius: 200,
                    speed: 0.22,
                    shadowBlur: 5,
                };

            let width = 0;
            let height = 0;
            let time = 0;
            let particles = [];
            let threads = [];
            let coutureItems = [];
            let draggedParticle = null;

            const mouse = { x: null, y: null };
            const smoothMouse = { x: null, y: null };

            const createParticles = () => {
                const count = width < 768 ? config.mobileCount : config.desktopCount;
                particles = Array.from({ length: count }, (_, idx) => {
                    const mod = idx % 5;
                    const kind = mod === 0 || mod === 2 ? 'sparkle' : (mod === 1 ? 'pearl' : 'micro');
                    const isGold = kind === 'sparkle' && idx % 4 === 0;

                    return {
                        kind,
                        isGold,
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.35) * config.speed,
                        vy: -(Math.random() * 0.16 + 0.08) * (mode === 'workspace' ? 0.75 : 1),
                        size: kind === 'sparkle'
                            ? (Math.random() * 2.5 + 2.4)
                            : (kind === 'pearl' ? (Math.random() * 1.8 + 1.6) : (Math.random() * 1.1 + 0.9)),
                        angle: Math.random() * Math.PI * 2,
                        spin: (Math.random() - 0.5) * 0.01,
                        phase: Math.random() * Math.PI * 2,
                        shimmerSpeed: 0.014 + Math.random() * 0.016,
                    };
                });
            };

            const createThreads = () => {
                threads = Array.from({ length: config.threadCount }, (_, i) => ({
                    baseY: height * (0.10 + (i / Math.max(config.threadCount - 1, 1)) * 0.80),
                    amplitude: 20 + (i % 4) * 10,
                    frequency: 0.0028 + (i % 3) * 0.001,
                    speed: 0.0045 + i * 0.001,
                    phase: i * 1.2,
                    lineWidth: 1.0 + (i % 3) * 0.45,
                    isStitch: i === 1 || i === 5,
                }));
            };

            const createCoutureItems = () => {
                const itemCount = width < 768 ? 3 : 6;
                const types = ['scissors', 'ruler', 'tape'];
                coutureItems = Array.from({ length: itemCount }, (_, i) => {
                    const onLeft = i % 2 === 0;
                    const edgeX = onLeft
                        ? Math.random() * (width * 0.18) + 24
                        : width - (Math.random() * (width * 0.18) + 24);

                    return {
                        type: types[i % types.length],
                        x: edgeX,
                        y: height * (0.15 + (i / Math.max(itemCount - 1, 1)) * 0.72),
                        vy: -(0.06 + (i % 3) * 0.03),
                        angle: Math.random() * Math.PI * 2,
                        spin: (i % 2 === 0 ? 1 : -1) * 0.0018,
                        scale: width < 768 ? 0.8 : 1.05,
                        isGold: i % 3 === 1,
                    };
                });
            };

            const resize = () => {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;

                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                createParticles();
                createThreads();
                createCoutureItems();
            };

            const buildThreadGradient = (isStitch) => {
                const grad = ctx.createLinearGradient(0, 0, width, 0);
                const s = config.threadAlphaScale;

                if (isStitch) {
                    grad.addColorStop(0, `rgba(218, 175, 75, ${(0.28 * s).toFixed(3)})`);
                    grad.addColorStop(0.5, `rgba(197, 114, 139, ${(0.36 * s).toFixed(3)})`);
                    grad.addColorStop(1, `rgba(218, 175, 75, ${(0.28 * s).toFixed(3)})`);
                } else {
                    grad.addColorStop(0, `rgba(197, 114, 139, ${(0.34 * s).toFixed(3)})`);
                    grad.addColorStop(0.5, `rgba(176, 86, 114, ${(0.42 * s).toFixed(3)})`);
                    grad.addColorStop(1, `rgba(197, 114, 139, ${(0.34 * s).toFixed(3)})`);
                }

                return grad;
            };

            const drawThreads = () => {
                const step = width < 768 ? 26 : 20;

                for (const t of threads) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.setLineDash(t.isStitch ? [5, 7] : []);
                    ctx.strokeStyle = buildThreadGradient(t.isStitch);
                    ctx.lineWidth = t.lineWidth;

                    let prevX = 0;
                    let prevY = t.baseY;

                    for (let x = 0; x <= width + step; x += step) {
                        let y = t.baseY
                            + Math.sin(x * t.frequency + time * t.speed + t.phase) * t.amplitude
                            + Math.cos(x * t.frequency * 0.55 - time * t.speed * 0.75) * (t.amplitude * 0.35);

                        if (smoothMouse.x !== null && smoothMouse.y !== null) {
                            const dx = smoothMouse.x - x;
                            const dy = smoothMouse.y - y;
                            const dist = Math.hypot(dx, dy);
                            if (dist < config.cursorRadius) {
                                const pull = Math.pow(1 - dist / config.cursorRadius, 1.6);
                                y += dy * pull * 0.22;
                            }
                        }

                        if (x === 0) {
                            ctx.moveTo(x, y);
                        } else {
                            const midX = (prevX + x) / 2;
                            const midY = (prevY + y) / 2;
                            ctx.quadraticCurveTo(prevX, prevY, midX, midY);
                        }

                        prevX = x;
                        prevY = y;
                    }

                    ctx.lineTo(prevX, prevY);
                    ctx.stroke();
                    ctx.restore();
                }
            };

            const drawSparkle = (x, y, size, angle, fillStyle, glowColor) => {
                ctx.save();
                ctx.translate(x, y);
                ctx.rotate(angle);
                ctx.shadowBlur = config.shadowBlur;
                ctx.shadowColor = glowColor;
                ctx.beginPath();
                const inner = size * 0.27;
                for (let i = 0; i < 4; i++) {
                    const outerAngle = (i * Math.PI) / 2;
                    const innerAngle = outerAngle + Math.PI / 4;
                    const ox = Math.cos(outerAngle) * size;
                    const oy = Math.sin(outerAngle) * size;
                    const ix = Math.cos(innerAngle) * inner;
                    const iy = Math.sin(innerAngle) * inner;
                    if (i === 0) {
                        ctx.moveTo(ox, oy);
                    } else {
                        ctx.lineTo(ox, oy);
                    }
                    ctx.lineTo(ix, iy);
                }
                ctx.closePath();
                ctx.fillStyle = fillStyle;
                ctx.fill();
                ctx.restore();
            };

            const drawParticles = () => {
                for (const p of particles) {
                    if (p === draggedParticle && mouse.x !== null && mouse.y !== null) {
                        p.x = mouse.x;
                        p.y = mouse.y;
                    } else if (!prefersReducedMotion) {
                        p.x += p.vx;
                        p.y += p.vy;
                        p.angle += p.spin;
                        p.phase += p.shimmerSpeed;

                        if (p.y < -14) {
                            p.y = height + 14;
                            p.x = Math.random() * width;
                        }
                        if (p.x < -14) {
                            p.x = width + 14;
                        } else if (p.x > width + 14) {
                            p.x = -14;
                        }
                    }

                    const twinkle = 0.68 + 0.32 * Math.sin(p.phase);
                    let cursorBoost = 0;
                    if (smoothMouse.x !== null && smoothMouse.y !== null) {
                        const dist = Math.hypot(smoothMouse.x - p.x, smoothMouse.y - p.y);
                        if (dist < config.cursorRadius) {
                            cursorBoost = (1 - dist / config.cursorRadius) * 0.25;
                        }
                    }

                    const drawSize = p === draggedParticle ? p.size * 1.45 : p.size;

                    if (p.kind === 'sparkle') {
                        const baseAlpha = p.isGold ? 0.72 : 0.78;
                        const alpha = Math.min((baseAlpha * twinkle + cursorBoost) * config.particleAlphaScale, 0.92);
                        const color = p.isGold
                            ? `rgba(218, 175, 75, ${alpha.toFixed(3)})`
                            : `rgba(197, 114, 139, ${alpha.toFixed(3)})`;
                        const glow = p.isGold ? 'rgba(218, 175, 75, 0.45)' : 'rgba(197, 114, 139, 0.45)';
                        drawSparkle(p.x, p.y, drawSize, p.angle, color, glow);
                    } else if (p.kind === 'pearl') {
                        const alpha = Math.min((0.68 * twinkle + cursorBoost) * config.particleAlphaScale, 0.88);
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, drawSize, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(226, 150, 172, ${alpha.toFixed(3)})`;
                        ctx.fill();
                    } else {
                        const alpha = Math.min((0.58 * twinkle + cursorBoost) * config.particleAlphaScale, 0.82);
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, drawSize, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(197, 114, 139, ${alpha.toFixed(3)})`;
                        ctx.fill();
                    }
                }
            };

            const drawCoutureItems = () => {
                const baseAlpha = mode === 'workspace' ? 0.13 : 0.21;

                for (const item of coutureItems) {
                    if (!prefersReducedMotion) {
                        item.y += item.vy;
                        item.angle += item.spin;
                        if (item.y < -40) {
                            item.y = height + 40;
                        }
                    }

                    ctx.save();
                    ctx.translate(item.x, item.y);
                    ctx.rotate(item.angle);
                    ctx.scale(item.scale, item.scale);
                    ctx.strokeStyle = item.isGold
                        ? `rgba(218, 175, 75, ${baseAlpha})`
                        : `rgba(197, 114, 139, ${baseAlpha})`;
                    ctx.lineWidth = 1.15;

                    if (item.type === 'scissors') {
                        ctx.beginPath();
                        ctx.arc(-10, 10, 5, 0, Math.PI * 2);
                        ctx.moveTo(-6, 6);
                        ctx.lineTo(14, -12);
                        ctx.stroke();

                        ctx.beginPath();
                        ctx.arc(10, 10, 5, 0, Math.PI * 2);
                        ctx.moveTo(6, 6);
                        ctx.lineTo(-14, -12);
                        ctx.stroke();
                    } else if (item.type === 'ruler') {
                        ctx.beginPath();
                        ctx.moveTo(-18, 12);
                        ctx.bezierCurveTo(-16, -10, 2, -16, 18, -6);
                        ctx.bezierCurveTo(8, 2, -4, 6, -18, 12);
                        ctx.stroke();
                    } else {
                        ctx.beginPath();
                        ctx.moveTo(-22, 0);
                        ctx.quadraticCurveTo(-8, -10, 0, 0);
                        ctx.quadraticCurveTo(10, 10, 22, 0);
                        ctx.stroke();
                        for (let tick = -16; tick <= 16; tick += 8) {
                            ctx.beginPath();
                            ctx.moveTo(tick, -3);
                            ctx.lineTo(tick, 3);
                            ctx.stroke();
                        }
                    }

                    ctx.restore();
                }
            };

            const loop = () => {
                if (mouse.x !== null && mouse.y !== null) {
                    if (smoothMouse.x === null) {
                        smoothMouse.x = mouse.x;
                        smoothMouse.y = mouse.y;
                    } else {
                        smoothMouse.x += (mouse.x - smoothMouse.x) * 0.08;
                        smoothMouse.y += (mouse.y - smoothMouse.y) * 0.08;
                    }
                } else {
                    smoothMouse.x = null;
                    smoothMouse.y = null;
                }

                ctx.clearRect(0, 0, width, height);
                drawThreads();
                drawCoutureItems();
                drawParticles();

                if (!prefersReducedMotion) {
                    time += 1;
                    window.requestAnimationFrame(loop);
                }
            };

            window.addEventListener('resize', resize, { passive: true });

            window.addEventListener('pointerdown', (event) => {
                if (event.target instanceof Element && event.target.closest('a, button, input, select, textarea, label')) {
                    return;
                }

                const x = event.clientX;
                const y = event.clientY;
                let closest = null;
                let closestDist = 36;

                for (const p of particles) {
                    const dist = Math.hypot(p.x - x, p.y - y);
                    if (dist < closestDist) {
                        closest = p;
                        closestDist = dist;
                    }
                }

                if (closest) {
                    draggedParticle = closest;
                    mouse.x = x;
                    mouse.y = y;
                }
            }, { passive: true });

            window.addEventListener('pointermove', (event) => {
                mouse.x = event.clientX;
                mouse.y = event.clientY;
            }, { passive: true });

            window.addEventListener('pointerup', () => {
                draggedParticle = null;
            }, { passive: true });

            window.addEventListener('mouseout', () => {
                if (draggedParticle === null) {
                    mouse.x = null;
                    mouse.y = null;
                }
            }, { passive: true });

            resize();
            loop();
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
</script>
