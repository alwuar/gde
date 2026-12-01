{{-- Tarjeta de artículo. $a = Articulo --}}
<a class="articulo-tarjeta" href="{{ route('blog.ver', $a) }}">
    <div class="articulo-tarjeta__foto">@if($a->portada)<img src="{{ asset($a->portada) }}" alt="{{ $a->portada_alt }}" loading="lazy" width="600" height="450">@endif</div>
    <span class="meta">{{ $a->categoria_nombre }} · {{ $a->minutos_lectura }} min</span>
    <span class="articulo-tarjeta__titulo">{{ $a->titulo }}</span>
    @if(!empty($resumen) && $a->resumen)<span class="articulo-tarjeta__resumen">{{ $a->resumen }}</span>@endif
</a>
