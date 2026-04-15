 <aside id="sidebar" class="sidebar">

     <ul class="sidebar-nav" id="sidebar-nav">

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('dashboard.index') }}">
                 <i class="bi bi-grid"></i>
                 <span>Dashboard</span>
             </a>
         </li><!-- End Dashboard Nav -->

         <li class="nav-item">
             <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
                 <i class="bi bi-database-fill"></i><span>Master Data</span><i class="bi bi-chevron-down ms-auto"></i>
             </a>
             <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                 <li class="nav-item">
                     <a class="nav-link collapsed" href="{{ route('user.index') }}">
                         <i class="bi bi-person"></i>
                         <span>User</span>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link collapsed" href="{{ route('level.index') }}">
                         <i class="bi bi-person-workspace"></i>
                         <span>Level</span>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link collapsed" href="{{ route('customers.index') }}">
                         <i class="bi bi-person-heart"></i>
                         <span>Customer</span>
                     </a>
                 </li>
             </ul>
         </li>

         <li class="nav-heading">Pages</li>
         <!--
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('user.index') }}">
                 <i class="bi bi-person"></i>
                 <span>User</span>
             </a>
         </li>End Profile Page Nav -->

         <!-- <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('level.index') }}">
                 <i class="bi bi-person-workspace"></i>
                 <span>Level</span>
             </a>
         </li>End F.A.Q Page Nav -->

         <!-- <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('customers.index') }}">
                 <i class="bi bi-person-heart"></i>
                 <span>Customer</span>
             </a>
         </li> -->

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('reports.index') }}">
                 <i class="bi bi-card-list"></i>
                 <span>Reports</span>
             </a>
         </li><!-- End Register Page Nav -->

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('services.index') }}">
                 <i class="bi bi-minecart-loaded"></i>
                 <span>Services</span>
             </a>
         </li><!-- End Register Page Nav -->

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('transactions.index') }}">
                 <i class="bi bi-cash-coin"></i>
                 <span>Transactions</span>
             </a>
         </li><!-- End Register Page Nav -->

         <!-- <li class="nav-item">
             <a class="nav-link collapsed" href="pages-login.html">
                 <i class="bi bi-box-arrow-in-right"></i>
                 <span>Login</span>
             </a>
         </li>End Login Page Nav -->

     </ul>

 </aside><!-- End Sidebar-->
