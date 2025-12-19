@php
    use App\Helpers\I18n;
    use Illuminate\Pagination\LengthAwarePaginator;
@endphp
@if ($paginator->hasPages())
    <nav class="pagination" id="pagination">
        <a class="pagination-previous"{!!
            $paginator->onFirstPage() === true ? ' disabled' : ' href="' . $paginator->previousPageUrl() . '"'
        !!}>{{ __('previous_page') }}</a>
        <a class="pagination-next"{!!
            $paginator->hasMorePages() === true ? ' href="' . $paginator->nextPageUrl() . '"' : ' disabled'
        !!}>{{ __('next_page') }}</a>
        <ul class="pagination-list">
            @php
                $total = $paginator->lastPage();
                $current = $paginator->currentPage();
                $start = max($current - 1, 2);
                $end = min($current + 1, $total - 1);

                function showPage(LengthAwarePaginator $paginator, int $page) {
                    return '<li><a class="pagination-link' .
                        ($paginator->currentPage() === $page ? ' is-current' : '') .
                        '" href="' . $paginator->url($page) . '">' . I18n::formatPersianNumber($page) .
                        '</a></li>';
                }

                function showEllipsis() {
                    return '<li><span class="pagination-ellipsis">&hellip;</span></li>';
                }
            @endphp
            {!! showPage($paginator, 1) !!}
            @if ($start > 2)
                {!! showEllipsis() !!}
            @endif
            @for ($i = $start; $i <= $end; $i++)
                {!! showPage($paginator, $i) !!}
            @endfor
            @if ($end < $total - 1)
                {!! showEllipsis() !!}
            @endif
            @if ($total > 1)
                {!! showPage($paginator, $total) !!}
            @endif
        </ul>
    </nav>
@endif
