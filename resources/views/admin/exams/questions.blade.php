@extends("layoute")

@section('content1')
<div class="min-h-screen bg-gray-50 py-6">
    <!-- Header -->
    <div class="bg-white border-b mb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-4">
                <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                <div class="flex items-center mt-2">
                    <span class="text-sm text-gray-600">
                        <i class="fas fa-question-circle mr-1"></i>
                        {{ count($questions) }} Questions
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Add Question Form -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Question</h2>

                    <form method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Question
                            </label>
                            <textarea
                                name="question"
                                placeholder="Enter question..."
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                required
                            ></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Options
                            </label>
                            <div class="space-y-2">
                                @foreach(['a', 'b', 'c', 'd'] as $option)
                                <div class="flex items-center">
                                    <span class="w-6 text-sm font-medium text-gray-600">{{ strtoupper($option) }}</span>
                                    <input
                                        type="text"
                                        name="option_{{ $option }}"
                                        placeholder="Option {{ strtoupper($option) }}"
                                        class="ml-2 flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                        required
                                    >
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Correct Answer
                            </label>
                            <select name="correct_option"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                @foreach(['A', 'B', 'C', 'D'] as $option)
                                <option value="{{ $option }}">Option {{ $option }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md font-medium transition">
                                Add Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Questions List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border">
                    <!-- List Header -->
                    <div class="border-b px-6 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Questions</h2>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-600">
                                    Showing {{ count($questions) }} questions
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Questions -->
                    @if(count($questions) > 0)
                    <div class="divide-y">
                        @foreach($questions as $index => $q)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex justify-between">
                                <div class="flex-1">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 w-6 text-gray-500 font-medium">
                                            {{ $index + 1 }}.
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-gray-900">{{ $q->question }}</p>

                                            <!-- Options -->
                                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                @foreach(['A', 'B', 'C', 'D'] as $option)
                                                @php
                                                    $optionText = $q->{'option_'.strtolower($option)};
                                                    $isCorrect = $q->correct_option == $option;
                                                @endphp
                                                <div class="flex items-center p-2 rounded border {{ $isCorrect ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                                                    <span class="text-sm font-medium {{ $isCorrect ? 'text-green-700' : 'text-gray-700' }}">
                                                        {{ $option }}.
                                                    </span>
                                                    <span class="ml-2 text-sm {{ $isCorrect ? 'text-green-700 font-medium' : 'text-gray-600' }}">
                                                        {{ $optionText }}
                                                    </span>
                                                    @if($isCorrect)
                                                    <span class="ml-auto text-xs text-green-600 font-medium">
                                                        Correct
                                                    </span>
                                                    @endif
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="ml-4 flex space-x-2">
                                    <button class="p-1 text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="p-1 text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-question text-gray-400 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No questions added</h3>
                        <p class="text-gray-600 mb-4">Add your first question using the form</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .question-card {
        transition: background-color 0.2s ease;
    }

    .question-card:hover {
        background-color: #f9fafb;
    }
</style>

<script>
    // Simple form clearing
    document.querySelector('button[type="button"]')?.addEventListener('click', function() {
        document.querySelector('form').reset();
    });
</script>
@endsection
