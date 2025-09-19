<div>
   <li class="dropdown {{Request::routeIs('dashboard') ? 'active':""}} ">
              <a href="{{route('dashboard')}}"  class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
              <li class="dropdown {{Request::routeIs('admin.company*') ? 'active':""}} ">
              <a href="{{route("admin.company.index")}}" class="nav-link"><i class="fa-solid fa-building"></i><span>Company</span></a>
            </li>
              <li class="dropdown {{Request::routeIs('admin.category*') ? 'active':""}} ">
              <a href="{{route('admin.category.index')}}" class="nav-link"><i class="fa-solid fa-tag"></i><span>Category</span></a>
            </li>
              <li class="dropdown {{Request::routeIs('admin.article*') ? 'active':""}} ">
              <a href="{{route('admin.article.index')}}" class="nav-link"><i class="fa-solid fa-newspaper"></i><span>Article</span></a>
            </li>
</div>
