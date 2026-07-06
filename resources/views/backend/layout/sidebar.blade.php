<div class="sl-logo"><a href=""><i class="icon ion-android-star-outline"></i> starlight</a></div>
<div class="sl-sideleft">
    <div class="input-group input-group-search">
        <input type="search" name="search" class="form-control" placeholder="Search">
        <span class="input-group-btn">
            <button class="btn"><i class="fa fa-search"></i></button>
        </span><!-- input-group-btn -->
    </div><!-- input-group -->

    <label class="sidebar-label">Navigation</label>
    <div class="sl-sideleft-menu">
        <a href="{{ route('dashboard') }}" class="sl-menu-link active">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Dashboard</span>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <!-- <i class="menu-item-icon ion-ios-pie-outline tx-20"></i> -->
                <i class="fa-solid fa-list"></i>
                <span class="menu-item-label">Categories</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('add.category') }}" class="nav-link">Add</a></li>
            <li class="nav-item"><a href="{{ route('category') }}" class="nav-link">View</a></li>
        </ul>
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="fa-solid fa-box"></i>
                <span class="menu-item-label">Products</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('products.add') }}" class="nav-link">Add</a></li>
            <li class="nav-item"><a href="{{ route('products') }}" class="nav-link">View</a></li>
        </ul>
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="fa-solid fa-star"></i>
                <span class="menu-item-label">Featured Products</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('featured.products.add') }}" class="nav-link">Add</a></li>
            <li class="nav-item"><a href="{{ route('featured.products') }}" class="nav-link">View</a></li>
        </ul>
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <ion-icon name="list-outline"></ion-icon>
                <span class="menu-item-label">Orders</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('orders.new') }}" class="nav-link">New Orders</a></li>
            <li class="nav-item"><a href="{{ route('orders.old') }}" class="nav-link">Old Orders</a></li>
        </ul>
        <a href="{{ route('admin.tickets.index') }}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="fa-solid fa-headset"></i>
                <span class="menu-item-label">Tickets</span>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <a href="{{ route('view.contact') }}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-chatboxes-outline tx-24"></i>
                <span class="menu-item-label">Contact</span>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <a href="{{ route('admin.users') }}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="icon ion-person"></i>
                <span class="menu-item-label">Users</span>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="fa fa-cog"></i>
                <span class="menu-item-label">Settings</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('general.settings') }}" class="nav-link"><i class="fa fa-sliders"
                        style="margin-right: 5px"></i> General Settings</a></li>
        </ul>
        <a href="{{ route('admin.logout') }}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="menu-item-label">Logout</span>
            </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
    </div><!-- sl-sideleft-menu -->

    <br>
</div>
