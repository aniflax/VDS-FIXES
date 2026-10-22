<?php
//************************************Manage National Events*****************************
// The following function will help National coordinator to manage
// Roles to use : national Coordinator or admin
// Pagination is introduced in this.
//*******************************************************************************
function vds_coordinator_only_registration_list($atts)
{
	global $wpdb;
	global $ultimatemember;

	require_once get_stylesheet_directory() . '/helpers/f-standardfunctions.php';
	$q_fiscalyear = getFinancialYear(date("Y-m-d"), "Y"); //2021-2022
	$q_reconcile_fiscalyear = getFinancialYear(date("Y-m-d"), "Y"); //2021-2022

	um_fetch_user(get_current_user_id());
	$userid = get_current_user_id();
	$userdetails = get_user_meta($userid);
	$passeventid = get_query_var('q_eventID');

	if ($userid != null) {
		$display_name = um_user('display_name');
		$user_info = get_userdata($userid);
		$myResponsibleRoles = implode(', ', $user_info->roles);

		$userashram = $userdetails['ashram'][0];
		$userashramdept = $userdetails['ashram_department'][0];
		$purpose = $userdetails['purpose'][0];
		if (!empty($purpose)) {
			$purposeArray = explode(",", str_replace("'", '', $purpose));
		}
		$sub_purpose = $userdetails['sub_purpose'][0];

		$tablename = $wpdb->prefix . 'vds_users';
		$userdataExt = $wpdb->get_results("SELECT * FROM $tablename WHERE user_id = $userid", ARRAY_A);
		foreach ($userdataExt as $print) {

			$additionalStates = sanitize_text_field(str_replace("\\", '', $print['user_additional_state_incharge']));
			if ($additionalStates == null) {
				$additionalStates = $userdetails['additionalStates'][0];
			}
			$additionalAshrams = sanitize_text_field($print['user_responsible_ashrams']);
			$additionalToks = sanitize_text_field($print['user_responsible_toks']);
		}

		if (!empty($additionalStates)) {
			$additionalStatesArray = explode(",", str_replace("'", '', $additionalStates));
		}

		if (!empty($additionalAshrams)) {
			$additionalAshramsArray = explode(",", str_replace("'", '', $additionalAshrams));
			foreach ($additionalAshramsArray as $asAshVal) {
				if ($asAshVal !== null) {
					$ashramValues = $ashramValues . "'" . $asAshVal . "',";
				}
			}
			$ashramValuesToSend  = str_replace(",'',", '', $ashramValues);
		}

		if (!empty($additionalToks)) {
			$additionalToksArray = explode(",", str_replace("'", '', $additionalToks));
			$tokCount = 0;
			foreach ($additionalToksArray as $asTokVal) {
				if ($asTokVal !== null) {
					$tokValues = $tokValues . "'" . $asTokVal . "',";
					if ($asTokVal != null) {
						$tokCount = $tokCount + 1;
					}
				}
			}
			$tokValuesToSend  = str_replace(",'',", '', $tokValues);
		}

		if (
			in_array('administrator', (array) $user_info->roles) || in_array('national_coordinator', (array) $user_info->roles)
			|| in_array('trustees', (array) $user_info->roles) || in_array('um_finance', (array) $user_info->roles)
			|| in_array('director', (array) $user_info->roles) || in_array('national_team_vertical_owner', (array) $user_info->roles)
		) {
			$powerrole = 1;
			$result = "disabled";
		} elseif (in_array('national_gnana_kshetra_coordinator', (array) $user_info->roles)) {
			//grade 2 roles
			$powerrole = 2;
			$result = "";
		} else {
			if (!empty($powerrole)) {;
				$powerrole = 0;
				$result = "";
			}
		}
	} else {

		// check if the organiser id that is sent via the transid is valid organiser id.
		if (!session_id()) {
			session_start();
		}
		$organiser_id = $_SESSION['host_id'];
		$tablename = $wpdb->prefix . 'vds_organiser';
		$sql = $wpdb->prepare("SELECT * from $tablename where id = %s", $organiser_id);
		$organiser = $wpdb->get_results($sql, ARRAY_A);
		if ($organiser == null) {
			echo "<br><br><br>";
			echo '<div class="alert alert-info">';
			echo '<strong>Info! </strong> No Authorization . Please contact Vaidic Dharma Sansthan';
			echo '</div>';
			exit();
		} else {
			//echo ("Authorized !");
		}
	}

	if ($passeventid == null) {
		//echo "You will have to provide the Event ID to fetch the participants list.";
		//do_shortcode("[vds_display_event_asper_roles displayeventsfor='vds_coordinator']");		
		//exit();
	}

?>
	<html lang="en">
	<!-- BEGIN HEAD -->

	<head>
		<meta charset="utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta content="width=device-width, initial-scale=1" name="viewport" />
		<meta name="description" content="User Management" />
		<meta name="Kumaraguru" content="Vaidicpujas.org" />
		<title>Events Management : Events Overview</title>
		<!-- google font -->
		<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet" type="text/css" />
		<!-- icons -->
		<link href="/wp-content/themes/vds/assets/asset/fonts/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/fonts/material-design-icons/material-icon.css" rel="stylesheet" type="text/css" />
		<!--bootstrap -->
		<link href="/wp-content/themes/vds/assets/asset/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
		<!-- data tables -->
		<link href="/wp-content/themes/vds/assets/asset/plugins/datatables/plugins/bootstrap/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
		<!-- Material Design Lite CSS -->
		<link rel="stylesheet" href="/wp-content/themes/vds/assets/asset/plugins/material/material.min.css">
		<link rel="stylesheet" href="/wp-content/themes/vds/assets/asset/css/material_style.css">
		<!-- Theme Styles -->
		<link href="/wp-content/themes/vds/assets/asset/css/theme/light/theme_style.css" rel="stylesheet" id="rt_style_components" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/css/theme/light/style.css" rel="stylesheet" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/css/plugins.min.css" rel="stylesheet" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/css/responsive.css" rel="stylesheet" type="text/css" />
		<link href="/wp-content/themes/vds/assets/asset/css/theme/light/theme-color.css" rel="stylesheet" type="text/css" />
		<!-- favicon -->
		<link rel="shortcut icon" href="/wp-content/themes/vds/assets/asset/img/favicon.ico" />

		<link href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
		<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>

		<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>
		<script src="https://cdn.datatables.net/colreorder/1.5.2/js/dataTables.colReorder.min.js"></script>
		<script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
		<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
		<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>

		<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>

		<script language="javascript" type="text/javascript">
			function popitup(url) {
				newwindow = window.open(url, 'name', 'height=200,width=150');
				if (window.focus) {
					newwindow.focus()
				}
				return false;
			}

			</script>
			<style>
				#enteramt {
					width: 150px;
					display: inline;
				}
	
				#passwordHelpBlock {
					font-size: x-small;
					display: block;
				}
	
				.p-l-none {
					padding-left: 0px !important;
				}
			</style>
			<script language="javascript" type="text/javascript">
		</script>
	</head>

	<!-- END HEAD -->

	<body class="sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">
		<!--<body class="sidemenu-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">-->
		<div class="page-wrapper">
			<!-- start header -->
			<!-- end header -->
			<!-- start page container -->
			<div class="page-container">
				<!-- start sidebar menu -->
				<div class="sidebar-container">
					<!--<div class="sidemenu-container navbar-collapse collapse fixed-menu">-->
					<div class="sidemenu-container">
						<div id="remove-scroll">
							<ul class="sidemenu  page-header-fixed" data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
								<li class="sidebar-toggler-wrapper hide">
									<div class="sidebar-toggler">
										<span></span>
									</div>
								</li>

								<li class="sidebar-user-panel">
									<div class="user-panel">
										<div class="pull-left image">
											<img src="/wp-content/uploads/2020/08/VDS-Devi.jpg" class="img-circle user-img-circle" alt="User Image" />
										</div>
										<div class="pull-left info">
											<?php if ($userid != null) { ?>
												<p><?php echo um_user('display_name'); ?></p>
												<a href="#"><i class="fa fa-circle user-online"></i><span class="txtOnline"> Online</span></a>
											<?php } else { ?>
												<p><?php echo $organiser[0]["name"]; ?></p>
												<a href="#"><i class="fa fa-circle user-online"></i><span class="txtOnline"> Organiser</span></a>
											<?php } ?>
										</div>
									</div>
								</li>
								<?php if ($userid != null) { ?>
									<li class="nav-item">
										<?php if (in_array('national_gnana_kshetra_coordinator', (array) $user_info->roles)) { ?>
											<a href="/nationalgnanakshetradashboard" class="nav-link nav-toggle">
											<?php } else { ?>
												<a href="#" class="nav-link nav-toggle">
												<?php } ?>
												<i class="material-icons">dashboard</i>
												<span class="title">Dashboard</span>
												<span class="selected"></span>
												</a>
									</li>

									<li class="nav-item active open">
										<a href="#" class="nav-link nav-toggle">
											<i class="material-icons">face</i>
											<span class="title">Events List</span><span class="selected"></span>
											<span class="arrow open"></span>
										</a>
										<ul class="sub-menu">
											<li class="nav-item">
												<a href="/create_event/" class="nav-link" target="_blank"> <span class="title">Request for Seva</span>
												</a>
											</li>

											<li class="nav-item">
												<a href="/manage_events/" class="nav-link "> <span class="title">Manage Events</span>
												</a>
											</li>

											<?php
											if ($powerrole == 1 || $powerrole == 2) {
											?>
												<li class="nav-item active">
													<a href="/eventsoverview/" class="nav-link"> <span class="title">Registrations Overview</span>
														<span class="selected"></span>
													</a>
												</li>
											<?php
											}
											?>

										</ul>
									</li>

									<?php
									if ($powerrole == 1) {
									?>
										<li class="nav-item">
											<a href="#" class="nav-link nav-toggle">
												<!--<i class="material-icons">group</i>-->
												<i style="font-size:16px" class="fa">&#xf0c0;</i>
												<span class="title">Organiser</span><span class="arrow"></span></a>
											<ul class="sub-menu">
												<li class="nav-item">
													<a href="/getorganisers" class="nav-link" target="_blank"> <span class="title">All Organisers</span>
													</a>
												</li>
												<li class="nav-item">
													<a href="/manageorganiser/" class="nav-link" target="_blank"> <span class="title">Add Organiser</span>
													</a>
												</li>
											</ul>
										</li>
									<?php
									}
									?>

									<?php
									if ($powerrole == 1) {
									?>
										<li class="nav-item">
											<a href="#" class="nav-link nav-toggle">
												<i style="font-size:16px" class="fa">&#xf085;</i>
												<span class="title">Support Tools</span><span class="arrow"></span></a>
											<ul class="sub-menu">
												<!--<li class="nav-item">
													<a href="/monitor_payments_tolive/" class="nav-link" target="_blank"> <span class="title">Monitor Art of Living</span>
													<span class="selected"></span>
													</a>
												</li>-->

												<li class="nav-item">
													<a href="/sendemail/" class="nav-link" target="_blank"> <span class="title">Monitor Invite Mail</span>
														<span class="selected"></span>
													</a>
												</li>

												<li class="nav-item">
													<a href="/createcontribdump/" class="nav-link" target="_blank"> <span class="title">Sync Payments</span>
														<span class="selected"></span>
													</a>
												</li>
											</ul>
										</li>
									<?php } ?>
							</ul>
						<?php } //close of the userid check
						?>
						</div>
					</div>
				</div>

				<!-- end sidebar menu -->
				<!-- start page content -->
				<div class="page-content-wrapper">
					<div class="page-content">
						<div class="page-bar">
							<div class="page-title-breadcrumb">
								<div class=" pull-left">
									<div class="page-title">Registrations List </div>
								</div>
								<ol class="breadcrumb page-breadcrumb pull-right">
									<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="index.html">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
									</li>
									<li><a class="parent-item" href="#">Events List</a>&nbsp;<i class="fa fa-angle-right"></i>
									</li>
									<li class="active">Registrations</li>
								</ol>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="tabbable-line">
									<?php if ($userid != null) { ?>
										<i class="fa fa-user fa-fw"> </i>&nbsp;<a class="parent-item" href="#"><?php echo $display_name ?> </a>&nbsp;
										<i class="fa fa-angle-right"></i> <?php echo "<b> District: </b> " . $userdetails['District'][0] . "  "; ?> &nbsp;
										<i class="fa fa-angle-right"></i> <?php echo "<b> State: </b> " . $userdetails['state'][0] . "  "; ?> &nbsp;
									<?php } ?>
									<?php
									echo '<button class="myroles"><i class="fa fa-address-card fa-fw"> </i>My Roles</button>';

									if ($powerrole == 1) {
										echo '<i class="fa fa-thumbs-o-up fa-fw"> </i>&nbsp;<a class="parent-item" href="#">Responsible for:</a>&nbsp';
										echo $purpose . '-' . $sub_purpose;
										if ($additionalStates != null) {
											echo '<br> <b>State(s) </b> : ' . $additionalStates;
										}
									}

									if ($userashram != null) {
										echo '<i class="fa fa-university fa-fw"> </i>&nbsp;<a class="parent-item" href="#">Ashram :</a>&nbsp';
										echo $userashram . ' > <b>Department : </b>' . $userashramdept;
									}

									if (!empty($additionalAshrams)) {
										echo '<i class="fa fa-university fa-fw"> </i>&nbsp;<a class="parent-item" href="#">Ashram (s) :</a>&nbsp' . $additionalAshrams;
									}

									if (!empty($additionalToks)) {
										echo '&nbsp; <button class="second"><i class="fa fa-university fa-fw"> </i>My Gnana Kshetra(s)</button>';
									}
									?>


									<ul class="nav customtab nav-tabs" role="tablist">
										<li class="nav-item"><a href="#tab2" class="nav-link active" data-toggle="tab">Registrations</a></li>
									</ul>
									<div class="tab-content">

										<div class="tab-pane active" id="tab2">
											<!-- ********* Managing the reconciliation *********-->
											<div class="row">
												<div class="col-md-12">

													<div class="card card-box">
														<div class="card-head">
															<header>Search for Registrations</header>
															<div class="tools">
																<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
																<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
																<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
															</div>
														</div>
														<div class="card-body ">
															<div class="inner-wrap">
																<div class="row vds_row">
																	<div class="col-md-1 vds_label" title="Select the Event State">Payment Period</div>
																	<div class="col-md-3">
																		<select style="width: 250px;" type="select" name="q_reconcile_fiscalyear" id="q_reconcile_fiscalyear">
																			<option value="" <?php echo ($q_reconcile_fiscalyear == '') ? "selected" : ""; ?>></option>
																			<option value="2022-2023" <?php echo ($q_reconcile_fiscalyear == '2022-2023') ? "selected" : ""; ?>>2022-2023</option>
																			<option value="CustomDates" <?php echo ($q_reconcile_fiscalyear == 'CustomDates') ? "selected" : ""; ?>>Custom Dates</option>
																			<option value="All" <?php echo ($q_reconcile_fiscalyear == 'All') ? "selected" : ""; ?>>All</option>
																		</select>
																	</div>


																	<div class="col-md-1 vds_label" title="Payment Status">Transaction Status</div>
																	<div class="col-md-3">
																		<select style="width: 250px;" type="select" name="q_reconcile_status" id="q_reconcile_status">
																			<option value="-1">All</option>
																			<option value="0">Not initiated</option>
																			<option value="1">Captured</option>
																			<option value="2">Settled</option>
																			<option value="3">Failed</option>
																			<option value="4" selected>Final</option>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label">Payment Type</div>
																	<div class="col-md-3">
																		<select style="width: 250px;" type="select" name="q_paymenttype" id="q_paymenttype">
																			<option value="none" <?php echo ($q_paymenttype == 'none') ? "selected" : ""; ?>>No Payment</option>
																			<option value="cash" <?php echo ($q_paymenttype == 'cash') ? "selected" : ""; ?>>Cash</option>
																			<option value="card" <?php echo ($q_paymenttype == 'card') ? "selected" : ""; ?>>Card</option>
																			<option value="chequedd" <?php echo ($q_paymenttype == 'chequedd') ? "selected" : ""; ?>>Cheque/DD</option>
																			<option value="online" <?php echo ($q_paymenttype == 'online') ? "selected" : ""; ?>>Online</option>
																			<option value="" <?php echo ($q_paymenttype == '') ? "selected" : ""; ?>>All</option>
																		</select>
																	</div>
																</div>

																<div id="divcustomReconcileDates">
																	<div class="row vds_row">

																		<div class="col-md-1 vds_label" title="Payment From Date">Payments From</div>
																		<div class="col-md-3">
																			<input title=" Select the From Date " type="text" id="date_reconcile_from" name="date_reconcile_from" value="<?php echo get_query_var('date_renconcile_from'); ?>">
																		</div>
																		<div class="col-md-1 vds_label" title="Payments To Date">Payments To</div>
																		<div class="col-md-3">
																			<input title=" Select the To Date " type="text" id="date_reconcile_to" name="date_reconcile_to" value="<?php echo get_query_var('dateto'); ?>">
																		</div>

																	</div>
																</div>

																<div class="row vds_row">
																	<div class="col-md-1 vds_label">Event ID</div>
																	<div class="col-md-3">
																		<input type="text" id="q_reconcile_eventID" name="q_reconcile_eventID" value='<?php echo get_query_var('q_eventID'); ?>'> </label>
																	</div>

																	<div class="col-md-1 vds_label" title="Event Date">Event Date</div>
																	<div class="col-md-3">
																		<input title=" Select the Event Date " type="text" id="q_event_date" name="q_event_date" value="<?php echo get_query_var('date_renconcile_from'); ?>">
																		<small id="passwordHelpBlock" class="form-text text-muted">Format: mm/dd/yyyy</small>
																	</div>

																	<div class="col-md-1 vds_label">Attending</div>
																	<div class="col-md-3">
																		<select style="width: 250px;" type="select" name="q_attending" id="q_attending">
																			<option value=""></option>
																			<option value="Yes" <?php echo ($q_attending == 'Yes') ? "selected" : ""; ?>>Yes - Attending Personally</option>
																			<option value="No" <?php echo ($q_attending == 'No') ? "selected" : ""; ?>>No - Not Attending Personally</option>
																		</select>
																		<small id="passwordHelpBlock" class="form-text text-muted">Get those who will be physically present at the venue</small>
																	</div>

																</div>
																
																<div class="row vds_row">
																	<div class="col-md-1 vds_label">Gender</div>
																	<div class="col-md-3">
																		<select style="width: 250px;" type="select" name="q_gender" id="q_gender">
																			<option value="">All</option>
																			<option value="Male" <?php echo ($q_gender == 'Male') ? "selected" : ""; ?>>Male</option>
																			<option value="Female" <?php echo ($q_gender == 'Female') ? "selected" : ""; ?>>Female</option>
																			<option value="Others" <?php echo ($q_gender == 'Others') ? "selected" : ""; ?>>Others</option>
																		</select>
																	</div>

																	<!--<div class="col-md-1 vds_label" >Courier Prasadam?</div>
																			<div class="col-md-3">																							 
																				 <select style="width: 250px;" type="select" name="q_courierPrasadam" id="q_courierPrasadam">
																					<option value=""></option>
																					<option value="Yes" <?php echo ($q_courierPrasadam == 'Yes') ? "selected" : ""; ?> >Yes - Send Prasadam</option>
																					<option value="No" <?php echo ($q_courierPrasadam == 'No') ? "selected" : ""; ?> >No - Donot Send Prasadam</option>
																				 </select>																				
																			</div>-->
																</div>


															</div>

															<div class="button-section" style="text-align: center; border: 0px solid">
																<button id='myreconcile' type="button" class="btn btn-primary">Search for Registrations</button>
																<?php
																$eventid =  sanitize_text_field(get_query_var('q_eventID'));
																if ($eventid) {
																	echo "<a class='btn btn-primary' href='/make-challan/?eid=" . $eventid . "'>Print Challans</a> ";
																}
																?>
															</div>
															<div class="button-section" style="text-align: center; position: relative;  padding-top: 1em; border: 0px solid">
																<button title="Download All Details" type="button" class="btn btn-info" id='vdssubmitAll'>Download All Details : All <?php echo $the_query->found_posts; ?> Results</button>
																<button title="Download Sankalpa Details : Name, Gotra, Rashi & Nakshatra" type="button" class="btn btn-success" id='vdssubmitSankalpa'>Download Sankalpa Details : All <?php echo $the_query->found_posts; ?> Results </button>
															</div>

														</div>
													</div>
													<div class="card card-box">
														<div class="card-head">
															<header id="headerRegList">Registration List</header>

															<div class="tools">
																<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
																<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
																<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
															</div>
														</div>
														<div class="card-body ">
															<div class="row">

															</div>
															<div class="table-scrollable">
																<table style="width:100%; table-layout: fixed;word-wrap: break-word;" class="table table-striped table-bordered table-hover table-checkable order-column valign-middle" id="reconcile">
																	<thead>
																		<tr>
																			<th>ID</th>
																			<th>Name</th>
																			<th>Gender</th>
																			<th>eMail</th>
																			<th>Mobile</th>
																			<th>Purpose</th>
																			<th>Sub-Purpose</th>
																			<th>Event Date</th>
																			<th>Attending</th>
																			<th>Amount</th>
																			<th>Receipt</th>
																			<th>Paid On</th>
																			<th>Status</th>
																			<th>Mode</th>
																		</tr>
																	</thead>
																	<tbody>
																	</tbody>
																</table>
															</div>
														</div>

													</div>
												</div>
											</div>


										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- end page content -->
			</div>
			<!-- end page container -->
			<!-- start footer -->
			<div class="page-footer">
				<div class="page-footer-inner"> Technical concerns
					<a href="mailto:sysadmin@vaidicpujas.com" target="_top" class="makerCss">System Admin</a>
				</div>
				<div class="scroll-to-top">
					<i class="icon-arrow-up"></i>
				</div>
			</div>
			<!-- end footer -->
		</div>

		<style>
			.dataTables_wrapper .dataTables_processing {
				position: absolute;
				top: 30%;
				left: 50%;
				width: 30%;
				height: 80px;
				margin-left: -20%;
				margin-top: -25px;
				padding-top: 20px;
				text-align: center;
				font-size: 1.2em;
				background-color: green;
			}
		</style>
		<script>
			jQuery(document).ready(function($) {

				$('#divcustomDates').hide();
				$('#divcustomReconcileDates').hide();
				$('#reconcile').dataTable().fnClearTable();
				$('#reconcile').dataTable().fnDraw();
				$('#reconcile').dataTable().fnDestroy();

				var toDisplay = <?php echo json_encode($tokValuesToSend); ?>;
				if (toDisplay != null) {
					document.querySelector(".second").addEventListener('click', function() {
						Swal.fire("Gnana Kshetras", toDisplay);
					});
				}

				var myRoles = <?php echo json_encode($myResponsibleRoles); ?>;
				if (myRoles == null) {
					myRoles = "Organiser";
				}
				document.querySelector(".myroles").addEventListener('click', function() {
					Swal.fire("Roles Responsible", myRoles);
				});


				$('#q_reconcile_fiscalyear').on('change', function() {
					var myfiscalYear = $('#q_reconcile_fiscalyear').val();
					if (myfiscalYear === 'CustomDates') {
						$('#divcustomReconcileDates').show();
					} else {
						$('#divcustomReconcileDates').hide();
					}
				});


				//Based upon the seva type the purpose has to be selected
				$('#sevaType').on('change', function() {
					var sevatype = $('#sevaType').val();
					$.ajax({
						type: "GET",
						url: "/wp-content/themes/vds/api_get_purpose_by_sevatype.php?purpose=" + sevatype,
						dataType: 'json',
						success: function(data) {
							$('#purpose').empty();
							$('#purpose').append($('<option>').text('').attr('value', ''));
							$.each(data, function(i, value) {
								$('#purpose').append($('<option>').text(value.purpose).attr('value', value.id));
							});
							$('#purpose').change();
						}
					});
				});

				// Based upon the purpose selected the sub_purpose are fetched and loaded here
				$('#purpose').on('change', function() {
					var purpose = $('#purpose').val();
					var sevatype = $('#sevaType').val();
					$.ajax({
						type: "GET",
						url: "/wp-content/themes/vds/api_purpose_sevatype.php?purpose=" + purpose + '&sevatype=' + sevatype,
						dataType: 'json',
						success: function(data) {
							$('#sub_purpose_type').empty();
							$('#sub_purpose_type').append($('<option>').text('').attr('value', ''));
							$.each(data, function(i, value) {
								$('#sub_purpose_type').append($('<option>').text(value.sub_purpose).attr('value', value.sub_purpose));
							});
							$('#sub_purpose_type').change();
						}
					});
				});

				getRegistrationList();

				$('#myreconcile').on('click', function() {
					$('#reconcile').dataTable().fnClearTable();
					$('#reconcile').dataTable().fnDraw();
					$('#reconcile').dataTable().fnDestroy();

					var userid = Number('<?php echo $userid; ?>');
					var powerrole = Number('<?php echo $powerrole; ?>');
					var eventidcheck = $('#q_reconcile_eventID').val();
					var coordinatorid;

					if ((eventidcheck == null) || (eventidcheck == '')) {
						alert("Please enter the Event ID");
					} else {
						$.ajax({
							type: "GET",
							async: "true",
							url: "/wp-content/themes/vds/api_get_event_details.php?event_id=" + eventidcheck,
							dataType: 'json',
							success: function(data) {
								//alert("Event ID: " + eventidcheck + " has " + data.length + " participants");
								$.each(data, function(i, value) {
									coordinatorid = value.coordinator_id;
									if ($.fn.DataTable.isDataTable('#reconcile')) {
										var table = $('#reconcile').DataTable();
										table.clear().draw();
										table.destroy();
									}
									//alert("Coordinator ID: " + coordinatorid + " and User ID: " + userid + " and Power Role: " + powerrole);
									if ((coordinatorid == userid) || (powerrole === 1)) {
										getRegistrationList();
									} else {
										alert("You are not authorized to view the participant list of other coordinator. Please reach out to your state coordinator or the national coordinator to get the participants details of other coordinator events");
									}
								});
							}
						});
					}

				});

								function vdsDlStamp(){ var d=new Date(),p=function(n){return('0'+n).slice(-2);}; return d.getFullYear()+'-'+p(d.getMonth()+1)+'-'+p(d.getDate())+'_'+p(d.getHours())+'-'+p(d.getMinutes()); }
				function vdsDlSearchParams(){
					return { state:$('#q_reconcile_state').val(), fiscalyear:$('#q_reconcile_fiscalyear').val(), eventID:$('#q_reconcile_eventID').val(),
						status:$('#q_reconcile_status').val(), datefrom:$('#date_reconcile_from').val(), dateto:$('#date_reconcile_to').val(),
						event_date:$('#q_event_date').val(), attending:$('#q_attending').val(), gender:$('#q_gender').val(),
						payment_type:$('#q_paymenttype').val(), purpose:$('#purpose').val(), sub_purpose_type:$('#sub_purpose_type').val() };
				}
				function vdsCsvCell(v){ return '"' + String(v==null?'':v).replace(/"/g,'""') + '"'; }
				function vdsRowsToCsv(rows){ return '﻿' + rows.map(function(r){ return r.map(vdsCsvCell).join(','); }).join('\r\n'); }
				// Save a generated CSV. Uses a Blob + an <a download> appended to <body> and
				// clicked — the one method confirmed to work on iPhone/iOS 26. It must run
				// inside the tap, which is why the AJAX below is synchronous (async:false):
				// the async data:-URI approach broke the user-gesture and iOS silently blocked it.
				function vdsSaveCsv(csv, filename){
					var blob = new Blob([csv], {type:'text/csv;charset=utf-8'});
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a'); a.href = url; a.download = filename; a.style.display = 'none';
					document.body.appendChild(a); a.click();
					setTimeout(function(){ try{ document.body.removeChild(a); }catch(x){} URL.revokeObjectURL(url); }, 1500);
				}
				function vdsDownload(action, headers, mapFn, fnamePrefix){
					var sp = vdsDlSearchParams(); var str = JSON.stringify(sp);
					$.ajax({
						async: false,
						url: "/wp-content/themes/vds/assets/vkutable/api_download_contrib_data.php?action=" + action + '&employees=' + str,
						method: "POST", data: { employees: str, action: action }, dataType: "json",
						success: function(data){
							var rows = [headers];
							$.each(data, function(i, value){ rows.push(mapFn(value)); });
							vdsSaveCsv(vdsRowsToCsv(rows), fnamePrefix + '_' + (sp.eventID || 'report') + '_' + vdsDlStamp() + '.csv');
						},
						error: function(request, status, error){ alert('Download failed: ' + (request.responseText || error || 'error')); }
					});
				}
				$('#vdssubmitAll').on('click', function(){
					vdsDownload('getCompleteData',
						['Paid On','Full Name','Gender','Address','City','State','Pincode','Email','Mobile','Gotra','Nakshatra','Rashi','Purpose','Sub Purpose','Sankalpa','Status','Bank','Amount','Method','Attending','Courier Prasadam','Date of Birth','Receipt No','Event Date','Event ID'],
						function(v){ return [v.paidon,v.fullname,v.gender,v.address,v.city,v.state,v.pincode,v.email,v.mobile,v.gotra,v.nakshatra,v.rashi,v.purpose,v.sub_purpose,v.sankalpa,v.status,v.bank,v.rz_amount,v.method,v.attending,v.courierPrasadam,v.dateofbirth,v.receipt_no,v.eventDate,v.eventID]; },
						'AllDetails');
				});
				$('#vdssubmitSankalpa').on('click', function(){
					vdsDownload('getEmployee',
						['Sl No','Gotra','Gender','Nakshatra','Rashi','Full Name'],
						function(v){ return [v.SlNo,v.gotra,v.gender,v.nakshatra,v.rashi,v.fullname]; },
						'SankalpaList');
				});

							function getRegistrationList() {
					var eventidcheck = $('#q_reconcile_eventID').val();

					if ((eventidcheck == null) || (eventidcheck == '')) {
						return;
					}
					var vdsUserid = Number('<?php echo $userid; ?>');
					var vdsPowerrole = Number('<?php echo $powerrole; ?>');

					// An event report must list every participant of that event. The
					// "responsible state / purpose" restriction is only applied when the
					// coordinator is NOT the owner of the event (and is not an admin or
					// national user). Otherwise a state coordinator only sees the
					// participants whose registration state matches their own state,
					// hiding the rest of the participants of the event they coordinate.
					$.ajax({
						type: "GET",
						url: "/wp-content/themes/vds/api_get_event_details.php?event_id=" + eventidcheck,
						dataType: 'json',
						success: function(eventData) {
							var ownsEvent = false;
							$.each(eventData, function(i, value) {
								if (Number(value.coordinator_id) === vdsUserid) {
									ownsEvent = true;
								}
							});
							buildRegistrationList((vdsPowerrole === 1) || ownsEvent);
						},
						error: function() {
							buildRegistrationList(vdsPowerrole === 1);
						}
					});
				}

				function buildRegistrationList(showAllParticipants) {
					var statesResponsible = <?php echo json_encode($additionalStates); ?>;
					var responsiblePurpose = <?php echo json_encode($purpose); ?>;

					if (showAllParticipants) {
						statesResponsible = '';
						responsiblePurpose = '';
					}

					var stateSelected = $('#q_reconcile_state').val();
					if (stateSelected) {
						//alert ("state Selected is :" + stateSelected);
						statesResponsible = '';
					} else {
						//alert ("states:" + statesResponsible);
					}

					var purposeSelected = $('#purpose').val();
					if (purposeSelected) {
						responsiblePurpose = '';
					} else {
					}

					//the json array is created to send all the search parameters	
					var searchParams = {};
					searchParams.state = $('#q_reconcile_state').val();
					searchParams.fiscalyear = $('#q_reconcile_fiscalyear').val();
					searchParams.eventID = $('#q_reconcile_eventID').val();
					searchParams.status = $('#q_reconcile_status').val();
					searchParams.datefrom = $('#date_reconcile_from').val();
					searchParams.dateto = $('#date_reconcile_to').val();
					searchParams.event_date = $('#q_event_date').val();

					//searchParams.sevaType = $('#sevaType').val();	
					//sevaType private/samoohik is not available in contrib table hence cannot query this.
					searchParams.purpose = $('#purpose').val();
					searchParams.sub_purpose_type = $('#sub_purpose_type').val();
					searchParams.attending = $('#q_attending').val();
					searchParams.gender = $('#q_gender').val();
					searchParams.payment_type = $('#q_paymenttype').val();
					searchParams.statesResponsible = statesResponsible;
					searchParams.responsiblePurpose = responsiblePurpose;

					var str = JSON.stringify(searchParams);
					//alert("Search Parameters: " + str);
					console.log("Search Parameters: ", searchParams);
					var myState = $('#state').val();
					if ($.fn.DataTable.isDataTable('#reconcile')) {
						var table = $('#reconcile').DataTable();
						table.clear().draw();
						table.destroy();
					}

					var id = '';
					$('#reconcile').DataTable({
						"lengthMenu": [
							['10', '25', '50', '100', '500', '1000'],
							['10 rows', '25 rows', '50 rows', '100 rows', '500 rows', '1000 rows']
						],
						"dom": 'Blfrtip',
						"buttons": [{
							extend: 'excel',
							text: 'Download Current Page',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13]
							}
						}],
						"processing": true,
						"serverSide": true,
						"ajax": "/wp-content/themes/vds/assets/vkutable/server_processing_seva.php?id=" + id + '&state=' + myState + '&employees=' + str,
						"order": [0, 'desc'],
						"drawCallback": function(settings) {
							var api = this.api ? this.api() : (typeof settings !== 'undefined' ? new $.fn.dataTable.Api(settings) : null);
							if (api && typeof api.page.info === 'function') {
								var pageInfo = api.page.info();
								if (pageInfo && typeof pageInfo.recordsTotal !== 'undefined') {
									var totalRecords = pageInfo.recordsTotal;
									var btnAllDetails = "Download All Details : All " + totalRecords + " Results";
									var btnSankalaDetails = "Download Sankalpa Details : All " + totalRecords + " Results";
									var hdrRegistation = "Registrations : " + totalRecords + " Participants";
									$("#vdssubmitAll").html(btnAllDetails);
									$("#vdssubmitSankalpa").html(btnSankalaDetails);
									$("#headerRegList").html(hdrRegistation);
								}
							}
						},
						//"select": true,						
						"columnDefs": [{
								"width": "30px",
								"targets": 0
							},
							{
								"width": "110px",
								"targets": 1
							},
							{
								"width": "70px",
								"targets": 2
							},
							{
								"width": "110px",
								"targets": 3
							},
							{
								"width": "80px",
								"targets": 4
							},
							{
								"width": "80px",
								"targets": 5
							},
							{
								"width": "110px",
								"targets": 6
							},
							{
								"width": "90px",
								"targets": 7
							},
							{
								"width": "75px",
								"targets": 8
							},
							{
								"width": "75px",
								"targets": 9
							},
							{
								"width": "130px",
								"targets": 10
							}, //receipt			
							{
								"width": "70px",
								"targets": 11
							},
							{
								"width": "70px",
								"targets": 12
							},
							{
								"width": "70px",
								"targets": 13
							}
						],
						"columns": [{
								"data": 0,
								"width": "30px",
								"render": function(data, type, row, meta) {
									var payment_status = row[8];
									var mobile = row[14];
									var actions = getActions(payment_status, data, mobile);
									return actions;
								}
							},
							{
								"data": 1
							},
							{
								"data": 41
							}, //gender									
							{
								"data": 28
							},
							{
								"data": 14
							},
							{
								"data": 2
							},
							{
								"data": 3
							},
							{
								"data": 24
							}, //eventDate		
							{
								"data": 40
							},
							{
								"data": 5
							},
							{
								"data": 21,
								"render": function(data, type, row, meta) {
									if (type === 'display') {
										data = '<a href="/downloadreceipt/' + row[0] + '">' + data + '</a>';
									}
									return data;
								}
							},
							{
								"data": 4
							},
							{
								"data": 8
							},
							{
								"data": 6
							},

						]
						//"deferLoading": 20
					});


				} //close of function


			}); // close of the main document.ready block

			function getActions(payment_status, id, mobile) {

				var sel = "";
				switch (payment_status) {
					case "Captured":
					case "settled":
						sel += '<a target="_blank" href="/receipt?transid=' + id + '">' + '<i class="fa fa-address-book-o fa-3x" aria-hidden="true" title="Requestor/Donor Details" alt="Requestor/Donor Details"></i>' + '</a>' +
							'<a target="_blank" href= "tel:' + mobile + '">' + '  <i class="fa fa-phone-square fa-3x" aria-hidden="true" title="Call to Participant Mobile" alt="Call to Participant Mobile"></i>' + '</a>' +
							'<a target="_blank" href= "/downloadreceipt/' + id + '">' + '  <i class="fa fa-download fa-3x" aria-hidden="true" title="Download Receipt" alt="Download Receipt"></i>' + '</a>';
						break;
						/*case "settled":
							sel += '<a target="_blank" href="/receipt?transid=' + id + '">' + '<i class="fa fa-address-book-o fa-3x" aria-hidden="true" title="Requestor/Donor Details" alt="Requestor/Donor Details"></i>' + '</a>'
								+ '<a target="_blank" href= "tel:' + id + '">' + '  <i class="fa fa-phone-square fa-3x" aria-hidden="true" title="Call to Participant Mobile" alt="Call to Participant Mobile"></i>' + '</a>'
								+ '<a target="_blank" href= "/downloadreceipt/' + id + '">' + '  <i class="fa fa-download fa-3x" aria-hidden="true" title="Download Receipt" alt="Download Receipt"></i>' + '</a>'
								+ '<a target="_blank" href= "/liveinvitemail/' + id + '">' + '  <i class="fa fa-send fa-3x" aria-hidden="true" title="Send Invite Email" alt="Send Invite Email"></i>' + '</a>'
								+ '<a target="_blank" href= "/weddingdetails?wid=' + wid + '">' + '  <i class="fa fa-handshake-o fa-3x" aria-hidden="true" title="Show Bride & Groom Details" alt="Show Bride & Groom Details"></i>' + '</a>';
							break;
						 */
					default:
						sel += '<a target="_blank" href="/receipt?transid=' + id + '">' + '<i class="fa fa-address-book-o fa-3x" aria-hidden="true" title="Requestor/Donor Details" alt="Requestor/Donor Details"></i>' + '</a>' +
							'<a target="_blank" href= "tel:' + mobile + '">' + '  <i class="fa fa-phone-square fa-3x" aria-hidden="true" title="Call to Participant Mobile" alt="Call to Participant Mobile"></i>' + '</a>';

				}
				return sel;
			}
		</script>

		<script>
			jQuery(function($) {
				$('.dropdown').on('show.bs.dropdown', function() {
					$('body').append($('.dropdown').css({
						position: 'absolute',
						left: $('.dropdown').offset().left,
						top: $('.dropdown').offset().top
					}).detach());
				});

				$('.dropdown').on('hidden.bs.dropdown', function() {
					$('.bs-example').append($('.dropdown').css({
						position: false,
						left: false,
						top: false
					}).detach());
				});

				$("#date_reconcile_from").datepicker({
					changeMonth: true,
					changeYear: true,
					showButtonPanel: true,
					dateFormat: 'mm/dd/yy'
				}).on("change", function() {
					$("#date_reconcile_to").datepicker("option", "minDate", this.value);
				});
				$("#date_reconcile_to").datepicker({
					changeMonth: true,
					changeYear: true,
					showButtonPanel: true,
					dateFormat: 'mm/dd/yy'
				}).on("change", function() {
					$("#date_reconcile_from").datepicker("option", "maxDate", this.value);
				});;


				$("#q_event_date").datepicker({
					changeMonth: true,
					changeYear: true,
					showButtonPanel: true,
					icons: {
						today: 'fa fa-crosshairs'
					},
					buttons: {
						showToday: true
					},
					dateFormat: 'mm/dd/yy'
				});



			});
		</script>
		<!-- start js include path -->
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery/jquery.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery-blockui/jquery.blockui.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>
		<!-- data tables -->
		<script src="/wp-content/themes/vds/assets/asset/plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/datatables/plugins/bootstrap/dataTables.bootstrap4.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/pages/table/table_data.js"></script>
		<!-- Common js -->
		<script src="/wp-content/themes/vds/assets/asset/js/app.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/layout.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/theme-color.js"></script>


	</body>

	</html>

<?php
} // close of the function

add_shortcode('vds_coordinator_only_registration_list', 'vds_coordinator_only_registration_list');