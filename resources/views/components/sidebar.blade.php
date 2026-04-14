<div class="sidebar">

    <h5 class="p-3">Menu</h5>

    <a href="/dashboard">
        <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
    </a>

    <p class="px-3 mt-3" style="opacity:0.7;">Items Data</p>

    @if(session('role') == 'admin')

        <a href="/admin/categories">
            <i class="bi bi-tags me-2"></i> Categories
        </a>

        <a href="/admin/items">
            <i class="bi bi-box-seam me-2"></i> Items
        </a>

    @endif

    @if(session('role') == 'staff')

        <a href="/staff/items">
            <i class="bi bi-box-seam me-2"></i> Items
        </a>

        <a href="/staff/lending">
            <i class="bi bi-arrow-repeat me-2"></i> Lending
        </a>

    @endif

    <p class="px-3 mt-3" style="opacity:0.7;">Accounts</p>

    <div class="sidebar-dropdown">

        <div class="sidebar-link">
            <i class="bi bi-person me-2"></i> Users
            <i class="bi bi-chevron-right float-end"></i>
        </div>

        <div class="sidebar-submenu">

            @if(session('role') == 'admin')
                <a href="/admin/users/admin">• Admin</a>
                <a href="/admin/users/staff">• Staff</a>
            @endif

            @if(session('role') == 'staff')
                <a href="/admin/users/staff">• Staff</a>
            @endif

        </div>

    </div>

</div>