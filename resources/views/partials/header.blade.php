<nav class="navbar navbar-expand bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="{{ url('/') }}">UNPAM - Prodi SI</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('/profile') }}">Profile</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('/project') }}">Project</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('/about') }}">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('login') }}">Admin</a>
        </li>
      </ul>
    </div>
  </div>
</nav>