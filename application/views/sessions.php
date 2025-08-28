<?php $page_id = "session"; ?>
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
				<li class="active">Session</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Manage Sessions</h1>
			<!-- end page-header -->

			<!-- begin row -->
			<div class="row">
                <div class="col-md-12">
                    <div class="panel panel-inverse" data-sortable-id="form-stuff-3">
                        <div class="panel-heading">
                            <h4 class="panel-title">Add Sessions</h4>
                        </div>
                        <div class="panel-body">
                            <form  method="POST" data-parsley-validate="true" id="form-sessions" onsubmit="return false;">
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-12" id="loader" style="margin-left: 48%; display:none;">
                                            <div class="loader"></div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="university_id">Select University</label>
                                                <select class="form-control" id="university_id" name="university_id" data-parsley-required="true">
                                                    <option value="">Select University</option>
                                                    <?php
                                                    $result=$this->db->get('university');
                                                    foreach($result->result() as $row)
                                                    {
                                                    ?>
                                                    <option value="<?php echo $row->university_id; ?>"><?php echo $row->university_name; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="subject_file">Session Name</label>
                                                <input type="text" class="form-control" id="session_name" name="session_name" placeholder="Enter Session Name" data-parsley-required="true" />
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" id="savebtn" class="btn btn-sm btn-inverse m-r-5">Save</button>
                                    <input type="hidden" id="session_id" name="session_id" />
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
                            <h4 class="panel-title">Manage Sessions</h4>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>University Name</th>
                                            <th>Session Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php     
                                        $result=$this->db->join('university U','U.university_id=S.university_id')->get('sessions S');
                                        // print_r($this->db->last_query());
                                        $i=1;
                                        foreach($result->result() as $row)
                                        {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $row->university_name; ?></td>
                                            <td><?php echo $row->session_name; ?></td>
                                            <th><?php 
                                                if($row->session_status == '1')
                                                    echo '<span class="label label-success">Active</span>';
                                                elseif($row->session_status == '0')
                                                    echo '<span class="label label-inverse">Closed</span>';
                                                ?>
                                            </th>
                                            <td>
                                                <button type="button" class="btn btn-warning btn-icon btn-circle btn-s m-r-5" data-title="Edit" data-toggle="tooltip" onclick="getedit_data('<?=$row->session_id ?>')"><i class="fa fa-pencil"></i></button>

                                            <?php
                                                if($row->session_status==1)
                                                {
                                                ?>
                                                <button type="button" class="btn btn-danger btn-icon btn-circle btn-s m-r-5" data-title="Block User" data-toggle="tooltip" onclick="changestatus('<?php echo $row->session_id ?>','<?php echo $row->session_status ?>')"><i class="fa fa-ban"></i></button>
                                                <?php
                                                }
                                                else if($row->session_status==0)
                                                {
                                                ?>
                                                <button type="button" class="btn btn-success btn-icon btn-circle btn-s m-r-5" data-title="Activate User" data-toggle="tooltip" onclick="changestatus('<?php echo $row->session_id ?>','<?php echo $row->session_status ?>')"><i class="fa fa-check"></i></button>
                                                <?php }?>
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
        $('#form-sessions').submit(function(e)
        {
            if($("#form-sessions").parsley().isValid())
            {
                if($('#sessions_id').val())
                    update_data("form-sessions","<?= base_url();?>actionupdate/sessions");
                else
                    ins_data("form-sessions","<?= base_url();?>actioninsert/sessions");
            }
            else
                e.preventDefault(); 
        });


        function getedit_data(rowid)
        {
            $.ajax({
                url :  "<?= base_url();?>actiongetdata/sessions",
                type : "POST",
                datatype : "json",
                data : { 'sessions_id'   : rowid },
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
