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
         </div>
     </div>
 </div>
 <!-- End Sidebar -->

 <div class="main-panel">