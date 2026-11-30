@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/pages/journal.css') }}">
@endsection

@section('content')
<div style="padding:16px 16px 0">
<h1 style="font-size:30px;line-height:36px;font-weight:600;letter-spacing:-0.01em;margin:0 0 4px">Journal</h1>
<p class="meta" style="margin:0 0 12px">Cada apuesta, fijada antes del partido. 23 en total · <a href="{{ route('resultados') }}">descargar CSV</a></p>
<div class="rail" style="display:flex;gap:8px;overflow-x:auto;scroll-snap-type:x proximity;scrollbar-width:none;padding:0 16px 4px;margin:0 -16px">
<button aria-pressed="true" class="chip">Todas</button>
<button aria-pressed="false" class="chip">Análisis</button>
<button aria-pressed="false" class="chip">Experimento</button>
<button aria-pressed="false" class="chip">Pendientes</button>
<button aria-pressed="false" class="chip">Liquidadas</button>
</div>
</div>
<div class="jlist" style="padding:16px;display:flex;flex-direction:column;gap:10px">
<a class="card edge-a" href="{{ route('apuesta') }}">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>Pendiente</span></div>
<div style="display:flex;gap:12px;align-items:center"><div aria-hidden="true" class="ph ph-photo"><img alt="" src="{{ asset('img/estadio.jpg') }}"/></div><div style="min-width:0"><div style="font-size:18px;line-height:24px;font-weight:600">Nacional – Millonarios</div>
<div class="meta">Liga BetPlay · dom 25 oct, 18:00 · empieza en 2 h 15 min</div></div></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:10px;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Ambos anotan</span><span style="font-size:22px;line-height:26px;font-weight:600">1,78</span></div>
</a>
<a class="card edge-e" href="{{ route('apuesta') }}">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><span class="tr tr-e">Experimento · €5</span><span class="pill pill-l"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"></path></svg>Perdida</span></div>
<div style="display:flex;gap:12px;align-items:center"><div aria-hidden="true" class="ph ph-photo"><img alt="" src="{{ asset('img/balon.jpg') }}"/></div><div style="min-width:0"><div style="font-size:18px;line-height:24px;font-weight:600">Junior – Santa Fe</div>
<div class="meta">Liga BetPlay · sáb 17 oct · 0–0 · <span style="color:#1F5FA8;font-weight:600">CLV +1,2 %</span></div></div></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:10px;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Más de 3,5 goles</span><span style="font-size:22px;line-height:26px;font-weight:600">4,20</span></div>
</a>
<a class="card edge-a" href="{{ route('apuesta') }}">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-g"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="m5 12 4 4 10-10"></path></svg>Ganada</span></div>
<div style="display:flex;gap:12px;align-items:center"><div aria-hidden="true" class="ph ph-photo"><img alt="" src="{{ asset('img/apreton.jpg') }}"/></div><div style="min-width:0"><div style="font-size:18px;line-height:24px;font-weight:600">Cali – Medellín</div>
<div class="meta">Liga BetPlay · dom 12 oct · 1–1 · <span style="color:#1F5FA8;font-weight:600">CLV +4,0 %</span></div></div></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:10px;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Empate</span><span style="font-size:22px;line-height:26px;font-weight:600">3,35</span></div>
</a>
<a class="card edge-a" href="{{ route('apuesta') }}">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-l"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"></path></svg>Perdida</span></div>
<div style="display:flex;gap:12px;align-items:center"><div aria-hidden="true" class="ph ph-photo"><img alt="" src="{{ asset('img/ataque.jpg') }}"/></div><div style="min-width:0"><div style="font-size:18px;line-height:24px;font-weight:600">Tolima – Pereira</div>
<div class="meta">Liga BetPlay · sáb 11 oct · 2–0 · <span style="color:#1F5FA8;font-weight:600">CLV −0,6 %</span></div></div></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:10px;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Menos de 2,5 goles</span><span style="font-size:22px;line-height:26px;font-weight:600">1,85</span></div>
</a>
<a class="card edge-e" href="{{ route('apuesta') }}">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><span class="tr tr-e">Experimento · €5</span><span class="pill pill-n"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M8 12h8"></path></svg>Nula</span></div>
<div style="display:flex;gap:12px;align-items:center"><div aria-hidden="true" class="ph ph-photo"><img alt="" src="{{ asset('img/tunel.jpg') }}"/></div><div style="min-width:0"><div style="font-size:18px;line-height:24px;font-weight:600">Bucaramanga – Once Caldas</div>
<div class="meta">Liga BetPlay · vie 10 oct · partido aplazado</div></div></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:10px;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Goleador: Sambueza</span><span style="font-size:22px;line-height:26px;font-weight:600">5,50</span></div>
</a>
</div>
@endsection
