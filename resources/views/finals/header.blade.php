
<style>
  .navbar .nav-link.active {
    font-weight: 700;
  }
</style>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('blogs') }}"><i class="bi bi-book-half"></i> Blogs</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="nav navbar-nav ml-auto w-100 justify-content-end">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('view') ? 'active' : '' }}"
             @if(request()->routeIs('view')) aria-current="page" @endif
             href="{{ route('view') }}">Authors</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('blogs') ? 'active' : '' }}"
             @if(request()->routeIs('blogs')) aria-current="page" @endif
             href="{{ route('blogs') }}">Blogs</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('create') ? 'active' : '' }}"
             @if(request()->routeIs('create')) aria-current="page" @endif
             href="{{ route('create') }}">New Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('trash') ? 'active' : '' }}"
             @if(request()->routeIs('trash')) aria-current="page" @endif
             href="{{ route('trash') }}">Trash</a>
        </li>
      </ul>
    </div>
  </div>
</nav>