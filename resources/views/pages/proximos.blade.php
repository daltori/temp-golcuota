@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/pages/proximos.css') }}">
@endsection

@section('content')
<div class="pghead"><h1>Próximos partidos</h1><p>Una línea por partido, también cuando no apostamos. La línea se actualiza hasta el pitazo.</p></div>
<p class="dayh">Sábado 24 de octubre</p>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden"><a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><span aria-hidden="true" class="dchip"><b>24</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Junior – Santa Fe</div><div class="meta">20:00 · Metropolitano · sin apuesta publicada: el empate no da valor</div><div class="odds-line"><span>1 · X · 2</span>1,95 · 3,40 · 3,70</div></div></a></div>
<p class="dayh">Domingo 25 de octubre</p>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden"><a class="row fijada" href="{{ route('apuesta') }}" style="background:#E1F3F1"><span aria-hidden="true" class="dchip on"><b>25</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Nacional – Millonarios</div><div class="meta">18:00 · Atanasio Girardot · <span style="color:#0E6B66;font-weight:600">apuesta fijada: ambos anotan 1,78</span></div><div class="odds-line"><span>1 · X · 2</span>2,10 · 3,30 · 3,40</div></div></a><a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><span aria-hidden="true" class="dchip"><b>25</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">América – Tolima</div><div class="meta">20:10 · Pascual Guerrero · experimento fijado: corners 2,45</div><div class="odds-line"><span>1 · X · 2</span>2,25 · 3,10 · 3,30</div></div></a></div>
<p class="dayh">Lunes 26 de octubre</p>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden"><a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><span aria-hidden="true" class="dchip"><b>26</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Pereira – Bucaramanga</div><div class="meta">19:30 · Hernán Ramírez · sin apuesta publicada</div><div class="odds-line"><span>1 · X · 2</span>2,40 · 3,05 · 3,10</div></div></a></div>
<p class="dayh">Martes 27 de octubre</p>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:8px;overflow:hidden"><a class="row" href="{{ route('apuesta') }}" style="border-bottom:0"><span aria-hidden="true" class="dchip"><b>27</b><span>oct</span></span><div style="flex:1;min-width:0"><div style="font-weight:500">Cali – Once Caldas</div><div class="meta">18:00 · Palmaseca · sin apuesta publicada</div><div class="odds-line"><span>1 · X · 2</span>1,80 · 3,50 · 4,40</div></div></a></div>
<p class="meta" style="margin:16px 16px 0">Cuotas 1 · X · 2, promedio de 3 operadores. Hora de Colombia (COT).</p>
@endsection
