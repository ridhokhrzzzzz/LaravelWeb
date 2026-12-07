/**
 * Lightweight Interactive Particle Constellation
 * Renders rose-pink thread-like connections and sequin-like particles on a non-blocking canvas.
 * Supports gentle cursor repulsion and click-and-drag particle manipulation.
 */
function initParticleConstellation(canvas) {
    const ctx = canvas.getContext('2d');
    if (!ctx) {
        return;
    }

    const intensity = canvas.dataset.intensity === 'subtle' ? 'subtle' : 'normal';
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const particleAlpha = intensity === 'subtle' ? 0.25 : 0.45;
    const lineAlphaMax = intensity === 'subtle' ? 0.16 : 0.28;

    let width = 0;
    let height = 0;
    let particles = [];
    let animationFrameId = null;
    let draggedParticle = null;

    const mouse = {
        x: null,
        y: null,
        radius: intensity === 'subtle' ? 95 : 130,
    };

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;

        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const isMobile = width < 768;
        const targetCount = intensity === 'subtle'
            ? (isMobile ? 18 : 30)
            : (isMobile ? 28 : 52);

        particles = Array.from({ length: targetCount }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * (intensity === 'subtle' ? 0.25 : 0.38),
            vy: (Math.random() - 0.5) * (intensity === 'subtle' ? 0.25 : 0.38),
            radius: Math.random() * 0.75 + 1.0, // 2px - 3.5px diameter
        }));
    };

    const drawFrame = () => {
        ctx.clearRect(0, 0, width, height);
        const maxDist = width < 768 ? 105 : 135;

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];

            if (p === draggedParticle && mouse.x !== null && mouse.y !== null) {
                p.x = mouse.x;
                p.y = mouse.y;
            } else if (!prefersReducedMotion) {
                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0 || p.x > width) {
                    p.vx *= -1;
                }
                if (p.y < 0 || p.y > height) {
                    p.vy *= -1;
                }

                if (draggedParticle === null && mouse.x !== null && mouse.y !== null) {
                    const dx = mouse.x - p.x;
                    const dy = mouse.y - p.y;
                    const dist = Math.hypot(dx, dy);
                    if (dist > 0 && dist < mouse.radius) {
                        const force = (mouse.radius - dist) / mouse.radius;
                        p.x -= (dx / dist) * force * 0.7;
                        p.y -= (dy / dist) * force * 0.7;
                    }
                }
            }

            ctx.beginPath();
            ctx.arc(p.x, p.y, p === draggedParticle ? p.radius * 1.45 : p.radius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(197, 114, 139, ${p === draggedParticle ? Math.min(particleAlpha + 0.35, 0.9) : particleAlpha})`;
            ctx.fill();

            for (let j = i + 1; j < particles.length; j++) {
                const p2 = particles[j];
                const dx = p.x - p2.x;
                const dy = p.y - p2.y;
                const dist = Math.hypot(dx, dy);

                if (dist < maxDist) {
                    const alpha = (1 - dist / maxDist) * lineAlphaMax;
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.strokeStyle = `rgba(197, 114, 139, ${alpha.toFixed(3)})`;
                    ctx.lineWidth = (p === draggedParticle || p2 === draggedParticle) ? 1.3 : 0.9;
                    ctx.stroke();
                }
            }
        }
    };

    const loop = () => {
        drawFrame();
        if (!prefersReducedMotion) {
            animationFrameId = window.requestAnimationFrame(loop);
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
    if (animationFrameId !== null) {
        window.cancelAnimationFrame(animationFrameId);
    }
    loop();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('canvas[data-particle-constellation]').forEach(initParticleConstellation);
});
