<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ getConfig('cms-title') }} | Reset Password</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('uploads/config/' . getConfig('fav-icon')) }}">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <style>

    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-logo">
        {{-- <b>{{ getConfig('cms-title') }} | Login</b> --}}
        <img src="{{ asset('uploads/config/' . getConfig('cms-logo')) }}" alt="" height="80px">
    </div>
    <div class="rightsection_content">
        <div class="box">
            <h2>Enter your new Password</h2>
            <form action="{{ route('setNewPassword') }}" method="POST">
                @csrf

                <input type="hidden" name="token" value="{{ request()->segment(3) }}">

                {{-- Password --}}
                <div class="form-group">
                    <div class="group">
                        <input type="password" id="password" name="password" placeholder="Password" required
                            minlength="6" autocomplete="off">
                        @error('password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Confirmation Password --}}
                <div class="form-group">
                    <div class="group">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Confirm Password" required autocomplete="off">
                        @error('password_confirmation')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="signup_text">
                    <a href="{{ route('login.form') }}">Already have ID? Login</a>
                </div>
                <br>
                <div class="form-group">
                    <button type="submit">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
    </div>
    </div>


    <!-- jQuery -->
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://kit.fontawesome.com/f0dad6a07d.js" crossorigin="anonymous"></script>

</body>

</html>
