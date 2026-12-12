<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/bookings') }}">GlowBook</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/bookings') }}#services-section">{{ app()->getLocale() === 'ar' ? 'الخدمات' : 'Services' }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/bookings') }}#appointments-section">{{ app()->getLocale() === 'ar' ? 'الحجوزات' : 'Appointments' }}</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/bookings') }}?lang={{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
