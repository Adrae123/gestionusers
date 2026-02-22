<nav id="sidebar">
    <!-- Sidebar Header-->
    <div class="sidebar-header d-flex align-items-center">
      <div class="avatar"><img src="admin/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
      <div class="title">
        <h1 class="h5">Admin</h1>
        <p>Ingenieur informatique</p>
      </div>
    </div>
     <!--Sidebar Navidation Menus<span class="heading">Main</span>-->
    <ul class="list-unstyled">
            <li class="active"><a href="{{url('dash')}}"> <i class="icon-home"></i>dash </a></li>
             <!--<li><a href="{{url('category_page')}}"> <i class="icon-grid"></i>Category </a></li>-->
            <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Users </a>
              <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                <li><a href="{{url('add_user')}}">Add User</a></li>
                <li><a href="{{url('show_user')}}">Show Users</a></li>

              </ul>
            </li>

            <li><a href="login.html"> <i class="icon-logout"></i>Login page </a></li>
  </nav>
