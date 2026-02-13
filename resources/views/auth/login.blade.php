@include('front.layouts.header')

<body class="bg-light">

    <main>
        <div class="container">
            <section class="section register min-vh-100 d-flex align-items-center justify-content-center">
                <div class="row justify-content-center w-100">
                    <div class="col-xl-4 col-lg-5 col-md-7">

                        {{-- Logo --}}
                        <div class="text-center mb-4">

                            <span class="fs-4 fw-bold d-none d-lg-block">D R O S A K</span>
                        </div>

                        {{-- Card --}}
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">

                                <div class="text-center mb-4">
                                    <h5 class="card-title fs-4 mb-1">Login to Your Account</h5>
                                    <p class="text-muted small mb-0">
                                        Enter your email & password
                                    </p>
                                </div>

                                @if (session('error'))
                                    <div class="alert alert-danger d-flex align-items-center justify-content-center text-center border-0 shadow-sm rounded-3 py-3 px-3"
                                        role="alert">

                                        <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>

                                        <span >
                                            {{ session('error') }}
                                        </span>

                                        <button type="button" class="btn-close position-absolute end-0 me-3"
                                            data-bs-dismiss="alert"></button>
                                    </div>
                                @endif



                                <form method="POST" action="{{ route('login') }}" class="row g-3">
                                    @csrf

                                    {{-- Email --}}
                                    <div class="col-12">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-envelope"></i>
                                            </span>
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="example@email.com">
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
                                    <div class="col-12">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-lock"></i>
                                            </span>
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="••••••••">
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- Button --}}
                                    <div class="col-12 mt-3">
                                        <button class="btn btn-primary w-100 py-2" type="submit">
                                            Login
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </main>
