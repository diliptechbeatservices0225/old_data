<?php $page_id = "users"; ?>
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
				<li class="active">Users/Writers</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Manage Users/Writers</h1>
			<!-- end page-header -->
			
			<!-- begin row -->
			<div class="row">
                <div class="col-md-12">
                    <div class="panel panel-inverse" data-sortable-id="form-stuff-3">
                        <div class="panel-heading">
                            <h4 class="panel-title">Add Users/Writers</h4>
                        </div>
                        <div class="panel-body">
                            <form  method="POST" data-parsley-validate="true" id="form-users" onsubmit="return false;">
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Full Name</label>
                                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Full Name" data-parsley-required="true" />
                                            </div>
                                        </div>

                                        <!-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Mobile #</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Mobile #" data-parsley-required="true" />
                                            </div>
                                        </div> -->

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="user_role">User Role</label>
                                                <select class="form-control" id="user_role" name="user_role" data-parsley-required="true">
                                                    <option value="">Select Role</option>
                                                    <?php
                                                    $result=$this->db->where_not_in('role_id', '1')->get('user_role');
                                                    foreach($result->result() as $row)
                                                    {
                                                    ?>
                                                    <option value="<?php echo $row->role_id; ?>"><?php echo $row->role_name; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username">Email Id/Username</label>
                                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter Email Id" data-parsley-required="true" />
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="upassword">Password</label>
                                                <input type="text" class="form-control" id="upassword" name="upassword" value="<?php echo strtoupper(random_string('alnum', rand(8,12))); ?>" placeholder="Enter Password" data-parsley-required="true" />
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" id="uid" name="uid" />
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
                            <!-- <div class="panel-heading-btn">
                                <button type="button" class="btn btn-primary btn-xs m-r-5"><i class="fa fa-plus"></i> Add Users</button>
                            </div> -->
                            <h4 class="panel-title">Manage Users/Writers</h4>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Full Name</th>
                                            <th>Email/Username</th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php     
                                        $result=$this->db->where_not_in('role_id', '1')->join('user_role UR','U.user_role=UR.role_id')->get('users U');
                                        // print_r($this->db->last_query());
                                        $i=1;
                                        foreach($result->result() as $row)
                                        {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $row->name; ?></td>
                                            <td><?php echo $row->username; ?></td>
                                            <th><?php echo $row->role_name; ?></th>
                                            <td>
                                                <button type="button" class="btn btn-warning btn-icon btn-circle btn-s m-r-5" data-title="Edit" data-toggle="tooltip" onclick="getedit_data('<?=$row->uid ?>')"><i class="fa fa-pencil"></i></button>

                                            <?php
                                                if($row->status==1)
                                                {
                                                ?>
                                                <button type="button" class="btn btn-danger btn-icon btn-circle btn-s m-r-5" data-title="Block User" data-toggle="tooltip" onclick="changestatus('<?php echo $row->uid ?>','<?php echo $row->status ?>')"><i class="fa fa-ban"></i></button>
                                                <?php
                                                }
                                                else if($row->status==0)
                                                {
                                                ?>
                                                <button type="button" class="btn btn-success btn-icon btn-circle btn-s m-r-5" data-title="Activate User" data-toggle="tooltip" onclick="changestatus('<?php echo $row->uid ?>','<?php echo $row->status ?>')"><i class="fa fa-check"></i></button>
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
        $('#form-users').submit(function(e)
        {
            if($("#form-users").parsley().isValid())
            {
                if($('#uid').val())
                    update_data("form-users","<?= base_url();?>actionupdate/users");
                else
                    ins_data("form-users","<?= base_url();?>actioninsert/users");
            }
            else
                e.preventDefault(); 
        });


        function getedit_data(rowid)
        {
            $.ajax({
                url :  "<?= base_url();?>actiongetdata/users",
                type : "POST",
                datatype : "json",
                data : { 'uid'   : rowid },
                success:function(res)
                {
                    var r = res.split("#");
                    //alert(r);
                    $("#updatebtn").show();
                    $("#uid").val(r[0].trim());
                    $("#name").val(r[1].trim()).focus();
                    $("#username").prop("readonly", true).val(r[2].trim());
                    $("#user_role").val(r[3].trim());
                    $("#upassword").val(r[4].trim());

                    $("#savebtn").hide();
                    $("#resetbtn").hide();
                }
            });
        }

        function changestatus(row_id,curr_status)
        {
            var new_status;
            //alert(row_id+"#"+curr_status);
            if(curr_status=='1')
                new_status='0';
            else if (curr_status=='0')
                new_status='1';
            //alert(nst);
            update_status(row_id, new_status,"<?= base_url();?>actionstatusupdate/users" );
        }
    </script>
</body>
</html>
