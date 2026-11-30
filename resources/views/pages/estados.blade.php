@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/pages/estados.css') }}">
@endsection

@section('content')
<section style="padding:16px;display:flex;flex-direction:column;gap:12px">
<h2 class="h2">Botones · tres variantes, cinco estados</h2>
<p class="meta" style="margin:0">Pasa el cursor, pulsa y usa Tab: hover, pressed y focus funcionan de verdad en Play.</p>
<div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
<button class="btn p">Ver análisis</button>
<button class="btn">Descargar CSV</button>
<button class="btn q">Compartir</button>
</div>
<div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
<button class="btn p" disabled="">Disabled</button>
<button aria-busy="true" aria-label="Cargando" class="btn p"><span aria-hidden="true" class="spin"></span></button>
<span class="lbl">← disabled y cargando (mismo ancho)</span>
</div>
<button class="btn p lg">Ver todas las apuestas · 52 px, zona del pulgar</button>
</section>
<section style="padding:8px 0 0;display:flex;flex-direction:column;gap:12px">
<div style="padding:0 16px"><h2 class="h2">Filtros · chips con estado real</h2><p class="meta" style="margin:4px 0 0">Toca para cambiar el filtro; la lista de abajo responde.</p></div>
<div class="rail chips" data-chipgroup="">
<button aria-pressed="true" class="chip">Todas <span style="font-size:12px;opacity:.8">3</span></button><button aria-pressed="false" class="chip">Análisis <span style="font-size:12px;opacity:.8">2</span></button><button aria-pressed="false" class="chip">Experimento <span style="font-size:12px;opacity:.8">1</span></button><button aria-pressed="false" class="chip">Pendientes <span style="font-size:12px;opacity:.8">1</span></button><button aria-pressed="false" class="chip">Liquidadas <span style="font-size:12px;opacity:.8">2</span></button>
</div>
<div style="padding:0 16px;display:flex;flex-direction:column;gap:10px">
<a class="card" href="{{ route('apuesta') }}"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px"><span class="tr tr-a">Análisis</span><span class="pill pill-p">Pendiente</span></div><div style="font-size:16px;font-weight:600">Nacional – Millonarios</div><div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:6px"><span class="meta">Ambos anotan</span><span style="font-size:20px;font-weight:600">1,78</span></div></a><a class="card" href="{{ route('apuesta') }}"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px"><span class="tr tr-e">Experimento</span><span class="pill pill-l">Perdida</span></div><div style="font-size:16px;font-weight:600">Junior – Santa Fe</div><div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:6px"><span class="meta">Más de 3,5 goles</span><span style="font-size:20px;font-weight:600">4,20</span></div></a><a class="card" href="{{ route('apuesta') }}"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px"><span class="tr tr-a">Análisis</span><span class="pill pill-g">Ganada</span></div><div style="font-size:16px;font-weight:600">Cali – Medellín</div><div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:6px"><span class="meta">Empate</span><span style="font-size:20px;font-weight:600">3,35</span></div></a>
</div>
</section>
<section style="padding:24px 0 0;display:flex;flex-direction:column;gap:12px">
<div style="padding:0 16px"><h2 class="h2">Carrusel · scroll-snap nativo</h2><p class="meta" style="margin:4px 0 0">Desliza; el borde de la siguiente tarjeta siempre se ve. Sin autoplay.</p></div>
<div class="rail">
<a class="card" href="{{ route('apuesta') }}"><span class="meta">sáb 24 oct · 20:00</span><div style="font-size:16px;font-weight:600;margin:4px 0">Junior – Santa Fe</div><span class="meta">Sin apuesta: el empate no da valor.</span></a>
<a class="card" href="{{ route('apuesta') }}" style="border-color:#0E6B66"><span class="meta">dom 25 oct · 18:00</span><div style="font-size:16px;font-weight:600;margin:4px 0">Nacional – Millonarios</div><span style="font-size:13px;color:#0E6B66;font-weight:600">Apuesta fijada · 1,78</span></a>
<a class="card" href="{{ route('apuesta') }}"><span class="meta">dom 25 oct · 20:10</span><div style="font-size:16px;font-weight:600;margin:4px 0">América – Tolima</div><span class="meta">Corners: decisión el sábado.</span></a>
</div>
</section>
<section style="padding:24px 0 0;display:flex;flex-direction:column;gap:12px">
<div style="padding:0 16px"><h2 class="h2">Live · partidos en juego</h2><p class="meta" style="margin:4px 0 0">Punto con anillo en petróleo para el minuto en vivo; FT gris; próximos con hora. Se desliza, sin autoplay.</p></div>
<div class="live-rail"><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span aria-hidden="true" class="live-dot"></span>67'</span></div><div class="live-team"><span><span class="live-crest" style="background:#1E7A3C"></span>Nacional</span><span class="sc">1</span></div><div class="live-team"><span><span class="live-crest" style="background:#1F4FA3"></span>Millonarios</span><span class="sc">1</span></div></a><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span aria-hidden="true" class="live-dot"></span>34'</span></div><div class="live-team"><span><span class="live-crest" style="background:#C0392B"></span>América</span><span class="sc">0</span></div><div class="live-team ld"><span><span class="live-crest" style="background:#8A5A0B"></span>Tolima</span><span class="sc">1</span></div></a><a class="live-card on" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min"><span aria-hidden="true" class="live-dot"></span>HT</span></div><div class="live-team ld"><span><span class="live-crest" style="background:#B3262E"></span>Junior</span><span class="sc">2</span></div><div class="live-team"><span><span class="live-crest" style="background:#A1302E"></span>Santa Fe</span><span class="sc">0</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Copa BetPlay</span><span class="live-min ft">FT</span></div><div class="live-team"><span><span class="live-crest" style="background:#2E8B57"></span>Cali</span><span class="sc">1</span></div><div class="live-team"><span><span class="live-crest" style="background:#B3262E"></span>Medellín</span><span class="sc">1</span></div></a><a class="live-card" href="{{ route('apuesta') }}"><div class="live-head"><span>Liga BetPlay</span><span class="live-min next">20:10</span></div><div class="live-team"><span><span class="live-crest" style="background:#8A5A0B"></span>Pereira</span><span class="sc">–</span></div><div class="live-team"><span><span class="live-crest" style="background:#2E8B57"></span>Bucaramanga</span><span class="sc">–</span></div></a></div>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:12px">
<h2 class="h2">Retrospectiva · se abre al tocar</h2>
<div class="card" style="padding:0;overflow:hidden">
<button class="btn q" data-toggle="retro" style="width:100%;justify-content:space-between;height:52px;padding:0 16px;border-radius:0;color:#1C2430"><span style="font-weight:600">Qué habríamos jugado distinto</span><span style="color:#0E6B66"><span data-close="Cerrar" data-label="retro" data-open="Abrir">Abrir</span></span></button>
<div data-panel="retro" hidden="">
<div style="padding:0 16px 16px;font-family:Literata,Georgia,serif;font-size:17px;line-height:27px;border-top:1px solid #DAD7CF;padding-top:12px">El 0–0 no cambia la lectura: Junior generó 2,1 xG y falló dos mano a mano. Volveríamos a jugar más de 3,5 solo a partir de 4,00; a 3,60 ya no.</div>
</div>
</div>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:8px">
<h2 class="h2">Campo · 16 px, foco visible</h2>
<label for="mail" style="font-size:14px;font-weight:500">Correo</label>
<input class="input" id="mail" placeholder="nombre@correo.com" type="email"/>
<span class="lbl">Un correo a la semana. Sin promociones.</span>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:12px">
<h2 class="h2">Menú · bottom sheet</h2>
<p class="meta" style="margin:0">Se abre desde «Menú» en la barra inferior; altura según contenido, se cierra tocando el fondo.</p>
<button class="btn" data-toggle="sheet"><span data-close="Cerrar menú" data-label="sheet" data-open="Abrir menú">Cerrar menú</span></button>
<div data-panel="sheet">
<div style="position:relative;height:330px;background:rgba(28,36,48,0.45);border-radius:12px;overflow:hidden">
<div style="position:absolute;left:0;right:0;bottom:0;background:#FFFFFF;border-radius:16px 16px 0 0;padding:8px 16px 16px;display:flex;flex-direction:column;gap:2px">
<div style="width:36px;height:4px;border-radius:2px;background:#DAD7CF;margin:0 auto 10px"></div>
<a href="{{ route('resultados') }}" style="display:flex;align-items:center;gap:12px;height:48px;text-decoration:none;color:#1C2430;font-size:16px"><svg aria-hidden="true" class="ic" viewbox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"></path></svg>Metodología</a>
<a href="{{ route('index') }}" style="display:flex;align-items:center;gap:12px;height:48px;text-decoration:none;color:#1C2430;font-size:16px"><svg aria-hidden="true" class="ic" viewbox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c0-4 4-6 8-6s8 2 8 6"></path></svg>Autores</a>
<a href="{{ route('index') }}" style="display:flex;align-items:center;gap:12px;height:48px;text-decoration:none;color:#1C2430;font-size:16px"><svg aria-hidden="true" class="ic" viewbox="0 0 24 24"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"></path></svg>Juego responsable</a>
<a href="https://github.com" style="display:flex;align-items:center;gap:12px;height:48px;text-decoration:none;color:#1C2430;font-size:16px"><svg aria-hidden="true" class="ic" viewbox="0 0 24 24"><path d="M6 3v18M18 3v18M6 12h12"></path><circle cx="6" cy="7" r="2"></circle><circle cx="18" cy="17" r="2"></circle></svg>Repositorio</a>
<div style="display:flex;justify-content:space-between;align-items:center;height:48px;border-top:1px solid #DAD7CF;margin-top:6px;font-size:16px"><span>Tema oscuro</span><span style="width:40px;height:24px;border-radius:12px;background:#DAD7CF;position:relative"><span style="position:absolute;top:2px;left:2px;width:20px;height:20px;border-radius:10px;background:#FFFFFF"></span></span></div>
</div>
</div>
</div>
</section>
@endsection
