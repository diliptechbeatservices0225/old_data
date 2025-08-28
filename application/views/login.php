<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once('head.php'); ?>
</head>
<body class="pace-top bg-white">
	<!-- begin #page-loader -->
	<div id="page-loader" class="fade in"><span class="spinner"></span></div>
	<!-- end #page-loader -->
	
	<!-- begin #page-container -->
	<div id="page-container" class="fade">
	    <!-- begin login -->
        <div class="login login-with-news-feed">
            <!-- begin news-feed -->
            <div class="news-feed">
                <div class="news-image">
                    <img src="assets/img/login-bg/bg-7.jpg" data-id="login-cover-image" alt="" />
                </div>
                <div class="news-caption">
                    <h4 class="caption-title"><i class="fa fa-diamond text-success"></i> Announcing the MutipleUpload Admin app</h4>
                    <p>Smart CRM software system from which u can just upload your document files and email your clients according to their payment stats.</p>
                </div>
            </div>
            <!-- end news-feed -->
            <!-- begin right-content -->
            <div class="right-content">
                <!-- begin login-header -->
                <div class="login-header">
                    <div class="brand">
                        <span class="logo"></span> MutipleUpload Admin
                        <small>We are one of a kind. 😅</small>
                    </div>
                    <div class="icon">
                        <i class="fa fa-sign-in"></i>
                    </div>
                </div>
                <!-- end login-header -->
                <!-- begin login-content -->
                <div class="login-content">
                    <form method="POST" data-parsley-validate="true" id="form-login" class="margin-bottom-0" onsubmit="return false;">
                        <div id="login-div">
                            <div class="form-group m-b-15">
                                <input type="email" class="form-control input-lg" id="username" name="username" placeholder="Enter Username" data-parsley-required="true" data-parsley-type="email" />
                            </div>
                            <div class="form-group m-b-15">
                                <input type="password" class="form-control input-lg" id="password" name="password" placeholder="Enter Password" data-parsley-required="true"/>
                            </div>
                        </div>

                        <div id="login-otp" style="display:none;">
                            <div class="form-group m-b-15">
                                <input type="number" class="form-control input-lg" id="loginotp" name="loginotp" data-parsley-type="digits" placeholder="Enter OTP" />
                            </div>
                        </div>
                        <div class="login-buttons">
                            <button type="submit" class="btn btn-success btn-block btn-lg">Sign me in</button>
                        </div>
                        <hr />
                        <p class="text-center text-inverse">
                            &copy; Mutiple Admin. All Right Reserved - 2025.
                        </p>
                    </form>
                </div>
                <!-- end login-content -->
            </div>
            <!-- end right-container -->
        </div>
        <!-- end login -->
	</div>
	<!-- end page container -->
	
    <!-- ================== BEGIN JS ================== -->
    <?php require_once('footerscripts.php'); ?>
    <!-- ================== END JS ================== -->

    <script>
        $('#form-login').submit(function(e)
        {
            if($("#form-login").parsley().isValid())
                logincheck("form-login","<?= base_url();?>");
            else
                e.preventDefault(); 
        });

    </script>



</body>
</html>
