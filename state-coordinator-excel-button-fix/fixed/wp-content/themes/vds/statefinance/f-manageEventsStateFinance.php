<?php
//************************************Manage National Events*****************************
// The following function will help National coordinator to manage
// Roles to use : national Coordinator or admin
//*******************************************************************************
function vds_events_state_finance_coordinator($atts)
{
	global $wpdb;
	global $ultimatemember;

	um_fetch_user(get_current_user_id());
	$userid = get_current_user_id();
	$userdetails = get_user_meta($userid);
	$display_name = um_user('display_name');
	$user_info = get_userdata($userid);

	require_once get_stylesheet_directory() . '/helpers/f-standardfunctions.php';
	$q_fiscalyear = getFinancialYear(date("Y-m-d"), "Y"); //2021-2022
	$q_reconcile_fiscalyear = getFinancialYear(date("Y-m-d"), "Y"); //2021-2022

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
	} elseif (in_array('state_finance_coordinator', (array) $user_info->roles)) {
		//grade 3 roles
		$powerrole = 3;
		$result = "";
	} else {
		if (!empty($powerrole)) {;
			$powerrole = 0;
			$result = "";
		}
	}

	$userashram = $userdetails['ashram'][0];
	if ($userashram == null) {
		$tablename = $wpdb->prefix . 'vds_users';
		$userdataExt = $wpdb->get_results("SELECT * FROM $tablename WHERE user_id = $userid", ARRAY_A);
		foreach ($userdataExt as $print) {
			$userashram = $print['user_ashram'];
		}
	}

	$userashramdept = $userdetails['ashram_department'][0];

	//Purpose or subpurpose assigned at usersmanagement 
	$purpose = $userdetails['purpose'][0];
	if (!empty($purpose)) {
		$purposeArray = explode(",", str_replace("'", '', $purpose));
	}

	$sub_purpose = $userdetails['sub_purpose'][0];

	// States assigned at usersmanagement. User can be responsible for multiple states
	$additionalStates = sanitize_text_field($userdetails['additionalStates'][0]);
	if (!empty($additionalStates)) {
		$additionalStatesArray = explode(",", str_replace("'", '', $additionalStates));
	}

	// Get list of TOKS the user is responsibled from users management
	$tablename = $wpdb->prefix . 'vds_users';
	$userdataExt = $wpdb->get_results("SELECT * FROM $tablename WHERE user_id = $userid", ARRAY_A);
	foreach ($userdataExt as $print) {
		$userResponsibleTOK = $print['user_responsible_toks'];
	}
	// user_gkcode : GK coordinators are just assigned only one so it has to be pulled from here


	$additionalTok = sanitize_text_field($userResponsibleTOK);
	if (!empty($additionalTok)) {
		$additionalToksArray = explode(",", str_replace("'", '', $additionalTok));
		foreach ($additionalToksArray as $asAshVal) {
			if ($asAshVal !== null) {
				$tokValues = $tokValues . "'" . $asAshVal . "',";
			}
		}
		$tokValuesToSend  = str_replace(",'',", '', $tokValues);
	}
?>

	<html lang="en">
	<!-- BEGIN HEAD -->

	<head>
		<meta charset="utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta content="width=device-width, initial-scale=1" name="viewport" />
		<meta name="Events Management" content="Vaidicpujas.org" />
		<title>Events Management</title>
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

		   <style>
		   /* Fix dropdown menu hover overflow and text wrapping */
		   .dropdown-menu {
			   min-width: 260px;
			   max-width: 320px;
			   width: 260px;
			   padding: 0.5rem 0;
			   font-size: 15px;
			   box-sizing: border-box;
			   word-break: break-word;
			   left: 0 !important;
			   right: auto !important;
			   border-radius: 4px;
			   overflow-x: hidden;
			   overflow-y: visible;
		   }
		   .dropdown-menu li {
			   width: 100%;
		   }
		   .dropdown-menu li a {
			   display: flex;
			   align-items: flex-start;
			   width: 100%;
			   color: #333;
			   text-decoration: none;
			   padding: 8px 16px 8px 12px;
			   white-space: normal;
			   word-break: break-word;
			   min-height: 36px;
			   border-radius: 0;
			   background: none;
			   box-sizing: border-box;
			   overflow-x: hidden;
			   overflow-y: visible;
			   position: relative;
		   }
		   .dropdown-menu li a i.fa,
		   .dropdown-menu li a i.material-icons {
			   flex-shrink: 0;
			   width: 22px;
			   min-width: 22px;
			   max-width: 22px;
			   text-align: left;
			   font-size: 18px;
			   color: #007bff;
			   margin-right: 10px;
			   vertical-align: middle;
		   }
		   .dropdown-menu li a span,
		   .dropdown-menu li a .title {
			   flex: 1 1 0%;
			   min-width: 0;
			   white-space: normal;
			   word-break: break-word;
			   text-overflow: ellipsis;
			   overflow: hidden;
			   display: block;
		   }
		   .dropdown-menu li a:hover,
		   .dropdown-menu li a:focus {
			   background: #f5f5f5 !important;
			   color: #007bff !important;
			   border-radius: 0 !important;
			   outline: none;
			   z-index: 1;
		   }
		   .dropdown-menu li a:hover i.fa,
		   .dropdown-menu li a:hover i.material-icons {
			   color: #0056b3;
		   }
		   </style>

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

		<script language="javascript" type="text/javascript">
			function popitup(url) {
				newwindow = window.open(url, 'name', 'height=200,width=150');
				if (window.focus) {
					newwindow.focus()
				}
				return false;
			}
		</script>
	</head>
	<!-- END HEAD -->

	<body class="sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">
		<!--<body class="sidemenu-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">-->
		<div class="page-wrapper">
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
											<p><?php echo um_user('display_name'); ?></p>
											<a href="#"><i class="fa fa-circle user-online"></i><span class="txtOnline"> Online</span></a>
										</div>
									</div>
								</li>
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
										<?php
										if ($powerrole == 1) {
										?>
											<li class="nav-item">
												<a href="/create_event/" class="nav-link" target="_blank"> <span class="title">Request for Seva</span>
												</a>
											</li>

											<li class="nav-item active">
												<a href="/manage_events/" class="nav-link "> <span class="title">Manage Events</span>
												</a>
											</li>

										<?php } ?>
										<li class="nav-item">
											<a href="/eventsoverview/" class="nav-link"> <span class="title">Registrations Overview</span>
												<span class="selected"></span>
											</a>
										</li>
									</ul>
								</li>
								<?php
								if ($powerrole == 1) {
								?>
									<li class="nav-item">
										<a href="#" class="nav-link nav-toggle">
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

									<li class="nav-item">
										<a href="#" class="nav-link nav-toggle">
											<i class="fa fa-user-circle-o" aria-hidden="true"></i>
											<span class="title">Coordinators</span><span class="arrow"></span></a>
										<ul class="sub-menu">
											<li class="nav-item">
												<a href="/coordinator-list" class="nav-link" target="_blank"> <span class="title">All Coordinators</span>
												</a>
											</li>
										</ul>
									</li>
								<?php } ?>

								<li class="nav-item">
									<a href="#" class="nav-link nav-toggle">
										<i class="fa fa-users" aria-hidden="true"></i>
										<span class="title">Pundits</span><span class="arrow"></span></a>
									<ul class="sub-menu">
										<li class="nav-item active">
											<a href="/pundits-list" class="nav-link"> <span class="title">Manage Pundits</span>
											</a>
										</li>

										<li class="nav-item">
											<a href="/manage-pundits" class="nav-link "> <span class="title">Create Pundits</span>
											</a>
										</li>

										<li class="nav-item">
											<a href="/managepunditsactivities" class="nav-link"> <span class="title">Pundits Activities</span>
											</a>
										</li>
									</ul>
								</li>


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

											<!--
											<li class="nav-item">
												<a href="/createcontribdump/" class="nav-link" target="_blank"> <span class="title">Sync Payments</span>
													<span class="selected"></span>
												</a>
											</li>
											-->
										</ul>
									</li>
								<?php } ?>
							</ul>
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
									<div class="page-title">Manage Events </div>
								</div>
								<ol class="breadcrumb page-breadcrumb pull-right">
									<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="index.html">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
									</li>
									<li><a class="parent-item" href="#">Events List</a>&nbsp;<i class="fa fa-angle-right"></i>
									</li>
									<li class="active">All Events</li>
								</ol>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="tabbable-line">
									<i class="fa fa-user fa-fw"> </i>&nbsp;<a class="parent-item" href="#"><?php echo $display_name ?> </a>&nbsp;
									<i class="fa fa-angle-right"></i> <?php echo "<b> District: </b> " . $userdetails['District'][0] . "  "; ?> &nbsp;
									<i class="fa fa-angle-right"></i> <?php echo "<b> State: </b> " . $userdetails['state'][0] . "  "; ?> &nbsp;
									<i class="fa fa-angle-right"></i> <?php echo "<b> Role(s): </b>" . implode(', ', (array) $user_info->roles);  ?> &nbsp;
									<?php
									if ($userashram != null) {
										echo '<br> <i class="fa fa-university fa-fw"> </i>&nbsp;<a class="parent-item" href="#">Ashram :</a>&nbsp';
										echo $userashram . ' > <b>Department : </b>' . $userashramdept;
									}

									if ($powerrole == 1) {
										if ($purpose != null) {
											echo '<br> <i class="fa fa-thumbs-o-up fa-fw"> </i>&nbsp;<a class="parent-item" href="#">Responsible for:</a>&nbsp';
											echo $purpose . '-' . $sub_purpose;
											if ($additionalStates != null) {
												echo '<br> <b>State(s) </b> : ' . $additionalStates;
											}
										}
									}
									?>

									<ul class="nav customtab nav-tabs" role="tablist">
										<li class="nav-item"><a href="#tab1" class="nav-link active" data-toggle="tab">Manage Events</a></li>
										<?php
										// If administrator, trustees,national coordinator, finance then they can see events of all states rest all roles only their states
										if ($powerrole == 1) {
										?>
											<li class="nav-item"><a href="#tab2" class="nav-link" data-toggle="tab">Payments</a></li>
										<?php } ?>
									</ul>
									<div class="tab-content">
										<div class="tab-pane active fontawesome-demo" id="tab1">
											<div class="row">
												<div class="col-md-12">

													<div class="card card-box">
														<div class="card-head">
															<header>Search for Events</header>
															<div class="tools">
																<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
																<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
																<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
															</div>
														</div>
														<div class="card-body ">
															<div class="inner-wrap">

																<div class="row vds_row">
																	<div class="col-md-1 vds_label" title="Select the State">Financial Year</div>
																	<div class="col-md-2">
																		<select type="select" name="q_fiscalyear" id="q_fiscalyear">
																			<option value="" <?php echo ($q_fiscalyear == '') ? "selected" : ""; ?>></option>
																			<option value="2017-2018" <?php echo ($q_fiscalyear == '2017-2018') ? "selected" : ""; ?>>2017-2018</option>
																			<option value="2018-2019" <?php echo ($q_fiscalyear == '2018-2019') ? "selected" : ""; ?>>2018-2019</option>
																			<option value="2019-2020" <?php echo ($q_fiscalyear == '2019-2020') ? "selected" : ""; ?>>2019-2020</option>
																			<option value="2020-2021" <?php echo ($q_fiscalyear == '2020-2021') ? "selected" : ""; ?>>2020-2021</option>
																			<option value="2021-2022" <?php echo ($q_fiscalyear == '2021-2022') ? "selected" : ""; ?>>2021-2022</option>
																			<option value="2022-2023" <?php echo ($q_fiscalyear == '2022-2023') ? "selected" : ""; ?>>2022-2023</option>
																			<option value="2023-2024" <?php echo ($q_fiscalyear == '2023-2024') ? "selected" : ""; ?>>2023-2024</option>
																			<option value="2024-2025" <?php echo ($q_fiscalyear == '2024-2025') ? "selected" : ""; ?>>2024-2025</option>
																			<option value="2025-2026" <?php echo ($q_fiscalyear == '2025-2026') ? "selected" : ""; ?>>2025-2026</option>
																			<option value="2026-2027" <?php echo ($q_fiscalyear == '2026-2027') ? "selected" : ""; ?>>2026-2027</option>
																			<option value="CustomDates" <?php echo ($q_fiscalyear == 'CustomDates') ? "selected" : ""; ?>>Custom Dates</option>
																			<option value="All" <?php echo ($q_fiscalyear == 'All') ? "selected" : ""; ?>>All</option>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label" title="Payment Status">Event Status</div>
																	<div class="col-md-2">
																		<select type="select" name="q_status" id="q_status">
																			<option value="-1" selected>All</option>
																			<option value="0">Approved</option>
																			<option value="1">Requested</option>
																			<option value="2">Rejected</option>
																			<option value="3">Online Registration Closed</option>
																			<option value="4">Payments Completed</option>
																			<option value="5">Bills Submitted</option>
																			<option value="6">Finance Verification</option>
																			<option value="7">Event Closed</option>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label">Event ID</div>
																	<div class="col-md-2">
																		<input type="text" id="q_eventID" name="q_eventID" value='<?php echo get_query_var('q_eventID'); ?>'> </label>
																	</div>
																</div>

																<div id="divcustomDates" style="position: relative; border: 1px solid #ccc; border-radius: 5px; padding: 15px; background-color: #f9f9f9; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); font-family: Arial, sans-serif; font-size: 14px; color: #333; margin: 10px 0;">
																	<!-- Arrow pointing up -->
																	<div style="position: absolute; top: -10px; left: 30px; width: 0; height: 0; border-left: 10px solid transparent; border-right: 10px solid transparent; border-bottom: 10px solid #ccc;"></div>
																	<div style="position: absolute; top: -8px; left: 32px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid #f9f9f9;"></div>

																	<div class="row vds_row">
																		<div class="col-md-1 vds_label" title="Events From Date">Events From</div>
																		<div class="col-md-2">
																			<input title=" Select the From Date " type="text" id="datefrom" name="datefrom" value="<?php echo get_query_var('datefrom'); ?>">
																		</div>
																		<div class="col-md-1 vds_label" title="Events To Date">Events To</div>
																		<div class="col-md-2">
																			<input title=" Select the To Date " type="text" id="dateto" name="dateto" value="<?php echo get_query_var('dateto'); ?>">
																		</div>
																	</div>
																</div>

																<div class="row vds_row">

																	<?php
																	// Powerroles : administrator, trustees,national coordinator, finance ,national vertical owners then they can see events of all states rest all roles only their states
																	if ($powerrole == 1) {
																		if ($userashram != null) {
																	?>

																			<div class="col-md-1 vds_label" title="Select the Ashram">Ashram</div>
																			<div class="col-md-2">
																				<select name="ashram" id="ashram" aria-hidden="true" <?php echo $result; ?>>
																					<option value=""></option>
																					<?php
																					$ashram = $userashram;
																					$ashrams = $wpdb->get_results("Select ashram from " . $wpdb->prefix . "vds_ashrams;", ARRAY_N);
																					foreach ($ashrams as $ashramval) {
																						$selected = '';
																						if ($ashram == $ashramval[0]) $selected = 'selected=""';
																						echo '<option value="' . $ashramval[0] . '"' . $selected . '>' . $ashramval[0] . '</option>';
																					}
																					?>
																				</select>
																			</div>
																		<?php
																		} else {
																		?>
																			<div class="col-md-1 vds_label" title="Select the State">Event State</div>
																			<div class="col-md-2">
																				<select name="state" id="state" aria-hidden="true">
																					<?php
																					$states = $wpdb->get_results("SELECT state from " . $wpdb->prefix . "vds_states", ARRAY_N);
																					if (empty($additionalStatesArray)) {
																						$state = $userdetails['state'][0];
																						echo '<option value=""></option>';
																						echo '<option value="">' . '--All States--' . '</option>';
																						foreach ($states as $stateval) {
																							$selected = '';
																							if ($state == $stateval[0]) $selected = 'selected=""';
																							echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																						}
																					} else {
																						//load only my states from additionalStates as set in the profile
																						echo '<option value="">' . '--All Responsible States--' . '</option>';
																						foreach ($states as $stateval) {
																							$selected = '';
																							if (in_array('All States', $additionalStatesArray)) {
																								echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																							} elseif (in_array($stateval[0], $additionalStatesArray)) {
																								echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																							}
																						}
																					}
																					?>
																				</select>
																			</div>


																			<div class="col-md-1 vds_label" title="Event District">Event District</div>
																			<div class="col-md-2">
																				<select name="eventDistrict" class="vds100" id="eventDistrict">
																				</select>
																			</div>

																			<div class="col-md-1 vds_label" title="Select the Ashram">Ashram</div>
																			<div class="col-md-2">
																				<select name="ashram" class="vds100" id="ashram" aria-hidden="true">
																					<option value=""></option>
																					<?php
																					$ashram = $userashram;
																					$ashrams = $wpdb->get_results("Select ashram from " . $wpdb->prefix . "vds_ashrams;", ARRAY_N);
																					foreach ($ashrams as $ashramval) {
																						$selected = '';
																						if ($ashram == $ashramval[0]) $selected = 'selected=""';
																						echo '<option value="' . $ashramval[0] . '"' . $selected . '>' . $ashramval[0] . '</option>';
																					}

																					?>
																				</select>
																			</div>
																		<?php
																		}
																	}
																	if ($powerrole == 1 || $powerrole == 2) {
																		?>
																		<div class="col-md-1 vds_label">Gnana Kshetra</div>
																		<div class="col-md-2">
																			<select name="gnanaKshetraList" class="vds100" id="gnanaKshetraList" aria-hidden="true">
																				<?php
																				$toks = $wpdb->get_results("Select * from " . $wpdb->prefix . "vds_gnanakshetra order by state;", ARRAY_N);
																				if (empty($additionalToksArray)) {
																					echo '<option value=""></option>';
																					echo '<option value="allgnanakshetras">' . '--All Gnana Kshetras--' . '</option>';
																					foreach ($toks as $tok) {
																						$selected = '';
																						if ($tok[1] == $tok[0]) $selected = 'selected=""';
																						echo '<option value="' . $tok[1] . '"' . $selected . '>' . $tok[1] . "::" . $tok[2] . "," . $tok[3] . "," . $tok[5] . '</option>';
																					}
																				} else {
																					//load only my GnanaKshetra from additionalToksArray as set in the profile
																					echo '<option value="responsiblegnankshetras">' . '--All Responsible Gnana Kshetra--' . '</option>';
																					foreach ($toks as $tok) {
																						$selected = '';
																						if (in_array('All Gnana Kshetras', $additionalToksArray)) {
																							echo '<option value="' . $tok[1] . '"' . $selected . '>' . $tok[1] . '</option>';
																						} elseif (in_array($tok[1], $additionalToksArray)) {
																							echo '<option value="' . $tok[1] . '"' . $selected . '>' . $tok[1] . "::" . $tok[2] . "," . $tok[3] . "," . $tok[5] . '</option>';
																						}
																					}
																				}
																				?>
																			</select>
																		</div>

																	<?php } else { ?>
																		<!--STATE COORDINATOR Role -->
																		<div class="col-md-1 vds_label" title="Select the State">Event State</div>
																		<div class="col-md-2">
																			<select name="state" class="vds100" id="state" aria-hidden="true">
																				<?php
																				$states = $wpdb->get_results("SELECT state from " . $wpdb->prefix . "vds_states", ARRAY_N);
																				//load only my states from additionalStates as set in the profile
																				//echo '<option value="">'.'--All Responsible States--'.'</option>';																							   																								
																				foreach ($states as $stateval) {
																					$selected = '';
																					if ($stateval[0] == $userdetails['state'][0]) {
																						echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																					}
																				}

																				?>
																			</select>
																		</div>

																		<div class="col-md-1 vds_label" title="Event District">Event District</div>
																		<div class="col-md-2">
																			<select name="eventDistrict" class="vds100" id="eventDistrict">
																			</select>
																		</div>

																		<div class="col-md-1 vds_label" title="Select the Ashram">Ashram</div>
																		<div class="col-md-2">
																			<select name="ashram" class="vds100" id="ashram" aria-hidden="true">
																				<option value=""></option>
																				<?php
																				$ashram = $userashram;
																				$statevalues = $userdetails['state'][0];
																				$sql = $wpdb->prepare('SELECT ashram FROM wp_vds_ashrams WHERE state=%s', $statevalues);
																				$ashrams =  $wpdb->get_results($sql, ARRAY_A);

																				foreach ($ashrams as $ashramval) {
																					$selected = '';
																					echo '<option value="' . $ashramval['ashram'] . '"' . $selected . '>' . $ashramval['ashram'] . '</option>';
																				}
																				?>
																			</select>
																		</div>

																		<div class="col-md-1 vds_label">Gnana Kshetra</div>
																		<div class="col-md-2">
																			<select name="gnanaKshetraList" class="vds100" id="gnanaKshetraList" aria-hidden="true">
																				<option value=""></option>
																				<?php
																				$statevalues = $userdetails['state'][0];
																				$sql = $wpdb->prepare("Select * from " . $wpdb->prefix . "vds_gnanakshetra WHERE `state` = %s", $statevalues);
																				$toks =  $wpdb->get_results($sql, ARRAY_N);

																				echo '<option value="allstateGnanaKshetras">' . '--All State Gnana Kshetras--' . '</option>';
																				foreach ($toks as $tok) {
																					$selected = '';
																					if ($tok[1] == $tok[0]) $selected = 'selected=""';
																					echo '<option value="' . $tok[1] . '"' . $selected . '>' . $tok[1] . "::" . $tok[2] . "," . $tok[3] . "," . $tok[5] . '</option>';
																				}
																				?>
																			</select>
																		</div>

																	<?php }	?>
																</div>

																<div class="row vds_row">
																	<div class="col-md-1 vds_label" title="sevaType">Type </div>
																	<div class="col-md-2">
																		<select name="sevaType" id="sevaType" aria-hidden="true">
																			<option value=""></option>
																			<option value="samoohik">Samoohik</option>
																			<option value="private">Private</option>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label" title="sevaTypeCategory">Purpose </div>
																	<div class="col-md-2">
																		<select name="purpose" id="purpose" aria-hidden="true">
																			<?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva where `type` = '" . $contrib['sevaType'][0] . "' AND enabled='1' order by `sub_purpose`;", ARRAY_A);
																			echo '<option value=""></option>';
																			foreach ($categories as $category) {
																				$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
																				echo '<option value="' . $category['purpose'] . '" ' . $selected . '>' . $category['purpose'] . '</option>';
																			} ?>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label" title="sevaTypePurpose">Sub Purpose </div>
																	<div class="col-md-2">
																		<select name="sub_purpose_type" id="sub_purpose_type" aria-hidden="true">
																			<?php
																			$categories = $wpdb->get_results("SELECT DISTINCT `id`,`sub_purpose` FROM {$wpdb->prefix}vds_seva where `purpose` = '" . $contrib['purpose'][0] . "' AND enabled='1' order by `sub_purpose`;", ARRAY_A);
																			foreach ($categories as $category) {
																				//$selected = ($category['id'] == $contrib['sevaid'][0]) ? 'selected' : ''; 
																				echo '<option value="' . $category['sub_purpose'] . '" >' . $category['sub_purpose'] . '</option>';
																			}
																			?>
																		</select>
																	</div>
																</div>

															</div>
															<button id='mybutton' type="button">Search Events</button>

														</div>
													</div>
													<div class="card card-box">
														<div class="card-head">
															<header>Events List</header>

															<div class="tools">
																<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
																<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
																<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
															</div>
														</div>
														<div class="card-body ">
															<div class="row">
																<div class="col-md-6 col-sm-6 col-6">
																	<div class="btn-group">
																		<a href="/create_event" id="addRow" class="btn btn-info" target="_blank">
																			Request for Seva <i class="fa fa-plus"></i>
																		</a>
																	</div>
																</div>
																<!--<div class="col-md-6 col-sm-6 col-6">
					                                            <div class="btn-group pull-right">
					                                                <a class="btn deepPink-bgcolor  btn-outline dropdown-toggle" data-toggle="dropdown">Tools
					                                                    <i class="fa fa-angle-down"></i>
					                                                </a>
					                                                <ul class="dropdown-menu pull-right">
					                                                    <li>
					                                                        <a href="javascript:;">
					                                                            <i class="fa fa-print"></i> Print </a>
					                                                    </li>
					                                                    <li>
					                                                        <a href="javascript:;">
					                                                            <i class="fa fa-file-pdf-o"></i> Save as PDF </a>
					                                                    </li>
					                                                    <li>
					                                                        <a href="javascript:;">
					                                                            <i class="fa fa-file-excel-o"></i> Export to Excel </a>
					                                                    </li>
					                                                </ul>
					                                            </div>
					                                        </div>-->
															</div>
															<div style="overflow: auto; overflow-x:auto; overflow-y:auto;" class="table-scrollable">
																<!--overflow-x:auto; overflow-y:auto;-->
																<table style="width:100%; table-layout: fixed;word-wrap: break-word;" class="table table-striped table-bordered table-hover table-checkable order-column valign-middle" id="example">
																	<thead>
																		<tr>
																			<th>ID</th>
																			<th>Action</th>
																			<th>Event Name</th>
																			<th>Type</th>
																			<th>Purpose</th>
																			<th>Sub-Purpose</th>
																			<th>Date </th>
																			<th>Time</th>
																			<th>TOK</th>
																			<th>Ashram</th>
																			<th>Venue</th>
																			<th>City</th>
																			<th>District</th>
																			<th>State</th>
																			<th>Status</th>
																			<th>Swamiji</th>
																			<th>Pundit</th>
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
										<div class="tab-pane" id="tab2">
											<!-- ********* Managing the reconciliation *********-->
											<div class="row">
												<div class="col-md-12">

													<div class="card card-box">
														<div class="card-head">
															<header>Search for Payments</header>
															<div class="tools">
																<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
																<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
																<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
															</div>
														</div>
														<div class="card-body ">
															<div class="inner-wrap">

																<div class="row vds_row">
																	<div class="col-md-1 vds_label" title="Select the Event State">Financial Year</div>
																	<div class="col-md-3">
																		<select type="select" name="q_reconcile_fiscalyear" id="q_reconcile_fiscalyear">
																			<option value="" <?php echo ($q_reconcile_fiscalyear == '') ? "selected" : ""; ?>></option>
																			<option value="2017-2018" <?php echo ($q_reconcile_fiscalyear == '2017-2018') ? "selected" : ""; ?>>2017-2018</option>
																			<option value="2018-2019" <?php echo ($q_reconcile_fiscalyear == '2018-2019') ? "selected" : ""; ?>>2018-2019</option>
																			<option value="2019-2020" <?php echo ($q_reconcile_fiscalyear == '2019-2020') ? "selected" : ""; ?>>2019-2020</option>
																			<option value="2020-2021" <?php echo ($q_reconcile_fiscalyear == '2020-2021') ? "selected" : ""; ?>>2020-2021</option>
																			<option value="2021-2022" <?php echo ($q_reconcile_fiscalyear == '2021-2022') ? "selected" : ""; ?>>2021-2022</option>
																			<option value="2022-2023" <?php echo ($q_reconcile_fiscalyear == '2022-2023') ? "selected" : ""; ?>>2022-2023</option>
																			<option value="2023-2024" <?php echo ($q_reconcile_fiscalyear == '2023-2024') ? "selected" : ""; ?>>2023-2024</option>
																			<option value="2024-2025" <?php echo ($q_reconcile_fiscalyear == '2024-2025') ? "selected" : ""; ?>>2024-2025</option>
																			<option value="2025-2026" <?php echo ($q_reconcile_fiscalyear == '2025-2026') ? "selected" : ""; ?>>2025-2026</option>
																			<option value="2026-2027" <?php echo ($q_reconcile_fiscalyear == '2026-2027') ? "selected" : ""; ?>>2026-2027</option>
																			<option value="CustomDates" <?php echo ($q_reconcile_fiscalyear == 'CustomDates') ? "selected" : ""; ?>>Custom Dates</option>
																			<option value="All" <?php echo ($q_reconcile_fiscalyear == 'All') ? "selected" : ""; ?>>All</option>
																		</select>
																	</div>


																	<div class="col-md-1 vds_label" title="Payment Status">Transaction Status</div>
																	<div class="col-md-3">
																		<select type="select" name="q_reconcile_status" id="q_reconcile_status">
																			<option value="-1">All</option>
																			<option value="0">Not initiated</option>
																			<option value="1">Captured</option>
																			<option value="2">Settled</option>
																			<option value="3">Failed</option>
																			<option value="4" selected>Final</option>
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
																		<input type="text" id="q_reconcile_eventID" name="q_reconcile_eventID" value='<?php echo get_query_var('q_reconcile_eventID'); ?>'> </label>
																	</div>


																	<?php
																	// If administrator, trustees,national coordinator, finance then they can see events of all states rest all roles only their states
																	if (
																		in_array('administrator', (array) $user_info->roles) || in_array('national_coordinator', (array) $user_info->roles)
																		|| in_array('trustees', (array) $user_info->roles) || in_array('um_finance', (array) $user_info->roles) || in_array('national_team_vertical_owner', (array) $user_info->roles)
																	) {
																		//echo "state User role is authorized";																						

																	?>
																		<div class="col-md-1 vds_label" title="Select the State">Event State</div>
																		<div class="col-md-3">
																			<select name="q_reconcile_state" class="vds100" id="q_reconcile_state" aria-hidden="true">
																				<?php
																				$states = $wpdb->get_results("SELECT state from " . $wpdb->prefix . "vds_states", ARRAY_N);
																				if (empty($additionalStatesArray)) {
																					$state = $userdetails['state'][0];
																					echo '<option value="">' . '--All States--' . '</option>';
																					foreach ($states as $stateval) {
																						$selected = '';
																						if ($state == $stateval[0]) $selected = 'selected=""';
																						echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																					}
																				} else {
																					//load only my states from additionalStates as set in the profile
																					echo '<option value="">' . '--All Responsible States--' . '</option>';
																					foreach ($states as $stateval) {
																						$selected = '';
																						if (in_array('All States', $additionalStatesArray)) {
																							echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																						} elseif (in_array($stateval[0], $additionalStatesArray)) {
																							echo '<option value="' . $stateval[0] . '"' . $selected . '>' . $stateval[0] . '</option>';
																						}
																					}
																				}
																				?>
																			</select>
																		</div>
																	<?php } else { ?>
																		<div class="col-md-1 vds_label" title="Select the State">Event State</div>
																		<div class="col-md-3">
																			<select name="q_reconcile_state" class="vds100" id="q_reconcile_state" aria-hidden="true" disabled>
																				<option value=""></option>
																				<option value="Andaman and Nicobar Islands" <?php echo $userdetails['state'][0] == 'Andaman and Nicobar Islands' ? 'selected' : ''; ?>>Andaman and Nicobar Islands</option>
																				<option value="Andhra Pradesh" <?php echo $userdetails['state'][0] == 'Andhra Pradesh' ? 'selected' : ''; ?>>Andhra Pradesh</option>
																				<option value="Arunachal Pradesh" <?php echo $userdetails['state'][0] == 'Arunachal Pradesh' ? 'selected' : ''; ?>>Arunachal Pradesh</option>
																				<option value="Assam" <?php echo $userdetails['state'][0] == 'Assam' ? 'selected' : ''; ?>>Assam</option>
																				<option value="Bihar" <?php echo $userdetails['state'][0] == 'Bihar' ? 'selected' : ''; ?>>Bihar</option>
																				<option value="Chandigarh" <?php echo $userdetails['state'][0] == 'Chandigarh' ? 'selected' : ''; ?>>Chandigarh</option>
																				<option value="Chhattisgarh" <?php echo $userdetails['state'][0] == 'Chhattisgarh' ? 'selected' : ''; ?>>Chhattisgarh</option>
																				<option value="Dadra and Nagar Haveli" <?php echo $userdetails['state'][0] == 'Dadra and Nagar Haveli' ? 'selected' : ''; ?>>Dadra and Nagar Haveli</option>
																				<option value="Daman and Diu" <?php echo $userdetails['state'][0] == 'Daman and Diu' ? 'selected' : ''; ?>>Daman and Diu</option>
																				<option value="Delhi" <?php echo $userdetails['state'][0] == 'Delhi' ? 'selected' : ''; ?>>Delhi</option>
																				<option value="Goa" <?php echo $userdetails['state'][0] == 'Goa' ? 'selected' : ''; ?>>Goa</option>
																				<option value="Gujarat" <?php echo $userdetails['state'][0] == 'Gujarat' ? 'selected' : ''; ?>>Gujarat</option>
																				<option value="Haryana" <?php echo $userdetails['state'][0] == 'Haryana' ? 'selected' : ''; ?>>Haryana</option>
																				<option value="Himachal Pradesh" <?php echo $userdetails['state'][0] == 'Himachal Pradesh' ? 'selected' : ''; ?>>Himachal Pradesh</option>
																				<option value="Jammu and Kashmir" <?php echo $userdetails['state'][0] == 'Jammu and Kashmir' ? 'selected' : ''; ?>>Jammu and Kashmir</option>
																				<option value="Jharkhand" <?php echo $userdetails['state'][0] == 'Jharkhand' ? 'selected' : ''; ?>>Jharkhand</option>
																				<option value="Karnataka" <?php echo $userdetails['state'][0] == 'Karnataka' ? 'selected' : ''; ?>>Karnataka</option>
																				<option value="Kerala" <?php echo $userdetails['state'][0] == 'Kerala' ? 'selected' : ''; ?>>Kerala</option>
																				<option value="Lakshadweep" <?php echo $userdetails['state'][0] == 'Lakshadweep' ? 'selected' : ''; ?>>Lakshadweep</option>
																				<option value="Madhya Pradesh" <?php echo $userdetails['state'][0] == 'Madhya Pradesh' ? 'selected' : ''; ?>>Madhya Pradesh</option>
																				<option value="Maharashtra" <?php echo $userdetails['state'][0] == 'Maharashtra' ? 'selected' : ''; ?>>Maharashtra</option>
																				<option value="Manipur" <?php echo $userdetails['state'][0] == 'Manipur' ? 'selected' : ''; ?>>Manipur</option>
																				<option value="Meghalaya" <?php echo $userdetails['state'][0] == 'Meghalaya' ? 'selected' : ''; ?>>Meghalaya</option>
																				<option value="Mizoram" <?php echo $userdetails['state'][0] == 'Mizoram' ? 'selected' : ''; ?>>Mizoram</option>
																				<option value="Nagaland" <?php echo $userdetails['state'][0] == 'Nagaland' ? 'selected' : ''; ?>>Nagaland</option>
																				<option value="Odisha" <?php echo $userdetails['state'][0] == 'Odisha' ? 'selected' : ''; ?>>Odisha</option>
																				<option value="Puducherry" <?php echo $userdetails['state'][0] == 'Puducherry' ? 'selected' : ''; ?>>Puducherry</option>
																				<option value="Punjab" <?php echo $userdetails['state'][0] == 'Punjab' ? 'selected' : ''; ?>>Punjab</option>
																				<option value="Rajasthan" <?php echo $userdetails['state'][0] == 'Rajasthan' ? 'selected' : ''; ?>>Rajasthan</option>
																				<option value="Sikkim" <?php echo $userdetails['state'][0] == 'Sikkim' ? 'selected' : ''; ?>>Sikkim</option>
																				<option value="Tamil Nadu" <?php echo $userdetails['state'][0] == 'Tamil Nadu' ? 'selected' : ''; ?>>Tamil Nadu</option>
																				<option value="Telangana" <?php echo $userdetails['state'][0] == 'Telangana' ? 'selected' : ''; ?>>Telangana</option>
																				<option value="Tripura" <?php echo $userdetails['state'][0] == 'Tripura' ? 'selected' : ''; ?>>Tripura</option>
																				<option value="Uttar Pradesh" <?php echo $userdetails['state'][0] == 'Uttar Pradesh' ? 'selected' : ''; ?>>Uttar Pradesh</option>
																				<option value="Uttarakhand" <?php echo $userdetails['state'][0] == 'Uttarakhand' ? 'selected' : ''; ?>>Uttarakhand</option>
																				<option value="West Bengal" <?php echo $userdetails['state'][0] == 'West Bengal' ? 'selected' : ''; ?>>West Bengal</option>
																			</select>
																		</div>
																	<?php }	?>

																	<div class="col-md-1 vds_label" title="Event Date">Event Date</div>
																	<div class="col-md-3">
																		<input title=" Select the Event Date " type="text" id="q_event_date" name="q_event_date" value="<?php echo get_query_var('date_renconcile_from'); ?>">
																	</div>

																</div>

																<div class="row vds_row">
																	<div class="col-md-1 vds_label" title="sevaType">Type </div>
																	<div class="col-md-3">
																		<select name="sevaType" id="sevaType" aria-hidden="true">
																			<option value=""></option>
																			<option value="samoohik">Samoohik</option>
																			<option value="private">Private</option>
																		</select>
																	</div>


																	<div class="col-md-1 vds_label" title="sevaTypeCategory">Purpose </div>
																	<div class="col-md-3">
																		<select name="purpose" id="purpose" aria-hidden="true">
																			<?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva where `type` = '" . $contrib['sevaType'][0] . "' AND enabled='1' order by `sub_purpose`;", ARRAY_A);
																			echo '<option value=""></option>';
																			foreach ($categories as $category) {
																				$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
																				echo '<option value="' . $category['purpose'] . '" ' . $selected . '>' . $category['purpose'] . '</option>';
																			} ?>
																		</select>
																	</div>

																	<div class="col-md-1 vds_label" title="sevaTypePurpose">Sub Purpose </div>
																	<div class="col-md-3">
																		<select name="sub_purpose_type" id="sub_purpose_type" aria-hidden="true">
																			<?php
																			$categories = $wpdb->get_results("SELECT DISTINCT `id`,`sub_purpose` FROM {$wpdb->prefix}vds_seva where `purpose` = '" . $contrib['purpose'][0] . "' AND enabled='1' order by `sub_purpose`;", ARRAY_A);
																			foreach ($categories as $category) {
																				//$selected = ($category['id'] == $contrib['sevaid'][0]) ? 'selected' : ''; 
																				echo '<option value="' . $category['sub_purpose'] . '" >' . $category['sub_purpose'] . '</option>';
																			}
																			?>
																		</select>
																	</div>

																</div>

															</div>
															<button id='myreconcile' type="button">Get Payments!</button>

														</div>
													</div>
													<div class="card card-box">
														<div class="card-head">
															<header>Payments List</header>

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
																		<!--<table id="example" class="display" style="width:100%">-->

																		<tr>
																			<th>ID</th>
																			<th>Name</th>
																			<th>eMail</th>
																			<th>Razorpay ID</th>
																			<th>Purpose</th>
																			<th>Sub-Purpose</th>
																			<th>Paid On</th>
																			<th>Amount</th>
																			<th>Paid By</th>
																			<th>Bank</th>
																			<th>Card/Cheque No.</th>
																			<th>Receipt</th>
																			<th>Receipt Status</th>
																			<th>Receipt No</th>
																			<th>Payment</th>
																			<th>Collected By</th>
																			<th>Seva Date</th>
																			<th>Seva ID</th>
																			<th>Seva City</th>
																			<th>Seva State</th>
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
				<!-- start chat sidebar -->
				<!-- end chat sidebar -->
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
		<?php

		// Create an array 
		$sampleArray = array(
			0 => "Geeks",
			1 => "for",
			2 => "Geeks",
		)
		?>
		<script>
			jQuery(document).ready(function($) {

				$('#divcustomDates').hide();
				$('#example').dataTable().fnClearTable();
				$('#example').dataTable().fnDraw();
				$('#example').dataTable().fnDestroy();

				$('#divcustomReconcileDates').hide();
				$('#reconcile').dataTable().fnClearTable();
				$('#reconcile').dataTable().fnDraw();
				$('#reconcile').dataTable().fnDestroy();


				$('#q_fiscalyear').on('change', function() {
					var myfiscalYear = $('#q_fiscalyear').val();
					$('#datefrom').val('');
					$('#dateto').val('');
					$('#datefrom').datepicker('setDate', null);
					if (myfiscalYear === 'CustomDates') {
						$('#divcustomDates').show();
					} else {
						$('#divcustomDates').hide();
					}
				});

				$('#q_reconcile_fiscalyear').on('change', function() {
					var myreconcileFiscalYear = $('#q_reconcile_fiscalyear').val();
					if (myreconcileFiscalYear === 'CustomDates') {
						$('#divcustomReconcileDates').show();
					} else {
						$('#divcustomReconcileDates').hide();
					}
				});

				var initialState = $('#state').val();
				loadDistricts(initialState);

				$('#state').on('change', function() {
					var myState = $('#state').val()
					loadDistricts(myState);
				});

				// Load the districts based upon the state selected
				function loadDistricts(myState) {
					$.ajax({
						type: "GET",
						url: "/wp-content/themes/vds/api_get_districts_bystate.php?state=" + myState,
						dataType: 'json',
						success: function(data) {
							$('#eventDistrict').empty();
							$('#eventDistrict').append($('<option>').text('').attr('value', ''));
							$.each(data, function(i, value) {
								$("#eventDistrict").append("<option value='" + value.district + "'>" + value.district + "</option>");
							});
							$('#eventDistrict').change();
						}
					});

				}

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

				getEventList();

				$('#mybutton').on('click', function() {
					getEventList();

					// One press fires several draws inside getEventList(); the stale ones can
					// land last and render the previous result, which is why pressing Search a
					// second time has always worked. Run the query again shortly after so a
					// single press shows the rows for what was actually typed.
					setTimeout(function() { getEventList(); }, 350);
				});

				// ----- getEventList : It queries based upon the parameters and load the datatable ----
				function getEventList() {
					$('#example').dataTable().fnClearTable();
					$('#example').dataTable().fnDraw();
					$('#example').dataTable().fnDestroy();

					// Access the array elements of the user roles
					var passedArray = <?php echo json_encode($user_info->roles); ?>;
					var statesResponsible = <?php echo json_encode($additionalStates); ?>;
					var tokResponsible = <?php echo json_encode($tokValuesToSend); ?>;
					var purpose = <?php echo json_encode($purpose); ?>;
					var stateSelected = $('#state').val();
					var ashramSelected = $('#ashram').val();
					var gnanaKshetraSelected = $('#gnanaKshetraList').val();

					if (stateSelected) {
						statesResponsible = '';
					} else {
						//alert ("states:" + statesResponsible);
					}

					//the json array is created to send all the search parameters					    
					var searchParams = {};
					searchParams.state = $('#state').val();
					searchParams.fiscalyear = $('#q_fiscalyear').val();
					searchParams.eventID = $('#q_eventID').val();
					searchParams.status = $('#q_status').val();
					searchParams.datefrom = $('#datefrom').val();
					searchParams.dateto = $('#dateto').val();
					searchParams.statesResponsible = statesResponsible;
					searchParams.purpose = purpose;
					searchParams.ashram = ashramSelected;
					searchParams.gnanaKshetra = $('#gnanaKshetraList').val();
					searchParams.toksResponsible = tokResponsible;
					searchParams.eventDistrict = $('#eventDistrict').val();

					searchParams.eventtype = $('#sevaType').val();
					searchParams.purpose = $('#purpose').val();
					searchParams.sub_purpose = $('#sub_purpose_type').val();


					var str = JSON.stringify(searchParams);
					var myState = 'Karnataka';
					var id = '132810';



					// Point the grid at the new query WITHOUT tearing it down.
					// The old code destroyed the table and built a fresh one on every press;
					// the destroy raced with the in-flight draw, so the first Search after a
					// page load rendered nothing. Reusing one instance and just reloading the
					// ajax url makes every press repaint.
					var tableUrl = "/wp-content/themes/vds/assets/vkutable/events_data_processing.php?id=" + id + '&state=' + myState + '&employees=' + str;

					if ($.fn.dataTable.isDataTable('#example')) {
						$('#example').DataTable().ajax.url(tableUrl).load();
					} else {
						$('#example').DataTable({
						"lengthMenu": [
							['10', '25', '50', '100', '500', '1000', '2500', '5000'],
							['10 rows', '25 rows', '50 rows', '100 rows', '500 rows', '1000 rows', '2500 rows', '5000 rows']
						],
						"dom": 'Blfrtip',
						"buttons": ['excel'],
						"processing": true,
						"serverSide": true,
						"pagingType": "full_numbers",
						"ajax": tableUrl,
						"order": [0, 'desc'],
						//"select": true,						
						"columnDefs": [{
								"width": "25px",
								"targets": 0
							},
							{
								"width": "100px",
								"targets": 1
							},
							{
								"width": "120px",
								"targets": 2
							},
							{
								"width": "80px",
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
								"width": "60px",
								"targets": 6
							},
							{
								"width": "80px",
								"targets": 7
							},
							{
								"width": "75px",
								"targets": 8
							},
							{
								"width": "95px",
								"targets": 9
							},
							{
								"width": "80px",
								"targets": 10
							},
							{
								"width": "80px",
								"targets": 11
							},
							{
								"width": "80px",
								"targets": 12
							},
							{
								"width": "90px",
								"targets": 13
							},
							{
								"width": "90px",
								"targets": 14
							},
							{
								"width": "80px",
								"targets": 15
							},
							{
								"width": "80px",
								"targets": 16
							}

						],
						"columns": [{
								"data": 1,
								"render": function(data, type, row, meta) {
									if (type === 'display') {
										data = '<a target="_blank" href="/sevadetails/?transid=' + row[0] + '">' + data + '</a>';
									}
									return data;
								}
							},
							{
								"data": 0,
								"render": function(data, type, row, meta) {
									//javascript function is called to get the relevant actions as per role
									var event_status = row[11];
									var event_id = row[1];
									var actions = getActions(event_status, data, event_id, passedArray);
									return actions;
								}
							},
							{
								"data": 2
							},
							{
								"data": 3
							},
							{
								"data": 4
							},
							{
								"data": 5
							},
							{
								"data": 6
							},
							{
								"data": 7
							},
							{
								"data": 22
							},
							{
								"data": 17
							},
							{
								"data": 8
							},
							{
								"data": 9
							},
							{
								"data": 24
							},
							{
								"data": 10
							},
							{
								"data": 11
							}, //status			
							{
								"data": 15
							},
							{
								"data": 16
							},
						]

						//"deferLoading": 20
					});
					}
				}


				$('#myreconcile').on('click', function() {

					var statesResponsible = <?php echo json_encode($additionalStates); ?>;
					var responsiblePurpose = <?php echo json_encode($purpose); ?>;

					var stateSelected = $('#q_reconcile_state').val();
					if (stateSelected) {
						//alert ("state Selected is :" + stateSelected);
						statesResponsible = '';
					} else {
						//alert ("states:" + statesResponsible);
					}

					var purposeSelected = $('#purpose').val();
					if (purposeSelected) {
						//alert ("Reconcile : Purpose Selected is :" + purposeSelected);
						responsiblePurpose = '';
					} else {
						//alert ("Payments All : Purpose:" + purposeSelected);
					}

					//the json array is created to send all the search parameters
					var searchParams = {};
					searchParams.state = $('#q_reconcile_state').val();
					searchParams.fiscalyear = $('#q_reconcile_fiscalyear').val();
					searchParams.eventID = $('#q_reconcile_eventID').val();
					searchParams.status = $('#q_reconcile_status').val();
					searchParams.datefrom = $('#date_reconcile_from').val();
					searchParams.dateto = $('#date_reconcile_to').val();

					//searchParams.sevaType = $('#sevaType').val();	
					//sevaType private/samoohik is not available in contrib table hence cannot query this.
					searchParams.purpose = $('#purpose').val();
					searchParams.sub_purpose_type = $('#sub_purpose_type').val();
					searchParams.statesResponsible = statesResponsible;
					searchParams.responsiblePurpose = responsiblePurpose;

					var str = JSON.stringify(searchParams);
					var myState = $('#state').val();
					myState = 'Andhra Pradesh';
					$('#reconcile').dataTable().fnClearTable();
					$('#reconcile').dataTable().fnDraw();
					$('#reconcile').dataTable().fnDestroy();

					var id = '132810';
					$('#reconcile').DataTable({
						"lengthMenu": [
							['5', '10', '25', '50', '100', '500', '1000', '2500', '5000', '10000'],
							['5 rows', '10 rows', '25 rows', '50 rows', '100 rows', '500 rows', '1000 rows', '2500 rows', '5000 rows', '10000 rows']
						],
						"dom": 'Blfrtip',
						"buttons": ['excel'],
						"processing": true,
						"serverSide": false,
						"ajax": "/wp-content/themes/vds/assets/vkutable/server_processing_seva.php?id=" + id + '&state=' + myState + '&employees=' + str,
						"order": [0, 'desc'],
						//"select": true,						
						"columnDefs": [{
								"width": "30px",
								"targets": 0
							},
							{
								"width": "100px",
								"targets": 1
							},
							{
								"width": "110px",
								"targets": 2
							},
							{
								"width": "90px",
								"targets": 3
							},
							{
								"width": "90px",
								"targets": 4
							},
							{
								"width": "80px",
								"targets": 5
							},
							{
								"width": "80px",
								"targets": 6
							},
							{
								"width": "60px",
								"targets": 7
							},
							{
								"width": "60px",
								"targets": 8
							},
							{
								"width": "85px",
								"targets": 9
							},
							{
								"width": "80px",
								"targets": 10
							},
							{
								"width": "100px",
								"targets": 11
							},
							{
								"width": "100px",
								"targets": 12
							},
							{
								"width": "100px",
								"targets": 13
							},
							{
								"width": "100px",
								"targets": 14
							},
							{
								"width": "75px",
								"targets": 15
							},
							{
								"width": "75px",
								"targets": 16
							},
							{
								"width": "80px",
								"targets": 17
							},
							{
								"width": "80px",
								"targets": 18
							},
							{
								"width": "80px",
								"targets": 19
							}
						],
						"columns": [{
								"data": 0,
								"render": function(data, type, row, meta) {
									if (type === 'display') {
										data = '<a target="_blank" href="/receipt?transid=' + data + '">' + data + '</a>';
									}
									return data;
								}
							},
							{
								"data": 1
							},
							{
								"data": 28
							},
							{
								"data": 18
							},
							{
								"data": 2
							},
							{
								"data": 3
							},
							{
								"data": 4
							},
							{
								"data": 5
							},
							{
								"data": 6
							},
							{
								"data": 7
							},
							{
								"data": 22
							},
							{
								"data": 0,
								"render": function(data, type, row, meta) {
									if (type === 'display') {
										data = '<a href="/downloadreceipt/' + data + '">' + 'Download' + '</a>' + ' | ' + '<a href="/emailreceipt/' + data + '/reemail"  target="_blank" onclick=\"popitup("/emailreceipt");\"  >' + 'Resend' + '</a>';
									}
									return data;
								}
							},
							{
								"data": null,
								"render": function(data, type, full, meta) {
									if (full[12] == null) {
										return "email:" + full[12] + " SMS:" + "Failed";
									} else {
										return "email:" + full[12] + " SMS:" + "Delivered";
									}

								}
							},
							{
								"data": 21
							},
							{
								"data": 8
							},
							{
								"data": 25
							},
							{
								"data": 24
							},
							{
								"data": 9
							},
							{
								"data": 10
							},
							{
								"data": 11
							},
						]
						//"deferLoading": 20
					});
				});


			}); // close of the main document.ready block
		</script>


		<script>
			function getEventLocation(gk_event, ashram_event, event_id) {

				var sel;
				if (ashram_event != null || ashram_event != '') {
					sel = "Ashram";
				} else if (gk_event != null || gk_event != '') {
					sel = "GnanaKshetra";
				} else {
					sel = "State Event";
				}
				return sel;
			}

			function getActions(event_status, id, event_id, passedArray) {
				//astrologer,cashier,chanting_teacher,
				//editor,author,contributor,um_member, organiser,promotions
				//trustees,um_admin,,um_receipt
				//administrator,trustees,national_coordinator
				//vds_coordinator, um_state-coordinator,national_coordinator
				//director
				//um_finance,state_finance_coordinator ,national_gnana_kshetra_coordinator

				var sel = "<div class='left' style='z-index: 1000'> " +
					"<div class='btn-group pull-left'> " +
					"<a class='btn deepPink-bgcolor  btn-outline dropdown-toggle' data-toggle='dropdown'> <i style='font-size:18px' class='fa fa-tasks'></i>Actions " +
					"<i class='fa fa-angle-down'></i>" +
					"</a>" +
					"<ul class='dropdown-menu pull' style='z-index: 2000'>";
				switch (event_status) {
					case "Requested":
						sel += "<li>" +
							"<a  target='_blank' href='/edit/?transid=" + id + "'>" +
							"<i class='fa fa-pencil-square-o'></i> Edit </a>" +
							"</li>";

						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true)) {
							sel += "<li>" +
								"<a  target='_blank' href='/approve_events/?transid=" + id + "'>" +
								"<i class='fa fa-thumbs-o-up'></i> Approve </a>" +
								"</li>";
						}

						break;
					case "Rejected":
						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true) ||
							(passedArray.includes("national_gnana_kshetra_coordinator") === true) ||
							(passedArray.includes("vds_coordinator") === true)) {
							sel +=
								"<li>" +
								"<a  target='_blank' href='/edit/?transid=" + id + "'>" +
								"<i class='fa fa-pencil-square-o'></i> Edit </a>" +
								"</li>";
						}

						break;
					case "Approved":
						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true) ||
							(passedArray.includes("state_finance_coordinator") === true) ||
							(passedArray.includes("national_gnana_kshetra_coordinator") === true) ||
							(passedArray.includes("vds_coordinator") === true)) {
							sel +=
								"<li>" +
								"<a  target='_blank' href='/edit/?transid=" + id + "'>" +
								"<i class='fa fa-pencil-square-o'></i> Edit </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/event?transid=" + id + "'>" +
								"<i class='fa fa-cloud'></i> Online Pay </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/issuereceipt?eid=" + id + "'>" +
								"<i class='fa fa-money'></i> Offline Cash Payments </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
								"<i class='fa fa-users'></i> Participants List </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/changestatus?transid=" + id + "'>" +
								"<i class='fa fa-window-close'></i> Change Status </a>" +
								"</li>";
						}
						break;
					case "Online Registration Closed":

						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true) ||
							(passedArray.includes("state_finance_coordinator") === true) ||
							(passedArray.includes("national_gnana_kshetra_coordinator") === true) ||
							(passedArray.includes("vds_coordinator") === true)) {
							sel +=
								"<li>" +
								"<a  target='_blank' href='/issuereceipt?eid=" + id + "'>" +
								"<i class='fa fa-money'></i> Offline Cash Payments </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
								"<i class='fa fa-users'></i> Participants List </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/changestatus?transid=" + id + "'>" +
								"<i class='fa fa-window-close'></i> Change Status </a>" +
								"</li>";
						}
						break;
					case "Payments Completed":
						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true) ||
							(passedArray.includes("national_gnana_kshetra_coordinator") === true) ||
							(passedArray.includes("vds_coordinator") === true)) {
							sel +=
								"<li>" +
								"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
								"<i class='fa fa-users'></i> Participants List </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/changestatus?transid=" + id + "'>" +
								"<i class='fa fa-window-close'></i> Change Status </a>" +
								"</li>";
						}
						break;
					case "Bills Submitted":
						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("trustees") === true) ||
							(passedArray.includes("director") === true) ||
							(passedArray.includes("national_coordinator") === true) ||
							(passedArray.includes("national_team_vertical_owner") === true) ||
							(passedArray.includes("um_state-coordinator") === true) ||
							(passedArray.includes("state_finance_coordinator") === true) ||
							(passedArray.includes("national_gnana_kshetra_coordinator") === true) ||
							(passedArray.includes("vds_coordinator") === true)) {
							sel +=
								"<li>" +
								"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
								"<i class='fa fa-users'></i> Participants List </a>" +
								"</li>" +
								"<li>" +
								"<a  target='_blank' href='/changestatus?transid=" + id + "'>" +
								"<i class='fa fa-window-close'></i> Change Status </a>" +
								"</li>";
						}
						break;
					case "Finance Verification":
						sel +=
							"<li>" +
							"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
							"<i class='fa fa-users'></i> Participants List </a>" +
							"</li>";

						if ((passedArray.includes("administrator") === true) ||
							(passedArray.includes("um_finance") === true)) {

							sel +=
								"<li>" +
								"<a  target='_blank' href='/changestatus?transid=" + id + "'>" +
								"<i class='fa fa-window-close'></i> Change Status </a>" +
								"</li>";
						}
						break;
					case "Event Closed":
						sel +=
							"<li>" +
							"<a  target='_blank' href='/coordinator_reports?q_eventID=" + event_id + "'>" +
							"<i class='fa fa-users'></i> Participants List </a>" +
							"</li>";
						break;

					default:
						//alert('Default case');
				}

				sel + "</ul>" +
					"</div>" +
					"</div>" +
					"</div>";
				return sel;
			}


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

				// Custom manual toggle logic bound directly to the tables (bypassing native Bootstrap toggle event conflicts)
				$('#example, #reconcile').on('click', '.dropdown-toggle', function(e) {
					e.preventDefault();
					e.stopPropagation(); // Stops the event from bubbling up to document and triggering native Bootstrap behaviors

					var $parent = $(this).parent('.btn-group');
					var $menu = $parent.find('.dropdown-menu');
					var isOpen = $parent.hasClass('open') || $parent.hasClass('show') || $menu.hasClass('show') || $menu.is(':visible');

					// Close all other dropdowns in both tables
					$('#example .btn-group, #reconcile .btn-group').removeClass('open show');
					$('#example .dropdown-menu, #reconcile .dropdown-menu').removeClass('show').hide();

					if (!isOpen) {
						$parent.addClass('open show');
						$menu.addClass('show').show();
					} else {
						$parent.removeClass('open show');
						$menu.removeClass('show').hide();
					}
				});

				// Close open action dropdowns when clicking anywhere outside of the dropdown container
				$(document).on('click', function(e) {
					var $target = $(e.target);
					if (!$target.closest('#example .btn-group, #reconcile .btn-group').length || $target.is('#example .dropdown-menu a, #reconcile .dropdown-menu a, #example .dropdown-menu a *, #reconcile .dropdown-menu a *')) {
						$('#example .btn-group, #reconcile .btn-group').removeClass('open show');
						$('#example .dropdown-menu, #reconcile .dropdown-menu').removeClass('show').hide();
					}
				});

				$("#datefrom").datepicker({
					changeMonth: true,
					changeYear: true,
					showButtonPanel: true,
					closeText: 'Clear',
					onClose: function(dateText, inst) {
						if ($(window.event.srcElement).hasClass('ui-datepicker-close')) {
							document.getElementById(this.id).value = '';
						}
					},
					dateFormat: 'mm/dd/yy'
				}).on("change", function() {
					$("#dateto").datepicker("option", "minDate", this.value);
				});
				$("#dateto").datepicker({
					changeMonth: true,
					changeYear: true,
					showButtonPanel: true,
					dateFormat: 'mm/dd/yy'
				}).on("change", function() {
					$("#datefrom").datepicker("option", "maxDate", this.value);
				});;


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
					dateFormat: 'mm/dd/yy'
				});



			});
		</script>
		<!-- start js include path -->
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery/jquery.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/popper/popper.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery-blockui/jquery.blockui.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/bootstrap/js/bootstrap.min.js"></script>	

		<!-- data tables -->
		<script src="/wp-content/themes/vds/assets/asset/plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/datatables/plugins/bootstrap/dataTables.bootstrap4.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/pages/table/table_data.js"></script>
		<!-- Common js -->
		 
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-slimScroll/1.3.8/jquery.slimscroll.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/app.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/layout.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/js/theme-color.js"></script>

	</body>

	</html>

<?php
} // close of the function

add_shortcode('vds_events_state_finance_coordinator', 'vds_events_state_finance_coordinator');