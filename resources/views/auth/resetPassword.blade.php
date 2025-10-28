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
            @if (session('error-login'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error-login') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <h2>Reset Password</h2>
            <form action="{{ route('reset.Password') }}" method="POST">
                @csrf
                <div class="form-group">
                    <div class="group">
                        <input type="text" id="email" name="email" placeholder="Email" required
                            autocomplete="off">
                    </div>
                </div>

                <div id="countdown" class="alert alert-warning" style="display: none;">
                    Please wait <span id="timer"></span> before making another request.
                </div>


                <div class="signup_text">
                    <a href="{{ route('login.form') }}">Back to Login</a>
                </div>
                <br>
                <div class="form-group">
                    <button type="submit">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <p id="demo"></p>

    <script>
        console.log("Remaining Time: {{ session('remainingTime', 0) }} seconds");
    </script>
    <script>
        // Get the remaining time passed from the server
        var remainingTime = @json(session('remainingTime', 0));

        // Log remaining time for debugging
        console.log("Remaining Time:", remainingTime);

        if (remainingTime > 0) {
            document.getElementById('countdown').style.display = 'block';

            var countDownTime = new Date().getTime() + remainingTime * 1000;

            var x = setInterval(function() {
                var now = new Date().getTime();
                var distance = countDownTime - now;

                var minutes = Math.floor(distance / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Update the timer display
                document.getElementById("timer").innerHTML = minutes + "m " + seconds + "s ";

                // Stop and hide the countdown when expired
                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("timer").innerHTML = "EXPIRED";
                    document.getElementById('countdown').style.display = 'none';
                }
            }, 1000);
        }
    </script>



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
