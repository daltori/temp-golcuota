@extends('layouts.app')

@section('content')
<div class="pghead"><h1>Metodología</h1><p>Cómo fijamos, cómo contamos y por qué todavía no podemos probar nada.</p></div>
<section style="padding:20px 16px 0"><div class="verif vert">
<a href="{{ route('apuesta') }}"><span class="n">01</span><span><b>Antes del partido</b>hipótesis, cuota y stake, con hora COT</span></a>
<a href="https://github.com"><span class="n">02</span><span><b>Registro público</b>commit en el repositorio y sello en Bitcoin</span></a>
<a href="{{ route('resultados') }}"><span class="n">03</span><span><b>Resultado sin borrar</b>gane o pierda, con cierre y CLV</span></a>
</div></section>
<div class="txt">
<h2>Qué mide el CLV</h2>
<p>Comparamos la cuota que tomamos con la cuota de cierre del mismo mercado. Si la nuestra es mayor, le ganamos al mercado aunque la apuesta pierda. Es la mejor señal temprana de que el análisis tiene valor.</p>
<h2>Tres reglas que no cambian</h2>
</div>
<div style="margin:0 16px;background:#FFFFFF;border:1px solid #DAD7CF;border-radius:12px;padding:4px 16px">
<div class="step"><span class="n">01</span><span><b>Stake fijo, nunca sube.</b> Si uno de los dos quiere subirlo para recuperar, el proyecto se cierra.</span></div>
<div class="step"><span class="n">02</span><span><b>Publicado es contado.</b> Sin excepciones, sin borrar.</span></div>
<div class="step"><span class="n">03</span><span><b>Commit primero, artículo después.</b></span></div>
</div>
<div class="txt">
<h2>Por qué 24 apuestas no prueban nada</h2>
<p>Con unas 24 apuestas al año, ni el CLV es estadísticamente significativo: hacen falta alrededor de 200. El primer año demuestra disciplina y formato, no ventaja. Lo decimos antes de que alguien lo calcule.</p>
<h2>Mercados sin cierre limpio</h2>
<p>Si para un partido hay menos de tres operadores con cuota, medimos el movimiento de la línea entre la fijación y el inicio en lugar del CLV, y lo marcamos en la apuesta.</p>
</div>
@endsection
