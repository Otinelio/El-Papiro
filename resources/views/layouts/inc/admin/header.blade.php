<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="#" class="logo d-flex align-items-center">
            <span class="d-none d-lg-block">El-Papiro</span>
        </a>
    </div><!-- End Logo -->

    <div class="search-bar">
        <form class="search-form d-flex align-items-center" role="search">
            <input type="text" name="search" placeholder="Recherche" value="{{ Request::get('search') }}">
            <button type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle " href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li><!-- End Search Icon-->

            <!-- Notifications -->
            @include('components.notification-bell')

            <li class="nav-item dropdown me-2">
                <a href="{{ route('admin.personnels.view') }}">
                    <i class="bi bi-person-fill-gear"></i>
                    <strong>Admin</strong>
                </a>
            </li>


        </ul>
    </nav><!-- End Icons Navigation -->

</header><!-- End Header -->
