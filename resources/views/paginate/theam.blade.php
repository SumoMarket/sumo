@if ($paginator->hasPages())
<div class="sumo-table-pagi">
    <ul>
    @if ($paginator->onFirstPage())
        <li class="disabled"><a href="#" tabindex="-1"><<</a></li>
        @else
        <li><a href="{{ $paginator->previousPageUrl() }}"><<</a></li>
        @endif
        @foreach ($elements as $element)
        @if (is_string($element))
        <li><a href="#">{{ $element }}</a></li>
        @endif
        @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                    <li class="active"><a href="javascript:void(0)">{{ $page }}</a></li>
                    @else
                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl()}}">>></a></li>
        @else
        <li class="disabled"><a href="#" >>></a></li>
        @endif
    </ul>
    <p>Showing {{$paginator->count()}} of {{$paginator->total()}} results</p>
</div>
@endif


