 <!--start sidebar -->
 <aside class="sidebar-wrapper" data-simplebar="true">
     <div class="sidebar-header">
         <div>
             <img src="{{ asset('admin-assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
         </div>
         <div>
             <h4 class="logo-text">Snacked</h4>
         </div>
         <div class="toggle-icon ms-auto"> <i class="bi bi-list"></i>
         </div>
     </div>
     <!--navigation-->
     <ul class="metismenu" id="menu">
         <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
             <a href="{{ route('admin.dashboard') }}">
                 <div class="parent-icon"><i class="bi bi-house-fill"></i>
                 </div>
                 <div class="menu-title">Dashboard</div>
             </a>
         </li>
         <li class="{{ request()->routeIs('admin-movies.*') ? 'mm-active' : '' }}">
             <a href="{{ route('admin-movies.index') }}">
                 <div class="parent-icon"><i class="bi bi-film"></i>
                 </div>
                 <div class="menu-title">Movie</div>
             </a>
         </li>
         <li class="{{ request()->routeIs('admin-foods.*') ? 'mm-active' : '' }}">
             <a href="{{ route('admin-foods.index') }}">
                 <div class="parent-icon"><i class="bi bi-cup-straw"></i>
                 </div>
                 <div class="menu-title">Food</div>
             </a>
         </li>
     </ul>
     <!--end navigation-->
 </aside>
 <!--end sidebar -->