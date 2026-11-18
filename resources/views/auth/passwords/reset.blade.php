<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.partials.favicon')
    <title>Atur Ulang Password - {{ config('app.name', 'Nusa Jelajah') }}</title>
    <link href="{{ asset('backend/matrix-admin-master/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            color: #12323b;
            background: #f4f8f8 url("{{ asset('images/Homepantai.jpg') }}") center / cover no-repeat;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .auth-box {
            width: 100%;
            max-width: 460px;
            padding: 36px 40px 30px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 24px 70px rgba(6, 35, 43, .28);
        }

        .auth-box h1 {
            margin: 0 0 8px;
            font-size: 25px;
            font-weight: 750;
        }

        .auth-box p,
        .auth-box label {
            color: #71828a;
            font-size: 14px;
        }

        .auth-box .form-control {
            height: 50px;
            border-color: #dce7e9;
            border-radius: 10px;
        }

        .auth-box .btn {
            min-height: 45px;
            border: 0;
            border-radius: 10px;
            font-weight: 650;
        }

        .auth-box .btn-primary {
            background: linear-gradient(135deg, #137b8b, #168e96);
        }

        .auth-box .btn-link {
            color: #137b8b;
        }

        .auth-box .alert {
            border: 0;
            border-radius: 10px;
            font-size: 13px;
        }

        @media (max-width: 575.98px) {
            .auth-box {
                padding: 30px 22px 24px;
            }
        }
    </style>
</head>

<body>
    <main class="d-flex justify-content-center align-items-center" style="min-height: 100vh; padding: 20px;">
        <section class="auth-box">
            <h1>Atur ulang password</h1>
            <p>Buat password baru untuk akun Anda.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="form-group">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}"
                        class="form-control @error('email') is-invalid @enderror" required autofocus
                        autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password baru</label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" required
                        autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi password baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="form-control" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block text-white">Simpan password baru</button>
            </form>

            <div class="text-center mt-3">
                <a class="btn btn-link" href="{{ route('login') }}">Kembali ke login</a>
            </div>
        </section>
    </main>
</body>

</html>
