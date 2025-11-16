@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="width:100%">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-top:32px">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span style="display:inline-flex;align-items:center;padding:10px 16px;background:#f3f4f6;color:#9ca3af;border-radius:8px;cursor:not-allowed;font-weight:500">
                    <i class="fas fa-chevron-left" style="margin-right:6px"></i> Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="display:inline-flex;align-items:center;padding:10px 16px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;text-decoration:none;font-weight:500;transition:all 0.2s">
                    <i class="fas fa-chevron-left" style="margin-right:6px"></i> Previous
                </a>
            @endif

            {{-- Pagination Elements --}}
            <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;justify-content:center">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span style="padding:10px 12px;color:#9ca3af">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" style="display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:40px;padding:10px 14px;background:#0ea5a4;color:white;border-radius:8px;font-weight:600;box-shadow:0 2px 4px rgba(14,165,164,0.3)">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" style="display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:40px;padding:10px 14px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;text-decoration:none;font-weight:500;transition:all 0.2s" onmouseover="this.style.background='#f3f4f6';this.style.borderColor='#0ea5a4';this.style.color='#0ea5a4'" onmouseout="this.style.background='white';this.style.borderColor='#e5e7eb';this.style.color='#374151'">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="display:inline-flex;align-items:center;padding:10px 16px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;text-decoration:none;font-weight:500;transition:all 0.2s">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px"></i>
                </a>
            @else
                <span style="display:inline-flex;align-items:center;padding:10px 16px;background:#f3f4f6;color:#9ca3af;border-radius:8px;cursor:not-allowed;font-weight:500">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px"></i>
                </span>
            @endif
        </div>

        {{-- Info text --}}
        <div style="text-align:center;margin-top:16px;color:#6b7280;font-size:0.9rem">
            Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> results
        </div>
    </nav>
@endif
