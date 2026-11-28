@if ($paginator->hasPages())
<div class="pager">
  @if (! $paginator->onFirstPage()) <a class="btn sm sec" href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a> @endif
  <span class="btn sm ghost">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages()) <a class="btn sm sec" href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a> @endif
</div>
@endif
