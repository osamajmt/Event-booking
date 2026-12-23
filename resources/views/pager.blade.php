@if ($page->previousPageUrl() || $page->nextPageUrl())
<p class="pager">
    @if ($page->previousPageUrl())<a href="{{ $page->previousPageUrl() }}">Previous</a>@endif
    @if ($page->nextPageUrl())<a href="{{ $page->nextPageUrl() }}">Next</a>@endif
</p>
@endif
