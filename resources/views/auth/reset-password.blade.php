<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel 11 Multi Auth</title>
        <link href="{{ asset('css/style4.css') }}" rel="stylesheet">
    </head>
    <body class="bg-light">
        <section class=" p-3 p-md-4 p-xl-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-7 col-xl-6 col-xxl-5">
                        <div class="card border border-light-subtle rounded-4">
                            <div class="card-body p-3 p-md-4 p-xl-5">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-5">
                                            <h4 class="text-center">Reset Here</h4>
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('auth.resetPassword') }}" method="POST">
                                    @csrf

                                    <div class="row gy-3 overflow-hidden">
                                        <!-- Email Field -->
                                        <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" value="{{old('email')}}" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="name@example.com">
                                                
                                                @error('email')
                                                <p class="invalid-feedback">{{$message}}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Old Password Field -->
                                        <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control @error('old_password') is-invalid @enderror" name="old_password" id="old_password" placeholder="Old Password">
                                                
                                                @error('old_password')
                                                <p class="invalid-feedback">{{$message}}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- New Password Field -->
                                        <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="New Password">
                                               
                                                @error('password')
                                                <p class="invalid-feedback">{{$message}}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Confirm Password Field -->
                                        <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password">
                
                                                @error('password_confirmation')
                                                <p class="invalid-feedback">{{$message}}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button class="btn bsb-btn-xl btn-primary py-3" type="submit">Reset</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row">
                                    <div class="col-12">
                                        <!-- Optionally you can add more content or links -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
    </body>
</html>
