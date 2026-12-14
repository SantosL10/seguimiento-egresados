@if ($paginator->hasPages())
    <nav class="paginacion" role="navigation" aria-label="Paginación">
        <span class="paginacion__resumen">
            Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}
        </span>

        <ul class="paginacion__lista">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="paginacion__item paginacion__item--inactivo">Anterior</span>
                @else
                    <a class="paginacion__item" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="paginacion__item paginacion__item--inactivo">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $pagina => $url)
                        <li>
                            @if ($pagina == $paginator->currentPage())
                                <span class="paginacion__item paginacion__item--activo" aria-current="page">{{ $pagina }}</span>
                            @else
                                <a class="paginacion__item" href="{{ $url }}">{{ $pagina }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a class="paginacion__item" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
                @else
                    <span class="paginacion__item paginacion__item--inactivo">Siguiente</span>
                @endif
            </li>
        </ul>
    </nav>
@endif