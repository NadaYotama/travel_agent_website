<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.partials.favicon')
    <title>Lupa Password - {{ config('app.name', 'Nusa Jelajah') }}</title>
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

        .auth-box p {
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
            <h1>Lupa password?</h1>
            <p>Masukkan email akun Anda. Kami akan mengirim tautan untuk mengatur ulang password.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required autofocus
                        autocomplete="email" placeholder="nama@email.com">
                </div>
                <button type="submit" class="btn btn-primary btn-block text-white">Kirim tautan reset</button>
            </form>

            <div class="text-center mt-3">
                <a class="btn btn-link" href="{{ route('login') }}">Kembali ke login</a>
            </div>
        </section>
    </main>
</body>

</html>
