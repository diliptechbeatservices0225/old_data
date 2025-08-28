<?php $page_id = "dashboard"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php require_once('head.php'); ?>
</head>
<body>
	<!-- begin #page-loader -->
	<div id="page-loader" class="fade in"><span class="spinner"></span></div>
	<!-- end #page-loader -->
	
	<!-- begin #page-container -->
	<div id="page-container" class="fade page-sidebar-fixed">
		<!-- begin #header -->
		<?php //require_once('topbar.php'); ?>
		<!-- end #header -->
		
		<!-- begin #sidebar -->
		<?php require_once('sidebar.php'); ?>
		<!-- end #sidebar -->
		
		<!-- begin #content -->
		<div id="content" class="content">
			<!-- begin breadcrumb -->
			<ol class="breadcrumb pull-right">
				<li><a href="javascript:;">Home</a></li>
				<li class="active">Dashboard</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Dashboard
				<small>Welcome...<b><i><?php echo $_SESSION['user_session']['name'] ?></i></b></small>
			</h1>
			<!-- end page-header -->

			<?php
			if($_SESSION['user_session']['role_id'] == '1')
			{?>
				<!-- begin row -->
				<div class="row">
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-green">
							<div class="stats-icon"><i class="fa fa-desktop"></i></div>
							<div class="stats-info">
								<h4>TOTAL VISITORS</h4>
								<p>3,291,922</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-blue">
							<div class="stats-icon"><i class="fa fa-chain-broken"></i></div>
							<div class="stats-info">
								<h4>BOUNCE RATE</h4>
								<p>20.44%</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-purple">
							<div class="stats-icon"><i class="fa fa-users"></i></div>
							<div class="stats-info">
								<h4>UNIQUE VISITORS</h4>
								<p>1,291,922</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-red">
							<div class="stats-icon"><i class="fa fa-clock-o"></i></div>
							<div class="stats-info">
								<h4>AVG TIME ON SITE</h4>
								<p>00:12:23</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
				</div>
				<!-- end row -->
				<!-- begin row -->
				<div class="row">
					<div class="col-md-4">
						<div class="panel panel-inverse" data-sortable-id="index-10">
							<div class="panel-heading">
								<div class="panel-heading-btn">
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-repeat"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
								</div>
								<h4 class="panel-title">Calendar</h4>
							</div>
							<div class="panel-body">
								<div id="datepicker-inline" class="datepicker-full-width"><div></div></div>
							</div>
						</div>
						
						
						
					</div>
					<!-- begin col-4 -->
					<div class="col-md-8">
						<div class="panel panel-inverse" data-sortable-id="index-8">
							<div class="panel-heading">
								<div class="panel-heading-btn">
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-repeat"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
									<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
								</div>
								<h4 class="panel-title">Todo List</h4>
							</div>
							<div class="panel-body p-0">
								<ul class="todolist">
									<li class="active">
										<a href="javascript:;" class="todolist-container active" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Donec vehicula pretium nisl, id lacinia nisl tincidunt id.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Duis a ullamcorper massa.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Phasellus bibendum, odio nec vestibulum ullamcorper.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Duis pharetra mi sit amet dictum congue.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Duis pharetra mi sit amet dictum congue.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Phasellus bibendum, odio nec vestibulum ullamcorper.</div>
										</a>
									</li>
									<li>
										<a href="javascript:;" class="todolist-container active" data-click="todolist">
											<div class="todolist-input"><i class="fa fa-square-o"></i></div>
											<div class="todolist-title">Donec vehicula pretium nisl, id lacinia nisl tincidunt id.</div>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- end col-4 -->
				</div>
				<!-- end row -->
			<?php
			}
			else if($_SESSION['user_session']['role_id'] == '2')
			{
			?>
				<!-- begin row -->
				<div class="row">
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-green">
							<div class="stats-icon"><i class="fa fa-desktop"></i></div>
							<div class="stats-info">
								<h4>TOTAL ORDERS</h4>
								<p>1,922</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">Create Order <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-blue">
							<div class="stats-icon"><i class="fa fa-chain-broken"></i></div>
							<div class="stats-info">
								<h4>BOUNCE RATE</h4>
								<p>XX.xx%</p>
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-purple">
							<div class="stats-icon"><i class="fa fa-users"></i></div>
							<div class="stats-info">
								<h4>UNIQUE VISITORS</h4>
								<p>XX,xxx</p>
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
					<!-- begin col-3 -->
					<div class="col-md-3 col-sm-6">
						<div class="widget widget-stats bg-red">
							<div class="stats-icon"><i class="fa fa-clock-o"></i></div>
							<div class="stats-info">
								<h4>AVG TIME ON SITE</h4>
								<p>00:12:23</p>	
							</div>
							<div class="stats-link">
								<a href="javascript:;">View Detail <i class="fa fa-arrow-circle-o-right"></i></a>
							</div>
						</div>
					</div>
					<!-- end col-3 -->
				</div>
				<!-- end row -->
			<?php
			} ?>
		</div>
		<!-- end #content -->
		
		<!-- begin scroll to top btn -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
		<!-- end scroll to top btn -->
	</div>
	<!-- end page container -->

	<!-- ================== BEGIN JS ================== -->
    <?php require_once('footerscripts.php'); ?>
    <!-- ================== END JS ================== -->
	
</body>
</html>
