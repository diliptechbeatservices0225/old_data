<?php $page_id = "university"; $univid=""; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php require_once('head.php'); ?>
    <style>
        .loader {
                border: 5px solid #f3f3f3;
                -webkit-animation: spin 2s linear infinite;
                animation: spin 2s linear infinite;
                border-top: 5px solid #555;
                border-radius: 50%;
                width: 35px;
                height: 35px;
            }

            /* Safari */
            @-webkit-keyframes spin {
            0% { -webkit-transform: rotate(0deg); }
            100% { -webkit-transform: rotate(360deg); }
            }

            @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
            }
    </style>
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
                <li><a href="javascript:;">University</a></li>
				<li class="active">Subjects</li>
			</ol>
			<!-- end breadcrumb -->
			<!-- begin page-header -->
			<h1 class="page-header">Upload Subjects</h1>
			<!-- end page-header -->

            <?php
            if(isset($_GET['univid']))
            {
            ?>
			<!-- begin row -->
			<div class="row">
                <div class="col-md-12">
                    <div class="panel panel-inverse" data-sortable-id="form-stuff-3">
                        <div class="panel-heading">
                            <h4 class="panel-title">Add Subjects</h4>
                        </div>
                        <div class="panel-body">
                            <form  method="POST" data-parsley-validate="true" id="form-subjects" enctype="multipart/form-data" onsubmit="return false;">
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-12" id="loader" style="margin-left: 48%; display:none;">
                                            <div class="loader"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <?php
                                                $univid = base64_decode($_GET['univid']);
                                                $result = $this->db->where('university_id',$univid)->get('university')->row();
                                                $univName = !empty($result->university_name) ? $result->university_name : '';
                                                ?>
                                                <label for="university_name">University Name</label>
                                                <input type="text" class="form-control" id="university_name" name="university_name" placeholder="Enter University Name" data-parsley-required="true" value="<?php echo !empty($result->university_name) ? $result->university_name : '' ?>" readonly />

                                                <input type="hidden" id="university_id" name="university_id" value="<?php echo !empty($univid) ? $univid : '' ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="subject_file">Upload Subjects</label>
                                                <input type="file" class="form-control" id="subject_file" name="subject_file" placeholder="Upload" data-parsley-required="true" accept=".csv" />
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="margin-top: 12px;">
                                            <a class="btn btn-inverse btn-icon btn-circle btn-s m-r-5 m-t-10" data-title="Download Sample" data-toggle="tooltip" href="<?php echo base_url();?>assets/samples/subjectupload.csv" download><i class="fa fa-download"></i></a>
                                        </div>
                                    </div>

                                    <button type="submit" id="savebtn" class="btn btn-sm btn-inverse m-r-5">Save</button>
                                    <button type="reset" id="resetbtn" class="btn btn-sm btn-default">Reset</button>
                                    <!-- <button type="submit" style="display:none;" id="updatebtn" class="btn btn-sm btn-warning">Update</button> -->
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
                            <h4 class="panel-title">View Subjects</h4>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Subjects for <?php echo $univName; ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php     
                                        $result=$this->db->where('university_id',$univid)->get('university');
                                        // print_r($this->db->last_query());
                                        $i=1;
                                        foreach($result->result() as $row)
                                        {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $row->subjects; ?></td>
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
             <?php
            }
            else
            {
            ?>
                <div class="error">
                    <div class="error-content">
                        <div class="error-message" style="color:red">Invalid University Selected...</div>
                        <div class="error-desc m-b-20">
                            <a href="Manage-University">Go Back</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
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
        $('#form-subjects').submit(function(e)
        {
            if($("#form-subjects").parsley().isValid())
            {
                var data = new FormData(this);
                excel_upload("form-subjects","<?= base_url();?>actioninsert/subjectUpload",data);
            }
            else
                e.preventDefault(); 
        });
    </script>



</body>
</html>
