@extends('layouts.legacy')

@section('css')
<link rel="stylesheet" href="{{ asset('css/legacy/apuesta.css') }}">
@endsection

@section('content')
<div class="v-m">
<div class="pg root" style="width:100%;max-width:430px;margin:0 auto;min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column;position:relative;overflow:hidden">

  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="display:flex;align-items:center;justify-content:space-between;height:56px;padding:0 16px">
      <a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:19px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <div style="display:flex;align-items:center;gap:14px"><button class="search" type="button" aria-label="Buscar" aria-expanded="false" data-toggle="search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg></button><button class="burger" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button></div>
    </div>
    <div style="display:flex;gap:16px;padding:8px 16px;font-size:12px;color:#C9EAE6;background:rgba(0,0,0,0.22);border-top:1px solid rgba(255,255,255,0.12);white-space:nowrap;overflow:hidden">
      <span><span class="tr tr-light">Análisis</span> <b style="color:#F3F1EA">14</b> · <span style="color:#C2D9F5;font-weight:600">CLV +2,1 %</span></span>
      <span><span class="tr tr-light">Experimento</span> <b style="color:#F3F1EA">9</b> · <span style="color:#C2D9F5;font-weight:600">CLV −0,8 %</span></span>
    </div>
   </header>
  <div data-panel="search" hidden>
  <div class="search-ov" role="search">
    <label class="search-field"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><span class="sr">Buscar</span><input type="search" placeholder="Buscar equipo o apuesta" autofocus enterkeyhint="search"></label>
    <button class="search-close" type="button" aria-label="Cerrar búsqueda" data-toggle="search"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
  </div>
  </div>

  <div data-panel="menu" hidden>
  <button class="menu-scrim" aria-label="Cerrar menú" data-toggle="menu"></button>
  <div class="menu-panel" role="dialog" aria-label="Menú">
    <div style="display:flex;align-items:center;justify-content:space-between;height:44px;margin-bottom:8px"><span style="font-weight:600;font-size:18px;letter-spacing:-0.02em">cuota.bet</span><button class="burger" aria-label="Cerrar menú" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
    <a class="mi" href="{{ route('index') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('proximos') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos partidos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi on" aria-current="page" href="{{ route('journal') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('resultados') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('equipo') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/></svg>Equipos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div class="sec">Más</div>
    <a class="mi" href="{{ route('metodologia') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h6a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H4zM20 5h-6a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h7z"/></svg>Metodología</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('autores') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>Autores</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('juego-responsable') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/></svg>Juego responsable</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="https://github.com" target="_blank" rel="noopener"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v18M18 3v18M6 12h12"/><circle cx="6" cy="7" r="2"/><circle cx="18" cy="17" r="2"/></svg>Repositorio<span class="mi-ext">GitHub ↗</span></span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div style="margin-top:auto;padding-top:16px;font-size:12px;color:#C9EAE6">18+ · Juega con responsabilidad</div>
  </div>
  </div>


  <div style="padding:16px;display:flex;flex-direction:column">
    <div class="meta" style="margin-bottom:12px"><a href="{{ route('journal') }}">Journal</a> / Liga BetPlay / Fecha 15</div>

    <div class="edge-a" style="position:relative;overflow:hidden;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:16px;padding:18px 16px 16px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></div>
      <div style="font-size:20px;line-height:26px;font-weight:600">Ambos anotan</div>
      <div class="meta" style="margin-top:2px">Nacional – Millonarios · dom 25 oct, 18:00</div>
      <div style="display:grid;grid-template-columns:auto minmax(0, 1fr);gap:6px 16px;margin-top:12px;font-size:15px">
        <span class="meta"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17l5-6 4 3 7-8"/><path d="M16 6h4v4"/></svg>Cuota fijada</span><span style="font-size:40px;line-height:40px;font-weight:600;letter-spacing:-0.03em">1,78 <span class="meta" style="font-weight:400;font-size:14px;letter-spacing:0">BetPlay</span></span>
        <span class="meta"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v8M9.5 10.5h3.5a1.75 1.75 0 0 1 0 3.5H11a1.75 1.75 0 0 0 0 3.5h3.5"/></svg>Stake</span><span style="font-weight:500">$40.000 · €10</span>
      </div>
      <div class="ev"><span class="what">Registro publicado</span><span><span class="st ok"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"/></svg>hecho</span> · <a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace">a3f9c21</a> · vie 23 oct, 14:32 COT</span><span class="what">Apuesta confirmada</span><span><span class="st ok"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"/></svg>hecho</span> · <a href="#">captura del cupón</a> (datos privados ocultos)</span><span class="what">Resultado liquidado</span><span><span class="st pend"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>pendiente</span></span></div>
      <div class="meta" style="margin-top:12px;padding-top:12px;border-top:1px solid #DAD7CF"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Empieza en <b style="color:#1C2430">2 h 15 min</b></div>
    </div>

    <h1 style="font-size:30px;line-height:36px;font-weight:600;letter-spacing:-0.01em;margin:20px 0 10px">Por qué Nacional no cierra partidos</h1>
    <p style="margin:0 0 12px;font-family:Literata,Georgia,serif;font-size:20px;line-height:30px">Seis fechas sin ganar con ventaja al descanso. El mercado todavía lo paga como favorito claro.</p>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px" class="meta"><span class="ph ph-photo" style="width:32px;height:32px;border-radius:50%;display:inline-block;flex:0 0 32px"><img src="{{ asset('img/autor-jc.jpg') }}" alt="" style="object-position:center 20%"></span><span><b style="color:#1C2430">Juan Camilo R.</b> · 23 oct · 4 min · trabaja en la industria</span></div>

    <div class="ph ph-photo" style="height:200px;margin-bottom:20px;max-width:720px"><img src="{{ asset('img/portero.jpg') }}" alt="Portero en pleno vuelo, el balón entra por la escuadra" style="object-position:center 60%"></div>
    <div class="art">
      <h2 style="margin-top:0">La hipótesis</h2>
      <p>Los números dicen otra cosa: Nacional concede 1,4 goles esperados por partido desde la fecha 8, el peor registro entre los seis primeros, y su arquero está <a href="{{ route('apuesta') }}">salvando un 6 % por debajo</a> de lo que el modelo espera.</p>
      <div style="font-family:'IBM Plex Sans',sans-serif;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:14px 16px;margin:0 0 16px"><div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px"><div><div style="font-size:28px;line-height:32px;font-weight:600">1,4 xG</div><div class="meta">en contra, por partido desde la fecha 8</div></div><svg viewBox="0 0 120 40" style="width:120px;height:40px" role="img" aria-label="xG en contra por fecha, sube desde la fecha 8"><polyline fill="none" stroke="#1F5FA8" stroke-width="2" points="2,30 20,28 38,31 56,22 74,18 92,12 118,8"/></svg></div></div>
      <p>Por eso la entrada no es el resultado sino que ambos anoten: 1,78 implica un 56 %, y en los últimos diez partidos de Nacional ocurrió en ocho.</p>
      <ul>
        <li>Nacional concede 1,4 xG por partido desde la fecha 8, el peor dato del top 6.</li>
        <li>Su arquero salva un 6 % por debajo de lo que el modelo espera.</li>
        <li>Ambos anotan ocurrió en 8 de los últimos 10 partidos de Nacional.</li>
      </ul>
      <div class="riesgo"><h3>Qué podría salir mal</h3><ul><li>Nacional cierra con línea de cinco cuando va ganando: si marca primero, el partido puede morir en 1–0.</li><li>Millonarios viene de dos salidas sin marcar fuera de Bogotá; su delantero titular es duda.</li><li>Lluvia prevista a las 17:00: con campo pesado baja el promedio de goles en el Atanasio.</li></ul></div>
      <h2>Movimiento de la cuota</h2>
    </div>
    <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:12px 16px 8px;margin-bottom:16px">
      <svg viewBox="0 0 340 120" style="width:100%;height:auto;display:block" role="img" aria-label="Cuota de ambos anotan: de 1,85 en la apertura a 1,72 al cierre; entrada en 1,78">
        <line x1="30" y1="100" x2="330" y2="100" stroke="#DAD7CF"/>
        <line x1="30" y1="60" x2="330" y2="60" stroke="#DAD7CF" stroke-dasharray="3 3"/>
        <line x1="30" y1="20" x2="330" y2="20" stroke="#DAD7CF" stroke-dasharray="3 3"/>
        <text x="4" y="24" font-size="10" fill="#585C63">1,90</text><text x="4" y="64" font-size="10" fill="#585C63">1,80</text><text x="4" y="104" font-size="10" fill="#585C63">1,70</text>
        <polyline fill="none" stroke="#1F5FA8" stroke-width="2" points="30,40 90,44 150,52 210,68 270,84 330,92"/>
        <circle cx="150" cy="52" r="5" fill="#0E6B66"/>
        <text x="158" y="46" font-size="11" font-weight="600" fill="#0E6B66">entrada 1,78</text>
        <text x="262" y="112" font-size="10" fill="#585C63">cierre 1,72</text>
      </svg>
      <div class="meta" style="font-size:13px;margin-top:4px">Promedio de 3 operadores desde la apertura. El punto es nuestra entrada; CLV +3,5 %.</div>
    </div>
    <div class="art"><h2 style="margin-top:0">Línea por operador</h2></div>
    <div style="overflow-x:auto;border:1px solid #DAD7CF;border-radius:8px;background:#FFFFFF;margin-bottom:16px">
      <table>
        <thead><tr><th>Operador</th><th class="num">1</th><th class="num">X</th><th class="num">2</th><th class="num">Ambos</th><th class="num">Cierre</th><th class="num">CLV</th></tr></thead>
        <tbody>
          <tr><td>BetPlay</td><td class="num">2,10</td><td class="num">3,30</td><td class="num">3,40</td><td class="num entry">1,78</td><td class="num">1,72</td><td class="num clv">+3,5 %</td></tr>
          <tr><td>Wplay</td><td class="num">2,05</td><td class="num">3,25</td><td class="num">3,50</td><td class="num">1,75</td><td class="num">1,70</td><td class="num clv">+2,9 %</td></tr>
          <tr><td>Rushbet</td><td class="num">2,12</td><td class="num">3,20</td><td class="num">3,35</td><td class="num">1,80</td><td class="num">1,80</td><td class="num clv">0,0 %</td></tr>
        </tbody>
      </table>
    </div>
    <div class="ph ph-photo" style="border-radius:12px;min-height:160px;display:flex;align-items:flex-end"><img src="{{ asset('img/tunel.jpg') }}" alt="Túnel de jugadores vacío tras el partido"><div style="position:relative;z-index:1;padding:16px;color:#F3F1EA;font-size:15px;line-height:22px;text-shadow:0 1px 2px rgba(0,0,0,0.5)"><b>Retrospectiva</b> — se publica después del pitazo final, gane o pierda. Qué pasó y qué habríamos jugado distinto.</div></div>
    <a href="{{ route('journal') }}" class="btn" style="margin-top:16px;">Ver todas las apuestas</a>
  </div>

  <footer style="margin-top:24px;background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA;padding:24px 16px 88px;display:flex;flex-direction:column;gap:18px">
    <div><a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:20px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none;display:inline-block;margin-bottom:6px">cuota.bet</a><div class="fl" style="font-family:Literata,Georgia,serif;font-size:14px;line-height:21px">Apuestas fijadas antes del partido. Resultados publicados, ganen o pierdan.</div></div>
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:16px">
      <div><p class="fh"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg></span>Secciones</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('journal') }}">Journal</a><a href="{{ route('proximos') }}">Próximos</a><a href="{{ route('resultados') }}">Resultados</a><a href="{{ route('equipo') }}">Equipos</a></div></div>
      <div><p class="fh"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></span>Nosotros</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a><a href="{{ route('juego-responsable') }}">Juego responsable</a><a href="#">Privacidad</a></div></div>
    </div>
    <div class="fl" style="display:flex;flex-direction:column;gap:6px;padding-top:14px;border-top:1px solid rgba(255,255,255,0.14)"><span><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>Verificación: <a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace">a3f9c21</a> · <a href="https://github.com">repositorio</a> · <a href="{{ route('resultados') }}">CSV</a></span></div>
    <div style="display:grid;grid-template-columns:auto 1fr;gap:6px 12px;align-items:start;padding-top:14px;border-top:1px solid rgba(255,255,255,0.14)"><span style="font-size:12px;font-weight:600;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);border-radius:4px;padding:3px 7px">18+</span><div class="fl" style="display:flex;flex-direction:column;gap:4px;font-size:12px;line-height:17px"><span>Apostar implica riesgo y puede generar adicción. Apuesta solo dinero que puedas perder. Ayuda: <a href="#">[número por confirmar]</a> · <a href="#">coljuegos.gov.co</a></span><span>Los autores trabajan en la industria y lo declaran. Sin relación comercial con operadores. Nada aquí es una recomendación de apuesta.</span></div></div>
    <div class="fl" style="font-size:12px;display:flex;flex-wrap:wrap;gap:4px 12px"><span>© 2026 cuota.bet</span><span>Imágenes generadas con IA</span></div>
  </footer>

  <nav style="position:absolute;left:0;right:0;bottom:0;display:grid;grid-template-columns:repeat(5, minmax(0, 1fr));padding:8px 0 10px;background:#FFFFFF;border-top:1px solid #DAD7CF">
    <a class="tab" href="{{ route('index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</a>
    <a class="tab" href="{{ route('proximos') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos</a>
    <a class="tab" href="{{ route('journal') }}" style="color:#0E6B66;font-weight:600"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</a>
    <a class="tab" href="{{ route('resultados') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</a>
    <button class="tab" type="button" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Menú</button>
  </nav>
</div>
</div>
<div class="v-d">
<div class="root" style="min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column">

  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="max-width:1200px;margin:0 auto;padding:0 40px;box-sizing:border-box;display:flex;align-items:center;gap:40px;height:72px;flex-wrap:wrap">
      <a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:21px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <nav class="nav" style="display:flex;gap:28px;flex-wrap:wrap"><a href="{{ route('index') }}">Inicio</a><a href="{{ route('proximos') }}">Próximos partidos</a><a href="{{ route('journal') }}" class="on">Journal</a><a href="{{ route('resultados') }}">Resultados</a><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a></nav>
      <div style="margin-left:auto;display:flex;align-items:center;gap:16px"><div style="display:flex;align-items:center;gap:8px;height:36px;padding:0 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.3);color:#C9EAE6;width:220px;box-sizing:border-box"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Buscar</label><input id="q" type="search" placeholder="Buscar equipo o apuesta" style="font:inherit;font-size:14px;background:none;border:0;color:#F3F1EA;width:100%;outline:none"></div><span style="font-size:12px;font-weight:600;border:1px solid rgba(255,255,255,0.35);border-radius:4px;padding:2px 6px">18+</span></div>
    </div>
    <div style="background:rgba(0,0,0,0.22);border-top:1px solid rgba(255,255,255,0.12)"><div style="max-width:1200px;margin:0 auto;padding:0 40px;box-sizing:border-box;display:flex;gap:40px;align-items:center;height:48px;font-size:13px;color:#C9EAE6;flex-wrap:wrap">
      <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Análisis · €10</span><b style="font-size:18px">14</b><span style="color:#C2D9F5;font-weight:600">CLV +2,1 %</span><span style="color:#C9EAE6">9 de 14 · −1,4 u</span></a>
      <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Experimento · €5</span><b style="font-size:18px">9</b><span style="color:#C2D9F5;font-weight:600">CLV −0,8 %</span><span style="color:#C9EAE6">3 de 9 · −6,0 u</span></a>
      <a class="como" href="{{ route('metodologia') }}" style="margin-left:auto;color:#C9EAE6;text-decoration:underline;text-underline-offset:3px">Cómo contamos →</a>
    </div></div>
  </header>

  <main style="max-width:1200px;width:100%;margin:0 auto;padding:32px 40px 0;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:48px;align-items:flex-start">
    <div style="flex:999 1 560px;min-width:0;max-width:720px">
      <div class="meta" style="margin-bottom:12px"><a href="{{ route('journal') }}">Journal</a> / Liga BetPlay / Fecha 15</div>
      <h1 style="font-size:38px;line-height:44px;font-weight:600;letter-spacing:-0.015em;margin:0 0 12px">Por qué Nacional no cierra partidos</h1>
      <p style="margin:0 0 14px;font-family:Literata,Georgia,serif;font-size:20px;line-height:30px;max-width:660px">Seis fechas sin ganar con ventaja al descanso. El mercado todavía lo paga como favorito claro, y ahí está la entrada.</p>
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px" class="meta"><span class="ph ph-photo" style="width:32px;height:32px;border-radius:50%;display:inline-block;flex:0 0 32px"><img src="{{ asset('img/autor-jc.jpg') }}" alt="" style="object-position:center 20%"></span><span><b style="color:#1C2430">Juan Camilo R.</b> · 23 oct 2026 · 4 min de lectura · trabaja en la industria de apuestas</span></div>

      <div class="ph ph-photo" style="height:300px;margin-bottom:28px;max-width:720px"><img src="{{ asset('img/portero.jpg') }}" alt="Portero en pleno vuelo, el balón entra por la escuadra" style="object-position:center 60%"></div>
      <div class="art">
        <h2 style="margin-top:0">La hipótesis</h2>
        <p>Los números dicen otra cosa: Nacional concede 1,4 goles esperados por partido desde la fecha 8, el peor registro entre los seis primeros de la tabla, y su arquero está <a href="{{ route('apuesta') }}">salvando un 6 % por debajo</a> de lo que el modelo de tiros espera. Parte de eso es sostenible; parte va a regresar a la media.</p>
        <div style="font-family:'IBM Plex Sans',sans-serif;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:16px 20px;margin:0 0 18px;max-width:420px"><div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px"><div><div style="font-size:28px;line-height:32px;font-weight:600">1,4 xG</div><div class="meta">goles esperados en contra, por partido desde la fecha 8</div></div><svg viewBox="0 0 120 40" style="width:120px;height:40px;flex:0 0 120px" role="img" aria-label="xG en contra por fecha, sube desde la fecha 8"><polyline fill="none" stroke="#1F5FA8" stroke-width="2" points="2,30 20,28 38,31 56,22 74,18 92,12 118,8"/></svg></div></div>
        <p>Por eso la entrada no es el resultado sino que ambos anoten: la cuota de 1,78 implica un 56 %, y en los últimos diez partidos de Nacional ocurrió en ocho. Millonarios, además, viene de marcar en siete de sus últimas ocho visitas.</p>
        <ul>
        <li>Nacional concede 1,4 xG por partido desde la fecha 8, el peor dato del top 6.</li>
        <li>Su arquero salva un 6 % por debajo de lo que el modelo espera.</li>
        <li>Ambos anotan ocurrió en 8 de los últimos 10 partidos de Nacional.</li>
      </ul>
      <div class="riesgo"><h3>Qué podría salir mal</h3><ul><li>Nacional cierra con línea de cinco cuando va ganando: si marca primero, el partido puede morir en 1–0.</li><li>Millonarios viene de dos salidas sin marcar fuera de Bogotá; su delantero titular es duda.</li><li>Lluvia prevista a las 17:00: con campo pesado baja el promedio de goles en el Atanasio.</li></ul></div>
      <h2>Movimiento de la cuota</h2>
      </div>
      <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:16px 20px 10px;margin-bottom:18px;max-width:720px">
        <svg viewBox="0 0 680 160" style="width:100%;height:auto;display:block" role="img" aria-label="Cuota de ambos anotan: de 1,85 en la apertura a 1,72 al cierre; entrada en 1,78 el viernes 14:32">
          <line x1="40" y1="136" x2="670" y2="136" stroke="#DAD7CF"/>
          <line x1="40" y1="84" x2="670" y2="84" stroke="#DAD7CF" stroke-dasharray="3 3"/>
          <line x1="40" y1="32" x2="670" y2="32" stroke="#DAD7CF" stroke-dasharray="3 3"/>
          <text x="6" y="36" font-size="12" fill="#585C63">1,90</text><text x="6" y="88" font-size="12" fill="#585C63">1,80</text><text x="6" y="140" font-size="12" fill="#585C63">1,70</text>
          <polyline fill="none" stroke="#1F5FA8" stroke-width="2.5" points="40,58 160,62 280,72 400,96 520,118 670,126"/>
          <circle cx="280" cy="72" r="6" fill="#0E6B66"/>
          <text x="292" y="66" font-size="13" font-weight="600" fill="#0E6B66">entrada 1,78 · vie 14:32</text>
          <text x="592" y="152" font-size="12" fill="#585C63">cierre 1,72</text>
        </svg>
        <div class="meta" style="font-size:13px;margin-top:6px">Promedio de 3 operadores desde la apertura del mercado. El punto marca nuestra entrada. CLV = +3,5 %.</div>
      </div>
      <div class="art"><h2 style="margin-top:0">Línea por operador</h2></div>
      <div style="overflow-x:auto;border:1px solid #DAD7CF;border-radius:8px;background:#FFFFFF;margin-bottom:24px;max-width:720px">
        <table>
          <thead><tr><th>Operador</th><th class="num">1</th><th class="num">X</th><th class="num">2</th><th class="num">Ambos anotan</th><th class="num">Cierre</th><th class="num">CLV</th></tr></thead>
          <tbody>
            <tr><td>BetPlay</td><td class="num">2,10</td><td class="num">3,30</td><td class="num">3,40</td><td class="num entry">1,78</td><td class="num">1,72</td><td class="num clv">+3,5 %</td></tr>
            <tr><td>Wplay</td><td class="num">2,05</td><td class="num">3,25</td><td class="num">3,50</td><td class="num">1,75</td><td class="num">1,70</td><td class="num clv">+2,9 %</td></tr>
            <tr><td>Rushbet</td><td class="num">2,12</td><td class="num">3,20</td><td class="num">3,35</td><td class="num">1,80</td><td class="num">1,80</td><td class="num clv">0,0 %</td></tr>
          </tbody>
        </table>
      </div>
      <div class="ph ph-photo" style="border-radius:12px;min-height:160px;display:flex;align-items:flex-end;max-width:720px"><img src="{{ asset('img/tunel.jpg') }}" alt="Túnel de jugadores vacío tras el partido"><div style="position:relative;z-index:1;padding:16px;color:#F3F1EA;font-size:15px;line-height:22px;text-shadow:0 1px 2px rgba(0,0,0,0.5)"><b>Retrospectiva</b> — se publica después del pitazo final, gane o pierda. Qué pasó, qué habríamos jugado distinto y si la lectura del mercado fue correcta.</div></div>
      <a href="{{ route('journal') }}" class="btn" style="margin-top:24px;">Ver todas las apuestas de Nacional</a>
    </div>

    <aside style="flex:1 1 320px;max-width:380px;display:flex;flex-direction:column;gap:16px">
      <div class="edge-a" style="position:relative;overflow:hidden;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:16px;padding:22px 20px 20px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></div>
        <div style="font-size:22px;line-height:28px;font-weight:600">Ambos anotan</div>
        <div class="meta" style="margin-top:2px">Nacional – Millonarios · Liga BetPlay · dom 25 oct, 18:00 · Atanasio Girardot</div>
        <div style="display:grid;grid-template-columns:auto minmax(0, 1fr);gap:8px 16px;margin-top:14px;font-size:15px">
        <span class="meta"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17l5-6 4 3 7-8"/><path d="M16 6h4v4"/></svg>Cuota fijada</span><span style="font-size:44px;line-height:44px;font-weight:600;letter-spacing:-0.03em">1,78 <span class="meta" style="font-weight:400;font-size:14px;letter-spacing:0">BetPlay</span></span>
        <span class="meta"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v8M9.5 10.5h3.5a1.75 1.75 0 0 1 0 3.5H11a1.75 1.75 0 0 0 0 3.5h3.5"/></svg>Stake</span><span style="font-weight:500">$40.000 COP · €10</span>
      </div>
        <div class="ev"><span class="what">Registro publicado</span><span><span class="st ok"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"/></svg>hecho</span> · <a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace">a3f9c21</a> · vie 23 oct, 14:32 COT</span><span class="what">Apuesta confirmada</span><span><span class="st ok"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"/></svg>hecho</span> · <a href="#">captura del cupón</a> (datos privados ocultos)</span><span class="what">Resultado liquidado</span><span><span class="st pend"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>pendiente</span></span></div>
      <div class="meta" style="margin-top:14px;padding-top:12px;border-top:1px solid #DAD7CF"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Empieza en <b style="color:#1C2430">2 h 15 min</b></div>
      </div>
      <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:16px 20px">
        <div class="meta" style="font-size:13px;margin-bottom:8px">Apuestas previas en este cruce</div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:14px;padding:8px 0;border-bottom:1px solid #DAD7CF"><span>Fecha 4 · Más de 2,5 · 1,90</span><span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span></div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:14px;padding:8px 0"><span>Clausura 2025 · Empate · 3,20</span><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></div>
      </div>
      <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:16px 20px">
        <div class="meta" style="font-size:13px;margin-bottom:6px">Datos del partido</div>
        <div style="display:grid;grid-template-columns:minmax(0, 1fr) auto;gap:6px 12px;font-size:14px">
          <span class="meta">Nacional en casa</span><span style="font-weight:500">G5 E2 P1 · 14–8</span>
          <span class="meta">Ambos anotan, últimos 10 (NAC)</span><span style="font-weight:500">8 de 10</span>
          <span class="meta">Ambos anotan, últimos 10 (MIL)</span><span style="font-weight:500">7 de 10</span>
          <span class="meta">Árbitro</span><span style="font-weight:500">W. Roldán · 4,6 tarjetas</span>
        </div>
      </div>
    </aside>
  </main>

  <footer style="margin-top:48px;background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="max-width:1200px;margin:0 auto;padding:44px 40px 0;box-sizing:border-box;display:grid;grid-template-columns:1.3fr 1fr 1fr 1fr;gap:40px">
      <div><a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:22px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none;display:inline-block;margin-bottom:10px">cuota.bet</a><div class="fl" style="max-width:300px;font-family:Literata,Georgia,serif;font-size:14px;line-height:21px">Un journal de apuestas sobre la Liga BetPlay. Fijamos cada apuesta antes del partido y publicamos el resultado, gane o pierda.</div></div>
      <div><p class="fh"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg></span>Secciones</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('journal') }}">Journal</a><a href="{{ route('proximos') }}">Próximos partidos</a><a href="{{ route('resultados') }}">Resultados</a><a href="{{ route('equipo') }}">Equipos</a></div></div>
      <div><p class="fh"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></span>Verificación</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="https://github.com">Repositorio público</a><a href="https://t.me">Canal con marca de tiempo</a><a href="{{ route('resultados') }}">Descargar CSV</a><span>Último registro: <a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace">a3f9c21</a> · hoy 14:32</span></div></div>
      <div><p class="fh"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></span>Nosotros</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a><a href="{{ route('juego-responsable') }}">Juego responsable</a><a href="#">Aviso legal</a><a href="#">Privacidad (Ley 1581)</a></div></div>
    </div>
    <div style="max-width:1200px;margin:0 auto;padding:32px 40px 0;box-sizing:border-box">
      <div style="border-top:1px solid rgba(255,255,255,0.14);padding-top:22px;display:grid;grid-template-columns:auto 1fr;gap:8px 24px;align-items:start">
        <span style="font-size:12px;font-weight:600;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);border-radius:4px;padding:3px 7px;margin-top:1px">18+</span>
        <div class="fl" style="display:flex;flex-direction:column;gap:4px;max-width:960px"><span><b style="color:#FFFFFF">18+.</b> Apostar implica riesgo y puede generar adicción. Juega con responsabilidad: apuesta solo dinero que puedas perder.</span><span>¿Necesitas ayuda? Línea de atención <a href="#">[número por confirmar]</a> · <a href="#">coljuegos.gov.co/juego-responsable</a></span><span>Los autores trabajan en la industria de apuestas y lo declaran en cada artículo. Este sitio no tiene relación comercial con ningún operador. Nada en esta página es una recomendación de apuesta.</span></div>
      </div>
    </div>
    <div style="max-width:1200px;margin:0 auto;padding:20px 40px 22px;box-sizing:border-box" class="fl"><div style="display:flex;flex-wrap:wrap;gap:6px 20px;border-top:1px solid rgba(255,255,255,0.14);padding-top:14px;font-size:12px"><span>© 2026 cuota.bet</span><span>Imágenes editoriales generadas con IA</span><span style="margin-left:auto">Texto legal de ejemplo, pendiente de revisión</span></div></div>
  </footer>
</div>
</div>
@endsection
