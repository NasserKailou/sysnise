{{-- Pagination Bootstrap 5 en français, pour toutes les listes paginées --}}
@if ($paginator->hasPages())
<nav class="d-flex flex-wrap align-items-center gap-3" aria-label="Pagination">
    <ul class="pagination pagination-sm flex-wrap mb-0">
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            @if ($paginator->onFirstPage())
                <span class="page-link">&lsaquo; Précédent</span>
            @else
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Précédent</a>
            @endif
        </li>

        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
            @if ($paginator->hasMorePages())
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant &rsaquo;</a>
            @else
                <span class="page-link">Suivant &rsaquo;</span>
            @endif
        </li>
    </ul>
    <span class="small text-muted">
        {{ \App\Support\Nombre::format($paginator->firstItem()) }} à {{ \App\Support\Nombre::format($paginator->lastItem()) }}
        sur {{ \App\Support\Nombre::format($paginator->total()) }}
    </span>
</nav>
@endif
