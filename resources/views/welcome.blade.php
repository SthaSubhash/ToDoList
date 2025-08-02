@if (session('success'))
    <div class="session-message success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="session-message error">
        {{ session('error') }}
    </div>
@endif

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .fade-out {
            transition: opacity 1s ease;
            opacity: 1;
        }
    </style>

</head>

<body class="antialiased">
    <center>
        <div>
            <h1>Add Task</h1>

            <form action="/saveItem" method="post">
                @csrf
                <table border="1px solid black" style="border-collapse: collapse">
                    <tr>
                        <th>
                            <label for="listItem">New ToDo Item</label>
                        </th>
                        <th style="padding: 5px">
                            <label for="isComplete">Is Complete?</label><br><br>
                        </th>
                    </tr>
                    <tr>
                        <td style="padding: 5px">
                            <input type="text" name="listItem">
                        </td>
                        <td style="padding: 5px">
                            <select name="status">
                                <option value="0">False</option>
                                <option value="1">True</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="submit">Save Item</button>
                        </td>
                    </tr>
                </table><br><br>
            </form><br>
            <h1>ToDo List</h1><br>
            <table border="1px solid black" style="border-collapse: collapse">
                <tr>
                    <th style="padding: 5px">Task</th>
                    <th style="padding: 5px">Status</th>
                    <th style="padding: 5px">Action</th>
                </tr>

                @foreach ($listItems as $listItem)
                    <tr>
                        <td style="padding: 5px">{{ $listItem->name }}</td>
                        <td style="padding: 5px">
                            {{ $listItem->isComplete ? 'Complete' : 'Incomplete' }}
                        </td>
                        <td style="padding: 5px">
                            @if (!$listItem->isComplete)
                                <form action="{{ route('update.status', $listItem->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit"
                                        style="background:none; border:none; color:blue; text-decoration:underline; cursor:pointer; padding:0;">
                                        Update
                                    </button>
                                </form> |
                                <form action="{{ route('delete.task', $listItem->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit"
                                        style="background:none; border:none; color:blue; text-decoration:underline; cursor:pointer; padding:0;">
                                        Remove Task
                                    </button>
                                </form>
                            @else
                                No Action Needed. |
                                <form action="{{ route('delete.task', $listItem->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit"
                                        style="background:none; border:none; color:blue; text-decoration:underline; cursor:pointer; padding:0;">
                                        Remove Task
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </center>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const msg = document.querySelector('.session-message');
        if (msg) {
            setTimeout(() => {
                msg.classList.add('fade-out');
                msg.style.opacity = '0';
            }, 3000); // Start fade after 3 seconds
        }
    });
</script>

</html>
