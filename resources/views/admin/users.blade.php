<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('admin.topbar')
    @include('message')
    <style>
        body {
            background-color: #EAEAEA;
        }

        .bi {
            font-size: 100px;
        }
    </style>
    <div class="container mt-3">
        <div class="row rounded bg-body mb-3 py-2">
            <h1 class="text-center">USER FEEDBACK</h1>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="user_feedback">
                    <thead>
                        <tr class="table-warning">
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Comment</th>
                            <th scope="col">Image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($userMessages as $message)
                        <tr>
                            <th scope="row">{{ $message->id }}</th>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->phone }}</td>
                            <td>{{ $message->comment }}</td>
                            <!-- <td>
                                <img src="{{ asset('storage/'.$message->image) }}" alt="User Image" width="50" height="50">
                            </td> -->
                            <td class="col-2">
                                <img src="{{ asset($message->image) }}" alt="Item Image" width="50" height="50">
                            </td>
                            <td>
                                <form action="{{ route('deleteMessage', $message->id ) }}" onsubmit="return confirm('Are you sure you want to delete this message?')" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi-x-lg"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <script>
                    $(document).ready(function() {
                        $('#user_feedback').DataTable({
                            lengthMenu: [
                                [10, 25, 50, -1],
                                [10, 25, 50, 'All'],
                            ],
                        });
                    });
                </script>
            </div>
        </div>
    </div>
    @include('footer')
</body>

</html>