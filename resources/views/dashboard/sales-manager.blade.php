@extends('layouts.app')
@section('title', __('app.dashboard.title'))
@section('content')
<div class="py-2">

    {{-- Welcome --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('app.dashboard.welcome') }}, {{ auth()->user()->name }} 👋</h2>
        <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
    </div>

    {{-- New Task Notifications --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <span class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-bell text-orange-500 text-sm"></i>
                </span>
                {{ __('app.dashboard.new_task_notifications') }}
            </h3>
            <a href="{{ route('tasks.index') }}" class="text-xs text-indigo-600 hover:underline">{{ __('app.notifications.view_all') }}</a>
        </div>
        <div class="space-y-3">
            @forelse($newTaskNotifications as $task)
            <div class="flex items-center gap-3 p-3 rounded-xl bg-orange-50 border border-orange-100">
                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-tasks text-orange-500 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $task->title }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ __('app.tasks.due_date') }}:
                        @if($task->due_date)
                            <span class="{{ $task->isOverdue() ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                                {{ $task->due_date->format('d M Y') }}
                            </span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                        &nbsp;·&nbsp; {{ $task->created_at->diffForHumans() }}
                    </p>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full badge-{{ $task->priority_color }} shrink-0">
                    {{ __('app.priority.'.$task->priority) }}
                </span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">{{ __('app.general.no_data') }}</p>
            @endforelse
        </div>
    </div>

    {{-- Leads by Status Chart + My Tasks --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Leads by Status Doughnut --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4">{{ __('app.dashboard.leads_by_status') }}</h3>
            @if($leadsByStatus->isNotEmpty())
            <canvas id="leadsChart" height="220"></canvas>
            @else
            <p class="text-sm text-gray-400 text-center py-10">{{ __('app.general.no_data') }}</p>
            @endif
        </div>

        {{-- My Tasks --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800">{{ __('app.dashboard.my_tasks') }}</h3>
                <a href="{{ route('tasks.index') }}" class="text-xs text-indigo-600 hover:underline">{{ __('app.notifications.view_all') }}</a>
            </div>
            <div class="space-y-3">
                @forelse($myTasks as $task)
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-indigo-50 transition">
                    <form action="{{ route('tasks.complete', $task) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-5 h-5 rounded-full border-2 {{ $task->status === 'completed' ? 'bg-green-500 border-green-500' : 'border-gray-300 hover:border-indigo-500' }} flex items-center justify-center transition">
                            @if($task->status === 'completed')
                                <i class="fas fa-check text-white text-xs"></i>
                            @endif
                        </button>
                    </form>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $task->title }}</p>
                        <p class="text-xs text-gray-400">
                            @if($task->due_date)
                                <span class="{{ $task->isOverdue() ? 'text-red-500' : '' }}">
                                    <i class="fas fa-clock mr-1"></i>{{ $task->due_date->format('d M Y') }}
                                </span>
                            @endif
                        </p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full badge-{{ $task->priority_color }} shrink-0">
                        {{ __('app.priority.'.$task->priority) }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">{{ __('app.general.no_data') }}</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

@push('scripts')
@if($leadsByStatus->isNotEmpty())
<script>
const leadsCtx = document.getElementById('leadsChart').getContext('2d');
new Chart(leadsCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($leadsByStatus->pluck('status')->map(fn($s) => __('app.status.'.$s))->toArray()) !!},
        datasets: [{
            data: {!! json_encode($leadsByStatus->pluck('count')->toArray()) !!},
            backgroundColor: ['#6366f1','#f59e0b','#22c55e','#ef4444','#8b5cf6','#94a3b8'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 10, padding: 10, font: { size: 11 } }
            }
        }
    }
});
</script>
@endif
@endpush
@endsection
