@extends('layouts.legacy')

@section('css')
<link rel="stylesheet" href="{{ asset('css/legacy/resultados.css') }}">
@endsection

@section('content')
<div class="v-m">
<div class="pg root" style="width:100%;max-width:430px;margin:0 auto;min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column;position:relative;overflow:hidden">

  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="display:flex;align-items:center;justify-content:space-between;height:56px;padding:0 16px">
      <a href="{{ route('index') }}" style="font-weight:600;font-size:19px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <div style="display:flex;align-items:center;gap:6px"><button class="search" type="button" aria-label="Buscar" aria-expanded="false" data-toggle="search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg></button><button class="burger" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button></div>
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
    <a class="mi" href="{{ route('index') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('proximos') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos partidos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('journal') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi on" aria-current="page" href="{{ route('resultados') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('equipo') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/></svg>Equipos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div class="sec">Más</div>
    <a class="mi" href="{{ route('metodologia') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h6a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H4zM20 5h-6a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h7z"/></svg>Metodología</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('autores') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>Autores</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('juego-responsable') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/></svg>Juego responsable</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="https://github.com" target="_blank" rel="noopener"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v18M18 3v18M6 12h12"/><circle cx="6" cy="7" r="2"/><circle cx="18" cy="17" r="2"/></svg>Repositorio<span class="mi-ext">GitHub ↗</span></span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div style="margin-top:auto;padding-top:16px;font-size:12px;color:#C9EAE6">18+ · Juega con responsabilidad</div>
  </div>
  </div>


  <div style="padding:16px 16px 0">
    <h1 style="font-size:30px;line-height:36px;font-weight:600;letter-spacing:-0.01em;margin:0 0 4px">Resultados</h1>
    <p class="sub" style="margin:0 0 14px">23 apuestas desde el 1 de octubre. Con esta muestra ni el CLV ni la ganancia significan nada todavía; lo verificable es la disciplina: cada fila tiene su commit.</p>
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px">
      <div class="card" style="padding:12px 14px"><span class="tr tr-a">Análisis · €10</span><div style="display:flex;align-items:baseline;gap:8px;margin-top:8px"><span style="font-size:24px;line-height:28px;font-weight:600">14</span><span style="color:#1F5FA8;font-weight:600;font-size:14px">CLV +2,1 %</span></div><div class="meta">9 de 14 · P&amp;L −1,4 u</div></div>
      <div class="card" style="padding:12px 14px"><span class="tr tr-e">Experimento · €5</span><div style="display:flex;align-items:baseline;gap:8px;margin-top:8px"><span style="font-size:24px;line-height:28px;font-weight:600">9</span><span style="color:#1F5FA8;font-weight:600;font-size:14px">CLV −0,8 %</span></div><div class="meta">3 de 9 · P&amp;L −6,0 u</div></div>
    </div>
  </div>

  <div style="padding:16px 0 0">
    <div class="rail">
      <button class="chip" aria-pressed="true">Todas 23</button><button class="chip" aria-pressed="false">Análisis 14</button><button class="chip" aria-pressed="false">Experimento 9</button><button class="chip" aria-pressed="false">Octubre</button>
    </div>
  </div>

  <div style="padding:8px 16px 0">
    <p class="meta" style="margin:0 0 8px">Mismo orden que el CSV · toca una fila para ver la apuesta</p>
    <div class="card" style="overflow:hidden">
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip" style="background:#0E6B66;color:#FFFFFF"><b>25</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Nacional – Millonarios</div><div class="kv"><span class="tr tr-a">A</span><b>Ambos anotan</b><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></div></div><div class="num">1,78</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>17</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Junior – Santa Fe</div><div class="kv"><span class="tr tr-e">E</span><b>Más de 3,5 goles</b><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span><span>cierre 4,15 · <span class="clv">CLV +1,2 %</span> · −0,5 u</span></div></div><div class="num">4,20</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>12</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Cali – Medellín</div><div class="kv"><span class="tr tr-a">A</span><b>Empate</b><span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span><span>cierre 3,22 · <span class="clv">CLV +4,0 %</span> · +2,35 u</span></div></div><div class="num">3,35</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>11</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Tolima – Pereira</div><div class="kv"><span class="tr tr-a">A</span><b>Menos de 2,5 goles</b><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span><span>cierre 1,86 · <span class="clv">CLV −0,6 %</span> · −1,0 u</span></div></div><div class="num">1,85</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>10</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Bucaramanga – Once Caldas</div><div class="kv"><span class="tr tr-e">E</span><b>Goleador: Sambueza</b><span class="pill pill-n"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>Nula</span><span>partido aplazado · 0,0 u</span></div></div><div class="num">5,50</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>5</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">América – Junior</div><div class="kv"><span class="tr tr-a">A</span><b>América gana</b><span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span><span>cierre 2,20 · <span class="clv">CLV +4,5 %</span> · +1,3 u</span></div></div><div class="num">2,30</div></a>
      <a class="rrow" href="{{ route('apuesta') }}"><span class="dchip"><b>4</b><span>oct</span></span><div style="min-width:0"><div style="font-weight:600">Santa Fe – Millonarios</div><div class="kv"><span class="tr tr-e">E</span><b>Marcador exacto 1–1</b><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span><span>cierre 6,50 · <span class="clv">CLV −7,7 %</span> · −0,5 u</span></div></div><div class="num">6,00</div></a>
    </div>
    <p class="meta" style="margin:8px 0 0">Mostrando 7 de 23 · <a href="{{ route('journal') }}">cargar más</a></p>
  </div>

  <div style="padding:24px 16px 0;display:flex;flex-direction:column;gap:10px">
    <h2 class="h2" style="display:flex;align-items:center;gap:10px"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></span>Cómo contamos</h2>
    <p style="margin:0;font-family:Literata,Georgia,serif;font-size:17px;line-height:27px">CLV compara la cuota que tomamos con la de cierre. Si la nuestra es mayor, le ganamos al mercado aunque la apuesta pierda.</p>
    <div class="card" style="padding:4px 16px">
      <div class="step"><span class="n">01</span><span><b>Stake fijo</b>, nunca sube.</span></div>
      <div class="step"><span class="n">02</span><span><b>Publicado es contado</b>, sin excepciones.</span></div>
      <div class="step"><span class="n">03</span><span><b>Commit primero</b>, artículo después.</span></div>
    </div>
    <a href="https://github.com" class="btn btn-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11M8 11l4 4 4-4M5 19h14"/></svg>Descargar CSV completo</a>
  </div>

  <footer style="margin-top:24px;background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA;padding:24px 16px 88px;display:flex;flex-direction:column;gap:18px">
    <div><a href="{{ route('index') }}" style="font-weight:600;font-size:20px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none;display:inline-block;margin-bottom:6px">cuota.bet</a><div class="fl" style="font-family:Literata,Georgia,serif;font-size:14px;line-height:21px">Apuestas fijadas antes del partido. Resultados publicados, ganen o pierdan.</div></div>
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:16px"><div><p class="fh">Secciones</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('journal') }}">Journal</a><a href="{{ route('proximos') }}">Próximos</a><a href="{{ route('resultados') }}">Resultados</a><a href="{{ route('equipo') }}">Equipos</a></div></div><div><p class="fh">Nosotros</p><div class="fl" style="display:flex;flex-direction:column;gap:6px"><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a><a href="{{ route('juego-responsable') }}">Juego responsable</a><a href="#">Privacidad</a></div></div></div>
    <div style="display:grid;grid-template-columns:auto 1fr;gap:6px 12px;align-items:start;padding-top:14px;border-top:1px solid rgba(255,255,255,0.14)"><span style="font-size:12px;font-weight:600;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);border-radius:4px;padding:3px 7px">18+</span><div class="fl" style="font-size:12px;line-height:17px">Apostar implica riesgo. Apuesta solo dinero que puedas perder. Los autores trabajan en la industria y lo declaran. Nada aquí es una recomendación de apuesta.</div></div>
    <div class="fl" style="font-size:12px">© 2026 cuota.bet</div>
  </footer>

  <nav style="position:absolute;left:0;right:0;bottom:0;z-index:20;display:grid;grid-template-columns:repeat(5, minmax(0, 1fr));padding:8px 0 10px;background:#FFFFFF;border-top:1px solid #DAD7CF">
    <a class="tab" href="{{ route('index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</a>
    <a class="tab" href="{{ route('proximos') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos</a>
    <a class="tab" href="{{ route('journal') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</a>
    <a class="tab" href="{{ route('resultados') }}" style="color:#0E6B66;font-weight:600"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</a>
    <button class="tab" type="button" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Menú</button>
  </nav>
</div>
</div>
<div class="v-d">
<div class="root" style="min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column">

  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="max-width:1200px;margin:0 auto;padding:0 40px;box-sizing:border-box;display:flex;align-items:center;gap:40px;height:72px;flex-wrap:wrap">
      <a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:21px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <nav class="nav" style="display:flex;gap:28px;flex-wrap:wrap"><a href="{{ route('index') }}">Inicio</a><a href="{{ route('proximos') }}">Próximos partidos</a><a href="{{ route('journal') }}">Journal</a><a href="{{ route('resultados') }}" class="on">Resultados</a><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a></nav>
      <div style="margin-left:auto;display:flex;align-items:center;gap:16px"><div style="display:flex;align-items:center;gap:8px;height:36px;padding:0 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.3);color:#C9EAE6;width:220px;box-sizing:border-box"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Buscar</label><input id="q" type="search" placeholder="Buscar equipo o apuesta" style="font:inherit;font-size:14px;background:none;border:0;color:#F3F1EA;width:100%;outline:none"></div><span style="font-size:12px;font-weight:600;border:1px solid rgba(255,255,255,0.35);border-radius:4px;padding:2px 6px">18+</span></div>
    </div>
    <div style="background:rgba(0,0,0,0.22);border-top:1px solid rgba(255,255,255,0.12)"><div style="max-width:1200px;margin:0 auto;padding:0 40px;box-sizing:border-box;display:flex;gap:40px;align-items:center;height:48px;font-size:13px;color:#C9EAE6;flex-wrap:wrap">
      <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Análisis · €10</span><b style="font-size:18px">14</b><span style="color:#C2D9F5;font-weight:600">CLV +2,1 %</span><span style="color:#C9EAE6">9 de 14 · −1,4 u</span></a>
      <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Experimento · €5</span><b style="font-size:18px">9</b><span style="color:#C2D9F5;font-weight:600">CLV −0,8 %</span><span style="color:#C9EAE6">3 de 9 · −6,0 u</span></a>
      <a class="como" href="{{ route('metodologia') }}" style="margin-left:auto;color:#C9EAE6;text-decoration:underline;text-underline-offset:3px">Cómo contamos →</a>
    </div></div>
  </header>

  <main style="max-width:1200px;width:100%;margin:0 auto;padding:40px 40px 0;box-sizing:border-box;display:flex;flex-direction:column;gap:40px">

    <section style="display:flex;flex-wrap:wrap;gap:32px;align-items:flex-end;justify-content:space-between">
      <div style="flex:1 1 520px;max-width:660px;display:flex;flex-direction:column;gap:12px">
        <h1 style="font-size:38px;line-height:44px;font-weight:600;letter-spacing:-0.015em;margin:0">Resultados</h1>
        <p style="margin:0;font-family:Literata,Georgia,serif;font-size:19px;line-height:30px">Todas las apuestas desde el 1 de octubre de 2026. Con 23 apuestas ni el CLV ni la ganancia significan nada todavía: hacen falta unas 200 para que la métrica diga algo. Lo que sí se puede verificar hoy es la disciplina — cada fila tiene su commit.</p>
      </div>
      <a href="https://github.com" class="btn btn-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11M8 11l4 4 4-4M5 19h14"/></svg>Descargar CSV completo</a>
    </section>

    <section style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:24px">
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-a" style="font-size:13px">Análisis · €10 flat</span><span class="meta">solo con un argumento</span></div>
        <div style="display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:16px;margin-top:16px">
          <div><div style="font-size:28px;line-height:32px;font-weight:600">14</div><div class="meta">apuestas</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600;color:#1F5FA8">+2,1 %</div><div class="meta">CLV medio</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600">9 / 14</div><div class="meta">le ganaron al cierre</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600">−1,4 u</div><div class="meta">P&amp;L · yield −10 %</div></div>
        </div>
      </div>
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-e" style="font-size:13px">Experimento · €5 flat</span><span class="meta">cuotas largas, en rojo por diseño</span></div>
        <div style="display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:16px;margin-top:16px">
          <div><div style="font-size:28px;line-height:32px;font-weight:600">9</div><div class="meta">apuestas</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600;color:#1F5FA8">−0,8 %</div><div class="meta">CLV medio</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600">3 / 9</div><div class="meta">le ganaron al cierre</div></div>
          <div><div style="font-size:28px;line-height:32px;font-weight:600">−6,0 u</div><div class="meta">P&amp;L · yield −67 %</div></div>
        </div>
      </div>
    </section>

    <section style="display:flex;flex-direction:column;gap:16px">
      <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:12px"><h2 class="h2 ic"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg></span>Todas las apuestas</h2><span class="meta">Mismo orden que el CSV · la columna Commit enlaza al repositorio</span></div>
      <div style="overflow-x:auto;border:1px solid #DAD7CF;border-radius:8px;background:#FFFFFF">
        <table>
          <thead><tr><th>Fecha</th><th>Partido</th><th>Pista</th><th>Selección</th><th class="num">Cuota</th><th class="num">Cierre</th><th class="num">CLV</th><th>Estado</th><th class="num">P&amp;L</th><th>Commit</th></tr></thead>
          <tbody>
            <tr><td class="meta">25 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Nacional – Millonarios</a></td><td><span class="tr tr-a">A</span></td><td>Ambos anotan</td><td class="num">1,78</td><td class="num meta">—</td><td class="num meta">—</td><td><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></td><td class="num meta">—</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">a3f9c21</a></td></tr>
            <tr><td class="meta">17 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Junior – Santa Fe</a></td><td><span class="tr tr-e">E</span></td><td>Más de 3,5 goles</td><td class="num">4,20</td><td class="num">4,15</td><td class="num clv">+1,2 %</td><td><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></td><td class="num">−0,5</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">91be0d4</a></td></tr>
            <tr><td class="meta">12 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Cali – Medellín</a></td><td><span class="tr tr-a">A</span></td><td>Empate</td><td class="num">3,35</td><td class="num">3,22</td><td class="num clv">+4,0 %</td><td><span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span></td><td class="num">+2,35</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">c07a5e2</a></td></tr>
            <tr><td class="meta">11 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Tolima – Pereira</a></td><td><span class="tr tr-a">A</span></td><td>Menos de 2,5 goles</td><td class="num">1,85</td><td class="num">1,86</td><td class="num clv">−0,6 %</td><td><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></td><td class="num">−1,0</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">7d13f88</a></td></tr>
            <tr><td class="meta">10 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Bucaramanga – Once Caldas</a></td><td><span class="tr tr-e">E</span></td><td>Goleador: Sambueza</td><td class="num">5,50</td><td class="num meta">—</td><td class="num meta">—</td><td><span class="pill pill-n"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>Nula</span></td><td class="num">0,0</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">4ea2c10</a></td></tr>
            <tr><td class="meta">5 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">América – Junior</a></td><td><span class="tr tr-a">A</span></td><td>América gana</td><td class="num">2,30</td><td class="num">2,20</td><td class="num clv">+4,5 %</td><td><span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span></td><td class="num">+1,3</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">e5b7a91</a></td></tr>
            <tr><td class="meta">4 oct</td><td><a href="{{ route('apuesta') }}" style="color:#1C2430;text-decoration:none;font-weight:500">Santa Fe – Millonarios</a></td><td><span class="tr tr-e">E</span></td><td>Marcador exacto 1–1</td><td class="num">6,00</td><td class="num">6,50</td><td class="num clv">−7,7 %</td><td><span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></td><td class="num">−0,5</td><td><a href="https://github.com" style="font-family:ui-monospace,Menlo,monospace;font-size:13px">b2c4d07</a></td></tr>
          </tbody>
        </table>
      </div>
      <div class="meta">Mostrando 7 de 23 · <a href="{{ route('resultados') }}">ver todas</a></div>
    </section>

    <details class="pormes" style="display:block">
      <summary style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:12px">
        <h2 class="h2 ic"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg></span>Por mes</h2>
        <span class="meta">CLV en <span style="color:#1F5FA8;font-weight:600">azul</span>; las dos pistas nunca se suman · <span class="pm-toggle" style="color:#0E6B66;font-weight:600"></span></span>
      </summary>
      <div style="overflow-x:auto;border:1px solid #DAD7CF;border-radius:8px;background:#FFFFFF;margin-top:16px">
        <table style="min-width:640px">
          <thead><tr><th>Mes</th><th>Pista</th><th class="num">Apuestas</th><th class="num">Ganadas</th><th class="num">Cuota media</th><th class="num">CLV medio</th><th class="num">P&amp;L (u)</th></tr></thead>
          <tbody>
            <tr><td>Octubre 2026</td><td><span class="tr tr-a">Análisis</span></td><td class="num">14</td><td class="num">6</td><td class="num">1,92</td><td class="num clv">+2,1 %</td><td class="num">−1,4</td></tr>
            <tr><td>Octubre 2026</td><td><span class="tr tr-e">Experimento</span></td><td class="num">9</td><td class="num">1</td><td class="num">4,65</td><td class="num clv">−0,8 %</td><td class="num">−6,0</td></tr>
          </tbody>
        </table>
      </div>
    </details>

    <section style="max-width:660px;display:flex;flex-direction:column;gap:10px">
      <h2 class="h2 ic"><span class="ib" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></span>Cómo contamos</h2>
      <p style="margin:0;font-family:Literata,Georgia,serif;font-size:19px;line-height:30px">CLV compara la cuota que tomamos con la cuota de cierre del mismo mercado. Si la nuestra es mayor, le ganamos al mercado aunque la apuesta pierda. Tres reglas que no cambian:</p>
      <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:6px 20px">
        <div class="step"><span class="n">01</span><span><b>Stake fijo, nunca sube.</b> Si uno de los dos quiere subirlo para recuperar una pérdida, el proyecto se cierra.</span></div>
        <div class="step"><span class="n">02</span><span><b>Publicado es contado.</b> Sin excepciones, sin apuestas «de prueba», sin borrar.</span></div>
        <div class="step"><span class="n">03</span><span><b>Commit primero, artículo después.</b> El registro con hora precede al texto; el repositorio no admite reescribir la historia.</span></div>
      </div>
      <p class="meta" style="margin:4px 0 0"><a href="{{ route('metodologia') }}">Metodología completa</a> · por qué 24 apuestas no prueban nada y qué pasa con mercados sin cierre limpio.</p>
    </section>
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
