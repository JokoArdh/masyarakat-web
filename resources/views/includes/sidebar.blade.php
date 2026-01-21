<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin Panel</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item {{ request()->is('admin/resident') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.resident.index') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Masyarakat Management</span></a>
            </li>

             <!-- Nav Item - Tables -->
            <li class="nav-item {{ request()->is('admin/category') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.category.index') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Category List</span></a>
            </li>

             <!-- Nav Item - Tables -->
            <li class="nav-item {{ request()->is('admin/report') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.report.index') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Report Data</span></a>
            </li>


        </ul>