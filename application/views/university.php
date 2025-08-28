<?php $page_id = "university"; ?>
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
				<li class="active">University</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Manage University</h1>
			<!-- end page-header -->
			
			<!-- begin row -->
			<div class="row">

                <div class="col-md-12">

                    <div class="panel panel-inverse" data-sortable-id="form-stuff-3">
                        <div class="panel-heading">
                            <h4 class="panel-title">Add University</h4>
                        </div>
                        <div class="panel-body">
                            <form  method="POST" data-parsley-validate="true" id="form-university" onsubmit="return false;">
                                <fieldset>
                                    <div class="form-group">
                                        <label for="university_name">University Name</label>
                                        <input type="text" class="form-control" id="university_name" name="university_name" placeholder="Enter University Name" data-parsley-required="true" />
                                    </div>
                                    <input type="hidden" id="university_id" name="university_id" />
                                    <input type="hidden" id="university_name_tmp" name="university_name_tmp" />
                                    <button type="submit" id="savebtn" class="btn btn-sm btn-inverse m-r-5">Save</button>
                                    <button type="reset" id="resetbtn" class="btn btn-sm btn-default">Reset</button>
                                    <button type="submit" style="display:none;" id="updatebtn" class="btn btn-sm btn-warning">Update</button>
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
                                <!-- <button type="button" class="btn btn-primary btn-xs m-r-5"><i class="fa fa-plus"></i> Add University</button> -->
                            </div>
                            <h4 class="panel-title">Manage Universities</h4>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>University Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php     
                                        $result=$this->db->order_by(1, 'DESC')->get('university');
                                        // print_r($this->db->last_query());
                                        $i=1;
                                        foreach($result->result() as $row)
                                        {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $row->university_name; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-warning btn-icon btn-circle btn-s m-r-5" data-title="Edit" data-toggle="tooltip" onclick="getedit_data('<?=$row->university_id ?>')"><i class="fa fa-pencil"></i></button>
                                                <a class="btn btn-success btn-icon btn-circle btn-s m-r-5" data-title="Settings" data-toggle="tooltip"><i class="fa fa-cog"></i></a>

                                                <a href="Manage-Subjects?univid=<?php echo base64_encode($row->university_id) ?>" target="_blank" class="btn btn-info btn-icon btn-circle btn-s m-r-5" data-title="Upload Subject" data-toggle="tooltip"><i class="fa fa-book"></i></a>
                                            </td>
                                        </tr>
                                        <?php } ?>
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
	
	<!-- ================== BEGIN JS ================== -->
    <?php require_once('footerscripts.php'); ?>
    <!-- ================== END JS ================== -->

    <script>
        $('#form-university').submit(function(e)
        {
            if($("#form-university").parsley().isValid())
            {
                if($('#university_id').val())
                    update_data("form-university","<?= base_url();?>actionupdate/university");
                else
                    ins_data("form-university","<?= base_url();?>actioninsert/university");
            }
            else
                e.preventDefault(); 
        });


        function getedit_data(rowid)
        {
            $.ajax({
                url :  "<?= base_url();?>actiongetdata/university",
                type : "POST",
                datatype : "json",
                data : { 'university_id'   : rowid },
                success:function(res)
                {
                    var r = res.split("#");
                    //alert(r);
                    $("#updatebtn").show();
                    $("#university_id").val(r[0].trim());
                    $("#university_name").val(r[1].trim()).focus();
                    $("#university_name_tmp").val(r[1].trim()).focus();

                    $("#savebtn").hide();
                    $("#resetbtn").hide();
                }
            });
        }
    </script>



</body>
</html>
