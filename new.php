<!-- START HEADER-->
<style>
@media (max-width: 991.98px) {
	.header .page-brand { width: auto; flex: 0 0 auto; padding: 0 10px; }
	.header .flexbox { min-width: 0; justify-content: space-between; }
	.header .navbar-toolbar { flex-wrap: nowrap; align-items: center; margin: 0; }
	.header .navbar-toolbar > li > .nav-link { padding-left: 10px; padding-right: 10px; }
}

@media (max-width: 767.98px) {
	/* তারিখ লুকানো */
	.header .flexbox > .navbar-toolbar:first-child > li:nth-child(3) { display: none; }

	/* সার্চ: শুধু আইকন, ট্যাপ করলে নিচে পুরো চওড়া বক্স */
	.header .navbar-search { margin: 0; padding: 0; }
	.header .navbar-search .rel { position: relative; width: 36px; }
	.header .navbar-search .search-icon {
		position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
		pointer-events: none;
	}
	.header .navbar-search .form-control { width: 36px; padding: 0; opacity: 0; cursor: pointer; }
	.header .navbar-search .form-control:focus {
		position: fixed; top: 56px; left: 0; right: 0; z-index: 1050;
		width: 100%; height: 48px; padding: 0 15px; opacity: 1;
		font-size: 16px; /* iPhone-এ zoom বন্ধ রাখে */
		background: #fff; border: 1px solid #ddd; border-radius: 0;
	}

	/* ড্রপডাউন যেন স্ক্রিনের বাইরে না যায় */
	.header .dropdown-menu {
		position: fixed !important;
		top: 56px !important; left: 8px !important; right: 8px !important;
		transform: none !important;
		width: auto; min-width: 0;
		max-height: calc(100vh - 70px); overflow-y: auto;
	}
}

@media (max-width: 575.98px) {
	.header .page-brand { display: none; }
	.header .navbar-toolbar > li > .nav-link { padding-left: 8px; padding-right: 8px; }
	/* ইউজারের নাম লুকিয়ে শুধু ছবি */
	.header .dropdown-user > .nav-link { font-size: 0; }
	.header .dropdown-user > .nav-link img { width: 32px; height: 32px; border-radius: 50%; margin: 0; }
	.header .dropdown-user > .nav-link .fa-angle-down { display: none; }
}
</style>

<header class="header noPrint">
    <div class="page-brand">
        <a class="link" href="index.php">
            <span class="brand">
                <span class="brand-tip">Next Barisal</span>
            </span>
            <!-- <span class="brand-mini">Next Barisal</span> -->
        </a>
    </div>
    <div class="flexbox flex-1">
        <!-- START TOP-LEFT TOOLBAR-->
        <ul class="nav navbar-toolbar">
            <li>
                <a class="nav-link sidebar-toggler js-sidebar-toggler"><i class="ti-menu"></i></a>
            </li>
            <li>
                <form class="navbar-search" action="index.php" method="get">
                    <div class="rel">
                        <input type="hidden" name="action" value="show_memo_info">
                        <span class="search-icon"><i class="ti-search"></i></span>
                        <input class="form-control" placeholder="Search Memo" name="id">
                        <input type="submit" style="position: absolute; left: -9999px; width: 1px; height: 1px;" tabindex="-1" />
                        <!-- <input type="submit" value="Submit"> -->
                    </div>
                </form>
            </li>
            <li>
                <span class="font-weight-bold"><?php echo date("d-F-Y", strtotime($datetime)); ?></span>
            </li>
        </ul>
        <!-- END TOP-LEFT TOOLBAR-->
        <!-- START TOP-RIGHT TOOLBAR-->
        <ul class="nav navbar-toolbar">
            <li class="dropdown dropdown-inbox">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown"><i class="fa fa-envelope-o"></i>
                    <span class="badge badge-primary envelope-badge">9</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right dropdown-menu-media">
                    <li class="dropdown-menu-header">
                        <div>
                            <span><strong>9 New</strong> Messages</span>
                            <a class="pull-right" href="mailbox.html">view all</a>
                        </div>
                    </li>
                    <li class="list-group list-group-divider scroller" data-height="240px" data-color="#71808f">
                        <div>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <img src="./assets/img/users/u1.jpg" />
                                    </div>
                                    <div class="media-body">
                                        <div class="font-strong"> </div>Jeanne Gonzalez<small class="text-muted float-right">Just now</small>
                                        <div class="font-13">Your proposal interested me.</div>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <img src="./assets/img/users/u2.jpg" />
                                    </div>
                                    <div class="media-body">
                                        <div class="font-strong"></div>Becky Brooks<small class="text-muted float-right">18 mins</small>
                                        <div class="font-13">Lorem Ipsum is simply.</div>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <img src="./assets/img/users/u3.jpg" />
                                    </div>
                                    <div class="media-body">
                                        <div class="font-strong"></div>Frank Cruz<small class="text-muted float-right">18 mins</small>
                                        <div class="font-13">Lorem Ipsum is simply.</div>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <img src="./assets/img/users/u4.jpg" />
                                    </div>
                                    <div class="media-body">
                                        <div class="font-strong"></div>Rose Pearson<small class="text-muted float-right">3 hrs</small>
                                        <div class="font-13">Lorem Ipsum is simply.</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            </li>
            <li class="dropdown dropdown-notification">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bell-o rel"><span class="notify-signal"></span></i></a>
                <ul class="dropdown-menu dropdown-menu-right dropdown-menu-media">
                    <li class="dropdown-menu-header">
                        <div>
                            <span><strong>5 New</strong> Notifications</span>
                            <a class="pull-right" href="javascript:;">view all</a>
                        </div>
                    </li>
                    <li class="list-group list-group-divider scroller" data-height="240px" data-color="#71808f">
                        <div>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <span class="badge badge-success badge-big"><i class="fa fa-check"></i></span>
                                    </div>
                                    <div class="media-body">
                                        <div class="font-13">4 task compiled</div><small class="text-muted">22 mins</small>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <span class="badge badge-default badge-big"><i class="fa fa-shopping-basket"></i></span>
                                    </div>
                                    <div class="media-body">
                                        <div class="font-13">You have 12 new orders</div><small class="text-muted">40 mins</small>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <span class="badge badge-danger badge-big"><i class="fa fa-bolt"></i></span>
                                    </div>
                                    <div class="media-body">
                                        <div class="font-13">Server #7 rebooted</div><small class="text-muted">2 hrs</small>
                                    </div>
                                </div>
                            </a>
                            <a class="list-group-item">
                                <div class="media">
                                    <div class="media-img">
                                        <span class="badge badge-success badge-big"><i class="fa fa-user"></i></span>
                                    </div>
                                    <div class="media-body">
                                        <div class="font-13">New user registered</div><small class="text-muted">2 hrs</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            </li>
            <li class="dropdown dropdown-user">
                <a class="nav-link dropdown-toggle link" data-toggle="dropdown">
                    <img src="<?php echo ($ac_s_photo != "") ? $file_view_area.$ac_s_photo : './assets/img/admin-avatar.png';?>" />
                    <span></span><?php echo isset($uname) ? $uname : "Admin"; ?><i class="fa fa-angle-down m-l-5"></i></a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="?action=profile"><i class="fa fa-user"></i>Profile</a>
                    <!-- <a class="dropdown-item" href="?action=settings"><i class="fa fa-cog"></i>Settings</a> -->
                    <!-- <a class="dropdown-item" href="?action=sms_marketing"><i class="fa fa-cog"></i>SMS Sending</a> -->
                    <a class="dropdown-item" href="?action=change_password"><i class="fa fa-support"></i>Change Password</a>
                    <li class="dropdown-divider"></li>
                    <a class="dropdown-item" href="logout.php"><i class="fa fa-power-off"></i>Logout</a>
                </ul>
            </li>
        </ul>
        <!-- END TOP-RIGHT TOOLBAR-->
    </div>
</header>
<!-- END HEADER-->