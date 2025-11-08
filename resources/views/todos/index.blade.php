<!DOCTYPE html>
<html>
<head>
    <title>Laravel Draggable TODO App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; }
        h1 { text-align: center; }
        input { padding: 10px; width: 70%; }
        button { padding: 10px; }
        ul { list-style: none; padding: 0; margin-top: 20px; }
        li { padding: 10px; margin-bottom: 5px; border: 1px solid #ccc; cursor: grab; display: flex; justify-content: space-between; align-items: center; }
        li.completed { text-decoration: line-through; color: gray; }
    </style>
</head>
<body>
    <h1>TODO App</h1>
    <div>
        <input type="text" id="todo-input" placeholder="Add new todo">
        <button onclick="addTodo()">Add</button>
    </div>

    <ul id="todo-list">
        @foreach($todos as $todo)
            <li data-id="{{ $todo->id }}" class="{{ $todo->completed ? 'completed' : '' }}" draggable="true">
                <span onclick="toggleCompleted({{ $todo->id }}, {{ $todo->completed ? 'true' : 'false' }})">{{ $todo->title }}</span>
                <button onclick="deleteTodo({{ $todo->id }})">x</button>
            </li>
        @endforeach
    </ul>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const list = document.getElementById('todo-list');

        function addTodo() {
            const title = document.getElementById('todo-input').value;
            if(!title) return alert('Enter a todo');
            fetch('/todo', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ title })
            })
            .then(res => res.json())
            .then(todo => location.reload());
        }

        function deleteTodo(id) {
            fetch(`/todo/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken }})
            .then(() => location.reload());
        }

        function toggleCompleted(id, completed) {
            fetch(`/todo/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ completed: !completed })
            })
            .then(() => location.reload());
        }

        // Drag and Drop
        let dragged;
        list.addEventListener('dragstart', e => dragged = e.target);
        list.addEventListener('dragover', e => e.preventDefault());
        list.addEventListener('drop', e => {
            e.preventDefault();
            if(e.target.tagName === 'LI') {
                list.insertBefore(dragged, e.target.nextSibling);
                updateOrder();
            }
        });

        function updateOrder() {
            const order = Array.from(list.children).map(li => li.dataset.id);
            fetch('/todo/reorder', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ order })
            });
        }
    </script>
</body>
</html>
