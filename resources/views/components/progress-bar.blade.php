@props(['value' => 0])

<div class="w-full">
    <div class="flex justify-between mb-1">
        <span class="text-sm font-medium text-gray-700">Progress</span>
        <span class="text-sm font-bold text-yellow-600">{{ $value }}%</span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div class="h-3 bg-yellow-500 rounded-full transition-all duration-500"
             style="width: {{ $value }}%;">
        </div>
    </div>
</div>
