<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Acceso No Autorizado</title>
  <meta name="robots" content="noindex">
  <style>
    :root{
      --bg-1:#2a0000; /* rojo oscuro */
      --bg-2:#4a0000; /* rojo medio */
      --accent:#ff5757;
      --muted:#f0dede;
      --panel:#1a0000;
      --glass:rgba(255,255,255,0.03);
      --mono: ui-monospace, SFMono-Regular, Menlo, Monaco, 'Roboto Mono', 'Courier New', monospace;
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;background:radial-gradient(circle at 10% 10%, rgba(255,90,90,0.06), transparent 18%), linear-gradient(180deg,var(--bg-1), var(--bg-2));color:red;font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;}

    .wrap{min-height:100vh;display:grid;place-items:center;padding:28px}

    .panel{width:100%;max-width:920px;background:linear-gradient(180deg, rgba(255, 0, 0, 0.75), rgba(255, 0, 0, 0.55));border-radius:12px;padding:26px;box-shadow:0 18px 60px rgba(0,0,0,0.75);border:1px solid rgba(255,255,255,0.03);position:relative;overflow:hidden}

    /* subtle red vignette */
    .panel::before{content:"";position:absolute;inset:-20%;background:radial-gradient(60% 40% at 70% 10%, rgba(255,80,80,0.06), transparent), radial-gradient(60% 40% at 10% 90%, rgba(120,10,10,0.04), transparent);pointer-events:none}

    .inner{display:flex;gap:22px;align-items:center}
    .left{flex:0 0 200px;display:flex;align-items:center;justify-content:center}
    .right{flex:1}

    .icon{width:160px;height:160px;display:block}
    .badge{display:inline-flex;align-items:center;gap:10px;background:var(--accent);padding:8px 12px;border-radius:999px;color:#200;font-weight:800;text-transform:uppercase;box-shadow:0 8px 26px rgba(255,80,80,0.12)}

    /* TITLE (glitch + movement) */
    h1{margin:6px 0 6px;font-size:32px;letter-spacing:1px;text-transform:uppercase;position:relative}
    .glitch{display:inline-block;position:relative;color:#fff}
    .glitch[data-text]::before,.glitch[data-text]::after{content:attr(data-text);position:absolute;left:0;top:0;width:100%;overflow:hidden}
    .glitch[data-text]::before{transform:translate(6px,-4px);color:rgba(255,160,160,0.9);mix-blend-mode:screen;opacity:0.9;clip-path:polygon(0 0,100% 0,100% 40%,0 40%)}
    .glitch[data-text]::after{transform:translate(-6px,4px);color:rgba(255,120,120,0.75);mix-blend-mode:overlay;opacity:0.75;clip-path:polygon(0 60%,100% 60%,100% 100%,0 100%)}

    @keyframes shakeX{0%{transform:translateX(0)}20%{transform:translateX(-6px)}40%{transform:translateX(6px)}60%{transform:translateX(-4px)}80%{transform:translateX(4px)}100%{transform:translateX(0)}}
    @keyframes floatY{0%{transform:translateY(0)}50%{transform:translateY(-6px)}100%{transform:translateY(0)}}

    /* apply animations */
    .glitch.anim{animation:shakeX 1000ms ease-in-out infinite, floatY 3000ms ease-in-out infinite}

    p.lead{margin:0 0 14px;color:var(--muted);line-height:1.45}

    .meta{display:flex;gap:12px;flex-wrap:wrap;color:var(--muted);font-size:13px;margin-top:14px}
    .code{font-family:var(--mono);background:rgba(255,255,255,0.02);padding:6px 10px;border-radius:8px;border:1px solid rgba(255,255,255,0.03)}

    .actions{display:flex;gap:10px;margin-top:18px}
    .btn{padding:10px 14px;border-radius:8px;border:0;cursor:pointer;font-weight:700}
    .btn.ghost{background:transparent;color:var(--muted);border:1px solid rgba(255,255,255,0.04)}
    .btn.primary{background:var(--accent);color:#200}
    .btn.secondary{background:#2a0a0a;color:var(--muted);border:1px solid rgba(255,255,255,0.03)}

    @media (max-width:760px){
      .inner{flex-direction:column;align-items:center;text-align:center}
      .left{flex-basis:auto}
      h1{font-size:22px}
      .icon{width:120px;height:120px}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="panel" role="alertdialog" aria-labelledby="title" aria-describedby="desc">
      <div class="inner">
        <div class="left" aria-hidden="true">
          <!-- red circular hazard icon -->
          <svg class="icon" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <defs>
              <radialGradient id="rg" cx="40%" cy="40%" r="80%"><stop offset="0%" stop-color="#ffdede"/><stop offset="60%" stop-color="#ff8b8b"/><stop offset="100%" stop-color="#6b0000"/></radialGradient>
              <filter id="glo" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="6" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
            </defs>
            <circle cx="60" cy="60" r="52" fill="url(#rg)" filter="url(#glo)" />
            <path d="M60 30 L72 70 L60 62 L48 70 Z" fill="#2b0000" />
            <circle cx="60" cy="86" r="6" fill="#2b0000" />
          </svg>
        </div>

        <div class="right">
          <div class="badge">Acceso Denegado</div>
          <h1 id="title"> <span id="glitchTitle" class="glitch" data-text="ACCESO NO AUTORIZADO">ACCESO NO AUTORIZADO</span> </h1>
          <p id="desc" class="lead">Se ha detectado un intento de acceso no permitido. Esta sesión queda bloqueada y registrada. Si crees que esto es un error, contacta al administrador indicando el código de incidente.</p>

          <div class="meta">
            <div>Registro: <span class="code" id="incident">--</span></div>
            <div>Fecha: <span class="code" id="ts">--</span></div>
            <div>IP: <span class="code" id="ip">192.168.18.32</span></div>
          </div>

          <div class="actions">
            <button class="btn primary" id="support">Contactar Soporte</button>
            <button class="btn secondary" onclick="location.reload()">Reintentar</button>
            <button class="btn ghost" onclick="history.back()">Volver</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    (function(){
      const incident = 'INC-' + Math.random().toString(36).slice(2,9).toUpperCase();
      document.getElementById('incident').textContent = incident;
      document.getElementById('ts').textContent = new Date().toLocaleString('es-PE');

      document.getElementById('support').addEventListener('click', ()=>{
        const subj = encodeURIComponent('Soporte: Informe de acceso denegado ['+incident+']');
        const body = encodeURIComponent('Hola,%0A%0AHe recibido un bloqueo de acceso con el siguiente código: '+incident+'%0AFecha: '+new Date().toLocaleString('es-PE')+'%0APor favor, revisen el incidente.%0A%0AGracias.');
        window.location.href = 'mailto:soporte@tudominio.com?subject='+subj+'&body='+body;
      });

      // activar animación de movimiento (clase 'anim') con pequeño retardo para efecto
      const g = document.getElementById('glitchTitle');
      setTimeout(()=>{ g.classList.add('anim'); }, 200);

      // IP placeholder: se deja en 'desconocida' sin backend
    })();
  </script>
</body>
</html>
