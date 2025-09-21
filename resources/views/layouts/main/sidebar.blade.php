 <!-- Sidebar -->
 <div class="sidebar sidebar-style-2">
     <div class="sidebar-wrapper scrollbar scrollbar-inner">
         <div class="sidebar-content">
             <div class="user">
                 <div class="avatar float-left mr-2">
				 	<span class="avatar-title rounded-circle border border-white">{{Auth::user()->inisial}}</span>
				 </div>
                 <div class="info">
                     <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                         <span>
                             {{Auth::user()->nama}}
                             <span class="user-level">{{Auth::user()->level_user}}</span>
                             <span class="caret"></span>
                         </span>
                     </a>
                     <div class="clearfix"></div>

                     <div class="collapse in" id="collapseExample">
                         <ul class="nav">
                             <li class="sub-menu">
                                 <a href="{{ route('logout') }}">
                                     <span class="link-collapse">Log Out</span>
                                 </a>
                             </li>
                         </ul>
                     </div>
                 </div>
             </div>
             <ul class="nav nav-primary">
                 <li class="nav-item">
                     <a href="/dashboard">
                         <i class="fas fa-home"></i>
                         <p>Dashboard</p>
                     </a>
                 </li>

                 <li class="nav-item">
                     <a data-toggle="collapse" href="#sidebarMaster">
                         <i class="fas fa-layer-group"></i>
                         <p>Master</p>
                         <span class="caret"></span>
                     </a>
                     <div class="collapse" id="sidebarMaster">
                         <ul class="nav nav-collapse">
                             <li class="sub-menu">
                                 <a href="/user">
                                     <span class="sub-item">User</span>
                                 </a>
                             </li>
                             <li class="sub-menu">
                                 <a href="/guru">
                                     <span class="sub-item">Guru & Tendik</span>
                                 </a>
                             </li>
                             <li class="sub-menu">
                                 <a href="/siswa">
                                     <span class="sub-item">Siswa</span>
                                 </a>
                             </li>
                             <li class="sub-menu">
                                 <a href="/kandidat">
                                     <span class="sub-item">Kandidat</span>
                                 </a>
                             </li>
                         </ul>
                     </div>
                 </li>

                 <li class="nav-item">
                     <a href="/setting-global">
                         <i class="fas fa-cog"></i>
                         <p>Setting Global</p>
                     </a>
                 </li>
             </ul>
         </div>
     </div>
 </div>
 <!-- End Sidebar -->

 <div class="main-panel">