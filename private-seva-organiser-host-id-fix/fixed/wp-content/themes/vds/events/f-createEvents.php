<?php

require ABSPATH . '../razorpay.php';
// Creating a new shortcode to handle only private and samoohik events
// Database table remains same event types are handled seperately here
function vds_create_private_samoohik_events( $atts ) {

	global $wpdb;
    $atts = shortcode_atts(
      array(
      'rid' => get_query_var('rid'),
      ),
      $atts,
      'vds_create_private_samoohik_events'
	);
	$rid = intval($atts['rid']);
	$postid = get_query_var('transid');
  
	//check if the userid who has logged has the relevant role to create events
	$userid = get_current_user_id();
	if ($userid != null){
		//$user_info = get_userdata($userid );
		//echo  implode(', ', $user_info->roles);

		$tablename=$wpdb->prefix.'vds_users';
		$userdataExt = $wpdb->get_results ( "SELECT * FROM $tablename WHERE user_id = $userid",ARRAY_A );	
		foreach ( $userdataExt as $print )   {
			$usergkcode = $print['user_gkcode'];
			$userAshram = 	$print['user_ashram'];
			$userState = 	$print['user_state'];
			$userResponsibleAshrams = 	$print['user_responsible_ashrams'];
		}
		
		$user = wp_get_current_user();
		if ( in_array( 'vds_coordinator', (array) $user->roles ) || in_array( 'administrator', (array) $user->roles ) 
			|| in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles )  
			|| in_array( 'vds_ashram_coordinator', (array) $user->roles ) || in_array( 'nationalashramcoordinator', (array) $user->roles )  
		    || in_array( 'gnanakshetra_coordinator', (array) $user->roles ) || in_array( 'national_gnana_kshetra_coordinator', (array) $user->roles ) ) {
				
				if ( in_array( 'administrator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles ) ){					
					$gkashramcoordinatorSet = 1;
					$gkstatecoordinatorSet = 1;
					$gkcoordinatorSet = 1;
					echo "@ All";					
				}elseif ( in_array( 'nationalashramcoordinator', (array) $user->roles ) ){
					$gkashramcoordinatorSet = 1;
					$gkstatecoordinatorSet = 0;	
					$gkcoordinatorSet = 0;
					echo "@ All Ashram";
						$additionalAshrams = sanitize_text_field($print['user_responsible_ashrams']);
						if (!empty($additionalAshrams)){
							$additionalAshramsArray = explode(",", str_replace("'",'',$additionalAshrams));	
							foreach ( $additionalAshramsArray as $asAshVal )   {
								if ($asAshVal !== null){
									$ashramValues = $ashramValues ."'". $asAshVal . "',";
								}
							}
							$ashramValuesToSend  = str_replace(",'',",'',$ashramValues);			
						}
				}elseif ( in_array( 'vds_coordinator', (array) $user->roles ) || in_array( 'um_state-coordinator', (array) $user->roles ) ){
					$userAshram = 	$print['user_ashram'];
			        $userResponsibleAshrams = 	$print['user_responsible_ashrams'];
					
					echo "Assigned :  @ State -" . $userState;
					$gkstatecoordinatorSet = 1;	
					$gkcoordinatorSet = 0;
					
					if ($userAshram != null){
						$gkashramcoordinatorSet = 1;
						$gkstatecoordinatorSet = 0;
						echo " @ Ashram - " . $userAshram;
					}
					
					if ( ($userAshram != null) && ( in_array( 'um_state-coordinator', (array) $user->roles ) ) ) {
						$gkashramcoordinatorSet = 1;
						$gkstatecoordinatorSet = 1;
						echo "<br>Role : @ Dual Role : State and Ashram Coordinator";
					}
					
				}elseif ( in_array( 'gnanakshetra_coordinator', (array) $user->roles ) || in_array( 'national_gnana_kshetra_coordinator', (array) $user->roles ) ){
					$gkashramcoordinatorSet = 0;
					$gkstatecoordinatorSet = 0;	
					$gkcoordinatorSet = 1;
					echo "@ gnanakshetra";	
				}else{
					$gkashramcoordinatorSet = 0;
					$gkstatecoordinatorSet = 0;
					$gkcoordinatorSet = 0;
					echo "@ None";
				}				
		}else{
			echo ("No authorization for this role !");
			exit;
		}
	}else{
		// check if the organiser id that is sent via the transid is valid organiser id.
		if(!session_id()) {		
			session_start();			
		}
		$organiser_id = $_SESSION['host_id'];
	    $tablename=$wpdb->prefix.'vds_organiser';
		$sql=$wpdb->prepare("SELECT * from $tablename where id = %s" ,$organiser_id);																						
		$organiser = $wpdb->get_results($sql, ARRAY_A);
		if ($organiser == null){
				echo "<br><br><br>"; 
				echo '<div class="alert alert-info">';
					echo '<strong>Info! </strong> You are not authorized to create an event. Please contact Vaidic Dharma Sansthan Coordinator';
				echo '</div>';
			exit;
		}else{
			//echo ("Authorized !");
			//print_r ($organiser);
		}		
	}//close of else of user id null check
		
		

		
				
	if($postid != ""){
		$tablename=$wpdb->prefix.'vds_events_details';
		$contrib = $wpdb->get_results ( "SELECT * FROM $tablename WHERE id = $postid",ARRAY_A );
		// print_r ($contrib);
	}
    
if( ! wp_verify_nonce( $_POST['sevaamt'], 'sevaamt' ) ){
?>
 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script src="//ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
<script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
	
<!-- Form Style-10 from css file -->
<link href="/wp-content/themes/vds/css/vdsFormStyle10.css" rel="stylesheet">


	<?php 
	$goMaintenance = 0;
	if ($goMaintenance == 1){
	?>
		<div class="form-style-10">
			<h3> Maintenance is going on hence the event might not get created for some time.  <br> In case of any concerns please write to sysadmin@vaidicpujas.org </h3>
		</div>		
	<?php 
		//exit(); 
    } 
	?>

<div class="form-style-10">
<h1>Create a Seva Request<span>Place a request for a Seva by filling the relevant information.Once approved the Seva gets listed for registration</span></h1>

<form id='eseva' action=" " method="post" novalidate="novalidate" _lpchecked="1">
    <div class="section"><span><i style="font-size:14px" class="fa">&#xf041;</i></span>Seva At</div>				 
	
	<div class="inner-wrap">		
			
			<div class="row vds_row">
					<div class="col-md-5">						
						<input type="radio" name="eventat" id="atAshram" value="1" <?php echo $gkashramcoordinatorSet == 0 ? 'disabled' : ''; ?> > Ashram 
						<input type="radio" name="eventat" id="outsideAshram" value="0" <?php echo $gkstatecoordinatorSet == 0 ? 'disabled' : ''; ?> > Outside Ashram				
						<input type="radio" name="eventat" id="gnanaKshetra" value="2" <?php echo $gkcoordinatorSet == 0 ? 'disabled' : ''; ?> > Gnana Kshetra
					</div>				
					
					<div class="col-md-12" id="divatAshram">	
						<div class="row vds_row">
						  <div class="col-md-1 vds_label">Ashram</div>
						  <div class="col-md-3" >
							<select name="ashramName" id="ashramName" aria-hidden="true">
								  <option value=""></option>
								  <?php 
									/* $ashrams = $wpdb->get_results("Select * from {$wpdb->prefix}vds_ashrams order by ashram asc;", ARRAY_A);
									foreach ($ashrams as $ashram) {
										# for each ashram
										echo "<option value='".$ashram['ashram']."' data-city='".$ashram['city']."' data-state='".$ashram['state']."'>".$ashram['ashram']."</option>";
									} */
								  
								   
									if ( in_array( 'administrator', (array) $user->roles ) || in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles ) || in_array( 'NationalAshramCoordinator', (array) $user->roles )  ) {
										$ashrams = $wpdb->get_results("Select * from {$wpdb->prefix}vds_ashrams order by ashram asc;", ARRAY_A);
									}else{									
										$sql=$wpdb->prepare("SELECT * from wp_vds_ashrams where ashram = %s order by ashram" ,$userAshram);																						
										$ashrams = $wpdb->get_results($sql, ARRAY_A);	
									}
									foreach ($ashrams as $ashram) {	
										$selected = '';
										if($userAshram == $ashram['ashram']) $selected = 'selected=""';
										# for each gnanaKshetra
										echo "<option value='".$ashram['ashram']."' data-city='".$ashram['city']."' data-state='".$ashram['state']."'>".$ashram['ashram']."</option>";
										
									}
									?>
							</select>
						  </div>
						</div>				  
					</div>
		
					<div class="col-md-12" id="divaoutsideAshram">	
						<div class="row vds_row" >																
								<div class="col-md-1 vds_label" title="Select the State">State</div>
								<div class="col-md-3">
									<select name="eventstate" class="vds100" id="eventstate" aria-hidden="true">
										<option value=""></option>
											<?php 
												$state = $contrib['event_state'][0]; 
												$states = $wpdb->get_results("SELECT state from ".$wpdb->prefix."vds_states" ,ARRAY_N);
												foreach($states as $stateval) {
													$selected = '';
													if($state == $stateval[0]) $selected = 'selected=""';
														echo '<option value="'.$stateval[0].'"'.$selected.'>'.$stateval[0].'</option>';
												}
											?>
									</select>									
								</div>
								 
								<div class="col-md-1 vds_label" title="eventDistrictLabel">District </div>
								<div  class="col-md-3">
									<select name="eventDistrict" id="eventDistrict" aria-hidden="true">
									</select>
								</div>	
																
								<div class="col-md-1 vds_label" title="City">Locality Name</div>
								<div class="col-md-3" ><input class="vds100" type="text" name="eventcity" id="eventcity" value="<?php echo $contrib['eventcity'][0]; ?>"></div>	
	 
							</div>
					</div>
				
						
					<div class="col-md-12" id="divatgnanakshetra">						
						<div class="row vds_row">							 
						  <div class="col-md-2 vds_label">Gnana Kshetra</div>
						  <div class="col-md-7" >
							<select name="gnanaKshetraName" id="gnanaKshetraName" aria-hidden="true">
								  <option value=""></option>
								  <?php 								
									
									if ( in_array( 'administrator', (array) $user->roles ) || in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles ) || in_array( 'national_gnana_kshetra_coordinator', (array) $user->roles )  ) {
										$whatrole = "Administrator or National Gnanaskhetra Coordinator";
										$gnanaKshetras = $wpdb->get_results("Select * from {$wpdb->prefix}vds_gnanakshetra order by state asc;", ARRAY_A);
									}elseif ( in_array( 'gnanakshetra_coordinator', (array) $user->roles )){									
										$whatrole = "Gnanaskhetra coordinator";
										$sql=$wpdb->prepare("SELECT * from wp_vds_gnanakshetra where gkcode = %s order by city" ,$usergkcode);																						
										$gnanaKshetras = $wpdb->get_results($sql, ARRAY_A);	
									}
									foreach ($gnanaKshetras as $gnanaKshetra) {	
										$selected = '';
										//if($usergkcode == $gnanaKshetra['gkcode']) $selected = 'selected=""';
										# for each gnanaKshetra
										echo "<option value='".$gnanaKshetra['gkcode']."' data-city='".$gnanaKshetra['city']."' data-state='".$gnanaKshetra['state']."'" . $selected .">".$gnanaKshetra['gkcode'] ."::" . $gnanaKshetra['locality'] . " : " . $gnanaKshetra['gnanakshetra']. " - " .$gnanaKshetra['state'] ."</option>";
									}

								  ?>
							</select>
							<?php echo "GK Role : " . $whatrole; ?>
						  </div>						  
						</div>				  
					</div>
					
				</div>		
		</div>
	
		
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf15d;</i></span>Seva Type</div>				 
	<div class="inner-wrap">
		<div class="row">  			
					<div class="col-md-1 vds_label" title="sevaType">Type </div>
					<div class="col-md-3" >
						<select name="sevaType" id="sevaType" aria-hidden="true">
						  <option value=""></option>
						  <option value="samoohik">Samoohik</option>
						  <option value="private">Private</option>
						</select>
					</div>	
					
					<div class="col-md-1 vds_label" title="sevaTypeCategory">Category  </div>
					<!--<div class="col-md-3" >
						<select name="purpose" id="purpose" aria-hidden="true">
						   <?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva order by `purpose` ASC;",ARRAY_A);
							  echo '<option value=""></option>';
							  foreach($categories as $category) {
								$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
								echo '<option value="'.$category['purpose'].'" '.$selected.'>'.$category['purpose'].'</option>';
							  } 
						   ?>
						</select>
					 </div>-->
					 <div class="col-md-3" >
						<select name="purpose" id="purpose" aria-hidden="true">
						  <?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva where `type` = '".$contrib['sevaType'][0]."' AND enabled='1' order by `sub_purpose` DESC;",ARRAY_A);
							  echo '<option value=""></option>';
							  foreach($categories as $category) {
								$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
								echo '<option value="'.$category['purpose'].'" '.$selected.'>'.$category['purpose'].'</option>';
							  } ?>
						</select>
					 </div>					
					
					<div class="col-md-1 vds_label" title="sevaTypePurpose">Seva </div>
					<div  class="d-flex flex-column col-md-3">
						<select name="sub_purpose" id="sub_purpose" aria-hidden="true">
						  <?php 
							  $categories = $wpdb->get_results("SELECT DISTINCT `id`,`sub_purpose` FROM {$wpdb->prefix}vds_seva where `purpose` = '".$contrib['purpose'][0]."' AND enabled='1' order by `sub_purpose` ASC;",ARRAY_A);
							  foreach($categories as $category) {
								$selected = ($category['id'] == $contrib['sevaid'][0]) ? 'selected' : ''; 
								echo '<option value="'.$category['id'].'" '.$selected.' >'.$category['sub_purpose'].'</option>';
							  } 
						  ?>
						</select>
						<div class="mt-2" id="canvaTemplate"></div>
					</div>	
					 
		</div>
		<div class="row" id="divgstwarning" style="display:none"> 		
				<div class="alert alert-warning">
					<strong>Warning!</strong> This is to indicate that this is a GST taxes are applicable for this event. If you are using customized amount then provide the amount which is <strong>INCLUSIVE OF GST</strong>. System shall calculate and provide the tax amounts accordingly.
				</div>
        </div>			
    </div>
	
	<!----------------------- get the sankalpa details -------------->
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf298;</i></span>Sankalpa Details</div>
    <div class="inner-wrap">			
			<div id="divStandardSankalpaHolder">
				<input type="radio" name="addSankalpa" id="standardSankalpa" value="0"> Use the standard sankalpa structure 
			</div>				
				
				<!-- Divider that holds the standard sankalpa related fields -->
				<div class="row vds_row" id="divStandardSankalpa">									  
					  <div class="col-md-1 vds_label" title="Description">Description</div>
					  <div class="col-md-5" ><input  type="text" class="vds100"   name="defSankalpaDesc"  id="defSankalpaDesc" readonly> </div>
					  
					  <div class="col-md-1" title="Amount in Rs">Amount</div>
					  <div class="col-md-2" > 
						<input  type="text" class="vds100"   name="Amount"  readonly id="Amount" value="<?php echo intval($contrib['amount'][0])/100; ?>" > 
					  </div>
					  
					  <div class="col-md-1 vds_label" title="Select an option">Total Pass </div>
					  <div class="col-md-2">
						<input  type="text" class="vds100"   name="defPass" readonly id="defPass" value="<?php echo "1"; ?>" >
					  </div>	
				</div>

			<div id="divCustomizedSankalpaHolder">
				<input type="radio" name="addSankalpa" id="customizedSankalpa" value="1"> Use the customized sankalpa structure
			</div>
				<!-- Divider that holds the customized sankalpa related fields -->
				<div id="divCustomizedSankalpa">
					<table align='center' cellspacing=2 cellpadding=5 id="data_table" border=1>
					<tr>
					<th>Description</th>
					<th>Amount</th>
					<th>Pass</th>
					</tr>
					
					<tr>
					<td><input type="text" id="new_name"></td>
					<td><input type="text" id="new_country"></td>
					<td><input type="text" id="new_age"></td>
					<td><input type="button" class="add" onclick="add_row();" value="Add Row"></td>
					</tr>

					</table>
				</div>
			
			<!-- Divider that holds the customized sankalpa related fields -->
			<div id="divSpecialSankalpa">
				<input type="radio" name="addSankalpa" id="specialSankalpa" value="2"> <?php echo $contrib['sub_purpose'][0]; ?> Sankalpa Structure
					<div class="row"> 
						<div class="col-md-3 vds_label" title="outsideLocality">Locality (City/Town/Village)</div>
						<div class="col-md-3" >
								<select name="outsideLocality" id="outsideLocality" aria-hidden="true">
								  <option value=""></option>
								  <option value="city">City</option>
								  <option value="town">Town</option>
								  <option value="village">Village</option>
								</select>
						</div>					
					</div>							
					<table id="specialSankalpaTable" border="1" style="width: 100%">
						<tr>
							 <th>Type</th>
							 <th>Locality</th>
							 <th>Description</th>
							 <th>Amount</th>										
							 <th>Entry</th>					
							 <th>Prasadam </th>					
						</tr>	
						
						 <?php
							global $wpdb;
							$tablename=$wpdb->prefix.'vds_seva_special';										
							$result = $wpdb->get_results ( "SELECT * FROM $tablename where sub_purpose = 'Shravan Rudra Puja' and enabled = 1;",ARRAY_A );
							foreach ( $result as $print )   {
							  echo '<tr>';									
							  echo '<td>' . $print['type'] .'</td>';
							  echo '<td>' . $print['locality'] .'</td>';
							  echo '<td>' . $print['sankalpa_description'] .'</td>';
							  echo '<td>' . 'Rs.' . $print['amount']  .'</td>';
							  echo '<td>' . $print['passfor']  .'</td>';		  
							  echo '<td>' . $print['prasadam'] .'</td>';
							  echo '</tr>';	 		
							}//close of the foreach loop   
						?>							
					</table>							  
			</div>

			<?php
			if ( in_array( 'administrator', (array) $user->roles ) || in_array( 'um_state-coordinator', (array) $user->roles ) 
			  || in_array( 'national_coordinator', (array) $user->roles )  ) {
			?>
					<div id="divFreeEventNoSankalpaHolder">
						<input type="radio" name="addSankalpa" id="noSankalpa" value="3"> Free Event with Optional Donation
					</div>
					<!-- Divider that holds the No sankalpa related fields -->
					<div id="divFreeEventNoSankalpa">
						<p>
							Free event with optional donations as per the person's choice. <br> It has to be used 
							only upon the approval of Trustees/National Coordinator/Ashram Admintrator/Department HOD.
						</p>
					</div>	
			<?php
				}
			?>				
    </div>
	<!-------------------Sankalpa details end ---------->
		
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf1ea;</i></span>Seva Details</div>
    <div class="inner-wrap">
		<div class="row">		
			
					<div id="datefromlabel" class="col-md-1 vds_label" title="datefrom">Start Date</div>
					<div class="col-md-2" >
						<input type="text"  class="vds100" name='datefrom' id='datefrom' value='<?php /*echo $contrib['datefrom'][0];*/echo date('m/d/Y',strtotime("+3 days")); ?>'>
					</div>
				 
					<div id="datetolabel" class="col-md-1 vds_label" title="dateto">End Date</div>
					<div class="col-md-2" >
						<input type="text"  class="vds100" name='dateto' id='dateto' value='<?php /*echo $contrib['dateto'][0];*/echo date('m/d/Y',strtotime("+3 days")); ?>'>
					</div>		
			
					
					<div class="col-md-1 vds_label" title="startTime">Start Time</div>
					 <div class="col-md-2" >
						<input type="text" name="startTime" id="startTime" class="from-control" value="07:00 AM">
					 </div>
					
					<div class="col-md-1 vds_label" title="endTime">End Time</div>
					<div class="col-md-2" >
						<input type="text" name="endTime" id="endTime" class="from-control" value="09:00 AM">
					</div>
			   			 			 
					<div class="col-md-1 vds_label">Seva Name</div>
					<div class="col-md-11"><input type="text" name="eventname"  id="eventname" placeholder="Name that everyone can understand or relate it" value="<?php echo $contrib['event_name'][0]; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
				
					<div class="col-md-1 vds_label">Description</div>
					<div class="col-md-11"><textarea rows="5" cols="30" name="eventdesc"  id="eventdesc" placeholder="Enter a short description about this seva/event.You can also provide information about the significance of this seva or a short information about the Swamiji or Sadhviji who is performing or additional support numbers or any other information related to the Seva/Event"></textarea></div>
				
					<div class="col-md-1 vds_label" title="Place">Venue</div>
					<div class="col-md-3" >
						<input type="text"  class="vds100" name='eventvenue' id='eventvenue' placeholder="Venue name" value='<?php echo $contrib['sevaplace'][0]; ?>'>
					</div>					  

					<div class="col-md-1 vds_label" title="Pin Code">Pin Code</div>
					<div class="col-md-3" >
						<input type="text" class="vds100" name="eventpincode" id="eventpincode" placeholder="6-digit Pin Code" maxlength="6" value="<?php echo $contrib['event_pincode'][0]; ?>">
					</div>
		</div>
		<div class="row">				  
					 <div class="col-md-1 vds_label">Notes </div>
					 <div class="col-md-11"><textarea rows="5" cols="30" name="eventSpecialNotes"  id="eventSpecialNotes" placeholder="All the information that is provided here will be only shown on event details. The Youtube/Facebook links(if open to all) or details about Customized Sankalpa or additional support/helpline number or any other important information that has to be sent provided as information to all participants can be provided here."></textarea></div>
					  
					 <div class="col-md-3" >
						<input type="hidden"  class="vds100" name='eventid' id='eventid' value='<?php echo $contrib['eventID'][0]; ?>'>
					 </div>				  
		</div>
		<div class="row">				  
					 <div class="col-md-1 vds_label">Notes to Receipt email </div>
					 <div class="col-md-11"><textarea rows="5" cols="30" name="notes_to_email"  id="notes_to_email" placeholder="The receipt email sent after successful payment can include links (YouTube/Facebook/Zoom/WhatsApp), Sankalpa details, support contacts, or other key information meant only for registered paid participants."></textarea></div>
		</div> 	
		
    </div>

<!------------------------Mode of Participation ----------------------------------->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2b9;</i></span>Mode of Participation</div>
    <div class="inner-wrap">		  
		 
				<div class="row" id="attendCourierDiv">	
					 <div class="col-md-1 vds_label" title="Select an option" id="attendingoptionlabel">Attending Option?</div>
						<div class="col-md-3">
							<select name="attendingoption" class="vds100" id="attendingoption" aria-hidden="true">
							  <option value= 1>Yes : Provide this option during registration</option>
							  <option value= 0>No : Donot provide this option during registration</option>
							</select>
							<?php echo '<i class="fa fa-info-circle"></i> <i>Option for participants to select if they are attending in person or not</i>'; ?>
						</div>
		  
					<div class="col-md-3 vds_label" title="Select an option" id="courierPrasadamlabel">Show Courier Prasadam?</div>
						<div class="col-md-3">
							<select name="courierPrasadam" class="vds100" id="courierPrasadam" aria-hidden="true">
							  <option value=0>No : Donot provide this option during registration</option>
							  <option value=1>Yes : Provide this option during registration</option>
							</select>
							  <?php echo '<i class="fa fa-info-circle"></i> <i>Option for participants to select the mode of prasadam collection</i>'; ?>
						</div>
				</div> 
				
				<div class="row">	
					<div class="col-md-1 vds_label" title="Select an option" id="sankalpaModelabel">Sankalpa Mode*</div>
					<div class="col-md-3">
						<select name="sankalpaMode" class="vds100" id="sankalpaMode" aria-hidden="true">
						  <option value="">--Select Mode--</option>
						  <option value="In Person">In Person</option>
						  <option value="Online">Online</option>
						  <option value="In Person and On Behalf">In Person and On Behalf</option>
						  <option value="In Person and Live">In Person and Live</option>
						  <option value="In Person and Online">In Person and Online</option>
						  <option value="No Sankalpa">No Sankalpa</option>
						</select>
					</div>
				</div>
				
				<div class="row">				
					 <div class="col-md-1 vds_label">Instructions </div>
					 <div class="col-md-11">
						<textarea readonly rows="3" cols="30" name="sankalpaModeNotes"  id="sankalpaModeNotes" placeholder="How Sankalpa is planned? Online or Can people attend offline or If someone is not attending in person then how is sankalpa taken for them? Does Panditji taken sankalpa or he guides and shown live??The Sankalpa Mode provides all those options. Based upon Sankalpa Mode Selected the instructions are shown in the Event Details page of that Event."></textarea>
						<?php echo '<i class="fa fa-info-circle"></i><i> The above instructions are shown in the Seva Details page of that Event</i>'; ?>
					 </div>					 
				</div> 								
    </div>		
<!------------------------Frequency of Events----------------------------------->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2b9;</i></span>Seva : Recurrance Frequency Details</div>
    <div class="inner-wrap">
		  
		  <div>
			  <div class="row">	
					<div class="col-md-1 vds_label" title="Select an option">Recurrance Frequency?</div>
			
					<div class="col-md-3">
						<select name="repeat_frequency" class="vds100" id="repeat_frequency" aria-hidden="true">
						  <option value="nonRecurring">Non-Recurring</option>
						  <option value="daily">Daily</option>
						  <!--<option value="specificDays">Specific Days</option> -->
						</select>
					</div>
					
					<div class="col-md-3 vds_label" title="Select an option">Stop online payments before?</div>
			
					<div class="col-md-3">
						<select name="register_stops_before" class="vds100" id="register_stops_before" aria-hidden="true">
						  <option value=""></option>
						  <option value="5">5 Minutes</option>
						  <option value="15">15 Minutes</option>
						  <option value="30">30 Minutes</option>
						  <option value="45">45 Minutes</option>
						  <option value="60">1 Hour</option>
						  <option value="120">2 Hours</option>
						  <option value="180">3 Hours</option>
						</select>
					</div>
				</div> 
			</div>			
		
		<div class="row" id ="divDays">	

		</div>	
    </div>	
	
<!-- Capturing host details-->	
		<div id="hostDetails" class="section"><span><i style="font-size:14px" class="fa">&#xf2c3;</i></span>Host Details : Private Puja </div>
		<div id="hostDetailsWrap" class="inner-wrap">
		
			<div class="row">	
					  <div class="col-md-1 vds_label" title="(required - receipt will be sent to this email)" >Email</div>
					  <div class="col-md-3" ><input class="vds100" type="email" maxlength="50" name="email" id="email" title="(required - receipt will be sent to this email)" value="<?php echo $contrib['email'][0]; ?>"></div>
				
					<div class="col-md-1 vds_label" title="hostid" hidden>ID</div>
					<div class="col-md-3" ><input class="vds100" type="text" readonly name="hostid" id="hostid" hidden value="<?php echo $contrib['hostid'][0]; ?>"></div>
			</div>
			<div class="row">				
		
					  <div class="col-md-1 vds_label">Full Name</div>
					  <div class="col-md-3"><input type="text" maxlength="30" name="fullname"  id="fullname" value="<?php echo $contrib['fullname'][0]; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
										
			  		  <div class="col-md-1 vds_label" title="(required - acknowledgement will be sent to this sms)">Mobile</div>
					  <div class="col-md-3"><input title="(required - acknowledgement will be sent to this sms)" class="vds100"   type="text" name="mobile" id="mobile" value="<?php echo $contrib['mobile'][0]; ?>"></div>
			</div>	
			<div class="row">
				  <div class="col-md-1 vds_label">Address</div>
				  <div class="col-md-11"><input class="vds100" type="text" maxlength="100" name="address" id="address" value="<?php echo $contrib['address'][0]; ?>"></div>
			</div>
			<div class="row">					
				  <div class="col-md-1 vds_label" title="City">City</div>
				  <div class="col-md-3" ><input class="vds100" type="text" name="city" maxlength="30" id="city" value="<?php echo $contrib['city'][0]; ?>"></div>
				  
				  <div class="col-md-1 vds_label" title="Select the State">State</div>
				  <div class="col-md-3">
					<select name="state" class="vds100" id="state" aria-hidden="true">
					  <option value=""></option>
					  <option value="Andaman and Nicobar Islands" <?php echo $contrib['state'][0] == 'Andaman and Nicobar Islands' ? 'selected' : ''; ?>>Andaman and Nicobar Islands</option>
					  <option value="Andhra Pradesh" <?php echo $contrib['state'][0] == 'Andhra Pradesh' ? 'selected' : ''; ?>>Andhra Pradesh</option>
					  <option value="Arunachal Pradesh" <?php echo $contrib['state'][0] == 'Arunachal Pradesh' ? 'selected' : ''; ?>>Arunachal Pradesh</option>
					  <option value="Assam" <?php echo $contrib['state'][0] == 'Assam' ? 'selected' : ''; ?>>Assam</option>
					  <option value="Bihar" <?php echo $contrib['state'][0] == 'Bihar' ? 'selected' : ''; ?>>Bihar</option>
					  <option value="Chandigarh" <?php echo $contrib['state'][0] == 'Chandigarh' ? 'selected' : ''; ?>>Chandigarh</option>
					  <option value="Chhattisgarh" <?php echo $contrib['state'][0] == 'Chhattisgarh' ? 'selected' : ''; ?>>Chhattisgarh</option>
					  <option value="Dadra and Nagar Haveli" <?php echo $contrib['state'][0] == 'Dadra and Nagar Haveli' ? 'selected' : ''; ?>>Dadra and Nagar Haveli</option>
					  <option value="Daman and Diu" <?php echo $contrib['state'][0] == 'Daman and Diu' ? 'selected' : ''; ?>>Daman and Diu</option>
					  <option value="Delhi" <?php echo $contrib['state'][0] == 'Delhi' ? 'selected' : ''; ?>>Delhi</option>
					  <option value="Goa" <?php echo $contrib['state'][0] == 'Goa' ? 'selected' : ''; ?>>Goa</option>
					  <option value="Gujarat" <?php echo $contrib['state'][0] == 'Gujarat' ? 'selected' : ''; ?>>Gujarat</option>
					  <option value="Haryana" <?php echo $contrib['state'][0] == 'Haryana' ? 'selected' : ''; ?>>Haryana</option>
					  <option value="Himachal Pradesh" <?php echo $contrib['state'][0] == 'Himachal Pradesh' ? 'selected' : ''; ?>>Himachal Pradesh</option>
					  <option value="Jammu and Kashmir" <?php echo $contrib['state'][0] == 'Jammu and Kashmir' ? 'selected' : ''; ?>>Jammu and Kashmir</option>
					  <option value="Jharkhand" <?php echo $contrib['state'][0] == 'Jharkhand' ? 'selected' : ''; ?>>Jharkhand</option>
					  <option value="Karnataka"  <?php echo $contrib['state'][0] == 'Karnataka' ? 'selected' : ''; ?>>Karnataka</option>
					  <option value="Kerala" <?php echo $contrib['state'][0] == 'Kerala' ? 'selected' : ''; ?>>Kerala</option>
					  <option value="Lakshadweep" <?php echo $contrib['state'][0] == 'Lakshadweep' ? 'selected' : ''; ?>>Lakshadweep</option>
					  <option value="Madhya Pradesh" <?php echo $contrib['state'][0] == 'Madhya Pradesh' ? 'selected' : ''; ?>>Madhya Pradesh</option>
					  <option value="Maharashtra" <?php echo $contrib['state'][0] == 'Maharashtra' ? 'selected' : ''; ?>>Maharashtra</option>
					  <option value="Manipur" <?php echo $contrib['state'][0] == 'Manipur' ? 'selected' : ''; ?>>Manipur</option>
					  <option value="Meghalaya" <?php echo $contrib['state'][0] == 'Meghalaya' ? 'selected' : ''; ?>>Meghalaya</option>
					  <option value="Mizoram" <?php echo $contrib['state'][0] == 'Mizoram' ? 'selected' : ''; ?>>Mizoram</option>
					  <option value="Nagaland" <?php echo $contrib['state'][0] == 'Nagaland' ? 'selected' : ''; ?>>Nagaland</option>
					  <option value="Odisha" <?php echo $contrib['state'][0] == 'Odisha' ? 'selected' : ''; ?>>Odisha</option>
					  <option value="Puducherry" <?php echo $contrib['state'][0] == 'Puducherry' ? 'selected' : ''; ?>>Puducherry</option>
					  <option value="Punjab" <?php echo $contrib['state'][0] == 'Punjab' ? 'selected' : ''; ?>>Punjab</option>
					  <option value="Rajasthan" <?php echo $contrib['state'][0] == 'Rajasthan' ? 'selected' : ''; ?>>Rajasthan</option>
					  <option value="Sikkim" <?php echo $contrib['state'][0] == 'Sikkim' ? 'selected' : ''; ?>>Sikkim</option>
					  <option value="Tamil Nadu" <?php echo $contrib['state'][0] == 'Tamil Nadu' ? 'selected' : ''; ?>>Tamil Nadu</option>
					  <option value="Telangana" <?php echo $contrib['state'][0] == 'Telangana' ? 'selected' : ''; ?>>Telangana</option>
					  <option value="Tripura" <?php echo $contrib['state'][0] == 'Tripura' ? 'selected' : ''; ?>>Tripura</option>
					  <option value="Uttar Pradesh" <?php echo $contrib['state'][0] == 'Uttar Pradesh' ? 'selected' : ''; ?>>Uttar Pradesh</option>
					  <option value="Uttarakhand" <?php echo $contrib['state'][0] == 'Uttarakhand' ? 'selected' : ''; ?>>Uttarakhand</option>
					  <option value="West Bengal" <?php echo $contrib['state'][0] == 'West Bengal' ? 'selected' : ''; ?>>West Bengal</option>
					</select>
				  </div>
					  
				  <div class="col-md-1 vds_label" title="Pin Code">Pin Code</div>
				  <div class="col-md-3"><input  type="text" class="vds100"   name="pincode" maxlength="10" id="pincode" value="<?php echo $contrib['pincode'][0]; ?>"></div>
			</div>
				<div class="row">		  
					  <div class="col-md-1 vds_label" title="Host Occupation">Occupation</div>
					  <div class="col-md-3"><input  type="text" class="vds100"   name="hostOccupation" id="hostOccupation" maxlength="30" value="<?php echo $contrib['hostOccupation'][0]; ?>"></div>
								  
					  
					  <div class="col-md-1 vds_label" title="Aol Teacher Code">Teacher Code</div>
					  <div class="col-md-3"><input  type="text" class="vds100"   name="aolTeacherCode" id="aolTeacherCode" maxlength="10" value="<?php echo $contrib['aolTeacherCode'][0]; ?>"></div>
			  				
				</div>
		</div>  	
	
		
	
<!-- ----------------------Divider that get organiser details-->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2bc;</i></span>Organiser Details</div>
    <div class="inner-wrap">
		<div class="row">	
				<div class="col-md-1 vds_label" title="email">eMail</div>
				<div class="col-md-3" ><input class="vds100" type="text" maxlength="40" name="organiseremail" id="organiseremail" value="<?php echo $organiser[0]['email']; ?>"></div>
				
				<div class="col-md-1 vds_label" title="organiserid" hidden >ID</div>
				<div class="col-md-3" ><input class="vds100" type="text" readonly name="organiserid" id="organiserid" hidden value="<?php echo $organiser[0]['id']; ?>"></div>
		</div>
		
		<div class="row">				
				  <div class="col-md-1 vds_label">Name</div>
				  <div class="col-md-3"><input type="text" name="organisername"  maxlength="30" id="organisername" value="<?php echo $organiser[0]['name']; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
					 
				  <div class="col-md-1 vds_label" title="(required - acknowledgement will be sent to this sms)">Mobile</div>
				  <div class="col-md-3"><input title="(required - acknowledgement will be sent to this sms)" class="vds100"   maxlength="10"  type="text" name="organisermobile" id="organisermobile" value="<?php echo $organiser[0]['mobile']; ?>"></div>
	
		</div>
		<div class="row">	
				  <div class="col-md-1 vds_label" title="District">District</div>
				  <div class="col-md-3" ><input class="vds100"    type="text" maxlength="30" name="organiserdistrict" id="organiserdistrict" value="<?php echo $organiser[0]['district']; ?>"></div>
			
				  <div class="col-md-1 vds_label" title="City">City</div>
				  <div class="col-md-3" ><input class="vds100"    type="text" name="organisercity" maxlength="30" id="organisercity" value="<?php echo $organiser[0]['city']; ?>"></div>
				  
				  <div class="col-md-1 vds_label" title="Select the State">State</div>
				  <div class="col-md-3">
					<select name="organiserstate" class="vds100" id="organiserstate" aria-hidden="true">
					  <option value=""></option>
					  <option value="Andaman and Nicobar Islands" <?php echo $organiser[0]['state'] == 'Andaman and Nicobar Islands' ? 'selected' : ''; ?>>Andaman and Nicobar Islands</option>
					  <option value="Andhra Pradesh" <?php echo $organiser[0]['state'] == 'Andhra Pradesh' ? 'selected' : ''; ?>>Andhra Pradesh</option>
					  <option value="Arunachal Pradesh" <?php echo $organiser[0]['state'] == 'Arunachal Pradesh' ? 'selected' : ''; ?>>Arunachal Pradesh</option>
					  <option value="Assam" <?php echo $organiser[0]['state'] == 'Assam' ? 'selected' : ''; ?>>Assam</option>
					  <option value="Bihar" <?php echo $organiser[0]['state'] == 'Bihar' ? 'selected' : ''; ?>>Bihar</option>
					  <option value="Chandigarh" <?php echo $organiser[0]['state'] == 'Chandigarh' ? 'selected' : ''; ?>>Chandigarh</option>
					  <option value="Chhattisgarh" <?php echo $organiser[0]['state'] == 'Chhattisgarh' ? 'selected' : ''; ?>>Chhattisgarh</option>
					  <option value="Dadra and Nagar Haveli" <?php echo $organiser[0]['state'] == 'Dadra and Nagar Haveli' ? 'selected' : ''; ?>>Dadra and Nagar Haveli</option>
					  <option value="Daman and Diu" <?php echo $organiser[0]['state'] == 'Daman and Diu' ? 'selected' : ''; ?>>Daman and Diu</option>
					  <option value="Delhi" <?php echo $organiser[0]['state'] == 'Delhi' ? 'selected' : ''; ?>>Delhi</option>
					  <option value="Goa" <?php echo $organiser[0]['state'] == 'Goa' ? 'selected' : ''; ?>>Goa</option>
					  <option value="Gujarat" <?php echo $organiser[0]['state'] == 'Gujarat' ? 'selected' : ''; ?>>Gujarat</option>
					  <option value="Haryana" <?php echo $organiser[0]['state'] == 'Haryana' ? 'selected' : ''; ?>>Haryana</option>
					  <option value="Himachal Pradesh" <?php echo $organiser[0]['state'] == 'Himachal Pradesh' ? 'selected' : ''; ?>>Himachal Pradesh</option>
					  <option value="Jammu and Kashmir" <?php echo $organiser[0]['state'] == 'Jammu and Kashmir' ? 'selected' : ''; ?>>Jammu and Kashmir</option>
					  <option value="Jharkhand" <?php echo $organiser[0]['state'] == 'Jharkhand' ? 'selected' : ''; ?>>Jharkhand</option>
					  <option value="Karnataka"  <?php echo $organiser[0]['state'] == 'Karnataka' ? 'selected' : ''; ?>>Karnataka</option>
					  <option value="Kerala" <?php echo $organiser[0]['state'] == 'Kerala' ? 'selected' : ''; ?>>Kerala</option>
					  <option value="Lakshadweep" <?php echo $organiser[0]['state'] == 'Lakshadweep' ? 'selected' : ''; ?>>Lakshadweep</option>
					  <option value="Madhya Pradesh" <?php echo $organiser[0]['state'] == 'Madhya Pradesh' ? 'selected' : ''; ?>>Madhya Pradesh</option>
					  <option value="Maharashtra" <?php echo $organiser[0]['state'] == 'Maharashtra' ? 'selected' : ''; ?>>Maharashtra</option>
					  <option value="Manipur" <?php echo $organiser[0]['state'] == 'Manipur' ? 'selected' : ''; ?>>Manipur</option>
					  <option value="Meghalaya" <?php echo $organiser[0]['state'] == 'Meghalaya' ? 'selected' : ''; ?>>Meghalaya</option>
					  <option value="Mizoram" <?php echo $contrib['state'][0] == 'Mizoram' ? 'selected' : ''; ?>>Mizoram</option>
					  <option value="Nagaland" <?php echo $organiser[0]['state'] == 'Nagaland' ? 'selected' : ''; ?>>Nagaland</option>
					  <option value="Odisha" <?php echo $organiser[0]['state'] == 'Odisha' ? 'selected' : ''; ?>>Odisha</option>
					  <option value="Puducherry" <?php echo $organiser[0]['state'] == 'Puducherry' ? 'selected' : ''; ?>>Puducherry</option>
					  <option value="Punjab" <?php echo $organiser[0]['state'] == 'Punjab' ? 'selected' : ''; ?>>Punjab</option>
					  <option value="Rajasthan" <?php echo $organiser[0]['state'] == 'Rajasthan' ? 'selected' : ''; ?>>Rajasthan</option>
					  <option value="Sikkim" <?php echo $organiser[0]['state'] == 'Sikkim' ? 'selected' : ''; ?>>Sikkim</option>
					  <option value="Tamil Nadu" <?php echo $organiser[0]['state'] == 'Tamil Nadu' ? 'selected' : ''; ?>>Tamil Nadu</option>
					  <option value="Telangana" <?php echo $organiser[0]['state'] == 'Telangana' ? 'selected' : ''; ?>>Telangana</option>
					  <option value="Tripura" <?php echo $organiser[0]['state'] == 'Tripura' ? 'selected' : ''; ?>>Tripura</option>
					  <option value="Uttar Pradesh" <?php echo $organiser[0]['state'] == 'Uttar Pradesh' ? 'selected' : ''; ?>>Uttar Pradesh</option>
					  <option value="Uttarakhand" <?php echo $organiser[0]['state'] == 'Uttarakhand' ? 'selected' : ''; ?>>Uttarakhand</option>
					  <option value="West Bengal" <?php echo $organiser[0]['state'] == 'West Bengal' ? 'selected' : ''; ?>>West Bengal</option>
					</select>

				  </div>
		</div>
		<div class="row">
					<div class="col-md-1 vds_label" title="organiserRole">Role</div>
					<div class="col-md-3">			  
						<select name="organiserRole" id="organiserRole" aria-hidden="true">
						  <option value=""></option>
						  <option value="Volunteer" <?php echo $organiser[0]['role'] == 'Volunteer' ? 'selected' : ''; ?>>Volunteer</option>
						  <option value="Teacher" <?php echo $organiser[0]['role'] == 'Teacher' ? 'selected' : ''; ?>>Teacher</option>
						</select>
					</div>
						
				  <div class="col-md-1 vds_label">Teacher Code</div>
				  <div class="col-md-3"><input type="text" name="organiserTeacherCode" maxlength="10" id="organiserTeacherCode" value="<?php echo $organiser[0]['aol_teachercode']; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
		</div>
	</div>
	
<!------------------------Divider to get GnanaKshetra Coordinator details----------------------------------->	
	<?php //if ($gkcoordinatorSet == 1){ ?>
	<div id="gnanaKshetraCoordinatorWrap">
		<div class="section"><span><i style="font-size:14px" class="fa">&#xf2ba;</i></span>Gnana Kshetra Coordinator Details</div>
		<div class="inner-wrap">
			<div class="row">					
					 
					<div class="col-md-1 vds_label" title="gkcoordinatorNameLabel">Gnana Kshetra Coordinator </div>
						<div  class="col-md-3">
							<select name="gkcoordinatorName" id="gkcoordinatorName" aria-hidden="true">
							</select>
						</div>	
							
					<div class="col-md-1 vds_label">eMail</div>
					<div class="col-md-3"><input type="text" class="asd" readonly id="gkcoordinatorEmail" value="<?php echo $contrib['coordinatorEmail'][0]; ?>" aria-required="true" aria-invalid="false"></div>
							  
					<div class="col-md-1 vds_label">Mobile</div>
					<div class="col-md-3"><input type="text" class="asd" readonly id="gkcoordinatorMobile" value="<?php echo $contrib['coordinatorMobile'][0]; ?>" aria-required="true" aria-invalid="false"></div>
			</div>	
		</div>	
	</div>
	<?php // } ?>
<!-- ----------------------Divider that get Coordinator details----------------------------------->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2ba;</i></span>VDS Coordinator Details</div>
    <div class="inner-wrap">
		<div class="row">					
				 
				 <div class="col-md-1 vds_label" title="coordinatorNameLabel">Coordinator </div>
					  <div  class="col-md-3">
						<select name="coordinatorName" id="coordinatorName" aria-hidden="true">
						</select>
					  </div>	
					  
				
				 <div class="col-md-1 vds_label">eMail</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="coordinatorEmail" value="<?php echo $contrib['coordinatorEmail'][0]; ?>" aria-required="true" aria-invalid="false"></div>
				
					  
				 <div class="col-md-1 vds_label">Mobile</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="coordinatorMobile" value="<?php echo $contrib['coordinatorMobile'][0]; ?>" aria-required="true" aria-invalid="false"></div>
				
		</div>	

    </div>		
	
<!-- ----------------------Divider that get Cashier details----------------------------------->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2b9;</i></span>Cashier Details</div>
    <div class="inner-wrap">
		  
		<div>
			 <div class="row">	
				<div class="col-md-4 vds_label" title="Select an option">Who takes care of Offline Payments (i.e Cash,Card,Cheque,DD)?</div>
		
				<div class="col-md-3">
					<select name="organiserCollectCash" class="vds100" id="organiserCollectCash" aria-hidden="true">
					  <option value="Yes">Organiser</option>
					  <option value="No">Allocate Cashier</option>
					</select>
				</div>
			</div> 
		</div>	
		
		<div class="row" id ="divCashier">	
				<div class="col-md-1 vds_label" title="cashierIDLabel">Cashier</div>
				<div  class="col-md-3">
					<select name="cashierID" id="cashierID" aria-hidden="true">
					</select>
					<input id="cashierName" type = "hidden" name="cashierName" value = "" />	
				</div>	
				 
				<div class="col-md-1 vds_label">eMail</div>
				<div class="col-md-3"><input type="text" class="asd" readonly id="cashierEmail" name="cashierEmail" value="<?php echo $contrib['coordinatorEmail'][0]; ?>" ></div>
					  
				<div class="col-md-1 vds_label">Mobile</div>
				<div class="col-md-3"><input type="text" class="asd" readonly id="cashierMobile" name="cashierMobile" value="<?php echo $contrib['coordinatorMobile'][0]; ?>" ></div>
				
		</div>	
    </div>		
	
	
<!------------------------Imprest Details only for Samoohik Sevas----------------------------------->		
	<div class="section" id="imprestdiv"><span><i style="font-size:14px" class="fa">&#xf156;</i></span>Imprest Details</div>
    <div class="inner-wrap" id="imprestdivwrap">
		<div class="row">
				 <div class="col-md-1 vds_label">Request Imprest</div>
				  <div class="col-md-3">
						<select name="requestImprest" id="requestImprest" aria-hidden="true">
						  <option value="0">No</option>
						  <option value="1">Yes</option>
						</select>
				  </div>

				  <div class="col-md-1 vds_label">Imprest Amount</div>
				  <div class="col-md-3"><input type="text" name="imprestAmount"  id="imprestAmount" value="<?php echo $contrib['imprestAmount'][0]; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
		</div>
	</div>
	
<!------------------------Planning for Live via Zoom,youtube,facebook vimeo----------------------------------->		
	<?php
	if ( in_array( 'vds_coordinator1', (array) $user->roles ) || in_array( 'administrator', (array) $user->roles ) 
			|| in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles )  ) {
	?>	
	<div class="section" id="livediv"><span><i style="font-size:14px" class="fa">&#xf008;</i></span>Planning for Live at https://live.vaidicpujas.org</div>
	<div class="inner-wrap" id="imprestdivwrap">
		<div class="row">
				 <div class="col-md-1 vds_label">Mode</div>
				  <div class="col-md-3">
						<select name="liveOption" id="liveOption" aria-hidden="true">
						  <option value="">--No Live--</option>
						  <option value="youtube">Youtube</option>
						  <option value="facebook">Facebook</option>
						  <option value="zoom">Zoom</option>
						  <option value="vimeo">Vimeo</option>
						  <!--<option value="artofliving">Artofliving.org</option>-->
						</select>
				  </div>

				  <div class="col-md-1 vds_label">Url/Link</div>
				  <div class="col-md-7"><input type="text" name="linkUrl"  id="linkUrl" value="<?php echo $contrib['linkUrl'][0]; ?>" class="vds100"   aria-required="true" aria-invalid="false"></div>
		</div>
	</div>		
	
	<?php } ?>
	

<!------------------------Current status of the seva----------------------------------->		
   <div class="section" hidden ><span><i style="font-size:14px" class="fa">&#xf298;</i></span>Seva Status</div>
    <div class="inner-wrap" hidden>
			<div class="row">
				  <div class="col-md-1 vds_label" hidden >Status</div>
				  	<div class="col-md-3">			  
						<select name="eventStatus" id="eventStatus" aria-hidden="true" readonly hidden>
						  <option value="Requested">Requested</option>
						  <!--<option value="Approved">Approved</option>
						  <option value="Rejected">Rejected</option>
						  <option value="Registration Closed">Registration Closed</option>
						  <option value="Registration Details Uploaded">Registration Details Uploaded</option>
						  <option value="Bills Submitted">Bills Submitted</option>
						  <option value="Imprest-Expenses Settled">Imprest-Expenses Settled</option>
						  <option value="Event Closed">Event Closed</option>-->
						</select>
					</div>				  
					
				 <!-- <div class="col-md-1 vds_label" title="event_pass">Passcode</div>
				  <div class="col-md-3" >
					<input type="password"  class="vds100" name='event_pass' id='event_pass' value='<?php echo $contrib['event_pass'][0]; ?>'>
				  </div>
								
		
	 
				  <div class="col-md-1 vds_label" title="(required - acknowledgement will be sent to this sms)">Status Changed By</div>
				  <div class="col-md-3"><input title="(required - acknowledgement will be sent to this sms)" class="vds100"   type="text" name="approvedBy" id="approvedBy" value="<?php echo $contrib['approvedBy'][0]; ?>"></div>
	
				
				  <div class="col-md-1 vds_label" title="approvedOn">Status Changed On</div>
				  <div class="col-md-3" ><input class="vds100"    type="text" name="statusOn" id="statusOn" value="<?php echo $date = date('m/d/Y h:i:s a', time()); ?>"></div>
				  

				  </div>
					<div class="col-md-1 vds_label" title="approverRole">Approver Role</div>
					<div class="col-md-3">			  
						<select name="approverRole" id="approverRole" aria-hidden="true">
						  <option value="State Coordinator">State Coordinator</option>
						  <option value="Administrator">Administrator</option>
						  <option value="District Coordinator">District Coordinator</option>
						</select>
					</div>
					
				  <div class="col-md-1 vds_label" title="approvedOn">Imprest Paid On</div>
				  <div class="col-md-3" ><input class="vds100"    type="text" name="imprestPaidOn" id="imprestPaidOn" value="<?php echo $date = date('m/d/Y h:i:s a', time()); ?>"></div>
	   
	   <button title="" type="submit" class="btn btn-default" name='vdssubmit'>submit</button>
	   -->			
	 </div>
	</div>
			<div class="inner-wrap">
				<div class="row vds_row" align="center">
				  <div class="col-md-3"><input id="contribute"  type="submit" value="Submit Request" onclick="saveTable('data_table')"></div>
				  <div class="col-md-1"><input id="Close"  type="submit" value="Close" onclick=""></div>
		    	</div>
			</div>
	</div>
	
<!-------------------special field kept to pull out the customized sankalpa related information here ------------------------------>		
	<input name='secret' type='hidden' value='' id='secret'>	
	<?php wp_nonce_field('sevaamt','sevaamt'); ?>
</form>
</div> 

			
	<?php
	// choose the event type. It can be a drop down with recurring, private
	// if recurring event then the following fields are needed 1.) start date 2.) date to end 3.) repetition type daily, weekly, monthyl, specific dates(pradosham is not exactly after 5 or 20 days)
	// if recurring find the dates and then save as seperate events. only for ayushya homa the same event id. rest all different event id. or event id can be same for all recurring events and the
	// event dates alone can be changed. so if reports are needed then just eventid given for entire year. check with finance team
	// having multiple sankalpa options is needed. done
	// how to edit recurring events?
	// create multiple sankalpa for same event. Having a table and add row option DONE
	// approval proceess  - CAN WAIT
	// once approval change status to approved. - CAN WAIT
	// after approved then pull from the table and show in the format. create the payment links dynamically
			
		/* 	$event_date = "2018-04-06";
			$event_end_date = "2018-08-08";
			$event_repetition_type = "Weekly";

			$date_calculation = "";
			switch ($event_repetition_type) {
				case "Daily":
				$date_calculation = " +1 day";
				break;
			case "Weekly":
				$date_calculation = " +1 week";
				break;
			case "Monthly":
				$date_calculation = " +1 month";
				break;
			default:
				$date_calculation = "none";
			}

			$dateArray[] =  $event_date;

			$day = strtotime($event_date);
			$to = strtotime($event_end_date);

			while( $day <= $to ) 
			{
				$day = strtotime(date("Y-m-d", $day) . $date_calculation);
				$dateArray[] = date("Y-m-d" , $day);
				}

			//here make above array as key in $a array
			$a = array_fill_keys($dateArray, 'New Event Date');
			print_r($a);	 */
	
	?>	
	
    <?php

    } else {
		//$message = "STARTING TO GET THE VALUES";
		//echo "<script type='text/javascript'>alert('$message');</script>";      
		//$amount = 100*intval($_POST['Amount']);	
        $gst_event = 0;
		$eventat = sanitize_text_field($_POST['eventat']);	 
		$ashramName = sanitize_text_field($_POST['ashramName']);	 
		$gnanaKshetraID = sanitize_text_field($_POST['gnanaKshetraName']);
		$sevaType = sanitize_text_field($_POST['sevaType']);	 
		$purpose = sanitize_text_field($_POST['purpose']);
		
		$sevaid = sanitize_text_field($_POST['sub_purpose']);
		$sevadetails = $wpdb->get_row($wpdb->prepare('SELECT purpose,sub_purpose,amount from '.$wpdb->prefix.'vds_seva WHERE id=%d',$sevaid),ARRAY_A);
		$sub_purpose = $sevadetails['sub_purpose'];	  
	  	if ($sub_purpose =='Milk') {
			  $gst_event = 1;
		}
		
		$eventfromDate = sanitize_text_field($_POST['datefrom']);
		$date = DateTime::createFromFormat('m/d/Y', $eventfromDate);
		$eventfromDate = $date->format('Y-m-d');			

		$eventtoDate = sanitize_text_field($_POST['dateto']);
		$date = DateTime::createFromFormat('m/d/Y', $eventtoDate);		
		$eventtoDate = $date->format('Y-m-d');
		
		$eventstarttime = date( "H:i:s", strtotime( $_POST['startTime'] ) );		
		$eventendtime = date( "H:i:s", strtotime( $_POST['endTime'] ) );		
		$eventname = sanitize_text_field($_POST['eventname']);
		$eventdesc = $_POST['eventdesc'];
		$eventvenue = sanitize_text_field($_POST['eventvenue']);
		$eventpincode = sanitize_text_field($_POST['eventpincode']);
		$eventcity = sanitize_text_field($_POST['eventcity']);
		$eventdistrict = sanitize_text_field($_POST['eventDistrict']);
		$eventstate = sanitize_text_field($_POST['eventstate']);
		$eventpass = sanitize_text_field($_POST['event_pass']);
		$eventSpecialNotes = sanitize_text_field($_POST['eventSpecialNotes']);		
		$notes_to_email = sanitize_text_field($_POST['notes_to_email']);		

	    if ( $purpose == "Jyotish" || $purpose == "Vastu" || $purpose == "Weddings" || $purpose == "Gaushala" ){
			$gst_event = 1;		  
			if ($eventstate == "Karnataka" || $eventstate == "Maharashtra" || $eventstate == "West Bengal" ){
				echo "Event State :" . $eventstate ."<br>";
				echo "<br> GST is registered for this state ! <br> Tax Invoice will be generated for all the payments. <br>Provide the amount that is inclusive of GST and donot worry about the split up of taxes. The system shall calculate the GST accordingly for the amount that is provided."; 
		    }else{				 
				echo "Event State :" . $eventstate ."<br>";
				echo "Note : GST is not yet registered by Vaidic Dharma Sansthan for this state. Hence creation of event is not possible. <br> Kindly contact the Finance Administrator to get more information about this";
				exit();			  
			}
		}

		$repeatFrequency = $_POST['repeat_frequency'];
		$register_stops_before = $_POST['register_stops_before'];
		$attendingoption = $_POST['attendingoption'];
		$courierPrasadam = $_POST['courierPrasadam'];
		$sankalpaMode = $_POST['sankalpaMode'];

		$hostid = sanitize_text_field($_POST['hostid']);
		$fullname = sanitize_text_field($_POST['fullname']);
		$email = sanitize_email($_POST['email']);
		$mobile = sanitize_text_field($_POST['mobile']);
		$address = sanitize_text_field($_POST['address']);
		$city = sanitize_text_field($_POST['city']);		 
		$state = sanitize_text_field($_POST['state']);
		$pincode = intval($_POST['pincode']);
		$occupation = sanitize_text_field($_POST['hostOccupation']);
		$aolTeacherCode = sanitize_text_field($_POST['aolTeacherCode']);
  
		$additionalSankalpa = $_POST['addSankalpa'];		    
			if ($additionalSankalpa == 0){						
				$defSankalpaDesc = sanitize_text_field($_POST['defSankalpaDesc']);
				$amount = intval($_POST['Amount']);
				$defPass = sanitize_text_field($_POST['defPass']);
			} elseif ( $additionalSankalpa == 2){
				$outsideLocality = sanitize_text_field($_POST['outsideLocality']);
			}
				  
		$organiserid = sanitize_text_field($_POST['organiserid']);
		$organisername = sanitize_text_field($_POST['organisername']);
		$organiseremail = sanitize_email($_POST['organiseremail']);
		$organisermobile = $_POST['organisermobile'];
		$organiserdistrict = sanitize_text_field($_POST['organiserdistrict']);		 
		$organisercity = sanitize_text_field($_POST['organisercity']);		 
		$organiserstate = sanitize_text_field($_POST['organiserstate']);
		$organiserRole = sanitize_text_field($_POST['organiserRole']);
		$organiserTeacherCode = sanitize_text_field($_POST['organiserTeacherCode']);
		$organiserCollectCash = sanitize_text_field($_POST['organiserCollectCash']);	  

		// Reuse an existing host/organiser when the browser-side lookup did not fill the hidden IDs,
		// and keep mobiles within the varchar(10) columns.
		$resolvedIds = vds_resolve_event_host_organiser_ids($hostid, $email, $organiserid, $organiseremail);
		$hostid = $resolvedIds['host_id'];
		$organiserid = $resolvedIds['organiser_id'];
		$mobile = vds_normalize_mobile($mobile);
		$organisermobile = vds_normalize_mobile($organisermobile);

		$cashierID = sanitize_text_field($_POST['cashierID']);
		$cashierFullname = sanitize_text_field($_POST['cashierName']);
		$cashierEmail = sanitize_text_field($_POST['cashierEmail']);
		$cashierMobile = sanitize_text_field($_POST['cashierMobile']);
		
		$coordinatorID = sanitize_text_field($_POST['coordinatorName']);
		$gnanakshetra_coordinator_id = sanitize_text_field($_POST['gkcoordinatorName']);
		  
		$requestImprest = $_POST['requestImprest'];
		$imprestAmount = sanitize_text_field($_POST['imprestAmount']);
		  
		$eventStatus = sanitize_text_field($_POST['eventStatus']);
		$approvedBy = sanitize_text_field($_POST['approvedBy']);
		$statusOn = sanitize_text_field($_POST['statusOn']);
		$approverRole = sanitize_text_field($_POST['approverRole']);
		$imprestPaidOn = sanitize_text_field($_POST['imprestPaidOn']);	
		$liveOption = sanitize_text_field($_POST['liveOption']);	
		$linkUrl = sanitize_text_field($_POST['linkUrl']);	
		  
		//********** puja-rudrapuja is between during SHRAVAN MONTHS ****************** Is 
			$statesExcluded = array("Andra Pradesh","Tamil Nadu","Kerala","Karnataka","Mizoram","Nagaland","Gujarat","Maharashtra","Goa"); 
			if (in_array($eventstate, $statesExcluded,TRUE)){ 
				//exit;					  
			} else{
				$paymentDate = date('Y-m-d');
				$paymentDate=date('Y-m-d', strtotime($eventfromDate));
				$contractDateBegin = date('Y-m-d', strtotime("2019-07-16"));
				$contractDateEnd = date('Y-m-d', strtotime("2019-08-16"));
	
				if (($paymentDate > $contractDateBegin) && ($paymentDate < $contractDateEnd)){						
							if ($purpose == 'Puja' && $sub_purpose == 'Rudra Puja'){
								echo "<br> <h2>Failure !<br>";
								echo "<br> <h3> Category : $purpose";
								echo "<br> <h3> Seva: $sub_purpose";
								echo "<br> <h3> State: $eventstate";
								echo "<br> <br> <h3>Jaigurudev the start date $eventfromDate falls within the shravan month from 16-July-2019 to 16-August-2019. <br> <br> Kindly select the category as 'Shravan' and seva as 'Rudra Puja'</h3>";
								exit;
							}
				}
			}			
				
			$statesExcluded = array("Gujarat","Maharashtra","Goa"); 
			if (in_array($eventstate, $statesExcluded,TRUE)){ 		
			    $paymentDate = date('Y-m-d');
				$paymentDate=date('Y-m-d', strtotime($eventfromDate));
				$contractDateBegin = date('Y-m-d', strtotime("2019-08-01"));
				$contractDateEnd = date('Y-m-d', strtotime("2019-08-31"));							
				if (($paymentDate >= $contractDateBegin) && ($paymentDate <= $contractDateEnd)){								
						if ($purpose == 'Puja' && $sub_purpose == 'Rudra Puja'){
							echo "<br> <h2>Failure !<br>";
							echo "<br> <h4> Category : $purpose";
							echo "<br> <h4> Seva: $sub_purpose";
							echo "<br> <h4> State: $eventstate";
							echo "<br> <br> <h3>Jaigurudev !!The start date $eventfromDate falls within the shravan month from 01-August-2019 to 31-August-2019. <br> <br> Kindly select the category as 'Shravan' and seva as 'Rudra Puja'</h3>";
							exit;
						}								
				}
			}			
		
	//********** SHRAVAN MONTHS ENDS ******************
	
	$checkEventMandates = $eventfromDate && $eventtoDate && $eventvenue && $eventstate && $coordinatorID ;
	$goMaintenance = 0;
	if($checkEventMandates) {
			global $wpdb;
		?>			
			<link href="/wp-content/themes/vds/css/vdsFormStyle10.css" rel="stylesheet">	
			<div class="form-style-10">
				<!--<h1>Create a Seva Request<span>Place a request for a Seva by filling the relevant information.Once approved the Seva gets listed for registration</span></h1>-->
			   
				<?php if ( $goMaintenance == 1 ){ ?>
					<div class="alert alert-danger">
						<strong>Alert ! </strong> Mode : <?php echo $goMaintenance ." Maintenance Mode is " .( $goMaintenance == 1 ? 'ON' : 'OFF' ); ?>!
						<?php $errors[] = "Maintenance Mode is ON !"; ?>
					</div>
				<?php }	?>
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf15d;</i></span>Where is it happening?</div>
				<div class="inner-wrap">
						
						<div class="row vds_row">
							<div class="col-md-2">Where : </div>
								<div class="col-md-3">
									<?php 
									if ($eventat == 0){
										echo "State Event";
									}elseif ($eventat == 1){
										echo "Ashram";
									}elseif ($eventat == 2){
										echo "Gnana Kshetra (TOK)";
									}
								?>
							<br></div>
						</div>	
						<?php 
							if ($eventat == 0){
								echo "<div class='row vds_row'>";
									echo "<div class='col-md-2'>State Event : </div>";
									echo "<div class='col-md-3'>$eventstate</div>";
								echo "</div>";
							}elseif ($eventat == 1){
								echo "<div class='row vds_row'>";
									echo "<div class='col-md-2'>Ashram : </div>";
									echo "<div class='col-md-3'>$ashramName</div>";
								echo "</div>";
							}elseif ($eventat == 2){
								echo "<div class='row vds_row'>";
									echo "<div class='col-md-2'>Gnana Kshetra : </div>";
									echo "<div class='col-md-3'>$gnanaKshetraID</div>";
								echo "</div>";								
							}
						?>			
				</div>
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf15d;</i></span>Seva Type</div>
				<div class="inner-wrap">						
						<div class="row vds_row">
							<div class="col-md-2">Seva Type : </div>
							<div class="col-md-3"><?php echo $sevaType; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Category: </div>
							<div class="col-md-3"><?php echo $purpose; ?><br></div>
						
							<div class="col-md-2">Seva : </div>
							<div class="col-md-3"><?php echo $sub_purpose; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">GST Event : </div>
							<div class="col-md-3">
							<?php 
								if ($gst_event == 1){
									echo "Yes ! <b> GST event </b>";
								}else{
									echo "No ! This is a Non GST Event";
								}
							?>
							<br></div>
						</div>						
				</div>
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf1ea;</i></span>Seva Details</div>
				<div class="inner-wrap">						
						<div class="row">
							<div class="col-md-2">From Date : </div>
							<div class="col-md-3"><?php echo $eventfromDate; ?><br></div>
					
							<div class="col-md-2">To Date : </div>
							<div class="col-md-3"><?php echo $eventtoDate; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">From Time : </div>
							<div class="col-md-3"><?php echo $eventstarttime; ?><br></div>
							
							<div class="col-md-2">To Time : </div>
							<div class="col-md-3"><?php echo $eventendtime; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Name : </div>
							<div class="col-md-9"><?php echo $eventname; ?> <br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Description : </div>
							<div class="col-md-9"><?php echo $eventdesc; ?> <br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Venue : </div>
							<div class="col-md-3"><?php echo $eventvenue; ?> <br></div>
							
							<div class="col-md-2">Pin Code : </div>
							<div class="col-md-3"><?php echo $eventpincode; ?> <br></div>
						</div>						
						<div class="row vds_row">
							<div class="col-md-2">City : </div>
							<div class="col-md-3"><?php echo $eventcity; ?> <br></div>
						
							<div class="col-md-2">District : </div>
							<div class="col-md-3"><?php echo $eventdistrict; ?> <br></div>
						</div>
						<div class="row vds_row">						
							<div class="col-md-2">State : </div>
							<div class="col-md-3"><?php echo $eventstate; ?> <br></div>
						</div>						
						<div class="row vds_row">
							<div class="col-md-2">Attending option : </div>
							<div class="col-md-3"><?php echo ($attendingoption == 1 ? 'Yes' : 'No'); ?> <br></div>
					
							<div class="col-md-2">Courier Prasadam : </div>
							<div class="col-md-3"><?php echo ($courierPrasadam == 1 ? 'Yes' : 'No'); ?> <br></div>
						</div>
						<div class="row vds_row">						
							<div class="col-md-2">Sankalpa Mode : </div>
							<div class="col-md-3"><?php echo $sankalpaMode; ?> <br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Special Notes : </div>
							<div class="col-md-9"><?php echo $eventSpecialNotes; ?> <br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Notes to Receipt Email: </div>
							<div class="col-md-9"><?php echo $notes_to_email; ?> <br></div>
						</div>
				</div>
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf298;</i></span>Sankalpa Details</div>
				<div class="inner-wrap">						
						<div class="row">
							<div class="col-md-2">Sankalpa Type: </div>
							<div class="col-md-3">
								<?php 	
									if ($additionalSankalpa == 0){
										echo "Standard";										
									}elseif ($additionalSankalpa == 1){
										echo "Customized";
									}elseif ($additionalSankalpa == 2){
										echo "Seva Specific Recommendation";
									}elseif ($additionalSankalpa == 3){
										echo "No Sankalpa : Free Event";
									}									
								?>
								<br>							
							</div>
						</div>
						<?php if ($additionalSankalpa == 0){?>
							<div class="row vds_row">
								<div class="col-md-2">Description : </div>
								<div class="col-md-3"><?php echo $defSankalpaDesc; ?><br></div>
								
								<div class="col-md-2">Amount : </div>
								<div class="col-md-3"><?php echo "Rs." . $amount; ?><br></div>
							</div>
							<div class="row vds_row">
								<div class="col-md-2">No. of People allowed(Pass) : </div>
								<div class="col-md-3"><?php echo $defPass; ?> <br></div>
							</div>
						<?php }elseif($additionalSankalpa == 1){ ?>
							<div class="row vds_row">
								<div class="col-md-2">Customized Options : </div>
								<div class="col-md-3"><?php echo "Customized Options to be verified"; ?> <br></div>
							</div>						
						<?php }elseif($additionalSankalpa == 2){ ?>
							<div class="row vds_row">
								<div class="col-md-2">Locality : </div>
								<div class="col-md-3"><?php echo $outsideLocality; ?> <br></div>
							</div>	
						<?php }elseif($additionalSankalpa == 3){ ?>
							<div class="row vds_row">
								<div class="col-md-2">Type : </div>
								<div class="col-md-3"><?php echo "Free Event with optional Donation"; ?> <br></div>
							</div>						
						<?php }?>		
				</div>

				<?php if ($sevaType != 'samoohik'){				
						
						// ************ Inserting the host Details and fetching the last id.
						// If the hostid is null which means the host details are not available with VDS hence it has to be inserted to the DB			
						if ($hostid == null){
							if ($fullname != null){
								$tablename=$wpdb->prefix.'vds_host';
									
								$data=array(											 
										'name' => $fullname,
										'email' => $email,
										'address' => $address,
										'city' => $state,
										'state' => $state,
										'pincode' => $pincode,
										'mobile' => $mobile,
										'occupation' => $occupation,
										'aol_teachercode' => $aolTeacherCode
										);
								//if maintenance if turned off i,e 0 then insert
								if ($goMaintenance == 0){								
									$wpdb->insert( $tablename, $data);
									$lastHostID = $wpdb->insert_id;									
									if (empty($lastHostID)) {
										error_log('VDS event (create): wp_vds_host insert failed: ' . $wpdb->last_error);
									}
									$messages[] = "Host Details are created. ID : [" . $lastHostID . "]";
								}//close of maintenance check
							}
						}else{
							// setting the value for lastHostID with the current fetched id.
							$lastHostID =$hostid;
							$messages[] = "Existing Host Details are used ID - " . $lastHostID . "<br>";							
						}
				?>		
					<div id="hostDetails" class="section"><span><i style="font-size:14px" class="fa">&#xf2c3;</i></span>Host Details : Private Puja </div>
					<div class="inner-wrap">						
							<?php if ($hostid != null){ ?>
								<div class="alert alert-info">
									<strong>Info!</strong> Existing Host Details are used
								</div>
							<?php }elseif ($lastHostID ){ ?>
								<div class="alert alert-success">
								  <strong>Success!</strong> Host Details are created
								</div>
							<?php } ?>
							<div class="row">
								<div class="col-md-2">Fullname : </div>
								<div class="col-md-3"><?php echo $fullname; ?><br></div>
								
								<div class="col-md-2">Host ID : </div>
								<div class="col-md-3"><?php echo $lastHostID; ?><br></div>
							</div>
							<div class="row vds_row">
								<div class="col-md-2">eMail : </div>
								<div class="col-md-3"><?php echo $email; ?><br></div>
							
								<div class="col-md-2">Mobile: </div>
								<div class="col-md-3"><?php echo $mobile; ?><br></div>
							</div>
							<div class="row vds_row">
								<div class="col-md-2">Address : </div>
								<div class="col-md-9"><?php echo $address; ?> <br></div>
							</div>										
							<div class="row vds_row">
								<div class="col-md-2">City : </div>
								<div class="col-md-3"><?php echo $city; ?> <br></div>
							
								<div class="col-md-2">State : </div>
								<div class="col-md-3"><?php echo $state; ?> <br></div>
							</div>
							<div class="row vds_row">
								<div class="col-md-2">Pincode : </div>
								<div class="col-md-3"><?php echo $pincode; ?> <br></div>
							
								<div class="col-md-2">Country : </div>
								<div class="col-md-3"><?php echo "India"; ?> <br></div>
							</div>
							<div class="row vds_row">						
								<div class="col-md-2">Occupation : </div>
								<div class="col-md-3"><?php echo $occupation; ?> <br></div>
								
								<div class="col-md-2">Aol Teacher Code : </div>
								<div class="col-md-3"><?php echo $aolTeacherCode; ?> <br></div>
							</div>							
					</div>
				<?php } ?> 
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf2bc;</i></span>Organiser Details</div>
				<div class="inner-wrap">
				<?php
						// ************ Inserting the Organizer Details and fetching the last id.
						// If the organiserid is null whiche means the organiser details are not available with VDS hence it has to be inserted to the DB			
						if ($organiserid == null){
								if ($organisername != null){
									$tablename=$wpdb->prefix.'vds_organiser';
										
									$data=array(											 
											'name' => $organisername,
											'email' => $organiseremail,
											'district' => $organiserdistrict,
											'city' => $organisercity,
											'state' => $organiserstate,
											'mobile' => $organisermobile,
											'role' => $organiserRole,
											'aol_teachercode' => $organiserTeacherCode
											); 
											$data = vds_get_organiser_wp_user($data); 
									//if maintenance if turned off i,e 0 then insert
									if ($goMaintenance == 0){
										$wpdb->insert( $tablename, $data);
										$lastOrganiserID =$wpdb->insert_id;					
										if (empty($lastOrganiserID)) {
											error_log('VDS event (create): wp_vds_organiser insert failed: ' . $wpdb->last_error);
										}
										$messages[] = "New Organiser Details are created. ID : [" . $lastOrganiserID . "]";										
									}//close of maintenance check
								}
							
						}else{
							// setting the value for lastOrganiserID with the current fetched id.
							// Organiser details are so not inserting the records.
							$lastOrganiserID =$organiserid;							
							$messages[] = "Existing Organiser Details are used ! <b> $organisername </b> ID[" . $lastOrganiserID . "]";							
						}
					?>
						<?php if ($organiserid != null){ ?>
								<div class="alert alert-info">
									<strong>Info!</strong> Existing Organiser Details are used !									
								</div>
						<?php }elseif ($lastOrganiserID ){ ?>
								<div class="alert alert-success">
								  <strong>Success!</strong> New Organiser Details are created !						
								</div>
						<?php } ?>
							
						<div class="row">
							<div class="col-md-2">Name: </div>
							<div class="col-md-3"><?php echo $organisername; ?><br></div>
							
							<div class="col-md-2">ID: </div>
							<div class="col-md-3"><?php echo $lastOrganiserID; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">email : </div>
							<div class="col-md-3"><?php echo $organiseremail; ?><br></div>
						
							<div class="col-md-2">Mobile: </div>
							<div class="col-md-3"><?php echo $organisermobile; ?><br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Address : </div>
							<div class="col-md-9"><?php echo $organiserdistrict; ?> <br></div>
						</div>										
						<div class="row vds_row">
							<div class="col-md-2">City : </div>
							<div class="col-md-3"><?php echo $organisercity; ?> <br></div>
						
							<div class="col-md-2">State : </div>
							<div class="col-md-3"><?php echo $organiserstate; ?> <br></div>
						</div>	
						<div class="row vds_row">						
							<div class="col-md-2">Occupation : </div>
							<div class="col-md-3"><?php echo $organiserRole; ?> <br></div>
							
							<div class="col-md-2">Aol Teacher Code : </div>
							<div class="col-md-3"><?php echo $organiserTeacherCode; ?> <br></div>
						</div>
						<div class="row vds_row">
							<div class="col-md-2">Collect Cash ? </div>
							<div class="col-md-9"><?php echo $organiserCollectCash; ?> <br></div>
						</div>						
				</div>
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf2b9;</i></span>Cashier Details </div>
				<div class="inner-wrap">
							<?php								
								//if the organiser can collect cash then on organiser dashboard the "cash" hyperlink appears.Decided by this input	 
								if (strcmp($organiserCollectCash,'Yes')==0){
									$organiser_collects_cash = 1;
									$cashierID = $lastOrganiserID;
									$messages[] = "Organiser " . $organisername ."[" . $cashierID ."] can collect cash payments and deposit them to bank using Challan.";
								}elseif (strcmp($organiserCollectCash,'No')==0){
									$organiser_collects_cash = 0;							
									$messages[] = "VDS appointed cashier <b> " . $cashierFullname ."</b> [" . $cashierID ."] can collect cash payments. Note : Organiser will not collect any cash payments.";
								}	
							?>
						
						<?php if ($organiser_collects_cash == 1){ ?>
								<div class="alert alert-info">
									<strong>Info!</strong> Organiser collects cash payments
								</div>
						<?php }else{ ?>
								<div class="alert alert-success">
								  <strong>Alert! </strong> Cashier is assigned to collect cash payments
								</div>
								
								<div class="row">
									<div class="col-md-2">Name: </div>
									<div class="col-md-3"><?php echo $cashierFullname; ?><br></div>
									
									<div class="col-md-2">ID: </div>
									<div class="col-md-3"><?php echo $cashierID; ?><br></div>
								</div>
			
								<div class="row vds_row">
									<div class="col-md-2">email : </div>
									<div class="col-md-3"><?php echo $cashierEmail; ?><br></div>
								
									<div class="col-md-2">Mobile: </div>
									<div class="col-md-3"><?php echo $cashierMobile; ?><br></div>
								</div>
						<?php } ?>					
							
						
				</div>
				
				<div class="section"><span><i style="font-size:14px" class="fa">&#xf2b9;</i></span>Seva : Recurrance Frequency Details</div>
				<div class="inner-wrap">						
						<div class="row">
							<div class="col-md-2">Repeat Frequency : </div>
							<div class="col-md-3"><?php echo $repeatFrequency; ?><br></div>
						</div>	
						
						<div class="row vds_row">
							<div class="col-md-2">Stop Online Registration before? </div>
							<div class="col-md-9"><?php echo $register_stops_before; ?> <br></div>
						</div>						
				</div>
							 
				<div class="section" id="imprestdiv"><span><i style="font-size:14px" class="fa">&#xf156;</i></span>Imprest Details</div>
				<div class="inner-wrap">						
						<div class="row">
							<div class="col-md-2">Request Imprest : </div>
							<div class="col-md-3"><?php echo ($requestImprest = 1 ? 'Yes' : 'No'); ?><br></div>
						
							<div class="col-md-2">Imprest Amount : </div>
							<div class="col-md-9"><?php echo $imprestAmount; ?> <br></div>
						</div>						
				</div>
					

				<?php
				if ( in_array( 'vds_coordinator1', (array) $user->roles ) || in_array( 'administrator', (array) $user->roles ) 
						|| in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles )  ) {
				?>	
					<div class="section" id="livediv"><span><i style="font-size:14px" class="fa">&#xf008;</i></span>Planning for Live at https://live.vaidicpujas.org</div>
					<div class="inner-wrap">						
							<div class="row">
								<div class="col-md-2">Live Option : </div>
								<div class="col-md-3"><?php echo $liveOption; ?><br></div>
							</div>	
							
							<div class="row vds_row">
								<div class="col-md-2">URL : </div>
								<div class="col-md-9"><?php echo $linkUrl; ?> <br></div>
							</div>						
					</div>				
				<?php } ?>				
				
				
					<?php			
						// check if hostid and organiser id is available. If not available then save cannot happen.
						if(strcmp($sevaType,'private')==0){				 
							if (empty($lastOrganiserID) || empty($lastHostID)){					
								echo "<br><h2>Failure <br><h3> Private Seva: Organiser ID and Host ID are not created/available. Please check your system administrator</h3>";
								exit();
							}				
						}elseif (strcmp($sevaType,'samoohik')==0){
							if (empty($lastOrganiserID)){
								echo "<br><h2>Failure <br><h3>Samoohik Seva: Organiser ID is not created/available. Please check your system administrator</h3>";
								exit();
							}				
						}						
							
							// ************ Inserting all the details to the main table VDS_EVENT_DETAILS		
							$tablename=$wpdb->prefix.'vds_events_details';
							
							// ****** Event Id is generated with 6 digits
							//$eventID = "VDS/".date("y/m/") . $rid;				


							$organiser_user_id = $wpdb->get_var($wpdb->prepare("SELECT wp_user FROM {$wpdb->prefix}vds_organiser WHERE id = %d ", $lastOrganiserID));
						
							$data=array(
							'event_at' => $ashramName,
							'event_at_gnanakshetra' => $gnanaKshetraID,
							'event_type' => $sevaType, 
							'event_name' =>	$eventname,	 
							'event_start_date' => $eventfromDate,	 
							'event_end_date' => $eventtoDate,	 
							'event_start_time' => $eventstarttime,	 
							'event_end_time' => $eventendtime,	 
							'purpose' => $purpose,	 
							'sub_purpose' => $sub_purpose,	 
							'event_desc' => $eventdesc,	 
							'event_venue' => $eventvenue,		 
							'event_pincode' => $eventpincode,
							'event_city' => $eventcity,	 
							'event_district' => $eventdistrict,	 
							'event_state' => $eventstate,
							'show_courier' => $courierPrasadam,	 
							'attend_personal' => $attendingoption,
							'event_pass' => $eventpass,				
							'repeat_frequency' => $repeatFrequency,	 
							//'repeat_frequency_subtype' =>,	 
							'sevaamt' => $amount,	 
							'sankalpaDesc' => $defSankalpaDesc,
							'sankalpaEntryPass' => $defPass,
							'additionalSankalpa' => $additionalSankalpa,	 
							'seva_id' => $sevaid,	 
							'locality' => $outsideLocality,	 
							'host_id' => $lastHostID,	 
							'organiser_id' => $lastOrganiserID ,
							'organiser_user_id'	=> $organiser_user_id,
							'gnanakshetra_coordinator_id' => $gnanakshetra_coordinator_id,				
							'coordinator_id' => $coordinatorID,				
							'organiser_collects_cash' => $organiser_collects_cash,				
							'cashier_id' => $cashierID,				
							'event_status' => $eventStatus,	
							//'approved_by' => $approvedBy,	 
							//'approved_on' => $statusOn,	 
							//'swamiji_details' => ,	 
							//'pundits_details' => ,	 
							'request_imprest' => $requestImprest, 
							'imprest_amount' => $imprestAmount,	 
							//'imprest_paidon' => $imprestPaidOn ,	 
							//'imprest_transaction_details' => ,		 
							//'imprest_expenses_settled' => ,	 
							//'sankalpa_money_deposited' =>,	 
							//'allreceipts_issued' => ,	 
							//'bills_verified' => ,	 
							'register_stops_before' => $register_stops_before,	 
							'special_note' => $eventSpecialNotes,	 
							'notes_to_email' => $notes_to_email,	 
							'gst_event' => $gst_event,	 
							'liveOption' => $liveOption,	 
							'linkUrl' => $linkUrl,	 
							'sankalpaMode' => $sankalpaMode,	 
							'show_event' => '1' );
							 
							//if maintenance if turned off i,e 0 then insert
							if ($goMaintenance == 0){
								$resultOfInsert = $wpdb->insert( $tablename, $data);
								if(false === $resultOfInsert ) {
									$errors[] = "Database Insert Error: " . $wpdb->last_error;
									echo "<br><h2>Failure <br><h3> Database Insert Error</h3>";
									echo "<script>console.log('Database Insert Error: " . $wpdb->last_error . "');</script>";
									exit();
								} else {
									echo "<script>console.log('Seva Event Request is saved successfully');</script>";
									$messages[] = "Seva Event Request is saved successfully.";
									$savedEventID = $wpdb->insert_id;
									$stamp = 'E'. sprintf("%'.05d\n", $savedEventID);
									$eventID = sanitize_text_field($stamp);
									$wpdb->update( 
										$tablename, 
										array( 'event_id' => $eventID ), 
										array( 'id' => $savedEventID ) 
									);
								}
								
							}//close of maintenance check
							
							if ($additionalSankalpa == 1){
									// *************** Additional Sankalpa are inserted to a new table and the eventID from the main table VDS_EVENTS_DETAILS are used here 
									//secret is the variable kept hidden to fetch the html table values of sankalpa
									$secret=$_POST['secret'];
									$splittedstring=array_filter( explode("|",$secret) );	
									//print_r($splittedstring);	
									$tablename=$wpdb->prefix.'vds_sankalpa_additional';
									
									$messages[] = "Sankalpa options are customized [". $additionalSankalpa ."] and mapped with Event ID : ". $eventID . " .Needs approval from State Coordinator.";					
									
									echo"<div class='section'><span><i style='font-size:14px' class='fa'>&#xf008;</i></span>Customized Sankalpa Options</div>";
									echo"<div class='inner-wrap'>";						
											echo "<div class='row'>";												
												echo "<table style='width:100%'>";
													echo "<tr>";
														echo "<th>Description</th>";
														echo "<th>Amount</th>";
														echo "<th>Pass</th>";																	
													echo "</tr>";
													// The array is first split with the | symbol and then in the inner loop it is preg with "," and the empty ones are filtered. 
													// This gives the values that is needed to be stored in the sankalpa table wp_vds_sankalpa_additional
													foreach ($splittedstring as $key => $value) {
														//echo "splittedstring[".$key."] = ".$value."<br>";				
														$splittedstringComma = preg_split('/,/', $splittedstring[$key], -1, PREG_SPLIT_NO_EMPTY);
														$arraylength = count($splittedstringComma);
														for ($i = 0; $i < $arraylength; $i++) {						 
																$SankalpaDesc = sanitize_text_field($splittedstringComma[0]);
																$amountDesc = intval($splittedstringComma[1]);
																$sankPass = intval($splittedstringComma[2]);
																//print $splittedstringComma[$i];																
														}						
														echo "<tr>";
															echo "<td>$SankalpaDesc</td>";
															echo "<td>$amountDesc</td>";
															echo "<td>$sankPass</td>";																	
														echo "</tr>";
														//echo "Description :". $SankalpaDesc . " Amount: ". $amountDesc ." No.of Pass " .$sankPass ."<br>";
														//$eventID = 'E000002';																	  
														$data=array(											 
															'sankalpa_description' => $SankalpaDesc,
															'sankalpa_amount' => $amountDesc,
															'sankalpa_pass' => $sankPass,
															'event_id' => $eventID,
															'show_sankalpa' => '1'
														); 
														//if maintenance if turned off i,e 0 then insert
														if ($goMaintenance == 0){
															$wpdb->insert( $tablename, $data);
														}//close of maintenance check										
													}												
												echo "</table>";	
											echo "</div>";
									echo "</div>";	
							}//close of check additionalSankalpa
							
							$checkID = $lastOrganiserID && $coordinatorID && $eventID &&$cashierID ;
							$messages[] = "Are Organiser, VDS Coordinator and Cashier assigned for this event ? " .($checkID = 1 ? 'Yes' : 'No');
							if($checkID){										
								
								if ($lastHostID != null){
									echo "<br> Host :" . $fullname. "[" . $lastHostID . "]";
								}
								//echo "<br>Organiser :" . $organisername . "[" .$lastOrganiserID ."]<br>";
								//echo "Coordinator ID :" .$coordinatorID ."<br>";
								//if the organiser can collect cash then on organiser dashboard the "cash" hyperlink appears.Decided by this input
									if (strcmp($organiserCollectCash,'Yes')==0){
										//echo "Organiser is given Cashier rights :" . $organisername ."[" . $cashierID ."]<br>";
									}elseif (strcmp($organiserCollectCash,'No')==0){			  
										//echo "Seperate Cashier is allocated. ID of the cashier:" . $cashierID."<br>";
									}							
					
								if ($savedEventID != null){									
									echo "<br><br><h2> Success!!! Request is saved ! ! ! </h2>";
									echo "<br><h4> ID : <b>".  $eventID . "</b> Status : <u>" . $eventStatus . "</u></h4>";
									echo "<br><b> Next Steps : </b> The VDS State Coordinator shall verify the request and do the needful at the earliest." ;
									$messages[] = "Your request is saved successfully. Awaiting for the approval from the State Coordinator. Seva ID : $eventID can be used for furture references ";
									$message = "Your request is saved successfully. Awaiting for the approval from the State Coordinator. Seva ID : $eventID can be used for furture references ";
									echo "<script type='text/javascript'>alert('$message');</script>";
								}else{
									echo "<br><br><h2>Failed... The request is NOT Saved! </h2><b>";	
									$errors[] = "Failed.... The request is NOT saved.";
									$message = "Failed.... The request is not saved.";
									echo "<script type='text/javascript'>alert('$message');</script>";
								}
								
							}//close of checkID	
						?>
						
									
						<div class="button-section" style="text-align: center; position: relative;  padding-top: 1em; border: 0px solid">
							<a href="/create_event"> <button title="Create another Seva/Event" type="button" class="btn btn-info" id='makeAnotherPayment'>Create Another Seva/Event</button></a>
							<a href="/coordinator/"> <button title="Goto Coordinator Dashboard" type="button" class="btn btn-success" id='gotoCoordinatorDashboard'>Goto Coordinator Dashboard</button></a>
						</div>
						
			</div>	<!-- Close of div form-style-10 -->	
			
			<div class="form-group">
					<div class="col-sm-10 col-sm-offset-2">						
						<span id="error"></span>						
					</div>
					
					 <?php
	                    if(!empty($errors)){
	                    	echo "<div class='alert alert-danger'>";
	                    	foreach ($errors as $error) {
								echo "<span class='glyphicon glyphicon-remove'></span>&nbsp;". "&#8226" . "&nbsp;" . $error."<br>";
	                    	}
	                    	echo "</div>";
	                    }
               
	                    if(!empty($messages)){
	                    	echo "<div class='alert alert-info'>";
	                    	foreach ($messages as $message) {
								echo "<span class='glyphicon glyphicon-ok'></span>&nbsp;"."&#8226" . "&nbsp;" .  $message."<br>";
	                    	}
	                    	echo "</div>";
	                    }						
                    ?>
			</div>
	  
    <?php  } else { ?>
        <div class="row vds_row">
          <h3>Incomplete Form</h3>
          <div class="col-md-3"><a class='btn btn-primary' href="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary">Back</a> </div>
        </div>

        <?php
      }
    }
    ?>
    <script>
    //we're going to run form validation on the #validate-form element
    jQuery("#eseva").validate({
    //specify the validation rules
      rules: {
		eventat : "required",
		outsideLocality : "required",
		ashramName : "required",
		datefrom : "required",
		dateto : "required",
		startTime : "required",
		endTime : "required",
		eventdesc : "required",
		eventcity : "required",
		eventstate : "required",
		eventname : "required",
		eventvenue : "required",
		eventpincode : {
			required: true,
			digits: true,
			minlength: 6,
			maxlength: 6
		},
		sankalpaMode: "required",
        fullname: "required",      
        address: "required",
        city: "required",
		sevadate: "required",
		sevaplace: "required",
		sub_purpose : "required",
		chqddno : "required",
		bank : "required",
		chqdated : "required",
		state : "required",
		organisername : "required",
		organiseremail: {
          required: true,
          email: true //email is required AND must be in the form of a valid email address
        },
		organisermobile : "required",
		organisercity : "required",	 
		organiserstate : "required",		
        email: {
          required: true,
          email: true //email is required AND must be in the form of a valid email address
        },
        Amount: {
          required: true,
          number: true,
          max:350000,
          min:100,
        },
        pincode: {
          required: true,
          digits: true
        },
        mobile: {
          required: true,
          digits: true
        },
		coordinatorName : "required",
		gkcoordinatorName : "required",
		cashierID : "required",
      },

      //specify validation error messages
      messages: {
        eventat: "Select at where the seva is planned!",
        outsideLocality: "Select Locality!",
        ashramName: "Ashram field cannot be blank!",
		datefrom : "Start date cannot be blank!",
		dateto: "End Date date cannot be blank!",
		startTime:"Start time cannot be blank!",	
		endTime: "End time cannot be blank!",
		eventdesc: "Description cannot be blank!",
		eventcity: "City field cannot be blank!",
		eventstate: "State field cannot be blank!",
		eventname: "Provide a relevant Name!",
		eventvenue: "Venue cannot be blank!",
		eventpincode: {
			required: "Pin Code cannot be blank!",
			digits: "Pin Code must be a number",
			minlength: "Pin Code must be exactly 6 digits",
			maxlength: "Pin Code must be exactly 6 digits"
		},
		sankalpaMode: "Mode of Sankalpa cannot be blank!",
        fullname: "Full Name field cannot be blank!",        
        address: "Address field cannot be blank!",
        city: "City field cannot be blank!",
        email: "Please enter a valid email address",
        Amount: {
          required: "Amount field cannot be blank!",
          digits: "Amount must be a number",
          max: "For amounts above Rs 50,000, please <a href='/#contact'>Contact</a> the office ",
          min: "Please use a minimum of Rs 100 for online contributions. <a href='/#contact'>Contact</a> the office for any clarification"
        },
        pincode: {
          required: "Pin Code field cannot be blank!",
          digits: "Pin Code must be a number"
        },
        mobile: {
          required: "Mobile number cannot be blank!",
          digits: "Mobile number must be a number"
        },
		sub_purpose : "Select the seva in the list",
		sevadate: "Enter the Date of the event.",
		sevaplace: "Enter the place where the event is happening.",
		chqddno: "Enter the details",
		bank: "Enter the bank details",
		chqdated : "Enter the cheque/dd dated",
		state : "Select the state",
		organisername : "Organiser Name cannot be blank!",
		organiseremail: {
          required: "Organiser email cannot be blank!",
          email: "Please enter a valid email address"
        },
		organisermobile : "Mobile cannot be blank!",
		organisercity : "City cannot be blank!",	 
		organiserstate : "State cannot be blank!",
		coordinatorName : "Please select VDS Coordinator!",
		gkcoordinatorName : "Please select GnanaKshetra Coordinator!",
		cashierID : "Please select a Cashier!",		
      },

    submitHandler: function(form){
    form.submit();
    }

    });

    jQuery(document).ready(function($){
		
		$('#cheque').hide();
		$('#card').hide();
	  
		$( "#sevadate" ).datepicker({
          changeMonth: true,
          changeYear: true,
          showButtonPanel: true,
          //dateFormat: "d M yy"
		  dateFormat: "mm/dd/yy"
        });

		$( "#startTime" ).timepicker({
			timeFormat: 'hh:mm p',
			interval: 30,
			minTime: '12:00am',
			maxTime: '11:30pm',
			defaultTime: '07:00 AM',
			startTime: '00:00',
			dynamic: false,
			dropdown: true,
			scrollbar: true,
			zindex: 99999
		});

		$( "#endTime" ).timepicker({
			timeFormat: 'hh:mm p',
			interval: 30,
			minTime: '12:00am',
			maxTime: '11:30pm',
			defaultTime: '09:00 AM',
			startTime: '00:00',
			dynamic: false,
			dropdown: true,
			scrollbar: true,
			zindex: 99999
		});
	
		//working code of showing only the desired dates in the datepicker calendar
		var unavailableDates = ["8-5-2018", "14-5-2018", "15-5-2018"];

		function unavailable(date) {
			dmy = date.getDate() + "-" + (date.getMonth() + 1) + "-" + date.getFullYear();
			if ($.inArray(dmy, unavailableDates) == -1) {
				//return [true, ""];
				return [false, ""];
			} else {
				return [true, "", "Unavailable"];
			}
		}

		$(function() {
			$("#recsevadate").datepicker({
				defaultDate: new Date("5-9-2018"),
				dateFormat: 'dd MM yy',
				beforeShowDay: unavailable
			});
		});  
		
		//wrapper is the div used for holding table for creating customized sankalpa.by default it is hidden 	
	    $('#divatAshram').hide();
		$('#divaoutsideAshram').hide();	
		$('#divatgnanakshetra').hide();
		$('#gnanaKshetraCoordinatorWrap').hide();		
		
		$('#divCashier').hide();	
		$('#attendingoptionlabel').show();
		$('#attendingoption').show();
		$('#attendCourierDiv').show();
		
		$('#courierPrasadamlabel').show();
		$('#courierPrasadam').show();
		$('#divgstwarning').hide();		
	  
		$('#atAshram').on('click', function(){
			$('#divatAshram').show();	
			$('#divaoutsideAshram').hide();	
			$('#divatgnanakshetra').hide();	
			$('#gnanaKshetraCoordinatorWrap').hide();			
			
			$('#attendCourierDiv').show();
			$('#attendingoptionlabel').show();
			$('#attendingoption').show();
			$('#courierPrasadamlabel').show();
			$('#courierPrasadam').show();

			$('#coordinatorName').empty();			
		});
	  
		$('#outsideAshram').on('click', function(){
			$('#divatAshram').hide();		
			$('#divaoutsideAshram').show();
			$('#divatgnanakshetra').hide();
			$('#gnanaKshetraCoordinatorWrap').hide();
		
			$('#attendCourierDiv').hide();
			$('#attendingoptionlabel').hide();
			$('#attendingoption').hide();
			$('#courierPrasadamlabel').hide();
			$('#courierPrasadam').hide();
			
			$('#eventcity').val("");
			$('#eventstate').val("");
			$('#ashramName').val("");	
			$('#gnanaKshetraName').val("");	
			$('#coordinatorName').empty();		
		}); 
	  
		$('#gnanaKshetra').on('click', function(){
			$('#divatAshram').hide();		
			$('#divaoutsideAshram').hide();
			$('#divatgnanakshetra').show();
			$('#gnanaKshetraCoordinatorWrap').show();
			
			$('#attendCourierDiv').hide();
			$('#attendingoptionlabel').hide();
			$('#attendingoption').hide();
			$('#courierPrasadamlabel').hide();
			$('#courierPrasadam').hide();
				
			$('#ashramName').val("");
			$('#coordinatorName').empty();			
			
			getCoordinatorsDetails();
		}); 

		
		$('#eventstate').on('change',function(){
			var state = $('#eventstate').val();
			$('#eventstate').val(state);				
			
			//alert ("Get Districts for : " + state);
			$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_districts_bystate.php?state="+state,
				dataType: 'json',
				success: function(data){
					  $('#eventDistrict').empty();				  
					  $.each(data, function(i, value) {
						  $("#eventDistrict").append("<option value='" + value.district + "'>" + value.district + "</option>");
					  });
					  $('#eventDistrict').change();
				}
			});			
		});	
		
		$('#sankalpaMode').on('change',function(){
			var sankalpaMode = $('#sankalpaMode').val();
			$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_sankalpa_mode.php?mode="+sankalpaMode,
				dataType: 'json',
				success: function(data){
					  $('#sankalpaModeNotes').empty();				  
					  $.each(data, function(i, value) {
						  $("textarea[id='sankalpaModeNotes']").html(value.sankalpaText);						  
					  });
				}
			});			
		});
		
	    //wrapper is the div used for holding table for creating customized sankalpa.by default it is hidden 	
	    $('#divCustomizedSankalpa').hide();
		$('#divStandardSankalpa').hide();	
		$('#divSpecialSankalpa').hide();
		$('#divFreeEventNoSankalpa').hide();
		$('#gnanaKshetraCoordinatorWrap').hide();				
	 
		$('#standardSankalpa').on('click', function(){
			$('#divCustomizedSankalpa').hide();	
			$('#divStandardSankalpa').show();
			$('#divSpecialSankalpa').hide()		
			$('#divFreeEventNoSankalpa').hide()					
		});
	  
		$('#customizedSankalpa').on('click', function(){
			$('#divCustomizedSankalpa').show();		
			$('#divStandardSankalpa').hide();
			$('#divSpecialSankalpa').hide();
			$('#divFreeEventNoSankalpa').hide()			
		}); 
	  
		$('#specialSankalpa').on('click', function(){
			$('#divCustomizedSankalpa').hide();		
			$('#divStandardSankalpa').hide();
			$('#divSpecialSankalpa').show();
			$('#divFreeEventNoSankalpa').hide();	
		}); 
		
		$('#noSankalpa').on('click', function(){
			$('#divCustomizedSankalpa').hide();		
			$('#divStandardSankalpa').hide();
			$('#divSpecialSankalpa').hide();
			$('#divFreeEventNoSankalpa').show();	
		}); 
	  
		// only when the allocate cashier is assigned these fields are updated
		$('#organiserCollectCash').on('change', function(){
			var collectCashValue = $('#organiserCollectCash').val();
  		    if(this.value == "Yes"){ 
				$('#divCashier').hide();
			  }else{
				  $('#divCashier').show();
			  } 
		});
	  
		$('#eventvenue').on('change', function() {			
			var format = /[`~!@#$%^&*()_+\-=\[\]{};':"\\|.<>\/?Ñ]+/;
			if(format.test(eventvenue.value)){
			  alert('Please remove special characters from Event Venue');
			  $("#eventvenue").focus();
			} 			
		}); 

		//checkbox was used for addtional vs customized.Can be used later hence code not removed
		$('#addSankalpa').click(function() {
		   if($(this).is(":checked")){
			  $("#wrapper").show();
			  add_rowdefault();
		   }
		   else{
			  $("#wrapper").hide();
		   }
		});
		
		$('#hostDetails').hide();
		$('#hostDetailsWrap').hide();
		$('#imprestdiv').show();
		$('#imprestdivwrap').show();	 
		$('#sevaType').on('change', function(){
			//alert( this.value );
			if(this.value == 'recurring'){
				$('#datefromlabel').show();
				$('#datefrom').show();
				$('#datetolabel').show();
				$('#dateto').show();
				$('#repetitionTypelabel').show();
				$('#repetitionType').show();
				$('#sevadate').hide();
				$('#sevadateLabel').hide();
			  
			} else if (this.value == 'private') {
				$('#hostDetails').show();
				$('#hostDetailsWrap').show();
				$('#imprestdiv').hide();
				$('#imprestdivwrap').hide();
			} else {
				$('#hostDetails').hide();
				$('#hostDetailsWrap').hide();
				$('#imprestdiv').show();
				$('#imprestdivwrap').show();

			}
		});
	  
	  	// set event state and city from the data values of the selected ashram option
	   	$('#ashramName').on('change',function(){

			$('#eventcity').val($(this).find(':selected').data('city'));
	   		$('#eventstate').val($(this).find(':selected').data('state'));
	   		console.log($(this).find(':selected').data('city'));
			$('#coordinatorName').empty();
			$('#cashierID').empty();
			
			var purpose = $('#eventstate').val();
			var myAshram = $('#ashramName').val();
			
			$('#sevaType').val("");	
			$('#purpose').empty();	
			$('#sub_purpose').empty();
			//alert ( "State :" + purpose + " Ashram : " + myAshram );
			$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose+'&ashram='+myAshram,
				dataType: 'json',
				success: function(data){
				  $('#coordinatorName').empty();			  
				  $('#eventstate').val(purpose);				
				  $.each(data, function(i, value) {
					  $("#coordinatorName").append("<option value='" + value.id + "'>" + value.name + "</option>");
				  });
				  $('#coordinatorName').change();
				},
				error: function(jqXHR, textStatus, errorThrown) {
        				console.error("Error fetching coordinators: ", textStatus, errorThrown);
        				alert("Failed to fetch coordinators. Please try again later.");
    				}
			});
										
			var myRole = "cashier";
			$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose+'&ashram='+myAshram+'&role='+myRole,
				dataType: 'json',
				success: function(data){
				  $('#cashierID').empty();
				  $('#cashierID').append($('<option>').text('').attr('value', ''));
				  $.each(data, function(i, value) {
					  $("#cashierID").append("<option value='" + value.id + "'>" + value.name + "</option>");
				  });
				  $('#cashierID').change();
				}
			});		
			
	   	});
	  
	  
	  // When the State of the events is changed then the relevant coordinators are picked up from the system and the values are populated automatically here.
	  // Coordinators in vaidicpujas.org is all users who has their ultimate member role as "Cashier".
	  // This ajax call pulls out the list of users who has the role as vds_coordinator and cashier based upon the state.
		$('#eventstate').on('change',function(){
			var purpose = $('#eventstate').val();		   
			$('#eventstate').val(purpose);
		    $('#coordinatorName').empty();
			
			$('#sevaType').val("");	
			$('#purpose').empty();	
			$('#sub_purpose').empty();
			
				$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose,
				dataType: 'json',
				success: function(data){
				  $('#coordinatorName').empty();			  
				 // $('#eventstate').val(purpose);
				  $.each(data, function(i, value) {
					  $("#coordinatorName").append("<option value='" + value.id + "'>" + value.name + "</option>");
					  //alert (value.id + value.name);
				  });
				  $('#coordinatorName').change();
				}			 
			});
			
			// cashier details has to be pulled put from the API and whoever is assigned as cashier here will be collecting the offline payments
			/*var myRole = "cashier";
			$('#cashierID').empty();
				$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose+'&role='+myRole,
				dataType: 'json',
				success: function(data){
				  $('#cashierID').empty();			  
				  $('#eventstate').val(purpose);
				  $('#cashierID').append($('<option>').text('').attr('value', ''));
				  $.each(data, function(i, value) {		
					  $("#cashierID").append("<option value='" + value.id + "'>" + value.name + "</option>");
				  });
				  $('#cashierID').change();
				}
				}); */			
		});	 

		// GnanaShetraName change 
		$('#gnanaKshetraName').on('change',function(){	
			$('#sevaType').val("");	
			$('#purpose').empty();	
			$('#sub_purpose').empty();
			
			$('#eventcity').val($(this).find(':selected').data('city'));
			$('#eventstate').val($(this).find(':selected').data('state'));
			console.log($(this).find(':selected').data('city'));
			console.log($(this).find(':selected').data('state'));
			$('#coordinatorName').empty();
			$('#cashierID').empty();	
			getCoordinatorsDetails();
		    getGnanaKshetraCoordinatorsDetails();			
		}); 	  
	  
		// ORGANISER DUPLICATE PREVENTION
		// Inorder to avoid the duplicate creation of organisers again in the DB.The following check is made with this check the id is captured and stored.
		$('#organiseremail').change(function(){
			var emailoforganiser = $('#organiseremail').val();	
			$('#organiserid').val("");			
			$('#organisername').val("");			
			$('#organisercity').val("");			
			$('#organiserstate').val("");			
			$('#organisermobile').val("");			
			$('#organiserTeacherCode').val("");	
			setOrganiser = 1;
		 	$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_organiser_details.php?id="+emailoforganiser+'&isOrganiser='+setOrganiser,
			dataType: 'json',
			success: function(data){
			 $.each(data, function(i, value) {				 
				  $('#organiserid').val(value.id );
				  $('#organisername').val(value.name );
				  $('#organiseremail').val(value.email );
				  $('#organiserdistrict').val(value.district );
				  $('#organisercity').val(value.city );
				  $('#organisermobile').val(value.mobile );				  
  				  $('#organiserstate').val(value.state);
				  $('#organiserRole').val(value.role);
				  $('#organiserTeacherCode').val(value.aol_teachercode );

			  });			
		
			}
			}); 
      });
	  	  	  
	  	// HOST DUPLICATE PREVENTION : Inorder to avoid the duplicate creation of HOSTS again in the DB.The following check is made with this check the id is captured and stored.
		$('#email').change(function(){
			var email = $('#email').val();					
			$('#hostid').val("");			
			$('#fullname').val("");			
			$('#mobile').val("");			
			$('#address').val("");			
			$('#city').val("");			
			$('#state').val("");			
			$('#pincode').val("");	
			$('#hostOccupation').val("");	
			$('#aolTeacherCode').val("");	
			// 0 means not organiser and is a host
			setOrganiser = 0;
		 	$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_organiser_details.php?id="+email+'&isOrganiser='+setOrganiser,
			dataType: 'json',
			success: function(data){
			 $.each(data, function(i, value) {				 
				  $('#hostid').val(value.id );
				  $('#fullname').val(value.name );				 
				  $('#email').val(value.email );
				  $('#address').val(value.address);	
				  $('#city').val(value.city );
				  $('#state').val(value.state);
				  $('#mobile').val(value.mobile); 
				  $('#pincode').val(value.pincode);	 				  
				  $('#hostOccupation').val(value.occupation);
				  $('#aolTeacherCode').val(value.aol_teachercode );
			  
			  });			
		
			}
			}); 
      });
	  
	// getGnanaKshetraCoordinatorsDetails when the names are changed  
	$('#gkcoordinatorName').on('change',function(){
		 //fetching the other details of the user from the metadata directly.	 
        var coord_id = $('#gkcoordinatorName').val();
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_user_details.php?id="+coord_id,
			dataType: 'json',
			success: function(data){
			   $.each(data, function(i, value) {	
				  $('#gkcoordinatorEmail').val(value.email); 
				  $('#gkcoordinatorMobile').val(value.mobile);	
			  });		
			}
			}); 	
      });
	  
	 $('#coordinatorName').on('change',function(){
		//fetching the other details of the user from the metadata directly.	 
        var coord_id = $('#coordinatorName').val();
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_user_details.php?id="+coord_id,
			dataType: 'json',
			success: function(data){
			   $.each(data, function(i, value) {	
				  $('#coordinatorEmail').val(value.email); 
				  $('#coordinatorMobile').val(value.mobile); 
			  });		
			}
			}); 	
      });
	  
	  $('#cashierID').on('change',function(){
		$('#cashierName').val("");	
		$('#cashierEmail').val("");	
		$('#cashierMobile').val("");	 
        var coord_id = $('#cashierID').val();
        var cashierFullname;
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_user_details.php?id="+coord_id,
			dataType: 'json',
			success: function(data){
			   $.each(data, function(i, value) {
					cashierFullname = value.firstname + " " + value.lastname;			   
					$('#cashierName').val(cashierFullname); 
					$('#cashierEmail').val(value.uemail); 
					$('#cashierMobile').val(value.mobile); 
			  });		
			}
			}); 	
      });
 
	//Based upon the seva type the purpose has to be selected
	  $('#sevaType').on('change',function(){
        var sevatype = $('#sevaType').val();		
        $.ajax({
        type: "GET",
        url: "/wp-content/themes/vds/api_get_purpose_by_sevatype.php?purpose="+sevatype,
        dataType: 'json',
        success: function(data){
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
	  $('#purpose').on('change',function(){
        var purpose = $('#purpose').val();
		var sevatype = $('#sevaType').val();
		var myAshram = $('#ashramName').val();

		$.ajax({
			type: "GET",			
			url: "/wp-content/themes/vds/api_purpose_sevatype.php?purpose="+purpose+'&sevatype='+sevatype,
			dataType: 'json',
			success: function(data){
			  $('#sub_purpose').empty();
			  $.each(data, function(i, value) {
				  if ( myAshram == 'Bangalore Ashram' ){
						  $('#sub_purpose').append($('<option>').text(value.sub_purpose).attr('value', value.id).data('template', value.template));
				  }else{
					  if ( ( value.sub_purpose == 'Rudram Chanting - I') || ( value.sub_purpose == 'Rudram Chanting - 2') ) {
					      // donot add for other places
					  }else{
						  $('#sub_purpose').append($('<option>').text(value.sub_purpose).attr('value', value.id).data('template', value.template));
					  }
				  }
			  });
			  $('#sub_purpose').change();
			}
        });
		
      });
	  
 
	  //Fetching the amount based upon the sub_purpose selected
      $('#sub_purpose').on('change',function(){
		//url: "/wp-content/themes/vds/api_sub_purpose.php?id="+id,	
        var id = $('#sub_purpose').val();
		var purpose = $('#purpose').val();
		var sevatype = $('#sevaType').val();
		var canvaTemplates = $('#sub_purpose option:selected').data('template');
		if(canvaTemplates){
			try {
				canvaTemplates = JSON.parse(canvaTemplates);
				console.log('canvaTemplates', canvaTemplates);
				$('#canvaTemplate').empty();
				$.each(canvaTemplates, (i, template) => 
					$('#canvaTemplate').append(`<a target="_blank" class='mt-1 form-control btn btn-primary' href= "https://www.canva.com/design/${template}/view">Template ${i}</a>`)
				);
			} catch(e) {
				console.log('Canva parsing error', e);
			}
		}
		var eventName = purpose ;
		$('#eventname').val(eventName);		
		
		var outsideLocality = $('#outsideLocality').val();	
		
		// Run Upanayanam check directly when sub_purpose changes
		handleUpanayanamDateFreezing();

        $.ajax({
        type: "GET",
        url: "/wp-content/themes/vds/api_sub_purpose_withlocality.php?id="+id+'&outsideLocality='+outsideLocality,
		dataType: 'json',        	
        success: function(data){
			      //$('#Amount').val(data.trim());
				  $('#Amount').empty();				 
				  $.each(data, function(i, value) {	
						var special_seva = value.special_seva;
						//alert ( "special:" + special_seva );						
						if ( special_seva == 0){	
							$('#defSankalpaDesc').val(value.sub_purpose);
							$('#Amount').val(value.amount);							
							$('#divSpecialSankalpa').hide();
							
							$('#divCustomizedSankalpaHolder').show();	
							$('#divStandardSankalpaHolder').show();								
							//$("#standardSankalpa").prop("checked", true);							
						}else{							
							//clear the amount and hide the radiobuttons of standard and customized. Forcing to use only shravan sankalpa
							$('#Amount').empty();
							$('#defSankalpaDesc').empty();
							$('#Amount').val('');
							$('#defSankalpaDesc').val('');
							$('#defPass').val('');							
							
							$('#divCustomizedSankalpa').hide();	
							$('#divCustomizedSankalpaHolder').hide();	
							$('#divStandardSankalpa').hide();	
							$('#divStandardSankalpaHolder').hide();	
							
							$('#divSpecialSankalpa').show();	
							$("#specialSankalpa").prop("checked", true);							
						}
						
					});
					// Run Upanayanam check again inside AJAX success to ensure strict UI binding
					handleUpanayanamDateFreezing();
			}
        });
      });
	  
	  //When the locality is changed after the selection of sub_purpose then still it has to call and find the new rates
      $('#outsideLocality').on('change',function(){
			var id = $('#sub_purpose').val();
			var outsideLocality = $('#outsideLocality').val();	
			var sevatype = $('#sevaType').val();
			$('#specialSankalpaTable tbody').empty();
			$.ajax({
				type: "GET",
				url: "/wp-content/themes/vds/api_sub_purpose_withlocality.php?id="+id+'&outsideLocality='+outsideLocality+'&sevatype='+sevatype,
				dataType: 'json',				
				success: function(data){
							 var markup = "<tr> <th>Description</th> <th>Amount</th> <th>Entry For</th> <th>Prasadam</th> </tr>";
							  $.each(data, function(i, value) {															 
											var description = value.sankalpa_description;
											var amount = value.amount;
											markup += "<tr><td>"+ description + "</td><td>Rs." + amount + "</td><td>" + value.passfor + "</td><td>" + value.prasadam + "</td></tr>";
											//alert ( markup );	
											$('#specialSankalpaTable tbody').empty();
											$('#specialSankalpaTable tbody').append(markup);							
											//$('#specialSankalpaTable tbody:eq(0)').append(markup);	//if value is loading twice then this can be used						
							});	
								$('#specialSankalpaTable tbody').change();							
					}
			});//close of ajax
      });//close of on change
	  
	  // Handle page load check for pre-selected dropdown structures
	  handleUpanayanamDateFreezing();

	}); //Close of Jquery function at top	
	
			
	var dateToday = new Date(); 
	jQuery( function($) {
	  $( "#datefrom" ).datepicker({
		  changeMonth: true,
		  changeYear: true,
		  showButtonPanel: true,
		  minDate: dateToday,
		  dateFormat: 'mm/dd/yy'
		}).on( "change", function() {
			  $( "#dateto" ).datepicker( "option", "minDate",  this.value  );
			  	
				//--------check if the selected date is in shravan dates-------

				var purpose = $('#purpose').val();
				var sub_purpose = $('#sub_purpose').val();
				var datetocheck = $('#datefrom').val();
				var eventstate = $('#eventstate').val();
				
				const array = ["Andra Pradesh","Tamil Nadu","Kerala","Karnataka","Mizoram","Nagaland","Gujarat","Maharashtra","Goa"];				
				const isInArray = array.includes(eventstate);				
						if (!isInArray){		
							if(dateCheck("07/16/2019","08/16/2019",datetocheck)){																								
							    if (purpose == 'Puja' && sub_purpose == 8){
									alert( "Start date of seva " + datetocheck + " is within shravan month [16-July-2019 to 16-August-2019].\n Kindly select the category as 'Shravan' and seva as 'Rudra Puja' ");
									$('#datefrom').val('');
									$('#dateto').val('');
								}
							}else{
								console.log("Not Availed");
							}
						}	


				const array1 = ["Gujarat","Maharashtra","Goa"];				
				const isInArray1 = array1.includes(eventstate);				
						if (isInArray1){		
							if(dateCheck("08/01/2019","08/31/2019",datetocheck)){																								
							    if (purpose == 'Puja' && sub_purpose == 8){
									alert( "Start date of seva " + datetocheck + " is within shravan month [01-August-2019 to 31-August-2019].\n Kindly select the category as 'Shravan' and seva as 'Rudra Puja' ");
									$('#datefrom').val('');
									$('#dateto').val('');
								}
							}else{
								console.log("Not Availed");
							}
						}					
			  
			  // Automatically freeze Upanayanam dates if conditions apply
			  handleUpanayanamDateFreezing();
			});
	  $( "#dateto" ).datepicker({
		  changeMonth: true,
		  changeYear: true,
		  showButtonPanel: true,
		  dateFormat: 'mm/dd/yy'
		}).on( "change", function() {
			  $( "#datefrom" ).datepicker( "option", "maxDate", this.value  );
			});;
		
	  // Handle page load check inside date setup ready closure
	  handleUpanayanamDateFreezing();
	} );
	
	function ValidateForm() {
		/*
		var eventvenue = document.getElementById('eventvenue');
		if (eventvenue.value == "" || eventvenue.value == null) {
			alert("Please enter Event Venue");
			document.getElementById("eventvenue").focus();
			event.preventDefault();
			return false;
		}

		var phno=/'":/;
		if(!eventvenue.value.match(phno))
		{
		alert("Please enter valid eventvenue.It must not have characters single and double quotes");
		eventvenue.preventDefault();
		return false;
		} 
		*/
		
		var eventvenue = document.getElementById('eventvenue');
		str = eventvenue.value;
		//alert (str);
		/*if((str.indexOf('\'') > -1) && (str.indexOf('"') > -1)){
			alert("Please enter valid eventvenue.It must not have characters single and double quotes");
		}*/

		var format = /[`~!@#$%^&*()_+\-=\[\]{};':"\\|.<>\/?Ñ]ì+/;
		if(format.test(eventvenue.value)){
			alert('Submit Request Failed : Please remove special characters from Event Venue');
			$("#eventvenue").focus();
			document.getElementById("eventvenue").focus();
		} 
	}

	function getCoordinatorsDetails() { 	
		
		var purpose = $('#eventstate').val();
		$('#eventstate').val(purpose);		
		$('#coordinatorName').empty();
		//alert ( "State : " + purpose );
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose,
			dataType: 'json',
			success: function(data){
			  $('#coordinatorName').empty();
			  $.each(data, function(i, value) {
				  $("#coordinatorName").append("<option value='" + value.id + "'>" + value.name + "</option>");
				  //alert (value.id + value.name);
			  });
			  $('#coordinatorName').change();
			}			 
		});
	}
	
	function getGnanaKshetraCoordinatorsDetails() {	
		
		var gkcode = $('#gnanaKshetraName').val();
		var eventstate = $('#eventstate').val();
		//$('#eventstate').val(purpose);
		console.log ("@getGnanaKshetraCoordinator : " + gkcode + " State : " + eventstate);
		$('#gkcoordinatorName').empty();
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_gnanakshetracoordinators.php?id="+eventstate,
			dataType: 'json',
			success: function(data){
			  $('#gkcoordinatorName').empty();
			  $.each(data, function(i, value) {
				  $("#gkcoordinatorName").append("<option value='" + value.id + "'>" + value.name + "</option>");
			  });
			  $('#gkcoordinatorName').change();
			}			 
		});
	}
	
		
	function saveTable(tableID) {
		ValidateForm();
		try {
			var sankalpaValues = new Array();
			var table = document.getElementById(tableID);
			var rows = table.getElementsByTagName('tr');
			var rowCount = table.rows.length;
	
			for(var i=1; i<rowCount-1; i++) {
				var row = table.rows[i];
				ocb = table.rows[i].cells[0].innerHTML; 
				area = table.rows[i].cells[1].innerHTML; 
				area1 = table.rows[i].cells[2].innerHTML;
				
						
				var fSankalpa = ocb + "," + area + "," + area1 +"|";
				sankalpaValues[i]= fSankalpa;
				//alert (sankalpaValues[i]); 
			}
		
			//document.getElementById("secret").value = sankalpaValues.toString();
			document.getElementById("secret").value = sankalpaValues;
	
		}catch(e) {
			alert(e);
		}
	}  
	
	 /** Days to be disabled as an array */
	var disableddates = ["05-9-2018", "05-10-2018", "12-25-2018", "12-20-2018"];
	 
	function DisableSpecificDates(date) {		 
		var m = date.getMonth();
		var d = date.getDate();
		var y = date.getFullYear();
	 
		// First convert the date in to the mm-dd-yyyy format 
		// Take note that we will increment the month count by 1 
		var currentdate = (m + 1) + '-' + d + '-' + y ;
	 
		// We will now check if the date belongs to disableddates array 
		for (var i = 0; i < disableddates.length; i++) {
			  // Now check if the current date is in disabled dates array. 
			 if ($.inArray(currentdate, disableddates) != -1 ) {
				 alert (currentdate,disableddates);
			 return [false];
			 } 
		}
		// In case the date is not present in disabled array, we will now check if it is a weekend. 
		// We will use the noWeekends function
		var weekenddate = $.datepicker.noWeekends(date);
		return weekenddate; 
		alert (weekenddate);		 
	}
  
	function edit_row(no)
	{
		document.getElementById("edit_button"+no).style.display="none";
		document.getElementById("save_button"+no).style.display="block";
			
		var name=document.getElementById("name_row"+no);
		var country=document.getElementById("country_row"+no);
		var age=document.getElementById("age_row"+no);
			
		var name_data=name.innerHTML;
		var country_data=country.innerHTML;
		var age_data=age.innerHTML;
			
		name.innerHTML="<input type='text' id='name_text"+no+"' value='"+name_data+"'>";
		country.innerHTML="<input type='text' id='country_text"+no+"' value='"+country_data+"'>";
		age.innerHTML="<input type='text' id='age_text"+no+"' value='"+age_data+"'>";
	}

	function save_row(no)
	{
		var name_val=document.getElementById("name_text"+no).value;
		var country_val=document.getElementById("country_text"+no).value;
		var age_val=document.getElementById("age_text"+no).value;

		var purpose = $('#purpose').val();
		if (new_country < 1100 && (purpose == 'Homa' || purpose == 'Puja' && sub_purpose != '68') ){
			 alert ("Amount entered cannot be less than Rs.1100");
		}else{	
			document.getElementById("name_row"+no).innerHTML=name_val;
			document.getElementById("country_row"+no).innerHTML=country_val;
			document.getElementById("age_row"+no).innerHTML=age_val;

			document.getElementById("edit_button"+no).style.display="block";
			document.getElementById("save_button"+no).style.display="none";
		}
	}

	function delete_row(no)
	{
		document.getElementById("row"+no+"").outerHTML="";
	}

	function add_row()
	{
		var new_name=document.getElementById("new_name").value;
		var new_country=document.getElementById("new_country").value;
		var new_age=document.getElementById("new_age").value;
		 
		var purpose = $('#purpose').val();
		var sub_purpose = $('#sub_purpose').val();
		if (new_country < 1100 && (purpose == 'Homa' || purpose == 'Puja' && sub_purpose != '68') ){	 
			 alert ("Amount entered cannot be less than Rs.1100");
		}else{	
			var table=document.getElementById("data_table");
			var table_len=(table.rows.length)-1;
			var row = table.insertRow(table_len).outerHTML="<tr id='row"+table_len+"'><td id='name_row"+table_len+"'>"+new_name+"</td><td id='country_row"+table_len+"'>"+new_country+"</td><td id='age_row"+table_len+"'>"+new_age+"</td><td><input type='button' id='edit_button"+table_len+"' value='Edit' class='edit' onclick='edit_row("+table_len+")'> <input type='button' id='save_button"+table_len+"' value='Save' class='save' onclick='save_row("+table_len+")'> <input type='button' value='Delete' class='delete' onclick='delete_row("+table_len+")'></td></tr>";
		}
		document.getElementById("new_name").value="";
		document.getElementById("new_country").value="";
		document.getElementById("new_age").value="";
	}
 
 
	function add_rowdefault()
	{
		var new_name=document.getElementById("defSankalpaDesc").value;
		var new_country=document.getElementById("Amount").value;
		var new_age=document.getElementById("defPass").value;
			
		var table=document.getElementById("data_table");
		var table_len=(table.rows.length)-1;
		
		var row = table.insertRow(table_len).outerHTML="<tr id='row"+table_len+"'><td id='name_row"+table_len+"'>"+new_name+"</td><td id='country_row"+table_len+"'>"+new_country+"</td><td id='age_row"+table_len+"'>"+new_age+"</td><td><input type='button' id='edit_button"+table_len+"' value='Edit' class='edit' onclick='edit_row("+table_len+")'> <input type='button' id='save_button"+table_len+"' value='Save' class='save' onclick='save_row("+table_len+")'> <input type='button' value='Delete' class='delete' onclick='delete_row("+table_len+")'></td></tr>";
 	}

	function yesnoCheck() {
		if (document.getElementById('yesCheck').checked) {
			document.getElementById('ifYes').style.visibility = 'visible';
		}
		else document.getElementById('ifYes').style.visibility = 'hidden';

	}

	function dateCheck(from,to,check) {
		var fDate,lDate,cDate;
		fDate = Date.parse(from);
		lDate = Date.parse(to);
		cDate = Date.parse(check);

		if((cDate <= lDate && cDate >= fDate)) {
			return true;
		}
		return false;
	}

	// Dynamic handling of Samskara & Upanayanam 4-day freeze rule
	function handleUpanayanamDateFreezing() {
		var purpose = jQuery('#purpose').val();
		var sub_purpose_text = jQuery('#sub_purpose option:selected').text().trim();
		
		if (purpose && purpose.toLowerCase() === 'samskara' && sub_purpose_text.toLowerCase() === 'upanayanam') {
			var startDateStr = jQuery('#datefrom').val();
			if (startDateStr) {
				try {
					var startDate = jQuery.datepicker.parseDate('mm/dd/yy', startDateStr);
					if (startDate) {
						var endDate = new Date(startDate.getTime());
						endDate.setDate(startDate.getDate() + 3); // 4 days inclusive calculation
						
						var endDateStr = jQuery.datepicker.formatDate('mm/dd/yy', endDate);
						
						jQuery('#dateto').val(endDateStr);
						jQuery('#dateto').datepicker('option', {
							'minDate': endDate,
							'maxDate': endDate
						});
						jQuery('#dateto').prop('readonly', true);
					}
				} catch(e) {
					console.log("Error parsing date: ", e);
				}
			}
		} else {
			// Restore fallback limits on inputs if the event category or sub-purpose is updated
			jQuery('#dateto').prop('readonly', false);
			var startDateStr = jQuery('#datefrom').val();
			if (startDateStr) {
				try {
					var startDate = jQuery.datepicker.parseDate('mm/dd/yy', startDateStr);
					jQuery('#dateto').datepicker('option', {
						'minDate': startDate,
						'maxDate': null
					});
				} catch(e) {
					jQuery('#dateto').datepicker('option', {
						'minDate': null,
						'maxDate': null
					});
				}
			} else {
				jQuery('#dateto').datepicker('option', {
					'minDate': null,
					'maxDate': null
				});
			}
		}
	}

	// Lock end-date focus during locked state so browser calendar widget overlay doesn't open
	jQuery(document).on('focus click', '#dateto', function(e) {
		var purpose = jQuery('#purpose').val();
		var sub_purpose_text = jQuery('#sub_purpose option:selected').text().trim();
		if (purpose && purpose.toLowerCase() === 'samskara' && sub_purpose_text.toLowerCase() === 'upanayanam') {
			jQuery(this).blur();
			jQuery('#ui-datepicker-div').hide();
		}
	});
  
</SCRIPT>
	

<style type="text/css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
 </style>

<?php
}
add_shortcode( 'vds_create_private_samoohik_events', 'vds_create_private_samoohik_events' );

//******************close of the main php ?>