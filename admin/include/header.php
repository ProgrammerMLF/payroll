<?php
require "session.php";
?>

<!DOCTYPE php>
<php>

	<head>
		<meta charset="utf-8">
		<title><?php echo $userName ?? "Admin" ?></title>

		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

		<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="../vendors/styles/core.css">
		<link rel="stylesheet" type="text/css" href="../vendors/styles/icon-font.min.css">
		<link rel="stylesheet" type="text/css" href="../src/plugins/datatables/css/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" type="text/css" href="../src/plugins/datatables/css/responsive.bootstrap4.min.css">
		<link rel="stylesheet" type="text/css" href="../vendors/styles/style.css">
		<link rel="icon" type="image/png" sizes="32x32" href="../src/images/logo.png">
		<link href="../assets/fontawesome/all.min.css" rel="stylesheet">

		<link href="../src/styles/animate.css" rel="stylesheet">
		<!-- 
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script> -->
		<script src="../jquery/jquery.js"></script>
		<script src="../sweetalert/script.js"></script>
		<script>
			window.dataLayer = window.dataLayer || [];

			function gtag() {
				dataLayer.push(arguments);
			}
			gtag('js', new Date());

			gtag('config', 'UA-119386393-1');
		</script>


		<style>
			/* Custom Dashboard Styles */
			.main-container {
				background-color: #f8f9fa;
				min-height: calc(100vh - 60px);
			}

			.page-header {
				margin-bottom: 1.5rem;
				padding: 0;
				background-color: transparent;
				border: none;
			}

			.page-title {
				font-size: 1.5rem;
				font-weight: 600;
				color: #2c3e50;
				margin-bottom: 0.25rem;
			}

			.page-text {
				color: #6c757d;
				margin-bottom: 0;
			}

			.stat-card {
				border: none;
				border-radius: 10px;
				padding: 20px;
				display: flex;
				align-items: center;
				transition: all 0.3s ease;
			}

			.stat-card:hover {
				transform: translateY(-5px);
				box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
			}

			.stat-icon {
				width: 60px;
				height: 60px;
				border-radius: 10px;
				display: flex;
				align-items: center;
				justify-content: center;
				margin-right: 15px;
				background-color: rgba(99, 102, 241, 0.1);
				color: #6366F1;
				font-size: 24px;
			}

			.stat-icon.bg-success {
				background-color: rgba(16, 185, 129, 0.1);
				color: #10B981;
			}

			.stat-icon.bg-info {
				background-color: rgba(59, 130, 246, 0.1);
				color: #3B82F6;
			}

			.stat-icon.bg-warning {
				background-color: rgba(245, 158, 11, 0.1);
				color: #F59E0B;
			}

			.stat-content {
				flex: 1;
			}

			.stat-title {
				font-size: 14px;
				color: #6c757d;
				margin-bottom: 5px;
				font-weight: 500;
			}

			.stat-number {
				font-size: 24px;
				font-weight: 600;
				margin-bottom: 5px;
				color: #2c3e50;
			}

			.stat-change {
				font-size: 12px;
			}

			.card {
				border: none;
				border-radius: 10px;
				box-shadow: 0 0 15px rgba(0, 0, 0, 0.03);
				margin-bottom: 30px;
			}

			.card-header {
				padding: 20px;
				border-bottom: 1px solid rgba(0, 0, 0, 0.05);
				background-color: #fff;
				border-radius: 10px 10px 0 0 !important;
			}

			.card-title {
				font-size: 16px;
				font-weight: 600;
				margin-bottom: 0;
				color: #2c3e50;
			}

			.table {
				margin-bottom: 0;
			}

			.table thead th {
				border-top: none;
				border-bottom: 1px solid rgba(0, 0, 0, 0.05);
				font-size: 13px;
				text-transform: uppercase;
				letter-spacing: 0.5px;
				color: #6c757d;
				font-weight: 600;
				padding: 15px 20px;
			}

			.table tbody td {
				padding: 15px 20px;
				vertical-align: middle;
				border-top: 1px solid rgba(0, 0, 0, 0.03);
			}

			.avatar {
				width: 40px;
				height: 40px;
				border-radius: 50%;
				background-color: #6366F1;
				color: white;
				display: flex;
				align-items: center;
				justify-content: center;
				font-weight: bold;
				font-size: 16px;
			}

			.badge {
				font-weight: 500;
				padding: 5px 10px;
				font-size: 12px;
			}

			.badge-success {
				background-color: rgba(16, 185, 129, 0.1);
				color: #10B981;
			}

			.department-color {
				display: inline-block;
				width: 15px;
				height: 15px;
				border-radius: 3px;
				margin-right: 10px;
			}

			.action-card {
				display: block;
				text-decoration: none;
				transition: all 0.3s ease;
			}

			.action-card:hover {
				text-decoration: none;
				transform: translateY(-5px);
			}

			.icon-circle {
				width: 50px;
				height: 50px;
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				margin: 0 auto 15px;
				font-size: 20px;
			}

			.bg-primary-light {
				background-color: rgba(99, 102, 241, 0.1);
			}

			.bg-success-light {
				background-color: rgba(16, 185, 129, 0.1);
			}

			.bg-info-light {
				background-color: rgba(59, 130, 246, 0.1);
			}

			.bg-warning-light {
				background-color: rgba(245, 158, 11, 0.1);
			}

			.list-group-item {
				padding: 15px 20px;
				border-color: rgba(0, 0, 0, 0.03);
			}

			.list-group-item:hover {
				background-color: #f8f9fa;
			}

			.date-picker {
				max-width: 180px;
			}
		</style>
	</head>

	<body>
		<!-- <div class="pre-loader">
			<div class="pre-loader-box">
				<div class="loader-logo"><img src="../src/images/logo.jpeg" alt="logo"></div>
				<div class='loader-progress' id="progress_div">
					<div class='bar' id='bar1'></div>
				</div>
				<div class='percent' id='percent1'>0%</div>
				<div class="loading-text">
					Loading...
				</div>
			</div>
		</div> -->

		<div class="header">
			<div class="header-left">
				<div class="menu-icon dw dw-menu"></div>
			</div>
			<div class="header-right">
				<div class="dashboard-setting user-notification">
					<div class="dropdown">
						<a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
							<i class="dw dw-settings2"></i>
						</a>
					</div>
				</div>
				<div class="user-info-dropdown">
					<div class="dropdown">
						<a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
							<span class="user-icon p-2">
								<i class="fa fa-user mt-1" aria-hidden="true"></i>
							</span>
							<span class="user-name"><?= $userName ?></span>
						</a>
						<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
							<a class="dropdown-item" href="profile.php"><i class="dw dw-user1"></i> Profile</a>
							<a class="dropdown-item" href="profile.php"><i class="dw dw-settings2"></i> Setting</a>
							<a class="dropdown-item" href="logout.php"><i class="dw dw-logout"></i> Log Out</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="right-sidebar">
			<div class="sidebar-title">
				<h3 class="weight-600 font-16 text-blue">
					Layout Settings
					<span class="btn-block font-weight-400 font-12">User Interface Settings</span>
				</h3>
				<div class="close-sidebar" data-toggle="right-sidebar-close">
					<i class="icon-copy ion-close-round"></i>
				</div>
			</div>
			<div class="right-sidebar-body customscroll">
				<div class="right-sidebar-body-content">
					<h4 class="weight-600 font-18 pb-10">Header Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
						<a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
					</div>

					<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light ">White</a>
						<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Dark</a>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
					<div class="sidebar-radio-group pb-10 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebaricon-1" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-1" checked="">
							<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebaricon-2" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-2">
							<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebaricon-3" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-3">
							<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
						</div>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
					<div class="sidebar-radio-group pb-30 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-1" name="menu-list-icon" class="custom-control-input" value="icon-list-style-1" checked="">
							<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-2" name="menu-list-icon" class="custom-control-input" value="icon-list-style-2">
							<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-3" name="menu-list-icon" class="custom-control-input" value="icon-list-style-3">
							<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-4" name="menu-list-icon" class="custom-control-input" value="icon-list-style-4" checked="">
							<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-5" name="menu-list-icon" class="custom-control-input" value="icon-list-style-5">
							<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="sidebariconlist-6" name="menu-list-icon" class="custom-control-input" value="icon-list-style-6">
							<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
						</div>
					</div>

					<div class="reset-options pt-30 text-center">
						<button class="btn btn-danger" id="reset-settings">Reset Settings</button>
					</div>
				</div>
			</div>
		</div>

		<div class="left-side-bar bg-danger text-black">
			<div class="brand-logo">
				<h3 class="text-dark p-3 h3">Admin</h3>
				<div class="close-sidebar" data-toggle="left-sidebar-close">
					<i class="ion-close-round"></i>
				</div>
			</div>
			<?php
			// Get current file name for active menu highlighting
			$currentPage = basename($_SERVER['PHP_SELF']);
			?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">
						<li class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">
							<a href="index.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-house-1"></span>
								<span class="mtext">Dashboard</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'employees.php' ? 'active' : '' ?>">
							<a href="employees.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-user1"></span>
								<span class="mtext">Manage Employees</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'allowances.php' ? 'active' : '' ?>">
							<a href="allowances.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-money-2"></span>
								<span class="mtext">Allowances</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'deductions.php' ? 'active' : '' ?>">
							<a href="deductions.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-money-1"></span>
								<span class="mtext">Deductions</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'tax_brackets.php' ? 'active' : '' ?>">
							<a href="tax_brackets.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-money"></span>
								<span class="mtext">Tax Brackets</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'payroll_periods.php' ? 'active' : '' ?>">
							<a href="payroll_periods.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Payroll Periods</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'process_payroll.php' ? 'active' : '' ?>">
							<a href="process_payroll.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-calculator"></span>
								<span class="mtext">Process Payroll</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'payslips.php' ? 'active' : '' ?>">
							<a href="payslips.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-file1"></span>
								<span class="mtext">Payslips</span>
							</a>
						</li>

						<li class="<?= $currentPage == 'reports.php' ? 'active' : '' ?>">
							<a href="reports.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-analytics-21"></span>
								<span class="mtext">Reports</span>
							</a>
						</li>

						<li>
							<a href="logout.php" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-logout"></span>
								<span class="mtext">Logout</span>
							</a>
						</li>
					</ul>
				</div>
			</div>



		</div>
		<div class="mobile-menu-overlay"></div>