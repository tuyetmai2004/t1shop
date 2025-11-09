@extends('layouts.app')

@section('title', 'AI Prompt Test')

@section('content')
<div class="bg-gray-50/60 dark:bg-[#020617]">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600 dark:bg-red-500/10 dark:text-red-300">
                    <span class="inline-block h-2 w-2 rounded-full bg-red-500"></span>
                    T1Shop · AI Lab
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900 dark:text-gray-100">
                    AI Prompt Test
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Nhập câu hỏi bất kỳ (gợi ý outfit, dịch, giải thích, viết nội dung…) và để AI hỗ trợ bạn.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3 text-xs text-gray-500 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <p class="font-semibold text-gray-700 dark:text-gray-200">Gợi ý nhanh</p>
                <p class="mt-1">
                    Ví dụ: <span class="font-medium text-gray-800 dark:text-gray-100">“Hãy gợi ý 3 outfit T1 dưới 500k”</span><br>
                    hoặc <span class="font-medium text-gray-800 dark:text-gray-100">“Giải thích từ ‘retirement’ dễ hiểu”</span>.
                </p>
            </div>
        </div>

        {{-- Main layout --}}
        <div class="grid gap-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">

            {{-- Form card --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <form method="POST" action="{{ route('ai.generate') }}" class="flex h-full flex-col gap-4">
                    @csrf

                    <div class="space-y-2">
                        <label for="prompt" class="block text-sm font-medium text-gray-800 dark:text-gray-100">
                            Prompt của bạn
                        </label>
                        <textarea
                            id="prompt"
                            name="prompt"
                            rows="6"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-900 shadow-sm
                                   focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-200
                                   dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:focus:border-red-500 dark:focus:ring-red-500/30"
                            placeholder="Ví dụ: Hãy gợi ý 3 outfit T1 dưới 500k cho fan nữ đi chơi cuối tuần…"
                        >{{ old('prompt', $prompt ?? '') }}</textarea>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            ✨ Mẹo: Càng mô tả cụ thể (giới tính, dịp, ngân sách, tone màu, style…) thì kết quả càng chuẩn.
                        </p>
                        @error('prompt')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Suggestion chips --}}
                    <div class="space-y-2">
                        <p class="text-xs font-medium text-gray-600 dark:text-gray-300">Gợi ý prompt:</p>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <button type="button" class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-red-500"
                                    data-prompt="Hãy gợi ý cho tôi 3 outfit T1 dưới 500k để đi xem chung kết LCK, mô tả chi tiết từng set và lý do chọn.">
                                Outfit T1 < 500k
                            </button>
                            <button type="button" class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-red-500"
                                    data-prompt="Giải thích ngắn gọn, dễ hiểu từ &quot;retirement&quot; kèm 3 ví dụ câu tiếng Anh đơn giản.">
                                Giải thích từ vựng
                            </button>
                            <button type="button" class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-red-500"
                                    data-prompt="Viết giúp tôi một đoạn caption TikTok giới thiệu shop T1Shop, giọng điệu trẻ trung, kêu gọi follow.">
                                Caption TikTok
                            </button>
                            <button type="button" class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-red-500"
                                    data-prompt="Đóng vai gia sư tiếng Anh, cho tôi 5 câu hỏi luyện nói về chủ đề thời trang và mua sắm, kèm gợi ý trả lời.">
                                Câu hỏi luyện nói
                            </button>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="mt-2 flex items-center justify-end gap-3">
                        @error('error')
                            <p class="text-xs text-red-500 mr-auto">{{ $message }}</p>
                        @enderror

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-sm
                                   transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-1
                                   dark:hover:bg-red-500/90 dark:focus:ring-red-500 dark:focus:ring-offset-gray-950">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M3.172 7.172a4 4 0 015.656-5.656l1.414 1.414-1.414 1.414L8.828 3.93a2 2 0 10-2.828 2.828l1.415 1.414-1.415 1.415-2.828-2.829z" />
                                <path d="M6.343 10.586 7.757 9.172l1.415 1.414-1.415 1.415-1.414-1.415zm2.828 2.829 1.415-1.415 1.414 1.415-1.414 1.414-1.415-1.414zM11.414 4.1l1.414-1.415A4 4 0 1116.9 7.757l-1.414 1.414-1.415-1.414 1.415-1.414a2 2 0 10-2.828-2.829L11.414 4.1z" />
                            </svg>
                            Gửi cho AI
                        </button>
                    </div>
                </form>
            </div>

            {{-- Result card --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Kết quả</h2>

                @if(isset($answer))
                    <div class="mt-3 max-h-[420px] space-y-3 overflow-y-auto rounded-xl bg-gray-50 px-4 py-3 text-sm text-gray-800 shadow-inner
                                dark:bg-gray-950 dark:text-gray-100">
                        <p class="whitespace-pre-line leading-relaxed">
                            {{ $answer }}
                        </p>
                    </div>
                @else
                    <div class="mt-3 rounded-xl bg-gray-50 px-4 py-4 text-sm text-gray-600 shadow-inner dark:bg-gray-950 dark:text-gray-300">
                        <p>🪄 Kết quả sẽ hiển thị ở đây sau khi bạn gửi prompt.</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                            <li>Hỏi gợi ý outfit / phối đồ T1 theo ngân sách.</li>
                            <li>Yêu cầu dịch câu / từ / đoạn văn ngắn.</li>
                            <li>Nhờ giải thích ngữ pháp, từ vựng tiếng Anh.</li>
                            <li>Nhờ viết caption cho TikTok / Facebook / Shopee.</li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Gán nhanh prompt từ các "gợi ý"
    document.querySelectorAll('[data-prompt]').forEach(btn => {
        btn.addEventListener('click', () => {
            const textarea = document.getElementById('prompt');
            if (!textarea) return;
            textarea.value = btn.getAttribute('data-prompt') || '';
            textarea.focus();
            textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
</script>
@endpush
@endsection
