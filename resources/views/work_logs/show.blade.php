<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('工数記録の詳細') }}
            </h2>
            <a href="{{ route('work_logs.index') }}" class="text-sm text-blue-600 hover:text-blue-900 transition underline">
                &larr; 一覧に戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    <div class="space-y-6">
                        <div class="border-b pb-4">
                            <h3 class="text-sm font-medium text-gray-500">プロジェクト名</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $workLog->project_name }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 border-b pb-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">作業日</h3>
                                <p class="mt-1 text-gray-900">{{ $workLog->work_date }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">作業時間</h3>
                                <p class="mt-1 text-gray-900 font-bold text-blue-600">{{ number_format($workLog->hours, 1) }} 時間</p>
                            </div>
                        </div>

                        <div class="border-b pb-4">
                            <h3 class="text-sm font-medium text-gray-500">作業内容</h3>
                            <div class="mt-2 p-4 bg-gray-50 rounded-md text-gray-700 whitespace-pre-wrap leading-relaxed">
                                {{ $workLog->description ?: '（記載なし）' }}
                            </div>
                        </div>

                        <div class="text-xs text-gray-400">
                            登録日時: {{ $workLog->created_at->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-between border-t pt-6">
                        <a href="{{ route('work_logs.edit', $workLog) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md shadow-sm transition">
                            編集する
                        </a>

                        <form action="{{ route('work_logs.destroy', $workLog) }}" method="POST" onsubmit="return confirm('この記録を完全に削除してもよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                                この記録を削除する
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>