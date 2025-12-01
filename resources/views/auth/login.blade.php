<!DOCTYPE html>
<html lang="en">
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <meta name="description" content="EasyTime Pro">
        <meta name="keywords" content="EasyTime Pro">
        <meta name="author" content="EasyTime Pro">
        <meta name="robots" content="noindex, nofollow">
        <title>EasyTime Pro</title>

        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.svg') }}">

        <!-- Apple Touch Icon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon.svg') }}">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

        <!-- Feather CSS -->
        <link rel="stylesheet" href="{{ asset("assets/css/feather.css") }}">

        <!-- Tabler Icon CSS -->
        {{-- <link rel="stylesheet" href="{{ asset('assets/css/tabler-icons.css') }}"> --}}
        <link rel="stylesheet" href="{{ asset('assets/css/tabler-icons.css') }}"/>

        <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

        <!-- Main CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    </head>

    <body class="bg-white">
        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <div class="container-fuild">
                <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="login-background position-relative d-lg-flex align-items-center justify-content-center d-none flex-wrap vh-100">
                                <div class="bg-overlay-img">
                                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/bg/bg-01.png"
                                        class="bg-1" alt="Img">
                                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/bg/bg-02.png"
                                        class="bg-2" alt="Img">
                                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/bg/bg-03.png"
                                        class="bg-3" alt="Img">
                                </div>
                                <div class="authentication-card w-100">
                                    <div class="authen-overlay-item border w-100">
                                        <h1 class="text-white display-1">Empowering people <br> through seamless HR <br> management.
                                        </h1>
                                        <div class="my-4 mx-auto authen-overlay-img">
                                            <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/bg/authentication-bg-01.png"
                                                alt="Img">
                                        </div>
                                        <div>
                                            <p class="text-white fs-20 fw-semibold text-center">Efficiently manage your
                                                workforce, streamline <br> operations effortlessly.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-12 col-sm-12">
                            <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
                                <div class="col-md-7 mx-auto vh-100">
                                    <form action="{{ route('login') }}" method="POST" class="vh-100">
                                        @csrf
                                        <div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
                                            <div class=" mx-auto mb-1 text-center">
                                                <img src="{{ asset('assets/images/easytimepro.svg') }}"
                                                    class="img-fluid" alt="Logo">
                                            </div>
                                            <div class="">
                                                <div class="text-center mb-3">
                                                    <h2 class="mb-2">Sign In</h2>
                                                    <p class="mb-0">Please enter your details to sign in</p>
                                                </div>

                                                @if ($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul class="mb-0">
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                <div class="mb-3">
                                                    <label class="form-label">Email / Username</label>
                                                    <div class="input-group">
                                                        <input type="text" name="email" value="{{ old('email') }}" class="form-control border-end-0 @error('email') is-invalid @enderror">
                                                        <span class="input-group-text border-start-0">
                                                            <i class="ti ti-mail"></i>
                                                        </span>
                                                    </div>
                                                    @error('email')
                                                        <div class="invalid-feedback d-block">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Password</label>
                                                    <div class="pass-group">
                                                        <input type="password" name="password" class="pass-input form-control @error('password') is-invalid @enderror">
                                                        <span class="ti toggle-password ti-eye-off"></span>
                                                    </div>
                                                    @error('password')
                                                        <div class="invalid-feedback d-block">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="form-check form-check-md mb-0">
                                                            <input class="form-check-input" id="remember_me" name="remember_me" type="checkbox" value="1" {{ old('remember_me') ? 'checked' : '' }}>
                                                            <label for="remember_me" class="form-check-label mt-0">Remember
                                                                Me</label>
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <a href="#" class="link-danger">Forgot Password?</a>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                                </div>
                                                <div class="text-center">
                                                    <h6 class="fw-normal text-dark mb-0">Don't have an account?
                                                        <a href="#" class="hover-a"> Create Account</a>
                                                    </h6>
                                                </div>
                                            </div>
                                            <div class="mt-1 pb-4 text-center">
                                                <p class="mb-0 text-gray-9">Copyright &copy; {{ date('Y') }} - Indian Infotech</p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Main Wrapper -->

        <script src="{{ asset('assets/js/all.min.js') }}"></script>

        <!-- jQuery -->
        <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" type="text/javascript"></script>

        <!-- Bootstrap Core JS -->
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>

        <!-- Feather Icon JS -->
        <script src="{{ asset('assets/js/feather.min.js') }}" type="text/javascript"></script>

        <!-- Custom JS -->
        <script src="{{ asset('assets/js/script.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/js/rocket-loader.min.js') }}" data-cf-settings="4c61ba6bd777c103d820abde-|49" defer></script>

        {{-- <script defer
            src="{{ asset('assets/js/beacon.min.js') }}"
            integrity="sha512-3bpnCAMmS7tFhwEOqDR1IiX1V5VtV96f7LYGvPsuMxqBEJACxra3fTKvJy/basnIr2B6SZCeOZhDUyP7vMyptQ=="
            data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
            crossorigin="anonymous"></script> --}}
    </body>
</html>
