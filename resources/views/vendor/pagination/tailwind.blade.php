@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="w-full">
        <div class="flex gap-3 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-500 rounded-md cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-500 rounded-md hover:bg-gray-100 active:bg-gray-200 transition">
                    Sebelumnya
                </a>
            @endif

            <span class="text-sm font-medium text-gray-800">
                Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-500 rounded-md hover:bg-gray-100 active:bg-gray-200 transition">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-500 rounded-md cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-wrap sm:gap-4 sm:items-center sm:justify-between">
            <p class="text-sm text-gray-800">
                Menampilkan
                <span class="font-semibold">{{ $paginator->firstItem() ?? 0 }}</span>
                sampai
                <span class="font-semibold">{{ $paginator->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold">{{ $paginator->total() }}</span>
                project
            </p>

            <div class="flex flex-wrap items-center gap-2">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-500 rounded-md cursor-not-allowed">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-500 rounded-md hover:bg-gray-100 active:bg-gray-200 transition">
                        Sebelumnya
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-400 rounded-md">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-semibold text-white bg-blue-700 border border-blue-700 rounded-md">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-500 rounded-md hover:bg-gray-100 active:bg-gray-200 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-500 rounded-md hover:bg-gray-100 active:bg-gray-200 transition">
                        Berikutnya
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-500 rounded-md cursor-not-allowed">
                        Berikutnya
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
