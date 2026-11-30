<nav style="position:absolute;left:0;right:0;bottom:0;display:grid;grid-template-columns:repeat(5, minmax(0, 1fr));padding:8px 0 10px;background:#FFFFFF;border-top:1px solid #DAD7CF">
<a class="tab" href="{{ route('index') }}" style="{{ $tab === 'index' ? 'color:#0E6B66;font-weight:600' : '' }}"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 11 12 4l8 7v9H4z"></path></svg>Inicio</a>
<a class="tab" href="{{ route('proximos') }}" style="{{ $tab === 'proximos' ? 'color:#0E6B66;font-weight:600' : '' }}"><svg aria-hidden="true" viewbox="0 0 24 24"><rect height="15" rx="2" width="16" x="4" y="5"></rect><path d="M4 10h16M9 3v4M15 3v4"></path></svg>Próximos</a>
<a class="tab" href="{{ route('journal') }}" style="{{ $tab === 'journal' ? 'color:#0E6B66;font-weight:600' : '' }}"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"></path></svg>Journal</a>
<a class="tab" href="{{ route('resultados') }}" style="{{ $tab === 'resultados' ? 'color:#0E6B66;font-weight:600' : '' }}"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"></path></svg>Resultados</a>
<button aria-expanded="false" aria-label="Abrir menú" class="tab" data-toggle="menu" type="button"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>Menú</button>
</nav>
