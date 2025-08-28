<ul>
    @forelse($tasks as $task)
    <li>{{ $task }}</li>
    @empty
    <li>No task available</li>
    @endforelse
</ul>
<button>Add Task</button>