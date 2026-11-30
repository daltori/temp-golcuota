@extends('layouts.app')

@section('content')
<div class="ph ph-photo" style="height:150px"><img alt="Guantes de portero sobre la línea de gol" src="{{ asset('img/guantes.jpg') }}" style="object-position:center 45%"/></div>
<div class="hub-head" style="padding:0 16px;margin-top:-36px;position:relative;z-index:2;display:flex;align-items:flex-start;gap:14px">
<div style="flex:0 0 72px;width:72px;height:72px;border-radius:50%;background:#FFFFFF;border:3px solid #F8F6F1;box-shadow:0 0 0 1px #DAD7CF;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:16px;color:#0E6B66">NAC</div>
<div style="padding-top:44px;min-width:0"><h1 style="font-size:24px;line-height:28px;font-weight:600;margin:0;text-wrap:balance">Atlético Nacional</h1><div class="meta">Liga BetPlay · 2.º · 32 pts · 4 apuestas nuestras</div></div>
</div>
<div style="padding:16px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px">
<div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;padding:12px"><div class="meta" style="font-size:12px">Forma</div><div style="display:flex;gap:4px;margin-top:6px"><span class="f frm-w">G</span><span class="f frm-w">G</span><span class="f frm-d">E</span><span class="f frm-l">P</span><span class="f frm-w">G</span></div></div>
<div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;padding:12px"><div class="meta" style="font-size:12px">xG en contra</div><div style="font-size:20px;line-height:24px;font-weight:600;margin-top:4px">1,4</div></div>
<div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;padding:12px"><div class="meta" style="font-size:12px">Nuestro CLV</div><div style="font-size:20px;line-height:24px;font-weight:600;margin-top:4px;color:#1F5FA8">+2,8 %</div></div>
</div>
<section style="padding:8px 0 0;display:flex;flex-direction:column;gap:10px">
<div style="display:flex;justify-content:space-between;align-items:baseline;padding:0 16px"><h2 class="h2">Próximo partido</h2><span class="meta">en <b style="color:#1C2430">2 h 15 min</b></span></div>
<a href="{{ route('apuesta') }}" style="margin:0 16px;background:#FFFFFF;border:1px solid #0E6B66;border-radius:12px;padding:16px;text-decoration:none;color:#1C2430;display:flex;flex-direction:column;gap:6px">
<div style="display:flex;justify-content:space-between;align-items:center"><span class="tr tr-a">Análisis · €10</span><span class="pill pill-p"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>Pendiente</span></div>
<div style="font-size:18px;font-weight:600">Nacional – Millonarios</div>
<div class="meta">dom 25 oct, 18:00 · Atanasio Girardot</div>
<div style="display:flex;justify-content:space-between;align-items:baseline;padding-top:10px;border-top:1px solid #DAD7CF"><span style="font-weight:500">Ambos anotan</span><span style="font-size:24px;line-height:28px;font-weight:600">1,78</span></div>
</a>
</section>
<section style="padding:24px 0 0;display:flex;flex-direction:column;gap:10px">
<div style="padding:0 16px"><h2 class="h2">Nuestras apuestas con Nacional</h2><p class="meta" style="margin:4px 0 0">3 liquidadas · 2 ganadas · CLV medio +2,8 %</p></div>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden">
<a class="row" href="{{ route('apuesta') }}"><div><div style="font-weight:500">Cali – Nacional · Empate 3,35</div><div class="meta">12 oct · <span style="color:#1F5FA8;font-weight:600">CLV +4,0 %</span></div></div><span class="pill pill-g"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="m5 12 4 4 10-10"></path></svg>Ganada</span></a>
<a class="row" href="{{ route('apuesta') }}"><div><div style="font-weight:500">Nacional – Junior · Más de 2,5 · 1,90</div><div class="meta">Fecha 4 · <span style="color:#1F5FA8;font-weight:600">CLV +1,1 %</span></div></div><span class="pill pill-g"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="m5 12 4 4 10-10"></path></svg>Ganada</span></a>
<a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><div><div style="font-weight:500">Nacional – Santa Fe · Nacional gana · 1,70</div><div class="meta">Fecha 2 · <span style="color:#1F5FA8;font-weight:600">CLV −0,9 %</span></div></div><span class="pill pill-l"><svg aria-hidden="true" class="ia" style="width:13px;height:13px;margin-right:3px;vertical-align:-2px" viewbox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"></path></svg>Perdida</span></a>
</div>
</section>
<section style="padding:24px 16px 0;display:flex;flex-direction:column;gap:10px">
<h2 class="h2">Calendario</h2>
<div style="background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden">
<div class="row"><span aria-hidden="true" class="dchip on"><b>25</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Nacional – Millonarios</div><div class="meta">dom · casa</div></div><span class="meta">2,10 · 3,30 · 3,40</span></div>
<div class="row"><span aria-hidden="true" class="dchip"><b>31</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Once Caldas – Nacional</div><div class="meta">sáb · visita</div></div><span class="meta">3,60 · 3,30 · 2,05</span></div>
<div class="row" style="border-bottom:0"><span aria-hidden="true" class="dchip"><b>8</b><span>nov</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Nacional – Medellín</div><div class="meta">dom · clásico</div></div><span class="meta">—</span></div>
</div>
</section>
@endsection
