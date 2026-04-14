<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: sans-serif;
            background: #f8f9fb;
        }

        .navbar-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 60px;
        }

        .hero {
            text-align: center;
            padding: 80px 20px 40px;
        }

        .hero h1 {
            font-size: 44px;
            font-weight: 800;
            line-height: 1.3;
        }

        .hero p {
            color: #777;
            margin-top: 15px;
        }

        .hero img {
            width: 480px;
            margin-top: 50px;
        }

        .flow-section {
            text-align: center;
            padding: 80px 20px;
        }

        .flow-section h3 {
            font-size: 28px;
            font-weight: 600;
        }

        .flow-box {
            height: 180px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flow-title {
            margin-top: 15px;
            font-weight: 500;
        }

        .flow-section .row {
            margin-top: 40px;
        }

        .footer {
            margin-top: 100px;
            padding: 70px 60px;
            background: #ffffff;
            border-top: 1px solid #eee;
        }

        .footer h5 {
            margin-bottom: 15px;
            font-weight: 600;
        }

        .footer p {
            color: #666;
            margin: 6px 0;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border: 1px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            cursor: pointer;
            transition: 0.3s;
        }

        .social-icon:hover {
            background: #f1f1f1;
        }

        .modal-content {
            border-radius: 12px;
            padding: 20px;
        }

        .modal-content label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .modal-content h2 {
            font-weight: bold;
        }

        .form-control {
            background: #f1f2f6;
            border: none;
            padding: 10px;
        }
    </style>
</head>

<body>

    <div class="navbar-custom">
        <img src="{{ asset('images/logo.png') }}" width="45">

        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#loginModal">
            Login
        </button>
    </div>

    <div class="hero">

        <h1>
            Inventaris Management of <br>
            SMK Wikrama
        </h1>

        <p>
            Management of incoming and outgoing items at SMK Wikrama Bogor.
        </p>

        <img src="{{ asset('images/warehouse.png') }}">

    </div>

    <div class="flow-section">

        <h3>Our System Flow</h3>
        <p style="color:#888;">Our inventory system workflow</p>

        <div class="container">
            <div class="row text-center">

                <div class="col-md-3">
                    <div class="flow-box" style="background:#0b1a4a;">
                        <img src="{{ asset('images/item.png') }}" width="90">
                    </div>
                    <div class="flow-title">Items Data</div>
                </div>

                <div class="col-md-3">
                    <div class="flow-box" style="background:#f4a300;">
                        <img src="{{ asset('images/manage.png') }}" width="90">
                    </div>
                    <div class="flow-title">Management Technician</div>
                </div>

                <div class="col-md-3">
                    <div class="flow-box" style="background:#a8a6cf;">
                        <img src="{{ asset('images/lending.png') }}" width="90">
                    </div>
                    <div class="flow-title">Managed Lending</div>
                </div>

                <div class="col-md-3">
                    <div class="flow-box" style="background:#61c2a5;">
                        <img src="{{ asset('images/school.png') }}" width="90">
                    </div>
                    <div class="flow-title">All Can Borrow</div>
                </div>

            </div>
        </div>

    </div>

    <div class="footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4">
                    <img src="{{ asset('images/logo.png') }}" width="55">
                    <br><br>

                    <p>
                        smkwikrama@sch.id <br>
                        001-7876-2876
                    </p>
                </div>

                <div class="col-md-4">
                    <h5>Our Guidelines</h5>

                    <p>Terms</p>
                    <p>Privacy policy</p>
                    <p>Cookie Policy</p>
                    <p>Discover</p>
                </div>

                <div class="col-md-4">
                    <h5>Our address</h5>

                    <p>
                        Jalan Wangun Tengah <br>
                        Sindangsari <br>
                        Jawa Barat
                    </p>

                    <div class="d-flex gap-3 mt-3">
                        <div class="social-icon"><i class="bi bi-facebook"></i></div>
                        <div class="social-icon"><i class="bi bi-twitter"></i></div>
                        <div class="social-icon"><i class="bi bi-instagram"></i></div>
                        <div class="social-icon"><i class="bi bi-linkedin"></i></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="loginModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <h2 class="text-center mb-3">Login</h2>

                @if (session('error'))
                    <div class="alert alert-danger text-center mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success text-center mb-3">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-danger w-50" data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-success w-50">
                            Submit
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @if (session('error') || session('success'))
        <script>
            var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
            myModal.show();
        </script>
    @endif

</body>

</html>