(function () {
  'use strict';

  let animationFrameId = null;
  let listenersBound = false;

  function initSnowfall() {
    const settings = window.ChrisTDLSnowfallSettings || {
      maxFlakes: 120,
      speedFactor: 1.0,
      respectReducedMotion: true
    };

    if (
      settings.respectReducedMotion &&
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
      return;
    }

    if (document.getElementById('chris-tdl-snowfall-canvas') || !document.body) {
      return;
    }

    if (animationFrameId !== null) {
      cancelAnimationFrame(animationFrameId);
      animationFrameId = null;
    }

    const canvas = document.createElement('canvas');
    canvas.id = 'chris-tdl-snowfall-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.position = 'fixed';
    canvas.style.top = '0';
    canvas.style.left = '0';
    canvas.style.width = '100vw';
    canvas.style.height = '100vh';
    canvas.style.pointerEvents = 'none';
    canvas.style.zIndex = '999999';
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    if (!ctx) {
      return;
    }

    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);

    function createFlake(startTop) {
      return {
        x: Math.random() * width,
        y: startTop ? -10 : Math.random() * height,
        r: Math.random() * 3 + 1,
        opacity: Math.random() * 0.7 + 0.3,
        speed: (Math.random() * 1.2 + 0.5) * settings.speedFactor,
        step: Math.random() * Math.PI * 2,
        swing: Math.random() * 0.8 + 0.3
      };
    }

    function getTargetFlakeCount() {
      return Math.min(Math.floor(width / 10), settings.maxFlakes);
    }

    const flakes = [];
    const initialCount = getTargetFlakeCount();
    for (let i = 0; i < initialCount; i++) {
      flakes.push(createFlake(false));
    }

    function render() {
      if (document.hidden || !document.body.contains(canvas)) {
        animationFrameId = null;
        return;
      }

      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < flakes.length; i++) {
        const f = flakes[i];
        f.step += 0.015;
        f.y += f.speed;
        f.x += Math.sin(f.step) * f.swing;

        if (f.y > height + 5) {
          f.x = Math.random() * width;
          f.y = -10;
        }

        ctx.fillStyle = `rgba(255, 255, 255, ${f.opacity})`;
        ctx.beginPath();
        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fill();
      }

      animationFrameId = requestAnimationFrame(render);
    }

    if (!listenersBound) {
      listenersBound = true;

      window.addEventListener('resize', function () {
        const activeCanvas = document.getElementById('chris-tdl-snowfall-canvas');
        if (!activeCanvas) {
          return;
        }
        width = activeCanvas.width = window.innerWidth;
        height = activeCanvas.height = window.innerHeight;
        const target = getTargetFlakeCount();
        while (flakes.length < target) {
          flakes.push(createFlake(false));
        }
        if (flakes.length > target) {
          flakes.length = target;
        }
      });

      document.addEventListener('visibilitychange', function () {
        if (!document.hidden && animationFrameId === null) {
          animationFrameId = requestAnimationFrame(render);
        }
      });

      document.addEventListener('turbo:load', initSnowfall);
    }

    animationFrameId = requestAnimationFrame(render);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSnowfall);
  } else {
    initSnowfall();
  }
})();
