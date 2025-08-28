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
<script src="<?= base_url();?>assets/plugins/parsley/dist/parsley.js"></script>
<script src="<?= base_url();?>assets/plugins/gritter/js/jquery.gritter.js"></script>
<script src="<?= base_url();?>assets/js/ui-modal-notification.demo.min.js"></script>
<script src="<?= base_url();?>assets/js/dashboard.min.js"></script>
<script src="<?= base_url();?>assets/plugins/sparkline/jquery.sparkline.js"></script>
<script src="<?= base_url();?>assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/js/jquery.dataTables.js"></script>
<script src="<?= base_url();?>assets/js/table-manage-default.demo.min.js"></script>
<script src="<?= base_url();?>assets/js/apps.min.js"></script>
<script src="<?= base_url();?>assets/js/customjs.js"></script>
<!-- ================== END PAGE LEVEL JS ================== -->

<script>
	$(document).ready(function() {
		App.init();
		Notification.init();
		Dashboard.init();
		TableManageDefault.init();
	});

	const BASE_URL = "<?= base_url(); ?>";
</script>