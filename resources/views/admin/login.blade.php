<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login for Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">Login</div>
        <div class="card border border-light-subtle rounded-4">
            <div class="card-body p-3 p-md-4 p-xl-5">
                <div class="row">
                    <div class="col-12">
                        @if (Session::has('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        
                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                    </div>
                </div>
                <form class="new" action="{{ route('admin.authenticate') }}" method="POST">
                    @csrf
                    <div class="row gy-3 overflow-hidden">
                        <div class="col-12">
                            <div class="form-floating mb-3">
                                <input type="text" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="Username">
                                
                                @error('email')
                                    <p class="invalid-feedback">{{ $message }}</p>                                                     
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" value="" placeholder="Password">
                            
                                @error('password')
                                    <p class="invalid-feedback">{{ $message }}</p>                                                    
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                        </div>
                       
                        <div class="col-12">
                            <div class="d-grid">
                                <button class="btn btn-primary py-3" type="submit">Login</button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="text-dark">Don’t have an account? <a href="{{ route('account.register') }}" class="link-secondary">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>