<nav class="topbar navbar navbar-expand-lg navbar-light sticky-top">
            <div class="container-fluid">
                <button class="btn btn-outline-secondary sidebar-toggle me-3" type="button" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <h5 class="mb-0 d-none d-sm-block">Welcome!</h5>

                <div class="ms-auto dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>