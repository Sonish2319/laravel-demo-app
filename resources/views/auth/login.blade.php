<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ getConfig('cms-title') }} | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('uploads/config/' . getConfig('fav-icon')) }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://kit.fontawesome.com/f0dad6a07d.js" crossorigin="anonymous"></script>
</head>

<body class="hold-transition login-page">
    <div class="login-logo">
        <img src="{{ asset('uploads/configs/' . getConfig('cms-logo')) }}" alt="" height="80px">
        {{-- <img src="{{ asset('uploads/configs/' . getConfig('cms-logo')) }}" alt=" Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8; "> --}}
    </div>

    <div class="card" style="width: 400px">
        <div class="card-body login-card-body">
            <p class="login-box-msg"></p>
            @error('error')
                <p class="text-danger text-center">{{ $message }}</p>
            @enderror

            @if (session('success'))
                <p class="text-success text-center">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group mb-3">
                    <input id="username" type="text" class="form-control @error('username') is-invalid @enderror"
                        name="username" value="{{ old('username') }}" autofocus placeholder="Username">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                    @error('username')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group captcha mb-3">
                    {{-- <div class="g-recaptcha" data-sitekey="6LfQNfIqAAAAAEauT6dImhoz2eplFS3N2khm-eU4"></div> --}}
                    <div class="g-recaptcha" data-sitekey="{{ config('app.recaptcha.site_key') }}"></div>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

                    @error('g-recaptcha-response')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember"> Remember Me </label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    </div>
                </div>
            </form>

            <p class="mb-1">
                <a href="{{ route('resetPasswordForm') }}" style="text-decoration: none">I forgot my password</a>
            </p>
        </div>
    </div>


</body>

</html>
