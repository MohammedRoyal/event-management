 <nav id="sidebar" class="sidebar">
        <div class="p-3 text-center">
            <h4 class="text-white">DASHBOARD</h4>
            <hr class="text-white-50">
        </div>
        <ul class="nav flex-column">
             <li class="nav-item">
                <a class="nav-link" href="{{ url('event') }}"><i class="bi bi-calendar-event me-2"></i> Events</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('client') }}"><i class="bi bi-people-fill me-2"></i> Client</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('history') }}"><i class="bi bi-gear-fill me-2"></i> Event History</a>
            </li>
        </ul>
    </nav>