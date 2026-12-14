<?php

require ABSPATH . '../razorpay.php';

// Creating a new shortcode just to handle only private and samoohik events
// Database table remains same event types are handled seperately here
function vds_create_private_samoohik_events_assign( $atts ) {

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
		$user = wp_get_current_user();
		if ( in_array( 'vds_coordinator', (array) $user->roles ) || in_array( 'administrator', (array) $user->roles ) 
			|| in_array( 'um_state-coordinator', (array) $user->roles ) || in_array( 'national_coordinator', (array) $user->roles )  ) {
			//echo "User role is authorized";			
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
			echo ("Not authorized !");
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
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.3/jquery.timepicker.min.css">
 <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.3/jquery.timepicker.min.js"></script>
	
<!-- Form Style-10 from css file -->
<link href="/wp-content/themes/vds/css/vdsFormStyle10.css" rel="stylesheet">


<?php 
	$goMaintenance = 0;
	if ($goMaintenance == 1){
 ?>
		<div class="form-style-10">
			<h3> Maintenance is going on hence the event might not get created for some time.  <br> In case of any concerns please write to sysadmin@vaidicpujas.org </h3>
		</div>
		
<?php //exit(); 
      } ?>

<div class="form-style-10">
<h1>Create a Seva Request<span>Place a request for a Seva by filling the relevant information.</span></h1>

<form id='eseva' action=" " method="post" novalidate="novalidate" _lpchecked="1">
    <div class="section"><span><i style="font-size:14px" class="fa">&#xf041;</i></span>Seva At</div>				 
	
	<div class="inner-wrap">		
			
			<div class="row vds_row">
					<div class="col-md-5">
						<input type="radio" name="eventat" id="atAshram" value="1" checked="checked"> Ashram 
						<input type="radio" name="eventat" id="outsideAshram" value="0"> Outside Ashram
					</div>			
			
					<div class="col-md-8" id="divatAshram">	
						<div class="row vds_row">
						  <div class="col-md-1 vds_label">Ashram</div>
						  <div class="col-md-5" >
							<select name="ashramName" id="ashramName" aria-hidden="true">
								  <option value=""></option>
								  <?php 
									$ashrams = $wpdb->get_results("Select * from {$wpdb->prefix}vds_ashrams;", ARRAY_A);
									foreach ($ashrams as $ashram) {
										# for each ashram
										echo "<option value='".$ashram['ashram']."' data-city='".$ashram['city']."' data-state='".$ashram['state']."'>".$ashram['ashram']."</option>";
									}

								  ?>
							</select>
						  </div>
						</div>				  
					</div>
			
					<div class="col-md-9" id="divaoutsideAshram">	
						<div class="row vds_row" >																
							
								  <div class="col-md-1 vds_label" title="City">Locality Name</div>
								  <div class="col-md-3" ><input class="vds100"    type="text" name="eventcity" id="eventcity" value="<?php echo $contrib['eventcity'][0]; ?>"></div>	

								  <div class="col-md-1 vds_label" title="Select the State">State</div>
								  <div class="col-md-4">
									<select name="eventstate" class="vds100" id="eventstate" aria-hidden="true" >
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
						  <?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva order by `purpose`;",ARRAY_A);
							  echo '<option value=""></option>';
							  foreach($categories as $category) {
								$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
								echo '<option value="'.$category['purpose'].'" '.$selected.'>'.$category['purpose'].'</option>';
							  } ?>
						</select>
					 </div>-->
					 <div class="col-md-3" >
						<select name="purpose" id="purpose" aria-hidden="true">
						  <?php $categories = $wpdb->get_results("SELECT DISTINCT `purpose` FROM {$wpdb->prefix}vds_seva where `type` = '".$contrib['sevaType'][0]."' AND enabled='1' order by `sub_purpose`;",ARRAY_A);
							  echo '<option value=""></option>';
							  foreach($categories as $category) {
								$selected = ($category['purpose'] == $contrib['purpose'][0]) ? 'selected' : '';
								echo '<option value="'.$category['purpose'].'" '.$selected.'>'.$category['purpose'].'</option>';
							  } ?>
						</select>
					 </div>					
					
					<div class="col-md-1 vds_label" title="sevaTypePurpose">Seva </div>
					<div  class="col-md-3">
						<select name="sub_purpose" id="sub_purpose" aria-hidden="true">
						  <?php 
							  $categories = $wpdb->get_results("SELECT DISTINCT `id`,`sub_purpose` FROM {$wpdb->prefix}vds_seva where `purpose` = '".$contrib['purpose'][0]."' AND enabled='1' order by `sub_purpose`;",ARRAY_A);
							  foreach($categories as $category) {
								$selected = ($category['id'] == $contrib['sevaid'][0]) ? 'selected' : ''; 
								echo '<option value="'.$category['id'].'" '.$selected.' >'.$category['sub_purpose'].'</option>';
							  } 
						  ?>
						</select>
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
			
			<div id="divSpecialSankalpa">
				<input type="radio" name="addSankalpa" id="specialSankalpa" value="2"> <?php echo $contrib['sub_purpose'][0]; ?> Sankalpa Structure
			<!--</div>-->
						<!-- Divider that holds the customized sankalpa related fields
						<div id="divSpecialSankalpa" align="center">  -->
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
						<!--</div>-->
						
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
					<div class="col-md-11"><textarea rows="5" cols="30" name="eventdesc"  id="eventdesc" placeholder="Enter a short description about this seva or information relevant to parking etc"></textarea></div>
				
					<div class="col-md-1 vds_label" title="Place">Venue</div>
					  <div class="col-md-3" >
						<input type="text"  class="vds100" name='eventvenue' id='eventvenue' placeholder="Venue name" value='<?php echo $contrib['sevaplace'][0]; ?>'>
					</div>	 		  

			  
					 <div class="col-md-1 vds_label" title="Select an option" id="attendingoptionlabel">Attending Option?</div>
						<div class="col-md-3">
							<select name="attendingoption" class="vds100" id="attendingoption" aria-hidden="true">
							  <option value= 1>Yes</option>
							  <option value= 0>No</option>
							</select>
						</div>
		  
					<div class="col-md-1 vds_label" title="Select an option" id="courierPrasadamlabel">Show Courier Prasadam?</div>
						<div class="col-md-3">
							<select name="courierPrasadam" class="vds100" id="courierPrasadam" aria-hidden="true">
							  <option value=0>No</option>
							  <option value=1>Yes</option>
							</select>
						</div>							  
		</div>
		<div class="row">				  
					 <div class="col-md-1 vds_label">Notes </div>
					  <div class="col-md-11"><textarea rows="5" cols="30" name="eventSpecialNotes"  id="eventSpecialNotes" placeholder="Special request that has to be taken care by Vaidic Dharma Sansthan"></textarea></div>
					  
					  <div class="col-md-3" >
						<input type="hidden"  class="vds100" name='eventid' id='eventid' value='<?php echo $contrib['eventID'][0]; ?>'>
					  </div>				  
		</div> 
		<div class="row">				  
					<div class="col-md-1 vds_label">Notes </div>
					<div class="col-md-11"><textarea rows="5" cols="30" name="notes_to_email"  id="notes_to_email" placeholder="Special request that has to be taken care by Vaidic Dharma Sansthan"></textarea></div>
		</div> 		
    </div>
	
<!-- ----------------------Frequency of Events----------------------------------->	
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
				 <!--<div class="col-md-1 vds_label" title="cashierNameLabel">Cashier</div>
					  <div  class="col-md-3">
						<select name="cashierName" id="cashierName" aria-hidden="true">
						</select>
				 </div>	
				 
				 <div class="col-md-1 vds_label">eMail</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="cashierEmail" value="<?php echo $contrib['coordinatorEmail'][0]; ?>" aria-required="true" aria-invalid="false"></div>
					  
				 <div class="col-md-1 vds_label">Mobile</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="cashierMobile" value="<?php echo $contrib['coordinatorMobile'][0]; ?>" aria-required="true" aria-invalid="false"></div>
				-->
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
				  <div class="col-md-3"><input title="(required - acknowledgement will be sent to this sms)" class="vds100" maxlength="10"  type="text" name="organisermobile" id="organisermobile" value="<?php echo $organiser[0]['mobile']; ?>"></div>
	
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
					  <option value="Mizoram" <?php echo $organiser[0]['state'] == 'Mizoram' ? 'selected' : ''; ?>>Mizoram</option>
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
	
<!-- ----------------------Divider that get Coordinator details----------------------------------->	
	<div class="section"><span><i style="font-size:14px" class="fa">&#xf2ba;</i></span>Coordinator Details</div>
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
				<!--Can Organiser Collect Cash? <input type="radio" name="organiserCollectCash" id="organiserCollectCash" value="1"> Yes - Organiser Collects
											<input type="radio" name="organiserCollectCash" id="organiserCollectCash" value="0"> No - Allocate Cashier
				-->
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
				 <div class="col-md-1 vds_label" title="cashierNameLabel">Cashier</div>
					  <div  class="col-md-3">
						<select name="cashierName" id="cashierName" aria-hidden="true">
						</select>
				 </div>	
				 
				 <div class="col-md-1 vds_label">eMail</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="cashierEmail" value="<?php echo $contrib['coordinatorEmail'][0]; ?>" aria-required="true" aria-invalid="false"></div>
					  
				 <div class="col-md-1 vds_label">Mobile</div>
				 <div class="col-md-3"><input type="text" class="asd" readonly id="cashierMobile" value="<?php echo $contrib['coordinatorMobile'][0]; ?>" aria-required="true" aria-invalid="false"></div>
				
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
    
		$ashramName = sanitize_text_field($_POST['ashramName']);	 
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
		
		//$eventstarttime = sanitize_text_field($_POST['startTime']);
		//$eventendtime = sanitize_text_field($_POST['endTime']);
		$eventstarttime = date( "H:i:s", strtotime( $_POST['startTime'] ) );		
		$eventendtime = date( "H:i:s", strtotime( $_POST['endTime'] ) );		
		$eventname = sanitize_text_field($_POST['eventname']);
		$eventdesc = sanitize_text_field($_POST['eventdesc']);
		$eventvenue = sanitize_text_field($_POST['eventvenue']);
		$eventcity = sanitize_text_field($_POST['eventcity']);
		$eventstate = sanitize_text_field($_POST['eventstate']);
		$eventpass = sanitize_text_field($_POST['event_pass']);
		$eventSpecialNotes = sanitize_text_field($_POST['eventSpecialNotes']);		

	
		if ($purpose =='Jyotish' || $purpose =='Vastu') {
			  $gst_event = 0;
			  /* if ($eventstate != "Karnataka"){
				  echo "Event State :" . $eventstate ."<br>";
				  echo "Note : Cannot create Jyotish or Vastu event as GST is not yet registered by Vaidic Dharma Sansthan for this state. <br> Kindly contact the Finance Administrator to get more information about this";
				  exit();
			  }
			  echo "Note: This is GST Event. Reach out to System Admin for further support";
			  exit(); */
		 }


		$repeatFrequency = $_POST['repeat_frequency'];
		$register_stops_before = $_POST['register_stops_before'];
		$attendingoption = $_POST['attendingoption'];
		$courierPrasadam = $_POST['courierPrasadam'];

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
			/*    $nakshatra = sanitize_text_field($_POST['nakshatra']);
				  $gotra = sanitize_text_field($_POST['gotra']);
				  $rashi = sanitize_text_field($_POST['rashi']); */
	  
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

		  $cashierID = sanitize_text_field($_POST['cashierName']);
		  $coordinatorID = sanitize_text_field($_POST['coordinatorName']);		
		  $requestImprest = $_POST['requestImprest'];
		  $imprestAmount = sanitize_text_field($_POST['imprestAmount']);
		  
		  $eventStatus = sanitize_text_field($_POST['eventStatus']);
		  $approvedBy = sanitize_text_field($_POST['approvedBy']);
		  $statusOn = sanitize_text_field($_POST['statusOn']);
		  $approverRole = sanitize_text_field($_POST['approverRole']);
		  $imprestPaidOn = sanitize_text_field($_POST['imprestPaidOn']);	
		  //var sdescription = $('#sankalpaOptions option:selected').text();	
	     
      //$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
      //$check = $fullname && $address && $city && $state && ($pincode > 0) && ($mobile > 0);
	  	    //check if puja-rudrapuja is between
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
		
		
	  $check = '1';
	  $goMaintenance = 0;
	      if($check) {
					//$message = "pASSED CHECK AND ENTEREED";
					//echo "<script type='text/javascript'>alert('$message');</script>";
					global $wpdb;
					
					echo "<h5><br>Maintenance Mode =". $goMaintenance ."<br></h5>";											
					echo "<h5><br>************ SEVA TYPE*************<br></h5>";											
					echo "Seva Type:" .$sevaType."<br>";	 
     				echo "Category :" .$purpose."<br>";	 
     				echo "Seva : " .$sub_purpose."<br>";	
     				echo "Is GST Event? : " .($gst_event = 1 ? 'Yes' : 'No') ."<br>";
										
     				
					echo "<h5><br>************ SEVA DETAILS*************<br></h5>";
					echo "Seva from Date:" .$eventfromDate."<br>";	 
					echo "Seva to Date:" .$eventtoDate."<br>";	 
					echo "Seva start time:" .$eventstarttime."<br>";	 
					echo "Seva end time:" .$eventendtime."<br>";	 
					echo "Seva Name:" .$eventname."<br>";	 
					echo "Seva Description:" .$eventdesc."<br>";	 
					echo "Seva Venue:" .$eventvenue."<br>";	 
					
					if ($ashramName != ''){
						echo "Seva At(Ashram):" .$ashramName."<br>";	
					}
					echo "Seva City:" .$eventcity."<br>";	 
					echo "Seva State:" .$eventstate."<br><br>";	 
					echo "Attending option:" .($attendingoption = 1 ? 'Yes' : 'No') ."<br>";			
					echo "Courier Prasadam:" . ($courierPrasadam = 1 ? 'Yes' : 'No') ."<br>";					
					echo "Special Notes:" . $eventSpecialNotes ."<br>";					
					//echo "Event Pass:" . $eventpass ."<br>";					
					
					if ($sevaType != 'samoohik'){
						echo "<h5><br>************ Host Details*************<br></h5>";
						echo "Fullname:" .$fullname."<br>";	 
						echo "email:" .$email."<br>";	 
						echo "Mobile:" .$mobile."<br>";	 
						echo "Address:" .$address."<br>";	 
						echo "City:" .$city."<br>";	 
						echo "State:" .$state."<br>";	 
						echo "Pincode:" .$pincode."<br>";
						echo "Occupation:" .$occupation."<br>";
						echo "Aol Teacher Code:" .$aolTeacherCode."<br><br>";
					}
					
					if ($additionalSankalpa == 0){
						echo "<h5><br>************ Sankalpa Details : Standard [". $additionalSankalpa ."]  *************<br></h5>";
						echo "Standard Sankalpa Description:" .$defSankalpaDesc."<br>";	
						echo "Standard Sankalpa Amount:" . $amount ."<br>";					
						echo "No. of People allowed(Pass):" .$defPass."<br>";
					}elseif($additionalSankalpa == 2){				
						echo "<h5><br>************ Sankalpa Details : Special [". $additionalSankalpa ."] *************<br></h5>";
						echo "Locality:" .$outsideLocality."<br>";
					}
					
					echo "<h5><br>************ Seva Recurrance Frequency*************<br></h5>";
					echo "Repeat Frequency :" .$repeatFrequency."<br>";	 
					echo "Online Registration Stops before :" .$register_stops_before."<br>";	 
					
					echo "<h5><br>************ Organizer Details *************<br></h5>";					
					echo "Organiser ID :" .$organiserid."<br>";	 
					echo "Organiser Name :" .$organisername."<br>";	 
					echo "Organiser email :" .$organiseremail."<br>";	 
					echo "Organiser Mobile:" .$organisermobile."<br>";	 
					echo "Organiser District:" .$organiserdistrict."<br>";	 
					echo "Organiser City:" .$organisercity."<br>";	 
					echo "Organiser State:" .$organiserstate."<br>";	 
					echo "Organiser Role:" .$organiserRole."<br>";	
					echo "Organiser Teacher Code:" . $organiserTeacherCode ."<br>";	
					//echo "Organiser Collect Cash? :" . ($organiserCollectCash = 1 ? 'Yes' : 'No') ."<br>";				
				
					echo "<h5><br>************ Imprest Details *************<br></h5>";
					echo "Request Imprest:" . ($requestImprest = 1 ? 'Yes' : 'No') ."<br>";									
					echo "Imprest Amount:" .$imprestAmount."<br>";					 
					//echo "Approved By:" .$approvedBy."<br>";	 
					//echo "Status On:" .$statusOn."<br>";	 
					//echo "Approver Role:" .$approverRole."<br>";	 
					//echo "Imprest Paid On:" .$imprestPaidOn."<br>";					
		
		
				// ************ Inserting the host Details and fetching the last id.
				// If the hostid is null whiche means the host details are not available with VDS hence it has to be inserted to the DB			
				if ($hostid == null){
					if ($fullname != null){
						$tablename=$wpdb->prefix.'vds_host';
							
						$data=array(											 
								'name' => $fullname,
								'email' => $email,
								'address' => $address,
								'city' => $city,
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
								 error_log('VDS event (assign): wp_vds_host insert failed: ' . $wpdb->last_error);
							 }
							 echo "New Host is created : ID - " . $lastHostID ."<br>";
						}//close of maintenance check
					}
				}else{
					// setting the value for lastOrganiserID with the current fetched id.
					// Organiser details are so not inserting the records.
					$lastHostID =$hostid;
					echo "<br>". "Existing Host ID :" . $lastHostID . " is assigned";						
				}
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
									error_log('VDS event (assign): wp_vds_organiser insert failed: ' . $wpdb->last_error);
								}
								echo "<br>". "New Organiser is created : ID - " . $lastOrganiserID;	
							}//close of maintenance check
						}
					
				}else{
					// setting the value for lastOrganiserID with the current fetched id.
					// Organiser details are so not inserting the records.
					$lastOrganiserID =$organiserid;
					echo "<br>". "Existing Organiser ID :" . $lastOrganiserID . " is assigned";						
				}
				
				
				  echo "<h5><br>************ Cashier Details *************<br></h5>";
				  //if the organiser can collect cash then on organiser dashboard the "cash" hyperlink appears.Decided by this input	 
				  if (strcmp($organiserCollectCash,'Yes')==0){
						$organiser_collects_cash = 1;
						$cashierID = $lastOrganiserID;
						echo "Organiser collects cash - Organiser ID assgined is : " . $organisername ."[" . $cashierID ."]" ."<br>";
				  }elseif (strcmp($organiserCollectCash,'No')==0){
						$organiser_collects_cash = 0;					  
						echo "Seperate Cashier is allocated. ID of the cashier:" . $cashierID."<br>";
				  }	
				  echo "Organiser collects cash - flag value :" . $organiser_collects_cash."<br>";
			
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
				$last = $wpdb->get_row("SHOW TABLE STATUS LIKE '$tablename'");
				$lastid = $last->Auto_increment;				
				$stamp = 'E'. sprintf("%'.05d\n", $lastid);
				//$eventID = 'E'. $stamp;
				$eventID = sanitize_text_field($stamp);
			
				$data=array(
				'event_at' => $ashramName,
				'event_type' => $sevaType,	
				'event_id' => $eventID,	 
				'event_name' =>	$eventname,	 
				'event_start_date' => $eventfromDate,	 
				'event_end_date' => $eventtoDate,	 
				'event_start_time' => $eventstarttime,	 
				'event_end_time' => $eventendtime,	 
				'purpose' => $purpose,	 
				'sub_purpose' => $sub_purpose,	 
				'event_desc' => $eventdesc,	 
				'event_venue' => $eventvenue,		 
				'event_city' => $eventcity,	 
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
				//'imprest_paidon' => $imprestPaidOn,	 
				//'imprest_transaction_details' => ,		 
				//'imprest_expenses_settled' => ,	 
				//'sankalpa_money_deposited' =>,	 
				//'allreceipts_issued' => ,	 
				//'bills_verified' => ,	 
				'register_stops_before' => $register_stops_before,	 
				'special_note' => $eventSpecialNotes,	 
				'gst_event' => $gst_event,	 
				'show_event' => '1' );
				 
				//if maintenance if turned off i,e 0 then insert
				if ($goMaintenance == 0){
					$wpdb->insert( $tablename, $data);
					$savedEventID = $wpdb->insert_id;
				}//close of maintenance check

				
				if ($additionalSankalpa == 1){
						// *************** Additional Sankalpa are inserted to a new table and the eventID from the main table VDS_EVENTS_DETAILS are used here 
						//secret is the variable kept hidden to fetch the html table values of sankalpa
						$secret=$_POST['secret'];
						$splittedstring=array_filter( explode("|",$secret) );	
						//print_r($splittedstring);	
						$tablename=$wpdb->prefix.'vds_sankalpa_additional';
						
						echo "<h5><br>************ Sankalpa Details : Customized [". $additionalSankalpa ."] *************<br></h5>";					
						// the array is first split with the | symbol and then in the inner loop it is preg with "," and the empty ones are filetered. This helps us with the
						// values that is needed to be stored in the sankalpa master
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
									
									echo "Description :". $SankalpaDesc . " Amount: ". $amountDesc ." No.of Pass " .$sankPass ."<br>";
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
				}//close of check additionalSankalpa
				
				$checkID = $lastOrganiserID && $coordinatorID && $eventID &&$cashierID ;
				echo "<br><h5>Are Organiser, Coordinator and Cashier assigned for this event? </h5>" .($checkID = 1 ? 'Yes' : 'No') ."<br>";
				if($checkID){										
						echo "************ Details Are : *************</h5>";										
						if ($lastHostID != null){
							echo "<br> Host :" . $fullname. "[" . $lastHostID . "]";
						}
						echo "<br>Organiser :" . $organisername . "[" .$lastOrganiserID ."]<br>";
						echo "Coordinator ID :" .$coordinatorID ."<br>";
						//if the organiser can collect cash then on organiser dashboard the "cash" hyperlink appears.Decided by this input
						  if (strcmp($organiserCollectCash,'Yes')==0){
								echo "Organiser is given Cashier rights :" . $organisername ."[" . $cashierID ."]<br>";
						  }elseif (strcmp($organiserCollectCash,'No')==0){			  
								echo "Seperate Cashier is allocated. ID of the cashier:" . $cashierID."<br>";
						  }							
			
						if ($savedEventID != null){									
							echo "<br><br><h2>Success!!! Your seva request is saved ! ! ! </h2>";
							echo "<h4> Seva ID is <b>".  $eventID . "</b> with status <u>" . $eventStatus . "</u></h4>";
							echo "<b>Next Steps : </b> Please contact your State Coordinator to approve your seva request at the earliest." ;
							$message = "Your request is saved successfully. Awaiting for the approval from the Coordinator. Seva ID : $eventID can be used for furture references ";
							echo "<script type='text/javascript'>alert('$message');</script>";
						}else{
							echo "<br><br><h2>Failed... Request Not Saved! </h2><b>";	
							$message = "Your request is not saved.";
							echo "<script type='text/javascript'>alert('$message');</script>";
						}				
					
				}//close of checkID	
								
		
	  
      } else { ?>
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
		eventcity : "required",
		eventstate : "required",
		eventname : "required",
		eventvenue : "required",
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
		eventcity: "City field cannot be blank!",
		eventstate: "State field cannot be blank!",
		eventname: "Provide a relevant Name!",
		eventvenue: "Venue cannot be blank!",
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

		$( "#startTime" ).timepicker();

		$( "#endTime" ).timepicker();

	
		//working code of showing only the desired dates in the datepicker calendar
		var unavailableDates = ["8-5-2018", "14-5-2018", "15-5-2018"];

		function unavailable(date) {
			dmy = date.getDate() + "-" + (date.getMonth() + 1) + "-" + date.getFullYear();
			if ($.inArray(dmy, unavailableDates) == -1) {
				//return [true, ""];
				return [false, ""];
			} else {
				//return [false, "", "Unavailable"];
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
	    $('#divatAshram').show();
		$('#divaoutsideAshram').hide();	
		$('#divCashier').hide();	
		$('#attendingoptionlabel').show();
		$('#attendingoption').show();
		$('#courierPrasadamlabel').show();
		$('#courierPrasadam').show();
		$('#divgstwarning').hide();
		
	  
	  $('#atAshram').on('click', function(){
		$('#divatAshram').show();	
		$('#divaoutsideAshram').hide();	

		
		$('#attendingoptionlabel').show();
		$('#attendingoption').show();
		$('#courierPrasadamlabel').show();
		$('#courierPrasadam').show();

		 $('#coordinatorName').empty();
      });
	  
	   $('#outsideAshram').on('click', function(){
		$('#divatAshram').hide();		
		$('#divaoutsideAshram').show();
		
		$('#attendingoptionlabel').hide();
		$('#attendingoption').hide();
		$('#courierPrasadamlabel').hide();
		$('#courierPrasadam').hide();
			
			$('#eventcity').val("");
	   		$('#eventstate').val("");
			$('#ashramName').val("");
			$('#coordinatorName').empty();
		
      }); 

	   		// set event state and city from the data values of the selected ashram option

	   	$('#ashramName').on('change',function(){

			$('#eventcity').val($(this).find(':selected').data('city'));
	   		$('#eventstate').val($(this).find(':selected').data('state'));
	   		console.log($(this).find(':selected').data('city'));
			$('#coordinatorName').empty();
			$('#cashierName').empty();
			
			var purpose = $('#eventstate').val();
			var myAshram = $('#ashramName').val();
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
					}
					});
					
				
					
					var myRole = "cashier";
					$.ajax({
					type: "GET",
					url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose+'&ashram='+myAshram+'&role='+myRole,
					dataType: 'json',
					success: function(data){
					  $('#cashierName').empty();			  
					  //$('#eventstate').val(purpose);
					  $('#cashierName').append($('<option>').text('').attr('value', ''));
					  $.each(data, function(i, value) {
						  $("#cashierName").append("<option value='" + value.id + "'>" + value.name + "</option>");
					  });
					  $('#cashierName').change();
					}
					});
			
			
	   	});
		
		
		$('#eventstate').on('change',function(){
		var purpose = $('#eventstate').val();
		   $('#eventstate').val(purpose);
		   $('#eventstate').val(purpose);

      });
		
		
	
		
	  //wrapper is the div used for holding table for creating customized sankalpa.by default it is hidden 	
	    $('#divCustomizedSankalpa').hide();
		$('#divStandardSankalpa').hide();	
		$('#divSpecialSankalpa').hide();	
		
	  
	  $('#standardSankalpa').on('click', function(){
		$('#divCustomizedSankalpa').hide();	
		$('#divStandardSankalpa').show();
		$('#divSpecialSankalpa').hide()		
      });
	  
	   $('#customizedSankalpa').on('click', function(){
		$('#divCustomizedSankalpa').show();		
		$('#divStandardSankalpa').hide();
		$('#divSpecialSankalpa').hide()		
      }); 
	  
	   $('#specialSankalpa').on('click', function(){
		$('#divCustomizedSankalpa').hide();		
		$('#divStandardSankalpa').hide();
		$('#divSpecialSankalpa').show();	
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
	  
	  // When the State of the events is changed then the relevant coordinators are picked up from the system and the values are populated automatically here.
	  // Coordinators in vaidicpujas.org is all users who has their ultimate member role as "Cashier".
	  // This ajax call pulls out the list of users who has the role as vds_coordinator and cashier based upon the state.
		$('#eventstate').on('change',function(){
		 var purpose = $('#eventstate').val();
		   
		   $('#eventstate').val(purpose);
		    $('#coordinatorName').empty();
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
/* 				var myRole = "cashier";
				$('#cashierName').empty();
					$.ajax({
					type: "GET",
					url: "/wp-content/themes/vds/api_get_coordinators.php?id="+purpose+'&role='+myRole,
					dataType: 'json',
					success: function(data){
					  $('#cashierName').empty();			  
					  $('#eventstate').val(purpose);
					  $('#cashierName').append($('<option>').text('').attr('value', ''));
					  $.each(data, function(i, value) {		
						  $("#cashierName").append("<option value='" + value.id + "'>" + value.name + "</option>");
					  });
					  $('#cashierName').change();
					}
					}); */
	
			
      });
	  
	  
	   // ORGANISER DUPLICATE PREVENTION
	   // Inorder to avoid the duplicate creation of organisers again in the DB.The following check is made with this check the id is captured and stored.
	    // $('#organiseremail').change(function () { alert('test'); });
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
	  
	  
		  
	 $('#coordinatorName').on('change',function(){
		 	//fetching the other details of the user from the metadata directly.	 
        var coord_id = $('#coordinatorName').val();
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_user_details.php?id="+coord_id,
			dataType: 'json',
			success: function(data){
			   $.each(data, function(i, value) {	
				  $('#coordinatorEmail').val(value.uemail); 
				  $('#coordinatorMobile').val(value.mobile); 
			  });		
			}
			}); 	
      });
	  
	  $('#cashierName').on('change',function(){
		$('#cashierEmail').val("");	
		$('#cashierMobile').val("");	 
        var coord_id = $('#cashierName').val();
		$.ajax({
			type: "GET",
			url: "/wp-content/themes/vds/api_get_user_details.php?id="+coord_id,
			dataType: 'json',
			success: function(data){
			   $.each(data, function(i, value) {	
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
	        $.ajax({
        type: "GET",
        //url: "/wp-content/themes/vds/api_purpose.php?purpose="+purpose+'&sevatype='+sevatype,
        url: "/wp-content/themes/vds/api_purpose_sevatype.php?purpose="+purpose+'&sevatype='+sevatype,
        dataType: 'json',
        success: function(data){
          $('#sub_purpose').empty();
          $.each(data, function(i, value) {
              $('#sub_purpose').append($('<option>').text(value.sub_purpose).attr('value', value.id));
          });
          $('#sub_purpose').change();
        }
        });
      });
	  
	  // Fetching the sankalpa description and pass that is loaded in the standard sankalpa description
/* 	  $('#sub_purpose').on('change',function(){
        var id = $('#sub_purpose').val();
        $.ajax({
        type: "GET",
        url: "/wp-content/themes/vds/api_get_sub_purpose.php?id="+id,
		dataType: 'json',
        success: function(data){
		  var newData = "Sankalpa for " + data.trim();
		  $('#defSankalpaDesc').val(newData);		  
		  //$('#deftotPass').val(1);
		  $('#country_row1').val(data);
        }
        });
      }); */
	  
	  //Fetching the amount based upon the sub_purpose selected
      $('#sub_purpose').on('change',function(){
		//url: "/wp-content/themes/vds/api_sub_purpose.php?id="+id,	
        var id = $('#sub_purpose').val();
		var outsideLocality = $('#outsideLocality').val();	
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
	  

	}); //Close of Jquery function at top	
	

	var dateToday = new Date(); 
	jQuery( function($) {
	  $( "#datefrom" ).datepicker({
		  changeMonth: true,
		  changeYear: true,
		  showButtonPanel: true,
		  minDate: dateToday,
		  minDate: '+3d',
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
			  
			  
			});
	  $( "#dateto" ).datepicker({
		  changeMonth: true,
		  changeYear: true,
		  showButtonPanel: true,
		  dateFormat: 'mm/dd/yy'
		}).on( "change", function() {
			  $( "#datefrom" ).datepicker( "option", "maxDate", this.value  );
			});;
		
	} );
	
		
 		function saveTable(tableID) {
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
					
												/* if(null != chkbox && true == chkbox.checked) {
														//there should atleast one row hence this check on rowCount.First row is TH values hence count is <=2
														if(rowCount <= 2) {
															alert("Cannot delete all the rows.");
															break;
														}
														table.deleteRow(i);
														rowCount--;
														i--;
													} */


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

 document.getElementById("name_row"+no).innerHTML=name_val;
 document.getElementById("country_row"+no).innerHTML=country_val;
 document.getElementById("age_row"+no).innerHTML=age_val;

 document.getElementById("edit_button"+no).style.display="block";
 document.getElementById("save_button"+no).style.display="none";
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
	
 var table=document.getElementById("data_table");
 var table_len=(table.rows.length)-1;
 var row = table.insertRow(table_len).outerHTML="<tr id='row"+table_len+"'><td id='name_row"+table_len+"'>"+new_name+"</td><td id='country_row"+table_len+"'>"+new_country+"</td><td id='age_row"+table_len+"'>"+new_age+"</td><td><input type='button' id='edit_button"+table_len+"' value='Edit' class='edit' onclick='edit_row("+table_len+")'> <input type='button' id='save_button"+table_len+"' value='Save' class='save' onclick='save_row("+table_len+")'> <input type='button' value='Delete' class='delete' onclick='delete_row("+table_len+")'></td></tr>";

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
  
	</SCRIPT>
	

<style type="text/css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  
</style>

    <?php
}
add_shortcode( 'vds_create_private_samoohik_events_assign', 'vds_create_private_samoohik_events_assign' );






//******************close of the main php ?>
