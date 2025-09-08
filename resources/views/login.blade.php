<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login for customer/trainer
    </title>
    <link rel="stylesheet" href="{{ asset('css/style5.css') }}">

</head>
<div class="new">
    <div class="row">
        <img src="{{ asset('images/mcg.png') }}" alt="Logo">
        <div class="col-12">
            @if (Session::has('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif

            @if (Session::has('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif
            <div class="mb-5">
                <h4 class="text-center">Login Here</h4>
            </div>
        </div>
    </div>
    <form action="{{ route('account.authenticate') }}" method="post">
        @csrf

        <div class="col-12">
            <div class="form-floating mb-3">
                <input type="text" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" name="email" id="email"
                    placeholder="Email">

                @error('email')
                    <P class="invalid-feedback">{{ $message }} </p>
                @enderror
            </div>


            <div class="form-floating mb-3">
                <input type="password" class="form-control  @error('password') is-invalid @enderror" name="password"
                    id="password" value="" placeholder="Password">

                @error('password')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>

            <div class="col-12">
                <div class="d-grid">
                    <button class="btn " type="submit">Log in now</button>
                </div>


            </div>

        </div>
    </form>
    <div class="row">
        <div class="new1">
            <hr class="mt-5 mb-4 border-secondary-subtle">
            <div class="butns">
                <a href="{{ route('account.register') }}" class="new3">Create new account</a>
            </div>
            <div class="butns">
                <a href="{{ route('trainer.register') }}" class="new3">Create new account for trainer</a>
            </div>
            <div class="butns">
                <a href="{{ route('admin.login') }}" class="new3">login as Admin</a>
            </div>
        </div>
        <div class="new4">
            <div class="butns">
                <a href="{{ route('auth.resetPassword') }} " class="new3">reset paassword</a>
            </div>
            {{-- <div class="butns">
                <a href="{{ route('auth.forgotPassword') }} " class="new3">forget password</a>
            </div> --}}
        </div>
    </div>
</div>
</section>
<div>
</div>
</body>

</html>
