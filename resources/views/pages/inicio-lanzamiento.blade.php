@extends('layouts.app')

@section('css-full')
<link rel="stylesheet" href="{{ asset('css/pages/inicio-lanzamiento.full.css') }}">
@endsection

@section('header')
<header style="background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA">
<div style="display:flex;align-items:center;justify-content:space-between;height:56px;padding:0 16px">
<a href="{{ route('index') }}" style="font-weight:600;font-size:19px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none">cuota.bet</a>
<div style="display:flex;align-items:center;gap:6px"><button aria-expanded="false" aria-label="Buscar" class="search" data-toggle="search" type="button"><svg aria-hidden="true" viewbox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg></button><button aria-expanded="false" aria-label="Abrir menú" class="burger" data-toggle="menu"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"></path></svg></button></div>
</div>
<div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:1px;background:rgba(255,255,255,0.12);border-top:1px solid rgba(255,255,255,0.12)">
<div style="padding:10px 16px;background:rgba(0,0,0,0.22)"><span class="tr tr-light">Análisis · €10</span><div style="display:flex;align-items:baseline;gap:8px;margin-top:6px"><span style="font-size:22px;line-height:24px;font-weight:600">1</span><span style="font-size:13px;color:#C9EAE6">pendiente</span></div><div style="font-size:12px;color:#C9EAE6;margin-top:2px">CLV: desde la primera liquidación</div></div>
<div style="padding:10px 16px;background:rgba(0,0,0,0.22)"><span class="tr tr-light">Experimento · €5</span><div style="display:flex;align-items:baseline;gap:8px;margin-top:6px"><span style="font-size:22px;line-height:24px;font-weight:600">1</span><span style="font-size:13px;color:#C9EAE6">pendiente</span></div><div style="font-size:12px;color:#C9EAE6;margin-top:2px">P&amp;L: 0,0 u</div></div>
</div>
</header>
@endsection

@section('footer')
<footer style="margin-top:24px;background:linear-gradient(135deg,#0F3331 0%,#0F3331 38%,#11504B 72%,#0E6B66 100%);color:#F3F1EA;padding:24px 16px 88px;display:flex;flex-direction:column;gap:16px">
<div><a href="{{ route('index') }}" style="font-weight:600;font-size:20px;letter-spacing:-0.02em;color:#F3F1EA;text-decoration:none;display:inline-block;margin-bottom:6px">cuota.bet</a><div class="fl" style="font-family:Literata,Georgia,serif;font-size:14px;line-height:21px">Apuestas fijadas antes del partido. Resultados publicados, ganen o pierdan.</div></div>
<div style="display:grid;grid-template-columns:auto 1fr;gap:6px 12px;align-items:start;padding-top:14px;border-top:1px solid rgba(255,255,255,0.14)"><span style="font-size:12px;font-weight:600;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);border-radius:4px;padding:3px 7px">18+</span><div class="fl" style="font-size:12px;line-height:17px">Apostar implica riesgo. Los autores trabajan en la industria y lo declaran. Nada aquí es una recomendación de apuesta.</div></div>
</footer>
@endsection

@section('bottom-nav')
<nav style="position:absolute;left:0;right:0;bottom:0;z-index:20;display:grid;grid-template-columns:repeat(5, minmax(0, 1fr));padding:8px 0 10px;background:#FFFFFF;border-top:1px solid #DAD7CF">
<a class="tab" href="{{ route('index') }}" style="color:#0E6B66;font-weight:600"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 11 12 4l8 7v9H4z"></path></svg>Inicio</a>
<a class="tab" href="{{ route('proximos') }}"><svg aria-hidden="true" viewbox="0 0 24 24"><rect height="15" rx="2" width="16" x="4" y="5"></rect><path d="M4 10h16M9 3v4M15 3v4"></path></svg>Próximos</a>
<a class="tab" href="{{ route('journal') }}"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"></path></svg>Journal</a>
<a class="tab" href="{{ route('resultados') }}"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"></path></svg>Resultados</a>
<button aria-expanded="false" aria-label="Abrir menú" class="tab" data-toggle="menu" type="button"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>Menú</button>
</nav>
@endsection

@section('content')
<section style="padding:20px 16px 0;display:flex;flex-direction:column;gap:12px">
<p style="margin:0;font-family:Literata,Georgia,serif;font-size:19px;line-height:28px">Empezamos el 1 de octubre con dos apuestas. Nada que mostrar todavía en resultados — y así va a ser durante semanas. Lo que sí hay desde el primer día: cada apuesta fijada con hora y commit antes del partido.</p>
<div class="empty">
<svg aria-hidden="true" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>
<div style="font-weight:600;font-size:16px">Los números llegan despacio, a propósito</div>
<div class="meta">Dos apuestas por semana. Con 24 al año ni siquiera el CLV es estadísticamente significativo; hacen falta unas 200. El contador de arriba crece una fila cada vez, sin saltos.</div>
<a href="{{ route('resultados') }}" style="font-size:14px">Por qué medimos CLV y no ganancia</a>
</div>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:12px">
<div><h2 class="h2">Apuestas fijadas</h2><p class="sub">Las dos primeras. Resultado el domingo.</p></div>
<a class="card edge-a" href="{{ route('apuesta') }}" style="border-radius:12px;padding:18px 16px 16px;text-decoration:none;color:#1C2430;display:flex;flex-direction:column;gap:6px">
<div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>Pendiente</span></div>
<div class="meta"><svg aria-hidden="true" class="ia" viewbox="0 0 24 24"><rect height="15" rx="2" width="16" x="4" y="5"></rect><path d="M4 10h16M9 3v4M15 3v4"></path></svg>Nacional – Millonarios · dom 5 oct, 18:00</div>
<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px"><div style="font-size:22px;line-height:26px;font-weight:600">Ambos anotan</div><div style="font-size:48px;line-height:46px;font-weight:600;letter-spacing:-0.03em">1,78</div></div>
<div class="meta" style="display:flex;justify-content:space-between;padding-top:10px;border-top:1px solid #DAD7CF"><span><svg aria-hidden="true" class="ia" viewbox="0 0 24 24"><path d="M6 3v18M18 3v18M6 12h12"></path><circle cx="6" cy="7" r="2"></circle><circle cx="18" cy="17" r="2"></circle></svg>3b1e9a0 · vie 14:32</span><span style="color:#0E6B66;font-weight:600">Empieza en 2 h</span></div>
</a>
<a class="card" href="{{ route('apuesta') }}" style="padding:14px 16px;text-decoration:none;color:#1C2430;display:flex;flex-direction:column;gap:6px;position:relative;overflow:hidden"><span style="position:absolute;left:0;top:0;height:4px;width:100%;background:linear-gradient(90deg,#8A5A0B,#FAEEDA)"></span>
<div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-e">Experimento · €5</span><span class="pill pill-p"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>Pendiente</span></div>
<div style="font-size:18px;font-weight:600">América – Tolima</div>
<div style="display:flex;justify-content:space-between;align-items:baseline;padding-top:8px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Más de 10,5 corners</span><span style="font-size:22px;font-weight:600">2,45</span></div>
</a>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:12px">
<div><h2 class="h2">Próximos partidos</h2><p class="sub">Una línea por partido, también cuando no apostamos.</p></div>
<div class="card" style="padding:0">
<div style="display:flex;gap:12px;align-items:center;padding:12px 16px;border-bottom:1px solid #DAD7CF"><span class="dchip" style="background:#0E6B66;color:#FFFFFF"><b>5</b><span>oct</span></span><div><div style="font-weight:500">Nacional – Millonarios</div><div class="meta" style="color:#0E6B66;font-weight:600">apuesta fijada</div></div></div>
<div style="display:flex;gap:12px;align-items:center;padding:12px 16px;border-bottom:1px solid #DAD7CF"><span class="dchip"><b>5</b><span>oct</span></span><div><div style="font-weight:500">América – Tolima</div><div class="meta">experimento fijado: corners</div></div></div>
<div style="display:flex;gap:12px;align-items:center;padding:12px 16px"><span class="dchip"><b>6</b><span>oct</span></span><div><div style="font-weight:500">Pereira – Bucaramanga</div><div class="meta">sin apuesta publicada: cuotas sin valor</div></div></div>
</div>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:12px">
<div><h2 class="h2">Qué vas a encontrar aquí</h2><p class="sub">El formato antes de que haya historial.</p></div>
<div class="card" style="padding:4px 16px">
<div class="step"><span class="n">01</span><span><b>Antes del partido:</b> hipótesis, cuota tomada, hora y commit.</span></div>
<div class="step"><span class="n">02</span><span><b>Después:</b> resultado, cuota de cierre, CLV. Gane o pierda.</span></div>
<div class="step"><span class="n">03</span><span><b>Cada mes:</b> retrospectiva de lo que habríamos jugado distinto.</span></div>
</div>
<a class="btn" href="{{ route('resultados') }}">Leer la metodología</a>
</section>
@endsection
