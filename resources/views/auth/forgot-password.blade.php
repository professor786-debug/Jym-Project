<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>forget password</title>
        <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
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
                                        @if (Session ('status'))
                                        <div class="alert alert-success">
                                            {{ session('status') }}
                                        </div>                                        @endif
                                        
                                        
                                        <div class="mb-5">
                                            <h4 class="text-center">email</h4>
                                        </div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('auth.forgotPassword') }}">
                                    @csrf
                                    <div class="row gy-3 overflow-hidden">
                                        <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" value="{{old('email')}}" class="form-control @error('email') is-invalid @enderror"  name="email" id="email" placeholder="name@example.com" >
                                                @error('email')
                                                   <P class="invalid-feedback" >{{ $message }} </p>                                                     
                                                @enderror
                                            </div>
                                        </div>
                                       
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button class="btn bsb-btn-xl btn-primary py-3" type="submit">submit</button>
                                            </div>
                                            
                                        </div>
                                         
                                    </div>
                                </form>
                                <div class="row">
                                  
                                       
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