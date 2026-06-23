<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
	<ul class="navbar-nav">
		<li class="nav-item">
			<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
		</li>
	</ul>
	<!-- Right navbar links -->
	<ul class="navbar-nav ml-auto">
		<!-- Notifications Dropdown Menu -->
		<li class="nav-item dropdown">
			<a class="nav-link" data-toggle="dropdown" href="#">
				<i class="fas fa-user-cog"></i>
			</a>
			<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
				<a href="<?= base_url('profile') ?>" class="dropdown-item">
					<i class="fas fa-user-cog mr-2"></i> Profil Saya
				</a>
				<div class="dropdown-divider"></div>
				<a href="<?= base_url('login/logout')?>" class="dropdown-item">
					<i class="fas fa-sign-out-alt mr-2"></i> Logout
				</a>
			</div>
		</li>
	</ul>
</nav>
<!-- /.navbar -->S