<x-app-layout>
    <div class="max-w-4xl mx-auto py-6">
        <h1 class="text-2xl font-bold mb-4">Task Manager</h1>

        <!-- Add Task Form -->
        <form id="taskForm" class="mb-6">
            @csrf
            <input type="text" name="title" placeholder="Task title"
                   class="border p-2 rounded w-full mb-2">
            <textarea name="description" placeholder="Task description"
                      class="border p-2 rounded w-full mb-2"></textarea>
            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded">
                Add Task
            </button>
        </form>

        <!-- Task List -->
        <ul id="taskList" class="space-y-3">
            @foreach($tasks as $task)
                <li class="border p-3 rounded flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold">{{ $task->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $task->description }}</p>
                    </div>
                    <button data-id="{{ $task->id }}"
                            class="deleteTask bg-red-500 text-white px-3 py-1 rounded">
                        Delete
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            // Add Task
            $('#taskForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('tasks.store') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(task) {
                        $('#taskList').prepend(`
                            <li class="border p-3 rounded flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold">${task.title}</h3>
                                    <p class="text-sm text-gray-600">${task.description ?? ''}</p>
                                </div>
                                <button data-id="${task.id}"
                                        class="deleteTask bg-red-500 text-white px-3 py-1 rounded">
                                    Delete
                                </button>
                            </li>
                        `);
                        $('#taskForm')[0].reset();
                    }
                });
            });

            // Delete Task
            $(document).on('click', '.deleteTask', function() {
                let id = $(this).data('id');
                let btn = $(this);
                $.ajax({
                    url: "/tasks/" + id,
                    method: "DELETE",
                    data: {_token: "{{ csrf_token() }}"},
                    success: function() {
                        btn.closest('li').remove();
                    }
                });
            });
        });
    </script>
</x-app-layout>
