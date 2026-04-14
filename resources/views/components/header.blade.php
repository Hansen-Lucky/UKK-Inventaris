<div class="header">

    <div class="d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">
            <span style="font-size:20px;">☰</span>

            <img src="{{ asset('images/logo.png') }}" width="40">

            <strong>
                Welcome Back, {{ session('name') }}
            </strong>
        </div>

        <div>
            <strong>{{ date('d F Y') }}</strong>
        </div>

    </div>

    <div class="header-card">

        <div class="header-box">

            <span>Check menu in sidebar</span>

            <div class="dropdown">

                <div class="profile">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ session('name') }}
                    <i class="bi bi-chevron-up ms-1 arrow-icon"></i>
                </div>

                <div class="dropdown-menu-custom">
                    <a href="/logout">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>
