   <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
       <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
           <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
               <i class="bx bx-menu bx-sm"></i>
           </a>
       </div>

       <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
           <div class="navbar-nav align-items-center">
               <div class="nav-item d-flex align-items-center admin-search-launcher">
                   <i class="bx bx-search fs-4 lh-0"></i>
                   <input type="text" id="searchInput" class="form-control border-0 shadow-none bg-transparent" placeholder="@lang('Search settings, menus, and pages')" aria-label="@lang('Search settings, menus, and pages')" autocomplete="off" readonly />
               </div>
           </div>

           <ul class="navbar-nav flex-row align-items-center ms-auto">
               <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3">
                   <a class="nav-link dropdown-toggle hide-arrow position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                       <i class="bx bx-bell bx-sm"></i>
                       @if ($adminNotificationCount > 0)
                           <span class="badge bg-danger rounded-pill badge-notifications">{{ $adminNotificationCount > 9 ? '9+' : $adminNotificationCount }}</span>
                       @endif
                   </a>
                   <ul class="dropdown-menu dropdown-menu-end py-0">
                       <li class="dropdown-menu-header border-bottom">
                           <div class="dropdown-header d-flex align-items-center justify-content-between py-3">
                               <h6 class="text-body mb-0">@lang('Notifications')</h6>
                               @if ($adminNotificationCount > 0)
                                   <span class="badge bg-label-primary rounded-pill">{{ $adminNotificationCount }} @lang('New')</span>
                               @endif
                           </div>
                       </li>
                       <li class="dropdown-notifications-list scrollable-container">
                           <ul class="list-group list-group-flush">
                               @forelse ($adminNotifications as $notification)
                                   <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                       <a href="{{ route('admin.notification.read', $notification->id) }}" class="d-flex align-items-center gap-3 text-body text-decoration-none">
                                           <span class="notif-item-icon rounded-circle bg-label-primary flex-shrink-0">
                                               <i class="bx bx-bell"></i>
                                           </span>
                                           <div class="flex-grow-1">
                                               <h6 class="mb-1">{{ strLimit(__($notification->title), 45) }}</h6>
                                               <small class="text-muted"><i class="bx bx-time-five"></i> {{ diffForHumans($notification->created_at) }}</small>
                                           </div>
                                       </a>
                                   </li>
                               @empty
                                   <li class="list-group-item">
                                       <div class="text-center text-muted py-4">
                                           <i class="bx bx-bell-off fs-1 d-block mb-2"></i>
                                           @lang("You're all caught up!")
                                       </div>
                                   </li>
                               @endforelse
                           </ul>
                       </li>
                       <li class="dropdown-menu-footer border-top">
                           <a href="{{ route('admin.notifications') }}" class="dropdown-item d-flex align-items-center justify-content-center gap-1 p-2 text-primary">
                               @lang('View all notifications') <i class="bx bx-right-arrow-alt"></i>
                           </a>
                       </li>
                   </ul>
               </li>
               
               <li class="nav-item navbar-dropdown dropdown-user dropdown">
                   <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                       <div class="avatar avatar-online">
                           <img src="{{ getImage(getFilePath('adminProfile') . '/' . auth('admin')->user()->image, getFileSize('adminProfile')) }}" alt class="w-px-40 h-auto rounded-circle" />
                       </div>
                   </a>
                   <ul class="dropdown-menu dropdown-menu-end">
                       <li>
                           <a class="dropdown-item" href="{{ route('admin.profile') }}">
                               <div class="d-flex">
                                   <div class="flex-shrink-0 me-3">
                                       <div class="avatar avatar-online">
                                           <img src="{{ getImage(getFilePath('adminProfile') . '/' . auth('admin')->user()->image, getFileSize('adminProfile')) }}" alt class="w-px-40 h-auto rounded-circle" />
                                       </div>
                                   </div>
                                   <div class="flex-grow-1">
                                       <span class="fw-semibold d-block">{{ auth('admin')->user()->name }}</span>
                                       <small class="text-muted">@lang('Admin')</small>
                                   </div>
                               </div>
                           </a>
                       </li>
                       <li>
                           <div class="dropdown-divider"></div>
                       </li>
                       <li>
                           <a class="dropdown-item" href="{{ route('admin.profile') }}">
                               <i class="bx bx-user me-2"></i>
                               <span class="align-middle">@lang('My Profile')</span>
                           </a>
                       </li>
                       <li>
                           <a class="dropdown-item" href="{{ route('admin.password') }}">
                               <i class="bx bx-cog me-2"></i>
                               <span class="align-middle">@lang('Change Password')</span>
                           </a>
                       </li>
                       <li>
                           <a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                               <i class="bx bx-power-off me-2"></i>
                               <span class="align-middle">@lang('Log Out')</span>
                           </a>
                           <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                               @csrf
                           </form>
                       </li>
                   </ul>
               </li>
           </ul>
       </div>
   </nav>

@push('style')
    <style>
        .dropdown-notifications .badge-notifications {
            position: absolute;
            top: 6px;
            right: 10px;
            transform: translate(35%, -35%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.15rem;
            height: 1.15rem;
            padding: 0 0.3rem;
            font-size: 0.65rem;
            line-height: 1;
        }

        .notif-item-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            font-size: 1.1rem;
        }

        /* The "scrollable-container" class ships with no actual max-height/overflow
           in this theme build, so the list grows to fit every item instead of
           capping at the 10 notifications the backend already limits it to. */
        .dropdown-notifications-list {
            max-height: 360px;
            overflow-y: auto;
        }
    </style>
@endpush
