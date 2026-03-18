@if ($paginator->hasPages())
    <nav aria-label="Page navigation" style="display: flex; justify-content: center; margin: 30px 0;">
        <div style="display: flex; gap: 12px; align-items: center;">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span style="padding: 8px 16px; background: #f3f4f6; color: #d1d5db; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 13px; font-weight: 500;">
                    ← Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" style="padding: 8px 16px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; cursor: pointer; transition: all 0.2s ease;" 
                   onmouseover="this.style.backgroundColor='#10b981'; this.style.borderColor='#10b981'; this.style.color='white';" 
                   onmouseout="this.style.backgroundColor='#fff'; this.style.borderColor='#d1d5db'; this.style.color='#374151';">
                    ← Previous
                </a>
            @endif

            {{-- Page Indicator --}}
            <span style="color: #6b7280; font-size: 12px; font-weight: 500; min-width: 100px; text-align: center;">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" style="padding: 8px 16px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; cursor: pointer; transition: all 0.2s ease;"
                   onmouseover="this.style.backgroundColor='#10b981'; this.style.borderColor='#10b981'; this.style.color='white';" 
                   onmouseout="this.style.backgroundColor='#fff'; this.style.borderColor='#d1d5db'; this.style.color='#374151';">
                    Next →
                </a>
            @else
                <span style="padding: 8px 16px; background: #f3f4f6; color: #d1d5db; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 13px; font-weight: 500;">
                    Next →
                </span>
            @endif
        </div>
    </nav>
@endif
