<?php $page_id = "writers"; ?>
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
		
		<!-- end #header -->
		
		<!-- begin #sidebar -->
		<?php require_once('sidebar.php'); ?>
		<!-- end #sidebar -->
		
		<!-- begin #content -->
		<div id="content" class="content">
			<!-- begin breadcrumb -->
			<ol class="breadcrumb pull-right">
				<li><a href="javascript:;">Home</a></li>
				<li class="active">Writers</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Manage Writers <small>header small text goes here...</small></h1>
			<!-- end page-header -->
			
			<!-- begin row -->
			<div class="row">

                <div class="col-md-12">

                    <div class="panel panel-inverse" data-sortable-id="form-stuff-3">
                        <div class="panel-heading">
                            <h4 class="panel-title">Add Writers</h4>
                        </div>
                        <div class="panel-body">
                            <form  method="POST" data-parsley-validate="true">
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Full Name</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Full Name" data-parsley-required="true" />
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Mobile #</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Mobile #" data-parsley-required="true" />
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Type</label>
                                                <select class="form-control">
                                                    <option>Senior</option>
                                                    <option>Junior</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Email Id</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Email Id" data-parsley-required="true" />
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Password</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Password" data-parsley-required="true" />
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-inverse m-r-5">Save</button>
                                    <button type="reset" class="btn btn-sm btn-default">Reset</button>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>


			    <!-- begin col-12 -->
			    <div class="col-md-12">
			        <!-- begin panel -->
                    <div class="panel panel-inverse">
                        <div class="panel-heading">
                            <div class="panel-heading-btn">
                                <button type="button" class="btn btn-primary btn-xs m-r-5"><i class="fa fa-plus"></i> Add Writers</button>
                            </div>
                            <h4 class="panel-title">Manage Writers</h4>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>1</td>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <td>
                                                <a class="btn btn-warning btn-icon btn-circle btn-sm m-r-5" data-title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></a>
                                                <a class="btn btn-success btn-icon btn-circle btn-sm m-r-5" data-title="Settings" data-toggle="tooltip"><i class="fa fa-cog"></i></a>
                                                <a class="btn btn-default btn-icon btn-circle btn-sm m-r-5" data-title="Status" data-toggle="tooltip"><i class="fa fa-ban"></i></a>
                                                <button type="button" class="btn btn-danger btn-xs" data-title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr class="even gradeC">
                                            <td>2</td>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <td>
                                                <a class="btn btn-warning btn-icon btn-circle btn-sm m-r-5" data-title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></a>
                                                <a class="btn btn-success btn-icon btn-circle btn-sm m-r-5" data-title="Settings" data-toggle="tooltip"><i class="fa fa-cog"></i></a>
                                                <a class="btn btn-default btn-icon btn-circle btn-sm m-r-5" data-title="Status" data-toggle="tooltip"><i class="fa fa-ban"></i></a>
                                                <button type="button" class="btn btn-danger btn-xs m-r-5" data-title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr class="gradeC">
                                            <td>3</td>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <td>
                                                <a class="btn btn-warning btn-icon btn-circle btn-sm m-r-5" data-title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></a>
                                                <a class="btn btn-success btn-icon btn-circle btn-sm m-r-5" data-title="Settings" data-toggle="tooltip"><i class="fa fa-cog"></i></a>
                                                <a class="btn btn-default btn-icon btn-circle btn-sm m-r-5" data-title="Status" data-toggle="tooltip"><i class="fa fa-ban"></i></a>
                                                <button type="button" class="btn btn-danger btn-xs m-r-5" data-title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- end panel -->
                </div>
                <!-- end col-12 -->
            </div>
            <!-- end row -->
		</div>
		<!-- end #content -->
		
		<!-- begin scroll to top btn -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
		<!-- end scroll to top btn -->
	</div>
	<!-- end page container -->
	
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="<?= base_url();?>assets/plugins/jquery/jquery-1.9.1.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<!--[if lt IE 9]>
		<script src="<?= base_url();?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?= base_url();?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?= base_url();?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
	<script src="<?= base_url();?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/jquery-cookie/jquery.cookie.js"></script>
	<!-- ================== END BASE JS ================== -->
	
	<!-- ================== BEGIN PAGE LEVEL JS ================== -->
	<script src="<?= base_url();?>assets/plugins/DataTables/js/jquery.dataTables.js"></script>
	<script src="<?= base_url();?>assets/js/table-manage-default.demo.min.js"></script>
    <script src="<?= base_url();?>assets/plugins/parsley/dist/parsley.js"></script>
	<script src="<?= base_url();?>assets/js/apps.min.js"></script>
	<script src="<?= base_url();?>assets/js/apps.min.js"></script>
	<!-- ================== END PAGE LEVEL JS ================== -->
	
	<script>
		$(document).ready(function() {
			App.init();
			TableManageDefault.init();
		});
	</script>
</body>
</html>
