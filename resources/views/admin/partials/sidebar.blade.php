<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <span class="brand-link brand-text font-weight-light">پنل مدیریت</span>

    <!-- Sidebar -->
    <div class="sidebar">
        <div style="direction: rtl">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ Vite::asset('resources/images/burger.png') }}" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="{{ route('admin.master') }}" class="d-block">فست فود</a>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت دسته بندی
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.categories.create')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت دسته بندی</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('admin.categories.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست دسته بندی</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت محصولات
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.products.create')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت محصول</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('admin.products.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست محصولات</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{--menu-open--}}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت پست ها
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.posts.create')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت پست</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('admin.posts.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست پست ها</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{--menu-open--}}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت نظرات
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.comments.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست نظرات</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{--menu-open--}}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت تگ ها
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.tags.create')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت تگ</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('admin.tags.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست تگ ها</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{--menu-open--}}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-pie-chart"></i>
                            <p>
                                مدیریت کوپن ها
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{route('admin.coupons.create')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت کوپن</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('admin.coupons.index')}}" class="nav-link">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست کوپن ها</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="" class="nav-link">
                            <i class="nav-icon fa-solid fa-gauge text-info"></i>
                            <p>
                                خروج
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
    </div>
    <!-- /.sidebar -->
</aside>
