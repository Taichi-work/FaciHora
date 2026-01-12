<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('工数記録の編集') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('work_logs.update', $workLog) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="project_name" :value="__('プロジェクト名')" />
                            <x-text-input id="project_name" name="project_name" type="text" class="mt-1 block w-full" :value="old('project_name', $workLog->project_name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('project_name')" />
                        </div>

                        <div>
                            <x-input-label for="work_date" :value="__('作業日')" />
                            <x-text-input id="work_date" name="work_date" type="date" class="mt-1 block w-full" :value="old('work_date', $workLog->work_date)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('work_date')" />
                        </div>

                        <div>
                            <x-input-label for="hours" :value="__('作業時間 (h)')" />
                            <x-text-input id="hours" name="hours" type="number" step="0.1" min="0" max="24" class="mt-1 block w-full" :value="old('hours', $workLog->hours)" required />
                            <p class="mt-1 text-sm text-gray-500">※0.1単位で入力してください</p>
                            <x-input-error class="mt-2" :messages="$errors->get('hours')" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('作業内容')" />
                            <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old('description', $workLog->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('更新する') }}
                            </x-primary-button>
                            
                            <a href="{{ route('work_logs.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                                {{ __('キャンセル') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>