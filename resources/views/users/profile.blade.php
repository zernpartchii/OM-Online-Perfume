<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>

    @include('users.topbar')
    @include('message')
    <div class="container">
        <h1 class="text-center" style="padding-top: 30px;">User Profile</h1>
        <div class="row my-3">
            <div class="col-md-2"></div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>User Information</h2>
                    </div>
                    <div class="card-body">
                        <form id="Information" method="POST" action="{{ route('updateProfile', $user) }}">
                            @csrf
                            @method('PUT')
                            <label for="name">Name:</label>
                            <input type="text" id="name" name="name" class="form-control" disabled value="{{ $user->name }}" required><br>

                            <label for="phone">Phone:</label>
                            <input type="number" id="phone" name="phone" class="form-control" disabled value="{{ $user->phone }}" required><br>

                            <label for="address">Address:</label>
                            <textarea id="address" name="address" class="form-control" disabled required>{{ $user->address }}</textarea><br>

                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary" disabled="true" id="btn-save1">
                                    Save
                                </button>
                                <button type="button" id="editBtn1" class="btn btn-warning" onclick="enableEditMode1('Information')">
                                    Edit
                                </button>
                            </div>
                        </form>


                        <script>
                            function enableEditMode1(formId) {
                                const form = document.getElementById(formId);
                                const inputs = form.getElementsByTagName("input");
                                const textarea = form.getElementsByTagName("textarea")[0];
                                const button = document.getElementById('btn-save1');
                                button.disabled = false;

                                // Enable the input fields
                                for (let i = 0; i < inputs.length; i++) {
                                    inputs[i].removeAttribute("disabled");
                                }

                                textarea.removeAttribute("disabled");
                            }
                        </script>

                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>User Account</h2>
                    </div>
                    <div class="card-body">
                        <form id="Account" method="POST" action="{{ route('updateAccount', $user) }}">
                            @csrf
                            @method('PUT')
                            <label for="email">Email:</label>
                            <input type="text" id="email" name="email" class="form-control" value="{{ $user->email }}" required disabled><br>

                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" class="form-control" value="{{ Str::limit($user->password, 8) }}" required disabled placeholder="Enter a New password"><br>

                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary" disabled="true" value="Save" id="btn-save2">
                                    Save
                                </button>
                                <button type="button" id="editBtn2" class="btn btn-warning" onclick="enableEditMode('Account')">
                                    Edit
                                </button>
                            </div>
                        </form>

                        <script>
                            function enableEditMode(formId) {
                                const form = document.getElementById(formId);
                                const inputs = form.getElementsByTagName("input");
                                const textarea = form.getElementsByTagName("textarea")[0];
                                const button = document.getElementById('btn-save2');
                                button.disabled = false;

                                // Enable the input fields
                                for (var i = 0; i < inputs.length; i++) {
                                    inputs[i].disabled = false;
                                }

                                textarea.disabled = false;
                            }
                        </script>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
    @include('footer')
</body>

</html>