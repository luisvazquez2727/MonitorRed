// bg.js - Red futurista tipo "neuronas" (más nodos + colores calientes/fríos)
// Reemplaza tu bg.js completo por este.

(() => {
  const canvas = document.getElementById("bg");
  if (!canvas) return;

  const ctx = canvas.getContext("2d", { alpha: true });

  let w = 0, h = 0, dpr = 1;
  function resize() {
    dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
    w = canvas.clientWidth;
    h = canvas.clientHeight;
    canvas.width = Math.floor(w * dpr);
    canvas.height = Math.floor(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }

  // Ajusta aquí si quieres todavía más:
  const cfg = {
    density: 0.00012,   // nodos por pixel (sube para más)
    maxNodes: 170,      // límite de seguridad
    maxSpeed: 0.55,
    linkDist: 165,      // distancia para unir nodos (sube para más conexiones)
    lineWidth: 1.15,
    nodeMin: 1.3,
    nodeMax: 2.8,
    mouseDist: 170,
    mouseForce: 0.010
  };

  const mouse = { x: -9999, y: -9999, active: false };
  function setMouseFromEvent(e) {
    const r = canvas.getBoundingClientRect();
    mouse.x = e.clientX - r.left;
    mouse.y = e.clientY - r.top;
    mouse.active = true;
  }
  window.addEventListener("mousemove", setMouseFromEvent);
  window.addEventListener("pointermove", setMouseFromEvent);
  window.addEventListener("mouseleave", () => {
    mouse.active = false;
    mouse.x = -9999; mouse.y = -9999;
  });

  function rand(min, max) { return min + Math.random() * (max - min); }

  let particles = [];
  function calcNodeCount() {
    const n = Math.floor(w * h * cfg.density);
    return Math.max(70, Math.min(cfg.maxNodes, n));
  }

  function init() {
    const count = calcNodeCount();
    particles = Array.from({ length: count }, () => ({
      x: rand(0, w),
      y: rand(0, h),
      vx: rand(-cfg.maxSpeed, cfg.maxSpeed),
      vy: rand(-cfg.maxSpeed, cfg.maxSpeed),
      r: rand(cfg.nodeMin, cfg.nodeMax),
      seed: Math.random() * 1000 // para variar el brillo de cada “neurona”
    }));
  }

  // Color helper: HSL con ciclo (caliente <-> frío)
  function hsl(h, s, l, a = 1) {
    return `hsla(${h}, ${s}%, ${l}%, ${a})`;
  }

  let start = performance.now();

  function step(t) {
    const time = (t - start) * 0.001; // segundos

    // Ciclo de color: 0..1
    const cycle = (Math.sin(time * 0.45) + 1) * 0.5; // cambia lento
    // Mezcla de hue: caliente (~18) a frío (~205)
    const hue = 18 + (205 - 18) * cycle;
    const hue2 = (hue + 40) % 360;

    ctx.clearRect(0, 0, w, h);

    // Glow general (fondo)
    const g1 = ctx.createRadialGradient(
      w * 0.25, h * 0.25, 10,
      w * 0.25, h * 0.25, Math.max(w, h)
    );
    g1.addColorStop(0, hsl(hue, 90, 55, 0.12));
    g1.addColorStop(0.45, hsl(hue2, 90, 55, 0.07));
    g1.addColorStop(1, "rgba(0,0,0,0)");
    ctx.fillStyle = g1;
    ctx.fillRect(0, 0, w, h);

    // Update partículas
    for (const p of particles) {
      // “burbujas” suaves
      p.vx += Math.sin(time * 0.35 + p.seed) * 0.0007;
      p.vy += Math.cos(time * 0.33 + p.seed) * 0.0007;

      // interacción con mouse (repulsión suave)
      if (mouse.active) {
        const dx = mouse.x - p.x;
        const dy = mouse.y - p.y;
        const dist = Math.hypot(dx, dy);
        if (dist < cfg.mouseDist) {
          const f = (1 - dist / cfg.mouseDist) * cfg.mouseForce;
          p.vx -= dx * f;
          p.vy -= dy * f;
        }
      }

      // clamp speed
      const sp = Math.hypot(p.vx, p.vy);
      if (sp > cfg.maxSpeed) {
        p.vx = (p.vx / sp) * cfg.maxSpeed;
        p.vy = (p.vy / sp) * cfg.maxSpeed;
      }

      p.x += p.vx;
      p.y += p.vy;

      // wrap
      if (p.x < -20) p.x = w + 20;
      if (p.x > w + 20) p.x = -20;
      if (p.y < -20) p.y = h + 20;
      if (p.y > h + 20) p.y = -20;
    }

    // Conexiones
    ctx.lineWidth = cfg.lineWidth;
    for (let i = 0; i < particles.length; i++) {
      const a = particles[i];
      for (let j = i + 1; j < particles.length; j++) {
        const b = particles[j];
        const dx = a.x - b.x;
        const dy = a.y - b.y;
        const dist = Math.hypot(dx, dy);
        if (dist < cfg.linkDist) {
          const t01 = 1 - dist / cfg.linkDist;
          const alpha = 0.18 * t01;
          const hLink = hue + (t01 * 35);
          ctx.strokeStyle = hsl(hLink, 95, 60, alpha);
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.stroke();
        }
      }
    }

    // Nodos (neuronas)
    for (const p of particles) {
      const pulse = (Math.sin(time * 2.2 + p.seed) + 1) * 0.5;
      const r = p.r + pulse * 0.6;

      ctx.beginPath();
      ctx.shadowBlur = 16 + pulse * 10;
      ctx.shadowColor = hsl(hue, 95, 60, 0.35);
      ctx.fillStyle = hsl(hue2, 95, 70, 0.85);
      ctx.arc(p.x, p.y, r, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.shadowBlur = 0;

    requestAnimationFrame(step);
  }

  const ro = new ResizeObserver(() => { resize(); init(); });
  ro.observe(canvas);

  resize();
  init();
  requestAnimationFrame(step);
})();



