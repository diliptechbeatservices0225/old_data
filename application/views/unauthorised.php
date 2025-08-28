<?php $page_id = ""; ?>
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
			<!-- begin row -->
			<div class="row">
				<!-- begin error -->
                <div class="error">
                    <div class="error-code m-b-10">403 <i class="fa fa-warning"></i></div>
                    <div class="error-content">
                        <div class="error-message">Un-authorised Access...</div>
                        <div class="error-desc m-b-20">
                            Sorry, You don't have permission to access this page.
                        </div>
                    </div>
                </div>
                <!-- end error -->
			</div>
			<!-- end row -->
		</div>
		<!-- end #content -->
	
	<!-- ================== BEGIN JS ================== -->
    <?php require_once('footerscripts.php'); ?>
    <!-- ================== END JS ================== -->
</body>
</html>
