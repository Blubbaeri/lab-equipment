 <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur"
     data-scroll="true">
     <div class="container-fluid py-1 px-3">
         <nav aria-label="breadcrumb">
             <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                 <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                 </li>
                 <li class="breadcrumb-item text-sm text-dark active" aria-current="page">@yield('title')</li>
             </ol>
         </nav>
         <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
             <div class="ms-md-auto pe-md-3 d-flex align-items-center">

             </div>
             <ul class="navbar-nav d-flex align-items-center  justify-content-end">
                 <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                     <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                         <div class="sidenav-toggler-inner">
                             <i class="sidenav-toggler-line"></i>
                             <i class="sidenav-toggler-line"></i>
                             <i class="sidenav-toggler-line"></i>
                         </div>
                     </a>
                 </li>
                 <li class="nav-item dropdown pe-3 d-flex align-items-center">
                     <a href="#" class="nav-link text-body p-0 position-relative" id="dropdownMenuButton"
                         data-bs-toggle="dropdown" aria-expanded="false">
                         <i class="material-symbols-rounded">notifications</i>
                         @if ($unreadCount > 0)
                             <small style="font-size: 8px;"
                                 class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                 {{ $unreadCount }}
                             </small>
                         @endif
                     </a>

                     <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4"
                         aria-labelledby="dropdownMenuButton">

                         @forelse ($notifications as $notif)
                             <li>
                                 <a class="dropdown-item border-radius-md"
                                     href="{{ route('notifications.read', $notif->id) }}">
                                     <div class="d-flex py-1">
                                         <div class="avatar avatar-sm bg-gradient-secondary me-3 my-auto">
                                             <i class="material-symbols-rounded text-white">info</i>
                                         </div>
                                         <div class="d-flex flex-column justify-content-center">
                                             <h6 class="text-sm font-weight-normal mb-1">
                                                 {{ $notif->message }}
                                             </h6>
                                             <p class="text-xs text-secondary mb-0">
                                                 <i class="fa fa-clock me-1"></i>
                                                 {{ $notif->created_at->diffForHumans() }}
                                             </p>
                                         </div>
                                     </div>
                                 </a>
                             </li>
                         @empty
                             <li><span class="dropdown-item text-sm text-secondary">Tidak ada notifikasi.</span></li>
                         @endforelse
                     </ul>

                 </li>
                 <li class="nav-item dropdown pe-3 d-flex align-items-center">
                     <a href="javascript:;" class="nav-link text-body p-0" id="profileDropdown"
                         data-bs-toggle="dropdown" aria-expanded="false">
                         <i class="material-symbols-rounded">account_circle</i>
                     </a>
                     <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="profileDropdown">
                         <li>
                             <a class="dropdown-item" href="#">
                                 <i class="material-icons opacity-6 me-2 text-sm"></i> Profile
                             </a>
                         </li>
                         <li>
                             <a href="javascript:;" class="dropdown-item text-danger d-flex align-items-center"
                                 id="logoutButton">
                                 <i class="material-symbols-rounded opacity-5 me-2 ">login</i> Logout
                             </a>
                             <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
                                 @csrf
                             </form>

                         </li>
                     </ul>
                 </li>

             </ul>
         </div>
     </div>
 </nav>
