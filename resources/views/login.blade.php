<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <title>Login — Aplikasi</title>

  <!-- Fonts + CSS -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.1.0') }}" rel="stylesheet" />
  <!-- Optional SweetAlert2 CSS (jika pakai) -->
  <link rel="stylesheet" href="{{ asset('assets/sweetalert/sweetalert2.min.css') }}">
</head>

<body class="bg-gray-200">
  <main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-100" style="background-image: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?auto=format&fit=crop&w=1950&q=80');">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container my-auto">
        <div class="row">
          <div class="col-lg-4 col-md-8 col-12 mx-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
              <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                  <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Log in</h4>
                </div>
              </div>

              <div class="card-body">
                <!-- FORM: action -> route login.process ; method POST ; include csrf -->
                <form role="form" class="text-start" action="{{ route('login.process') }}" method="POST">
                  @csrf

                  <!-- show validation error (optional inline) -->
                  @if ($errors->any())
                    <div class="alert alert-danger">
                      <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  <div class="input-group input-group-outline my-3">
                    <label class="form-label">Email</label>
                    <!-- name="email" penting untuk Auth::attempt -->
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                  </div>

                  <div class="input-group input-group-outline mb-3">
                    <label class="form-label">Password</label>
                    <!-- name="password" penting -->
                    <input type="password" name="password" class="form-control" required>
                  </div>

                  <div class="form-check form-switch d-flex align-items-center mb-3">
                    <!-- remember harus bernama 'remember' jika ingin digunakan -->
                    <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label mb-0 ms-3" for="rememberMe">Remember me</label>
                  </div>

                  <div class="text-center">
                    <!-- tombol harus type="submit" agar form terkirim -->
                    <button type="submit" class="btn bg-gradient-primary w-100 my-4 mb-2">Sign in</button>
                  </div>

                  <p class="mt-4 text-sm text-center">
                    Don't have an account?
                    <a href="" class="text-primary text-gradient font-weight-bold">Sign up</a>
                  </p>
                </form>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- footer etc tetap -->
    </div>
  </main>

  <!-- JS -->
  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>

  <!-- Optional SweetAlert2 -->
  <script src="{{ asset('assets/sweetalert/sweetalert2.all.min.js') }}"></script>

  <!-- show session success/error via SweetAlert (opsional) -->
  @if(session('success'))
  <script>
    Swal.fire({ icon: 'success', title: 'Sukses', text: "{{ session('success') }}" });
  </script>
  @endif

  @if(session('error'))
  <script>
    Swal.fire({ icon: 'error', title: 'Error', text: "{{ session('error') }}" });
  </script>
  @endif

  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
    }
  </script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.1.0') }}"></script>
</body>
</html>
