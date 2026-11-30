@extends('layouts.legacy')

@section('css')
<link rel="stylesheet" href="{{ asset('css/legacy/index.css') }}">
@endsection

@section('content')
<div class="v-m">
<div class="pg root" style="width:100%;max-width:430px;margin:0 auto;min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column;position:relative;overflow:hidden">

  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div style="display:flex;align-items:center;justify-content:space-between;height:56px;padding:0 16px">
      <a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:19px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <div style="display:flex;align-items:center;gap:14px">
        <button class="search" type="button" aria-label="Buscar" aria-expanded="false" data-toggle="search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg></button>
        <button class="burger" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:1px;background:rgba(255,255,255,0.12);border-top:1px solid rgba(255,255,255,0.12)">
      <a class="ctr" href="{{ route('resultados') }}" style="padding:10px 16px;text-decoration:none;color:#F3F1EA;background:rgba(0,0,0,0.22)">
        <span class="tr tr-light">Análisis · €10</span>
        <div style="display:flex;align-items:baseline;gap:8px;margin-top:6px"><span style="font-size:22px;line-height:24px;font-weight:600">14</span><span style="font-size:13px;color:#C2D9F5;font-weight:600">CLV +2,1 %</span></div>
        <div style="font-size:12px;color:#C9EAE6;margin-top:2px">9 de 14 · P&amp;L −1,4 u</div>
      </a>
      <a class="ctr" href="{{ route('resultados') }}" style="padding:10px 16px;text-decoration:none;color:#F3F1EA;background:rgba(0,0,0,0.22)">
        <span class="tr tr-light">Experimento · €5</span>
        <div style="display:flex;align-items:baseline;gap:8px;margin-top:6px"><span style="font-size:22px;line-height:24px;font-weight:600">9</span><span style="font-size:13px;color:#C2D9F5;font-weight:600">CLV −0,8 %</span></div>
        <div style="font-size:12px;color:#C9EAE6;margin-top:2px">3 de 9 · P&amp;L −6,0 u</div>
      </a>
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
    <a class="mi on" aria-current="page" href="{{ route('index') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('proximos') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos partidos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('journal') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('resultados') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('equipo') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/></svg>Equipos</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div class="sec">Más</div>
    <a class="mi" href="{{ route('metodologia') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h6a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H4zM20 5h-6a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h7z"/></svg>Metodología</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('autores') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>Autores</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="{{ route('juego-responsable') }}"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/></svg>Juego responsable</span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a><a class="mi" href="https://github.com" target="_blank" rel="noopener"><span style="display:flex;align-items:center"><svg class="mi-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v18M18 3v18M6 12h12"/><circle cx="6" cy="7" r="2"/><circle cx="18" cy="17" r="2"/></svg>Repositorio<span class="mi-ext">GitHub ↗</span></span><svg style="width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;opacity:.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></a>
    <div style="margin-top:auto;padding-top:16px;font-size:12px;color:#C9EAE6">18+ · Juega con responsabilidad</div>
  </div>
  </div>


  <section style="display:flex;flex-direction:column">
    <div class="ph ph-photo" style="height:260px"><img src="{{ asset('img/estadio.jpg') }}" alt="Estadio colombiano al anochecer, tribuna llena vista desde atrás" style="object-position:center 60%">
      <span class="ph-badge">Próxima apuesta fijada · empieza en 2 h 15 min</span>
      
    </div>
    <a href="{{ route('apuesta') }}" class="card edge-a" style="margin:-44px 16px 0;border-radius:16px;padding:18px 16px 16px;text-decoration:none;color:#1C2430;display:flex;flex-direction:column;gap:6px">
      <div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></div>
      <div class="meta"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg> Nacional – Millonarios · dom 25 oct, 18:00</div>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-top:4px">
        <div style="font-size:22px;line-height:26px;font-weight:600">Ambos anotan</div>
        <div style="font-size:56px;line-height:52px;font-weight:600;letter-spacing:-0.03em">1,78</div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding-top:10px;border-top:1px solid #DAD7CF" class="meta">
        <span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v18M18 3v18M6 12h12"/><circle cx="6" cy="7" r="2"/><circle cx="18" cy="17" r="2"/></svg> a3f9c21 · vie 14:32 COT</span>
        <span style="color:#0E6B66;font-weight:600">BetPlay</span>
      </div>
    </a>
  </section>

  <section style="padding:20px 16px 0;display:flex;flex-direction:column;gap:10px"><div class="meta">Cómo se verifica · <a href="{{ route('metodologia') }}">metodología</a></div><div class="verif vert">
      <a href="{{ route('resultados') }}"><span class="n">01</span><span><b>Antes del partido</b>hipótesis, cuota y stake, con hora COT</span></a>
      <a href="{{ route('resultados') }}"><span class="n">02</span><span><b>Registro público</b>commit en el repositorio y canal con marca de tiempo</span></a>
      <a href="{{ route('resultados') }}"><span class="n">03</span><span><b>Resultado sin borrar</b>gane o pierda, con cuota de cierre y CLV</span></a>
    </div></section>

  <section style="margin-top:24px;padding:24px 0;background:#E1F3F1;display:flex;flex-direction:column;gap:12px">
    <div style="padding:0 16px"><h2 class="h2">Próximos partidos</h2><p class="sub">Una línea por partido, también cuando no apostamos.</p></div>
    <div class="rail">
      <a class="mcard" href="{{ route('apuesta') }}"><span class="dchip" aria-hidden="true"><b>24</b><span>oct</span></span><span class="meta">sáb 20:00 · Metropolitano</span><span class="titulo" style="font-size:16px;font-weight:600">Junior – Santa Fe</span><div class="odds"><span>1,95</span><span>3,40</span><span>3,70</span></div><span class="meta" style="font-size:13px">Sin apuesta publicada: la cuota del empate no da valor.</span></a>
      <a class="mcard edge-a" href="{{ route('apuesta') }}" style="position:relative;overflow:hidden"><span class="dchip on" aria-hidden="true"><b>25</b><span>oct</span></span><span class="meta">dom 18:00 · Atanasio</span><span class="titulo" style="font-size:16px;font-weight:600">Nacional – Millonarios</span><div class="odds"><span>2,10</span><span>3,30</span><span>3,40</span></div><span style="font-size:13px;color:#0E6B66;font-weight:600">Apuesta fijada: ambos anotan 1,78</span></a>
      <a class="mcard" href="{{ route('apuesta') }}"><span class="dchip" aria-hidden="true"><b>25</b><span>oct</span></span><span class="meta">dom 20:10 · Pascual</span><span class="titulo" style="font-size:16px;font-weight:600">América – Tolima</span><div class="odds"><span>2,25</span><span>3,10</span><span>3,30</span></div><span class="meta" style="font-size:13px">Miramos corners; decisión el sábado.</span></a>
    </div>
  </section>

  <section style="padding:24px 0 0;display:flex;flex-direction:column;gap:12px">
    <div style="padding:0 16px;display:flex;justify-content:space-between;align-items:baseline"><h2 class="h2">Equipos</h2><a href="{{ route('equipo') }}" style="font-size:14px">Todos</a></div>
    <div class="rail" style="gap:16px">
      <a href="{{ route('equipo') }}" style="flex:0 0 72px;display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:#1C2430;font-size:12px;text-align:center"><span class="crest" style="background:#1E7A3C">NAC</span>Nacional<span class="meta" style="font-size:11px">4 apuestas</span></a>
      <a href="{{ route('equipo') }}" style="flex:0 0 72px;display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:#1C2430;font-size:12px;text-align:center"><span class="crest" style="background:#1F4FA3">MIL</span>Millonarios<span class="meta" style="font-size:11px">3 apuestas</span></a>
      <a href="{{ route('equipo') }}" style="flex:0 0 72px;display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:#1C2430;font-size:12px;text-align:center"><span class="crest" style="background:#B3262E">JUN</span>Junior<span class="meta" style="font-size:11px">3 apuestas</span></a>
      <a href="{{ route('equipo') }}" style="flex:0 0 72px;display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:#1C2430;font-size:12px;text-align:center"><span class="crest" style="background:#C0392B">AME</span>América<span class="meta" style="font-size:11px">2 apuestas</span></a>
      <a href="{{ route('equipo') }}" style="flex:0 0 72px;display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:#1C2430;font-size:12px;text-align:center"><span class="crest" style="background:#2E8B57">CAL</span>Cali<span class="meta" style="font-size:11px">2 apuestas</span></a>
    </div>
  </section>

  <section class="jsec" style="padding:28px 16px 0;display:flex;flex-direction:column;gap:4px">
    <div style="margin-bottom:8px"><h2 class="h2">Último en el journal</h2><p class="sub">Análisis, experimentos y lo que habríamos jugado distinto.</p></div>
    <a class="jrow" href="{{ route('apuesta') }}" style="text-decoration:none;color:#1C2430;display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #DAD7CF"><div class="ph ph-photo thumb"><img src="{{ asset('img/balon.jpg') }}" alt="Balón solitario bajo la lluvia"></div><div style="display:flex;flex-direction:column;gap:4px;min-width:0"><span class="meta"><span class="tr tr-e">Experimento</span> · <span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></span><span class="titulo" style="font-size:16px;line-height:22px;font-weight:600">Junior – Santa Fe: más de 3,5 goles a 4,20 y por qué igual lo volveríamos a jugar</span><span class="meta" style="font-size:13px">17 oct · 5 min</span></div></a>
    <a class="jrow" href="{{ route('apuesta') }}" style="text-decoration:none;color:#1C2430;display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #DAD7CF"><div class="ph ph-photo thumb"><img src="{{ asset('img/apreton.jpg') }}" alt="Apretón de manos tras el pitido final"></div><div style="display:flex;flex-direction:column;gap:4px;min-width:0"><span class="meta"><span class="tr tr-a">Análisis</span> · <span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span></span><span class="titulo" style="font-size:16px;line-height:22px;font-weight:600">Cali – Medellín: el empate que el mercado no quería ver</span><span class="meta" style="font-size:13px">12 oct · 4 min</span></div></a>
    <a class="jrow" href="{{ route('resultados') }}" style="text-decoration:none;color:#1C2430;display:flex;gap:12px;padding:12px 0"><div class="phg" style="width:84px;height:84px;border-radius:8px;position:relative;overflow:hidden;background:#E1F3F1;border:1px dashed #8FC7C0;box-sizing:border-box;display:flex;align-items:center;justify-content:center;flex:0 0 84px" aria-hidden="true"><svg viewBox="0 0 100 100" preserveAspectRatio="none" style="position:absolute;inset:0;width:100%;height:100%"><line x1="0" y1="0" x2="100" y2="100" stroke="#8FC7C0" stroke-width="0.6" vector-effect="non-scaling-stroke"/><line x1="100" y1="0" x2="0" y2="100" stroke="#8FC7C0" stroke-width="0.6" vector-effect="non-scaling-stroke"/><line x1="50" y1="0" x2="50" y2="100" stroke="#8FC7C0" stroke-width="0.4" stroke-dasharray="2 2" vector-effect="non-scaling-stroke"/><line x1="0" y1="50" x2="100" y2="50" stroke="#8FC7C0" stroke-width="0.4" stroke-dasharray="2 2" vector-effect="non-scaling-stroke"/></svg><span style="position:relative;z-index:1;background:#FFFFFF;border:1px solid #8FC7C0;border-radius:4px;padding:3px 8px;font-size:12px;line-height:14px;font-weight:600;color:#0E6B66;white-space:nowrap">16:9</span></div><div style="display:flex;flex-direction:column;gap:4px;min-width:0"><span class="meta">Metodología</span><span class="titulo" style="font-size:16px;line-height:22px;font-weight:600">Qué es CLV y por qué es nuestra métrica principal, no la ganancia</span><span class="meta" style="font-size:13px">1 oct · 7 min</span></div></a>
    <a href="{{ route('journal') }}" class="btn" style="margin-top:12px">Ver todo el journal</a>
  </section>

  <section class="autores" style="margin-top:28px;padding:24px 16px;background:#1C2430;background-image:linear-gradient(315deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA;display:flex;flex-direction:column;gap:14px">
    <div><h2 class="h2" style="color:#F3F1EA">Quiénes apuestan</h2><p class="sub" style="color:#C9EAE6">Dos personas, nombres reales, una cuenta de apuestas.</p></div>
    <a class="autor fila" href="{{ route('autores') }}" style="display:flex;gap:14px;align-items:center;text-decoration:none;color:#F3F1EA;padding:12px 0;border-top:1px solid rgba(255,255,255,0.12)"><div class="ph ph-photo" style="width:56px;height:56px;border-radius:28px;flex:0 0 56px"><img src="{{ asset('img/autor-jc.jpg') }}" alt="Juan Camilo R." style="object-position:center 20%"></div><div><div class="nombre" style="font-weight:600">Juan Camilo R.</div><div style="font-size:13px;color:#DCE5E3">Elige, escribe y apuesta. Trabaja en la industria.</div><div style="font-size:13px;color:#C2D9F5;font-weight:600;margin-top:2px">CLV +2,1 % · 14 apuestas</div></div></a>
    <a class="autor fila" href="{{ route('autores') }}" style="display:flex;gap:14px;align-items:center;text-decoration:none;color:#F3F1EA;padding:12px 0;border-top:1px solid rgba(255,255,255,0.12)"><div class="ph ph-photo" style="width:56px;height:56px;border-radius:28px;flex:0 0 56px"><img src="{{ asset('img/autor-af.jpg') }}" alt="Andrés F." style="object-position:center 20%"></div><div><div class="nombre" style="font-weight:600">Andrés F.</div><div style="font-size:13px;color:#DCE5E3">Datos, cuotas y el repositorio. No apuesta.</div></div></a>
  </section>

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
    <a class="tab" href="{{ route('index') }}" style="color:#0E6B66;font-weight:600"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z"/></svg>Inicio</a>
    <a class="tab" href="{{ route('proximos') }}"><span class="dot" aria-hidden="true"></span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg>Próximos</a>
    <a class="tab" href="{{ route('journal') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg>Journal</a>
    <a class="tab" href="{{ route('resultados') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>Resultados</a>
    <button class="tab" type="button" aria-label="Abrir menú" aria-expanded="false" data-toggle="menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Menú</button>
  </nav>
</div>
</div>
<div class="v-d">
<div class="root" style="min-height:100vh;box-sizing:border-box;background:#F8F6F1;color:#1C2430;display:flex;flex-direction:column">

  <!-- Fase 6: cabecera -->
  <header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div class="wrap" style="display:flex;align-items:center;gap:40px;height:72px;flex-wrap:wrap">
      <a class="logo" href="{{ route('index') }}" style="font-weight:600;font-size:21px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
      <nav class="nav" style="display:flex;gap:28px;flex-wrap:wrap">
        <a href="{{ route('index') }}" class="on">Inicio</a><a href="{{ route('proximos') }}">Próximos partidos</a><a href="{{ route('journal') }}">Journal</a><a href="{{ route('resultados') }}">Resultados</a><a href="{{ route('metodologia') }}">Metodología</a><a href="{{ route('autores') }}">Autores</a>
      </nav>
      <div style="margin-left:auto;display:flex;align-items:center;gap:16px">
        <label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Buscar</label>
        <div style="display:flex;align-items:center;gap:8px;height:36px;padding:0 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.3);color:#C9EAE6;width:220px;box-sizing:border-box"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg><input id="q" type="search" placeholder="Buscar equipo o apuesta" style="font:inherit;font-size:14px;background:none;border:0;color:#F3F1EA;width:100%;outline:none"></div>
        <span style="font-size:12px;font-weight:600;border:1px solid rgba(255,255,255,0.35);border-radius:4px;padding:2px 6px">18+</span>
      </div>
    </div>
    <div style="background:rgba(0,0,0,0.22);border-top:1px solid rgba(255,255,255,0.12)">
      <div class="wrap" style="display:flex;gap:40px;align-items:center;height:48px;font-size:13px;color:#C9EAE6;flex-wrap:wrap">
        <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Análisis · €10</span><b style="font-size:18px">14</b><span style="color:#C2D9F5;font-weight:600">CLV +2,1 %</span><span style="color:#C9EAE6">9 de 14 · −1,4 u</span></a>
        <a class="ctr" href="{{ route('resultados') }}" style="text-decoration:none;color:#F3F1EA;display:flex;align-items:center;gap:10px;padding:6px 10px;margin:0 -10px"><span class="tr tr-light">Experimento · €5</span><b style="font-size:18px">9</b><span style="color:#C2D9F5;font-weight:600">CLV −0,8 %</span><span style="color:#C9EAE6">3 de 9 · −6,0 u</span></a>
        <a class="como" href="{{ route('metodologia') }}" style="margin-left:auto;color:#C9EAE6;text-decoration:underline;text-underline-offset:3px">Cómo contamos →</a>
      </div>
    </div>
  </header>

  <div style="background:#FFFFFF;border-bottom:1px solid #DAD7CF"><div class="wrap" style="display:flex;align-items:center;gap:16px"><span class="live-min" style="flex:0 0 auto;font-size:13px"><span class="live-dot" aria-hidden="true"></span>En juego</span><div class="live-rail desk"><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span class="live-dot" aria-hidden="true"></span>67'</span></div><div class="live-team"><span><span class="live-crest" style="background:#1E7A3C"></span>Nacional</span><span class="sc">1</span></div><div class="live-team"><span><span class="live-crest" style="background:#1F4FA3"></span>Millonarios</span><span class="sc">1</span></div></a><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span class="live-dot" aria-hidden="true"></span>34'</span></div><div class="live-team"><span><span class="live-crest" style="background:#C0392B"></span>América</span><span class="sc">0</span></div><div class="live-team ld"><span><span class="live-crest" style="background:#8A5A0B"></span>Tolima</span><span class="sc">1</span></div></a><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span class="live-dot" aria-hidden="true"></span>HT</span></div><div class="live-team ld"><span><span class="live-crest" style="background:#B3262E"></span>Junior</span><span class="sc">2</span></div><div class="live-team"><span><span class="live-crest" style="background:#A1302E"></span>Santa Fe</span><span class="sc">0</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Copa BetPlay</span><span class="live-min ft">FT</span></div><div class="live-team"><span><span class="live-crest" style="background:#2E8B57"></span>Cali</span><span class="sc">1</span></div><div class="live-team"><span><span class="live-crest" style="background:#B3262E"></span>Medellín</span><span class="sc">1</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min next">20:10</span></div><div class="live-team"><span><span class="live-crest" style="background:#8A5A0B"></span>Pereira</span><span class="sc">–</span></div><div class="live-team"><span><span class="live-crest" style="background:#2E8B57"></span>Bucaramanga</span><span class="sc">–</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min next">21:00</span></div><div class="live-team"><span><span class="live-crest" style="background:#B3262E"></span>Once Caldas</span><span class="sc">–</span></div><div class="live-team"><span><span class="live-crest" style="background:#C47F17"></span>Envigado</span><span class="sc">–</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min next">dom 16:00</span></div><div class="live-team"><span><span class="live-crest" style="background:#2E8B57"></span>Equidad</span><span class="sc">–</span></div><div class="live-team"><span><span class="live-crest" style="background:#8A5A0B"></span>Alianza</span><span class="sc">–</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Copa BetPlay</span><span class="live-min ft">FT</span></div><div class="live-team ld"><span><span class="live-crest" style="background:#B3262E"></span>Medellín</span><span class="sc">2</span></div><div class="live-team"><span><span class="live-crest" style="background:#1F4FA3"></span>Llaneros</span><span class="sc">0</span></div></a></div><div class="live-nav"><button type="button" aria-label="Partidos anteriores" data-scroll="-1"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button><button type="button" aria-label="Más partidos" data-scroll="1"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button></div></div></div>

  <!-- Fase 2: hero en dos capas -->
  <section class="wrap" style="padding-top:40px;display:grid;grid-template-columns:minmax(0, 1.1fr) minmax(0, 1fr);gap:48px;align-items:center">
    <div style="display:flex;flex-direction:column;gap:20px">
      <h1 style="font-size:44px;line-height:50px;font-weight:600;letter-spacing:-0.02em;margin:0">Apuestas reales, fijadas en público antes del partido.</h1>
      <p style="margin:0;font-family:Literata,Georgia,serif;font-size:20px;line-height:31px;max-width:560px">Un journal sobre la Liga BetPlay. Cada entrada queda registrada con hora y commit antes del pitazo inicial. No vendemos ganancias: medimos si le ganamos a la cuota de cierre.</p>
      <div style="display:flex;gap:12px;align-items:center"><a href="{{ route('journal') }}" class="btn btn-p">Ver el journal</a><a href="{{ route('metodologia') }}" class="btn">Cómo contamos</a></div>
    </div>
    <div style="position:relative;padding-bottom:56px">
      <div class="ph ph-photo" style="height:340px;border-radius:16px"><img src="{{ asset('img/estadio.jpg') }}" alt="Estadio colombiano al anochecer, tribuna llena vista desde atrás" style="object-position:center 55%"><span class="ph-badge">Próxima apuesta fijada · empieza en 2 h 15 min</span></div>
      <a href="{{ route('apuesta') }}" class="card edge-a" style="position:absolute;left:24px;right:24px;bottom:0;border-radius:16px;padding:22px 24px 18px;text-decoration:none;color:#1C2430;display:flex;flex-direction:column;gap:6px">
        <div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Pendiente</span></div>
        <div class="meta"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M4 10h16M9 3v4M15 3v4"></path></svg> Nacional – Millonarios · dom 25 oct, 18:00 · Atanasio Girardot</div>
        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px"><div style="font-size:24px;line-height:28px;font-weight:600">Ambos anotan</div><div style="font-size:64px;line-height:58px;font-weight:600;letter-spacing:-0.03em">1,78</div></div>
        <div class="meta" style="display:flex;justify-content:space-between;padding-top:10px;border-top:1px solid #DAD7CF"><span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v18M18 3v18M6 12h12"></path><circle cx="6" cy="7" r="2"></circle><circle cx="18" cy="17" r="2"></circle></svg> a3f9c21 · vie 23 oct, 14:32 COT</span><span style="color:#0E6B66;font-weight:600">BetPlay · $40.000 · €10</span></div>
      </a>
    </div>
  </section>

  <section class="wrap" style="padding-top:28px;display:flex;flex-direction:column;gap:8px"><div class="meta">Cómo se verifica cada apuesta · <a href="{{ route('metodologia') }}">metodología completa</a></div><div class="verif">
      <a href="{{ route('resultados') }}"><span class="n">01</span><span><b>Antes del partido</b>hipótesis, cuota y stake, con hora COT</span></a>
      <a href="{{ route('resultados') }}"><span class="n">02</span><span><b>Registro público</b>commit en el repositorio y canal con marca de tiempo</span></a>
      <a href="{{ route('resultados') }}"><span class="n">03</span><span><b>Resultado sin borrar</b>gane o pierda, con cuota de cierre y CLV</span></a>
    </div></section>

  <!-- Fase 3: franja alterna -->
  <section style="margin-top:56px;padding:40px 0;background:#E1F3F1">
    <div class="wrap" style="display:grid;grid-template-columns:minmax(0, 1.4fr) minmax(0, 1fr);gap:48px;align-items:flex-start">
      <div style="display:flex;flex-direction:column;gap:16px">
        <div><h2 class="h2">Próximos partidos</h2><p class="sub">Una línea por partido, también cuando no apostamos.</p></div>
        <div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden">
          <a class="row" href="{{ route('apuesta') }}"><span class="dchip" aria-hidden="true"><b>24</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500;font-size:16px">Junior – Santa Fe</div><div class="meta">20:00 · Metropolitano · sin apuesta publicada: la cuota del empate no da valor</div></div><span class="meta" style="white-space:nowrap">1,95 · 3,40 · 3,70</span></a>
          <a class="row fijada" href="{{ route('apuesta') }}" style="background:#E1F3F1"><span class="dchip on" aria-hidden="true"><b>25</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500;font-size:16px">Nacional – Millonarios</div><div class="meta">18:00 · Atanasio Girardot · <span style="color:#0E6B66;font-weight:600">apuesta fijada: ambos anotan 1,78</span></div></div><span class="meta" style="white-space:nowrap">2,10 · 3,30 · 3,40</span></a>
          <a class="row" href="{{ route('apuesta') }}"><span class="dchip" aria-hidden="true"><b>25</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500;font-size:16px">América – Tolima</div><div class="meta">20:10 · Pascual Guerrero · miramos el mercado de corners; decisión el sábado</div></div><span class="meta" style="white-space:nowrap">2,25 · 3,10 · 3,30</span></a>
          <a class="row" href="{{ route('apuesta') }}"><span class="dchip" aria-hidden="true"><b>26</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500;font-size:16px">Pereira – Bucaramanga</div><div class="meta">19:30 · Hernán Ramírez · sin apuesta publicada</div></div><span class="meta" style="white-space:nowrap">2,40 · 3,05 · 3,10</span></a>
          <a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><span class="dchip" aria-hidden="true"><b>27</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500;font-size:16px">Cali – Once Caldas</div><div class="meta">18:00 · Palmaseca · sin apuesta publicada</div></div><span class="meta" style="white-space:nowrap">1,80 · 3,50 · 4,40</span></a>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;gap:16px">
        <div><h2 class="h2">Equipos</h2><p class="sub">Un hub por club con nuestras apuestas.</p></div>
        <div style="display:flex;flex-direction:column;gap:10px">
          <a href="{{ route('equipo') }}" class="card" style="display:flex;align-items:center;gap:14px;padding:12px 16px;text-decoration:none;color:#1C2430"><span class="crest" style="background:#1E7A3C">NAC</span><span><span style="font-weight:600;display:block">Nacional</span><span class="meta">4 apuestas · <span style="color:#1F5FA8;font-weight:600">CLV +2,8 %</span></span></span></a>
          <a href="{{ route('equipo') }}" class="card" style="display:flex;align-items:center;gap:14px;padding:12px 16px;text-decoration:none;color:#1C2430"><span class="crest" style="background:#1F4FA3">MIL</span><span><span style="font-weight:600;display:block">Millonarios</span><span class="meta">3 apuestas · <span style="color:#1F5FA8;font-weight:600">CLV +0,4 %</span></span></span></a>
          <a href="{{ route('equipo') }}" class="card" style="display:flex;align-items:center;gap:14px;padding:12px 16px;text-decoration:none;color:#1C2430"><span class="crest" style="background:#B3262E">JUN</span><span><span style="font-weight:600;display:block">Junior</span><span class="meta">3 apuestas · <span style="color:#1F5FA8;font-weight:600">CLV −1,0 %</span></span></span></a>
          <a href="{{ route('equipo') }}" class="card" style="display:flex;align-items:center;gap:14px;padding:12px 16px;text-decoration:none;color:#1C2430"><span class="crest" style="background:#C0392B">AME</span><span><span style="font-weight:600;display:block">América</span><span class="meta">2 apuestas · <span style="color:#1F5FA8;font-weight:600">CLV +3,1 %</span></span></span></a>
        </div>
      </div>
    </div>
  </section>

  <section class="wrap" style="padding-top:48px;display:flex;flex-direction:column;gap:20px">
    <div style="display:flex;justify-content:space-between;align-items:flex-end"><div><h2 class="h2">Último en el journal</h2><p class="sub">Análisis, experimentos y lo que habríamos jugado distinto.</p></div><a href="{{ route('journal') }}" class="btn">Todas las entradas</a></div>
    <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:32px">
      <a href="{{ route('apuesta') }}" class="post"><div class="ph ph-photo" style="height:180px;border-radius:12px"><img src="{{ asset('img/balon.jpg') }}" alt="Balón solitario bajo la lluvia"></div><span class="meta"><span class="tr tr-e">Experimento</span> &nbsp;Retrospectiva · <span class="pill pill-l"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="M6 6l12 12M18 6 6 18"/></svg>Perdida</span></span><span class="titulo" style="font-size:20px;line-height:26px;font-weight:600">Junior – Santa Fe: más de 3,5 goles a 4,20 y por qué igual lo volveríamos a jugar</span><span class="meta">17 oct · Juan Camilo R. · 5 min</span></a>
      <a href="{{ route('apuesta') }}" class="post"><div class="ph ph-photo" style="height:180px;border-radius:12px"><img src="{{ asset('img/apreton.jpg') }}" alt="Apretón de manos tras el pitido final"></div><span class="meta"><span class="tr tr-a">Análisis</span> &nbsp;Retrospectiva · <span class="pill pill-g"><svg class="ia" viewBox="0 0 24 24" aria-hidden="true" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px"><path d="m5 12 4 4 10-10"/></svg>Ganada</span></span><span class="titulo" style="font-size:20px;line-height:26px;font-weight:600">Cali – Medellín: el empate que el mercado no quería ver</span><span class="meta">12 oct · Juan Camilo R. · 4 min</span></a>
      <a href="{{ route('resultados') }}" class="post"><div class="phg" style="width:100%;height:180px;border-radius:12px;position:relative;overflow:hidden;background:#E1F3F1;border:1px dashed #8FC7C0;box-sizing:border-box;display:flex;align-items:center;justify-content:center;flex:0 0 180px;min-height:180px;max-height:180px" aria-hidden="true"><svg viewBox="0 0 100 100" preserveAspectRatio="none" style="position:absolute;inset:0;width:100%;height:100%"><line x1="0" y1="0" x2="100" y2="100" stroke="#8FC7C0" stroke-width="0.6" vector-effect="non-scaling-stroke"/><line x1="100" y1="0" x2="0" y2="100" stroke="#8FC7C0" stroke-width="0.6" vector-effect="non-scaling-stroke"/><line x1="50" y1="0" x2="50" y2="100" stroke="#8FC7C0" stroke-width="0.4" stroke-dasharray="2 2" vector-effect="non-scaling-stroke"/><line x1="0" y1="50" x2="100" y2="50" stroke="#8FC7C0" stroke-width="0.4" stroke-dasharray="2 2" vector-effect="non-scaling-stroke"/></svg><span style="position:relative;z-index:1;background:#FFFFFF;border:1px solid #8FC7C0;border-radius:4px;padding:3px 8px;font-size:12px;line-height:14px;font-weight:600;color:#0E6B66;white-space:nowrap">16:9</span></div><span class="meta">Metodología</span><span class="titulo" style="font-size:20px;line-height:26px;font-weight:600">Qué es CLV y por qué es nuestra métrica principal, no la ganancia</span><span class="meta">1 oct · ambos autores · 7 min</span></a>
    </div>
  </section>

  <section class="autores" style="margin-top:56px;padding:40px 0;background:#1C2430;background-image:linear-gradient(315deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
    <div class="wrap" style="display:grid;grid-template-columns:minmax(0, 1fr) minmax(0, 2fr);gap:48px;align-items:start">
      <div><h2 class="h2" style="color:#F3F1EA">Quiénes apuestan</h2><p class="sub" style="color:#C9EAE6">Dos personas, nombres reales, una sola cuenta de apuestas. Lo que ganamos y perdemos es nuestro.</p></div>
      <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:24px">
        <a class="autor" href="{{ route('autores') }}" style="display:flex;gap:16px;text-decoration:none;color:#F3F1EA;padding:20px;border:1px solid rgba(255,255,255,0.18);border-radius:12px;align-items:flex-start"><div class="ph ph-photo" style="width:72px;height:72px;border-radius:36px;flex:0 0 72px"><img src="{{ asset('img/autor-jc.jpg') }}" alt="Juan Camilo R." style="object-position:center 20%"></div><div><div class="nombre" style="font-weight:600;font-size:16px">Juan Camilo R.</div><div style="font-size:14px;line-height:20px;color:#DCE5E3;margin:4px 0 6px">Medellín. Elige los partidos, escribe y pone cada apuesta con su cuenta. Trabaja en la industria de apuestas.</div><div style="font-size:14px;color:#C2D9F5;font-weight:600">CLV +2,1 % · 14 apuestas</div></div></a>
        <a class="autor" href="{{ route('autores') }}" style="display:flex;gap:16px;text-decoration:none;color:#F3F1EA;padding:20px;border:1px solid rgba(255,255,255,0.18);border-radius:12px;align-items:flex-start"><div class="ph ph-photo" style="width:72px;height:72px;border-radius:36px;flex:0 0 72px"><img src="{{ asset('img/autor-af.jpg') }}" alt="Andrés F." style="object-position:center 20%"></div><div><div class="nombre" style="font-weight:600;font-size:16px">Andrés F.</div><div style="font-size:14px;line-height:20px;color:#DCE5E3;margin:4px 0 6px">Datos, cuotas, estadística y el repositorio. No apuesta.</div><div style="font-size:14px;color:#C9EAE6">Mantiene el CSV y el feed de cuotas</div></div></a>
      </div>
    </div>
  </section>

  <!-- Fase 5: footer -->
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
