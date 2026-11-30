@extends('layouts.app')

@section('content')
<div class="pghead"><h1>Autores</h1><p>Dos personas, nombres reales, una cuenta de apuestas. Trabajamos en la industria y lo decimos aquí primero.</p></div>
<div style="height:16px"></div>
<div class="agrid"><div class="acard"><div class="ph ph-photo"><img alt="Juan Camilo R." src="{{ asset('img/autor-jc.jpg') }}" style="object-position:center 25%"/></div><div class="b">
<div style="font-size:20px;font-weight:600">Juan Camilo R.</div>
<div class="meta">Medellín · elige los partidos, escribe y pone cada apuesta con su cuenta.</div>
<div style="font-size:14px"><span style="color:#1F5FA8;font-weight:600">CLV +2,1 %</span> · 14 apuestas · 9 le ganaron al cierre</div>
<div class="meta" style="font-size:13px">Trabaja en un operador de apuestas. Tiene autorización por escrito de su empleador.</div>
</div></div>
<div class="acard"><div class="ph ph-photo"><img alt="Andrés F." src="{{ asset('img/autor-af.jpg') }}" style="object-position:center 25%"/></div><div class="b">
<div style="font-size:20px;font-weight:600">Andrés F.</div>
<div class="meta">Datos, cuotas, estadística y el repositorio. No apuesta.</div>
<div class="meta" style="font-size:13px">Mantiene el CSV, el sello en Bitcoin y el verificador.</div>
</div></div></div>
<div class="txt"><h2>Conflictos de interés</h2><ul>
<li>Uno de nosotros trabaja para un operador. No escribimos sobre él ni sobre sus competidores directos.</li>
<li>No hay enlaces de afiliado. Si algún día los hay, se dirá en cada página y no cambiará qué apostamos.</li>
<li>Las apuestas se pagan con dinero propio y se reparten entre los dos.</li></ul></div>
@endsection
