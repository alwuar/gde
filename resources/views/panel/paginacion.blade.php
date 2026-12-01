@if($paginator->hasPages())
<nav style="display: flex; gap: 8px; margin-top: 16px" aria-label="Páginas">
    @if($paginator->previousPageUrl())<a class="boton boton--chico" href="{{ $paginator->previousPageUrl() }}">Anteriores</a>@endif
    @if($paginator->nextPageUrl())<a class="boton boton--chico" href="{{ $paginator->nextPageUrl() }}">Siguientes</a>@endif
</nav>
@endif
