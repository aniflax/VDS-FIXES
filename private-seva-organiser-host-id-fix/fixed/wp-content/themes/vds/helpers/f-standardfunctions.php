<?php

use Mailgun\Mailgun;

if (!defined('ABSPATH')) define('ABSPATH', dirname(__FILE__) . '/../../../../');
if (!defined('TESTLOG')) define('TESTLOG', '/var/www/www/logs/test.log');
if (!defined('PDF_DIR')) define('PDF_DIR', ABSPATH . '../pdf/');

require_once ABSPATH . "../mailgun.php";
require_once ABSPATH . "../msg91.php";
global $wpdb;

function get_organiser_data($organiser_id)
{
	global $wpdb;
	$arr = array();
	$organiserTableName = $wpdb->prefix . 'vds_organiser';
	$sql = $wpdb->prepare("SELECT * FROM $organiserTableName WHERE id = %d", $organiser_id);

	$organiserDetails = $wpdb->get_results($sql, ARRAY_A);
	$myObj = (object) [];
	$myObj->organisername = '';
	$myObj->organiseremail = '';
	$myObj->organiserdistrict = '';
	$myObj->organisercity = '';
	$myObj->organiserstate = '';
	$myObj->organisermobile = '';
	$myObj->organiserrole = '';
	foreach ($organiserDetails as $organiser) {
		$myObj->organisername = $organiser['name'];
		$myObj->organiseremail  = $organiser['email'];
		$myObj->organiserdistrict = $organiser['district'];
		$myObj->organisercity = $organiser['city'];
		$myObj->organiserstate = $organiser['state'];
		$myObj->organisermobile = $organiser['mobile'];
		$myObj->organiserrole = $organiser['role'];
	}
	$myObj->organiserLocation = $myObj->organiserdistrict . "/" . $myObj->organisercity . "/" . $myObj->organiserstate;

	$arr[] = $myObj;
	return json_encode($arr);
}

function getFinancialYear($inputDate, $format = "Y")
{
	$date = date_create($inputDate);
	if (date_format($date, "m") >= 4) { //On or After April (FY is current year - next year)
		$financial_year = (date_format($date, $format)) . '-' . (date_format($date, $format) + 1);
	} else { //On or Before March (FY is previous year - current year)
		$financial_year = (date_format($date, $format) - 1) . '-' . date_format($date, $format);
	}

	return $financial_year;
}

function SplitTime($StartTime, $EndTime, $Duration)
{
	$ReturnArray = array(); // Define output
	$StartTime    = strtotime($StartTime); //Get Timestamp
	$EndTime      = strtotime($EndTime); //Get Timestamp

	$AddMins  = $Duration * 60;

	while ($StartTime <= $EndTime) //Run loop
	{
		$ReturnArray[] = date("H:i:s", $StartTime);
		$StartTime += $AddMins; //Endtime check
	}
	return $ReturnArray;
}

function get_login_user_data($user_id)
{
	$arr = array();

	if ($user_id != "") {
		$user = get_userdata($user_id);
		$userdetails = get_user_meta($user_id);
		$userid = $user_id;
	} else {
		$userid = get_current_user_id();
		$user = wp_get_current_user();
		$userdetails = get_user_meta($userid);
	}

	$displayName =  $user->display_name;
	$useremail =  $user->user_email;

	$userashram = $userdetails['ashram'][0];
	$userashramdept = $userdetails['ashram_department'][0];
	$purpose = $userdetails['purpose'][0];
	if (!empty($purpose)) {
		$purposeArray = explode(",", str_replace("'", '', $purpose));
	}
	$sub_purpose = $userdetails['sub_purpose'][0];

	$first_name = $userdetails['first_name'][0];
	$last_name = $userdetails['last_name'][0];
	$fullname = $first_name . " " . $last_name;
	$mobile_number = $userdetails['mobile_number'][0];
	if ($mobile_number == '' || $mobile_number == null) {
		$mobile_number = $userdetails['mobile'][0];
	}

	$address = $userdetails['address'][0];
	$city = $userdetails['city'][0];
	$pincode = $userdetails['pincode'][0];

	global $wpdb;
	if ($userid != null) {
		$tablename = $wpdb->prefix . 'vds_users';
		$userdataExt = $wpdb->get_results("SELECT * FROM $tablename WHERE user_id = $userid", ARRAY_A);
		$rowcount = $wpdb->num_rows;
	}

	if ($rowcount > 0) {
		foreach ($userdataExt as $print) {
			// first_name, last_name,description are fetched from user meta as these data are collected during registrations.
			if ($mobile_number == '' || $mobile_number == null) {
				$mobile_number = $print['user_mobile'];
			}
			$gender = $print['user_gender'];
			$nakshatra = $print['user_nakshatra'];
			$gotra = $print['user_gotra'];
			$rashi = $print['user_rashi'];
			$pannumber = $print['user_pancard'];
			$gstin = $print['user_gstin'];
			$placeofbirth = $print['user_placeofbirth'];
			$timeofbirth = $print['user_timeofbirth'];
			$dateofbirth = $print['user_dateofbirth'];
			$address = $print['user_address'];
			if ($address == '' || $address == null) {
				$address = $userdetails['address'][0];
			}
			$city = $print['user_city'];
			if ($city == '' || $city == null) {
				$city = $userdetails['city'][0];
			}
			$pincode = $print['user_pincode'];
			if ($pincode == '' || $pincode == null) {
				$pincode = $userdetails['pincode'][0];
			}
		}
	}
	$myObj = (object) [];
	$myObj->user_id = $userid;
	$myObj->fullname = $fullname;
	$myObj->email  = $user->user_email;
	$myObj->username  = $user->user_login;
	$myObj->gender = $userdataExt[0]['user_gender'];
	$myObj->mobile = $mobile_number;
	$myObj->address = $address;
	$myObj->city = $city;
	$myObj->state = $userdetails['state'][0];
	$myObj->pincode = $pincode;

	$myObj->nakshatra = $nakshatra;
	$myObj->gotra = $gotra;
	$myObj->rashi = $rashi;
	$myObj->pannumber = $pannumber;
	$myObj->dateofbirth = $dateofbirth;
	$myObj->timeofbirth = $timeofbirth;
	$myObj->placeofbirth = $placeofbirth;


	$arr[] = $myObj;
	return json_encode($arr);
}

function get_gnanakshetra_details($gk_code)
{
	$arr = array();
	global $wpdb;
	$gnanaKshetraTableName = $wpdb->prefix . 'vds_gnanakshetra';
	$sql = $wpdb->prepare("SELECT * FROM $gnanaKshetraTableName WHERE `gkcode` = %s", $gk_code);
	$myObj = new stdClass();
	$gnanaKshetraDetails = $wpdb->get_results($sql, ARRAY_A);
	foreach ($gnanaKshetraDetails as $gnanaKshetra) {
		//$myObj->gkcode = $gnanaKshetra['gkcode'];
		$myObj->gkcode = $gk_code;
		$myObj->gnanakshetraPlace  = $gnanaKshetra['gnanakshetra'];
		$myObj->locality = $gnanaKshetra['locality'];
		$myObj->city = $gnanaKshetra['city'];
		$myObj->state = $gnanaKshetra['state'];
		$myObj->poc = $gnanaKshetra['poc'];
		$myObj->phone = $gnanaKshetra['phone'];
		$myObj->emailid = $gnanaKshetra['emailid'];

		$myObj->location = $gk_code . "::" . $gnanaKshetra['locality'] . ":" . $gnanaKshetra['gnanakshetra'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}

function get_event_details($event_id)
{
	$arr = array();
	global $wpdb;
	$eventstable = $wpdb->prefix . 'vds_events_details';


	$mystring = $event_id;
	$findme   = 'E';
	$pos = strpos($mystring, $findme);

	if ($pos === false) {
		//echo "The string '$findme' was not found in the string '$mystring'";
		$sql = $wpdb->prepare("SELECT * from $eventstable where id=%d", $event_id);
	} else {
		//echo "The string '$findme' was found in the string '$mystring'";
		//echo " and exists at position $pos";
		$sql = $wpdb->prepare("SELECT * from $eventstable where event_id=%s", $event_id);
	}

	$eventDetailsAll = $wpdb->get_results($sql, ARRAY_A);
	$myObj = (object) [];
	foreach ($eventDetailsAll as $eventDetails) {
		$myObj->event_id = $eventDetails['event_id'];
		$myObj->event_name  = $eventDetails['event_name'];
		$myObj->event_start_date = $eventDetails['event_start_date'];
		$myObj->event_end_date = $eventDetails['event_end_date'];
		$myObj->event_start_time = $eventDetails['event_start_time'];
		$myObj->event_end_time = $eventDetails['event_end_time'];
		$myObj->purpose = $eventDetails['purpose'];
		$myObj->sub_purpose = $eventDetails['sub_purpose'];
		$myObj->event_desc = $eventDetails['event_desc'];
		$myObj->event_venue = $eventDetails['event_venue'];
		$myObj->sub_purpose = $eventDetails['sub_purpose'];

		$myObj->event_at = $eventDetails['event_at'];
		$myObj->event_at_gnanakshetra = $eventDetails['event_at_gnanakshetra'];
		$myObj->event_city = $eventDetails['event_city'];
		$myObj->event_district = $eventDetails['event_district'];
		$myObj->event_state = $eventDetails['event_state'];
		$myObj->location = $eventDetails['event_venue'] . "," . $eventDetails['event_city'] . "," . $eventDetails['event_state'];

		$myObj->additionalSankalpa = $eventDetails['additionalSankalpa'];
		$myObj->sevaamt = $eventDetails['sevaamt'];
		$myObj->sankalpaDesc = $eventDetails['sankalpaDesc'];
		$myObj->sankalpaEntryPass = $eventDetails['sankalpaEntryPass'];

		$myObj->special_note = $eventDetails['special_note'];
		$myObj->notes_to_email = $eventDetails['notes_to_email'];
		$myObj->coordinator_id = $eventDetails['coordinator_id'];
		$myObj->organiser_id = $eventDetails['organiser_id'];

		$myObj->repeat_frequency = $eventDetails['repeat_frequency'];
		$myObj->repeat_frequency_subtype = $eventDetails['repeat_frequency_subtype'];

		$myObj->register_upon_invitation = $eventDetails['register_upon_invitation'];

		$myObj->gst_event = $eventDetails['gst_event'];
		$myObj->gst_eligible_for_tds = $eventDetails['gst_eligible_for_tds'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}

function get_additional_sankalpa_details($sankalpa_id)
{
	$arr = array();
	global $wpdb;
	$customSankalpatable = $wpdb->prefix . 'vds_sankalpa_additional';
	$sql = $wpdb->prepare("SELECT * from $customSankalpatable where id=%d and show_sankalpa=1", $sankalpa_id);

	$customSankalpatableAll = $wpdb->get_results($sql, ARRAY_A);
	$myObj = (object) [];
	foreach ($customSankalpatableAll as $customSankalpaDetails) {
		$myObj->event_id = $customSankalpaDetails['event_id'];
		$myObj->sankalpa_description  = $customSankalpaDetails['sankalpa_description'];
		$myObj->sankalpa_amount = $customSankalpaDetails['sankalpa_amount'];
		$myObj->sankalpa_pass = $customSankalpaDetails['sankalpa_pass'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}

/**
 * Event-level defaults that every contribution row must inherit.
 *
 * The new checkout writers used to default purpose to 'Puja', copy the donor's
 * state into eventstate and never set gst_event. This resolver is the single
 * source of truth: purpose/sub_purpose/location/GST flag all come from the
 * event, matched on 'E86803' or the bare number 86803.
 *
 * Returns array(
 *   found, purpose, sub_purpose, eventstate, eventcity, eventvenue,
 *   gst_event, additionalSankalpa, sankalpaOptionIDDescription
 * ). Never invents a value: if the event cannot be resolved, found is false.
 */
function vds_event_contrib_defaults($wpdb, $eventID, $sankalpaID = '')
{
	$out = array(
		'found'                       => false,
		'purpose'                     => '',
		'sub_purpose'                 => '',
		'eventstate'                  => '',
		'eventcity'                   => '',
		'eventvenue'                  => '',
		'gst_event'                   => 0,
		'additionalSankalpa'          => 0,
		'sankalpaOptionIDDescription' => '',
	);

	$eventID = trim((string) $eventID);
	if ($eventID === '') return $out;
	$number = preg_replace('/\D+/', '', $eventID);
	if ($number === '') return $out;

	$table = $wpdb->prefix . 'vds_events_details';
	$event = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE event_id = %s LIMIT 1", 'E' . $number), ARRAY_A);
	if (!$event) {
		$event = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d LIMIT 1", intval($number)), ARRAY_A);
	}
	if (!$event) return $out;

	$out['found']              = true;
	$out['purpose']            = isset($event['purpose']) ? trim((string) $event['purpose']) : '';
	$out['sub_purpose']        = isset($event['sub_purpose']) ? trim((string) $event['sub_purpose']) : '';
	$out['eventstate']         = isset($event['event_state']) ? trim((string) $event['event_state']) : '';
	$out['eventcity']          = isset($event['event_city']) ? trim((string) $event['event_city']) : '';
	$out['eventvenue']         = isset($event['event_venue']) ? trim((string) $event['event_venue']) : '';
	$out['gst_event']          = isset($event['gst_event']) ? intval($event['gst_event']) : 0;
	$out['additionalSankalpa'] = isset($event['additionalSankalpa']) ? intval($event['additionalSankalpa']) : 0;

	$sankalpaID = trim((string) $sankalpaID);
	if ($sankalpaID !== '' && ctype_digit($sankalpaID)) {
		$description = $wpdb->get_var($wpdb->prepare(
			"SELECT sankalpa_description FROM {$wpdb->prefix}vds_sankalpa_additional WHERE id = %d",
			intval($sankalpaID)
		));
		if ($description !== null) $out['sankalpaOptionIDDescription'] = trim((string) $description);
	}

	return $out;
}

/**
 * Decide the purpose for a contribution row from the event defaults and the
 * caller's value. Shared by both writers so the contract cannot drift.
 *
 * Returns array('purpose' => string, 'reject' => bool, 'defaulted' => bool).
 *   - Event resolved: the event's purpose always wins.
 *   - No event, caller sent one: keep it.
 *   - No event, no purpose: the legacy no-event "Seva" flow keeps 'Puja'
 *     (defaulted=true); this is never used for an event-linked row.
 *   - An event was named but could not be resolved: reject instead of guessing.
 */
function vds_resolve_contrib_purpose($event_defaults, $event_number, $sent_purpose)
{
	$resolved = (!empty($event_defaults['found']) && $event_defaults['purpose'] !== '')
		? $event_defaults['purpose']
		: trim((string) $sent_purpose);

	$out = array('purpose' => $resolved, 'reject' => false, 'defaulted' => false);
	if ($resolved === '') {
		if (trim((string) $event_number) !== '') {
			$out['reject'] = true;
		} else {
			$out['purpose'] = 'Puja';
			$out['defaulted'] = true;
		}
	}
	return $out;
}

function get_next_contrib_postid($testingmode, $savedContribID)
{

	if ($testingmode == 1) {
		$delta = 0;
	} else {
		$delta = 449882; //
	}

	return $savedContribID - $delta;
}

function get_contrib_details($contrib_id, $postid, $testingmode)
{
	global $wpdb;

	if ($testingmode == 1) {
		$tablename = $wpdb->prefix . 'vds_contrib_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_contrib';
	}

	if ($contrib_id != null) {
		$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $contrib_id);
	} else if ($postid != null) {
		$sql = $wpdb->prepare("SELECT * from $tablename where postid = %d", $postid);
	}

	$contribDetails = $wpdb->get_results($sql, ARRAY_A);
	return json_encode($contribDetails);
}

function update_contrib($contrib_id, $contribdata, $testingmode)
{

	global $wpdb;

	if ($testingmode == 1) {
		$tablename = $wpdb->prefix . 'vds_contrib_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_contrib';
	}

	$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $contrib_id);
	$result = $wpdb->get_results($sql, ARRAY_A);
	$contribCount = $wpdb->num_rows;

	if ($contribCount == 1) {

		$param = array(
			'id' => $contrib_id
		);

		if ($wpdb->update($tablename, $contribdata, $param) === FALSE) {
			//show failure message
			echo "<br>" . "Existing Contrib ID :" . $contrib_id . " is NOT UPDATED";
			var_dump($wpdb->print_error);
		} else {
			//show success message
			echo "<br>" . "Existing Contrib ID :" . $contrib_id . " is updated";
		}

		$wpdb->flush();
	}
}

function update_cart($cart_id, $cartdata, $testingMode)
{
	global $wpdb;

	if ($testingMode == 1) {
		$tablename = $wpdb->prefix . 'vds_users_cart_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_users_cart';
	}

	$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $cart_id);
	$result = $wpdb->get_results($sql, ARRAY_A);
	$cartCount = $wpdb->num_rows;

	if ($cartCount == 1) {

		$param = array(
			'id' => $cart_id
		);

		if ($wpdb->update($tablename, $cartdata, $param) === FALSE) {
			//show failure message
			echo ("<script>console.log('f-standardfunctions:update_cart :: Existing Cart ID : " . $cart_id . " is NOT updated in table " . $tablename . "');</script>");
			var_dump($wpdb->print_error);
		} else {
			//show success message
			echo ("<script>console.log('f-standardfunctions:update_cart :: Existing Cart ID : " . $cart_id . " is updated in table " . $tablename . "');</script>");
		}

		$wpdb->flush();
	}
}

function update_cart_by_contrib_id($contrib_id, $cartdata, $testingMode)
{
	global $wpdb;

	if ($testingMode == 1) {
		$tablename = $wpdb->prefix . 'vds_users_cart_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_users_cart';
	}

	$query = "SELECT * FROM $tablename where postid = '" . $contrib_id . "' ORDER BY created_on DESC;";
	$sql = $wpdb->prepare($query, ARRAY_A);
	$allCart = $wpdb->get_results($sql, ARRAY_A);
	$allCartCount = $wpdb->num_rows;

	if ($allCartCount == 1) {

		$param = array(
			'postid' => $contrib_id
		);

		if ($wpdb->update($tablename, $cartdata, $param) === FALSE) {
			//show failure message
			echo ("<script>console.log('f-standardfunctions:update_cart_by_contrib_id :: Existing Cart with POST ID : " . $contrib_id . " is NOT updated');</script>");
			var_dump($wpdb->print_error);
		} else {
			//show success message			
			echo ("<script>console.log('f-standardfunctions:update_cart_by_contrib_id :: Existing Cart with POST ID : " . $contrib_id . " is updated');</script>");
		}

		$wpdb->flush();
	}
}

function map_allpostid_to_orderid($user_id, $group_name, $cart_amount, $order_id, $all_post_id, $status)
{
	global $wpdb;

	$tablename = $wpdb->prefix . 'vds_postid_mapping_to_orderid_for_cart';
	$post_date = date('Y-m-d H:i:s', time());

	if ($group_name == null) {
		$sql = $wpdb->prepare("SELECT * FROM  $tablename WHERE ID = (SELECT MAX(ID)  FROM $tablename)");
		$groupAllRecords = $wpdb->get_results($sql, ARRAY_A);
		foreach ($groupAllRecords as $groupAllRecord) {
			$lastgroupid = $groupAllRecord['id'];
		}
		$lastid = intval($lastgroupid) + 1;
		$group_name = "G" . $lastid;
		echo "<br> Build new GroupName " . $group_name;

		// Insert the post into the database wp_vds_users_cart_group table if its a new entry
		$data = array(
			'order_post_mapping_id' => $group_name,
			'user_id' => $user_id,
			'cart_amount' => $cart_amount,
			'all_post_id' => $all_post_id,
			'created_on' => $post_date,
			'status' => $status
		);
		$wpdb->insert($tablename, $data);
		$new_map_id = $wpdb->insert_id;
		$savedmappingID = $group_name;
	} else {

		$data = array(
			'order_post_mapping_id' => $group_name,
			'user_id' => $user_id,
			'order_id' => $order_id,
			'cart_amount' => $cart_amount,
			'all_post_id' => $all_post_id,
			'created_on' => $post_date,
			'status' => $status
		);

		$param = array(
			'order_post_mapping_id' => $group_name
		);

		if ($wpdb->update($tablename, $data, $param) === FALSE) {
			//show failure message
			echo "<script>console.log( 'AT STANDARD FUNCT : vds_postid_mapping_to_orderid_for_cart of order_post_mapping ID : " . $group_name . " is NOT UPDATED' );</script>";
			var_dump($wpdb->print_error);
		} else {
			//show success message
			echo "<script>console.log( 'AT STANDARD FUNCT : vds_postid_mapping_to_orderid_for_cart of order_post_mapping ID : " . $group_name . " is UPDATED' );</script>";
		}
		$savedmappingID = $group_name;
		$wpdb->flush();
	}
	return $savedmappingID;
}

function add_cart_groups_order($user_id, $group_name, $order_id, $postid)
{
	global $wpdb;

	$tablename = $wpdb->prefix . 'vds_users_cart_group';
	$sql = $wpdb->prepare("SELECT * from $tablename where user_id = %d", $user_id);
	$groupAll = $wpdb->get_results($sql, ARRAY_A);
	$groupCountforUser = $wpdb->num_rows;

	if ($groupCountforUser > 0) {
		foreach ($groupAll as $group) {
			$group_name = $group['group_name'];
		}
		echo "<br> Get Exiting GroupName : " . $group_name;
	} else {
		$sql = $wpdb->prepare("SELECT * FROM  $tablename WHERE ID = (SELECT MAX(ID)  FROM $tablename)");
		$groupAllRecords = $wpdb->get_results($sql, ARRAY_A);
		foreach ($groupAllRecords as $groupAllRecord) {
			$lastgroupid = $groupAllRecord['id'];
		}
		$lastid = intval($lastgroupid) + 1;
		$group_name = "G" . $lastid;
		echo "<br> Build new GroupName " . $group_name;
	}

	$post_date = date('Y-m-d H:i:s', time());

	$data = array(
		'group_name' => $group_name,
		'order_id' => $order_id,
		'user_id' => $user_id,
		'postid' => $postid,
		'created_on' => $post_date
	);

	// Insert the post into the database wp_vds_users_cart_group table if its a new entry	

	$wpdb->insert($tablename, $data);
	$savedContribID = $wpdb->insert_id;
}



function get_groupname_details($user_id)
{
	global $wpdb;

	$arr = array();
	$groupTableName = $wpdb->prefix . 'vds_users_cart_group';
	$sql = $wpdb->prepare("SELECT * FROM $groupTableName WHERE payment_completed='no' AND id = %d", $user_id);

	$myObj = (object) [];
	$groupDetails = $wpdb->get_results($sql, ARRAY_A);
	foreach ($groupDetails as $groupData) {
		$myObj->group_id = $groupData['id'];
		$myObj->group_name  = $groupData['group_name'];
		$myObj->group_order_id = $groupData['order_id'];
		$myObj->group_user_id = $groupData['user_id'];
		$myObj->group_postid = $groupData['postid'];
		$myObj->group_created_on = $groupData['created_on'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}

function get_users_cart_items($user_id)
{
	global $wpdb;

	$arr = array();
	$usersCart = $wpdb->prefix . 'vds_users_cart';
	$sql = $wpdb->prepare("SELECT * FROM $usersCart WHERE user_id = %d", $user_id);
	
	$myObj = (object) [];
	$userCartItems = $wpdb->get_results($sql, ARRAY_A);
	foreach ($userCartItems as $userCartItem) {
		$myObj->userCart_id = $userCartItem['id'];
		$myObj->userCart_user_id  = $userCartItem['user_id'];
		$myObj->userCart_user_fullname = $userCartItem['user_fullname'];
		$myObj->userCart_event_id = $userCartItem['event_id'];
		$myObj->userCart_event_name = $userCartItem['event_name'];
		$myObj->userCart_additionalSankalpa = $userCartItem['additionalSankalpa'];
		$myObj->userCart_sankalpaOptionID = $userCartItem['sankalpaOptionID'];
		$myObj->userCart_sankalpaOptionIDDescription = $userCartItem['sankalpaOptionIDDescription'];
		$myObj->userCart_quantity = $userCartItem['quantity'];
		$myObj->userCart_sevaamt = $userCartItem['sevaamt'];
		$myObj->userCart_postid = $userCartItem['postid'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}

function add_users_cart_orders($user_id, $user_fullname, $order_id, $amount)
{
	global $wpdb;
	$tablename = $wpdb->prefix . 'vds_users_cart_orders';
	$post_date = date('Y-m-d H:i:s', time());
	$data = array(
		'user_id' => $user_id,
		'user_fullname' => $user_fullname,
		'order_id' => $order_id,
		'total_order_amount' => $amount,
		'status' => 0,
		'created_on' => $post_date
	);

	$wpdb->insert($tablename, $data);
	$savedUsersCartOrderID = $wpdb->insert_id;

	return $savedUsersCartOrderID;
}

function update_users_cart_orders($user_id, $cart_id, $cartdata)
{

	global $wpdb;
	$tablename = $wpdb->prefix . 'vds_users_cart_orders';
	$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $cart_id);
	$result = $wpdb->get_results($sql, ARRAY_A);
	$cartuserData = $wpdb->num_rows;

	if ($cartuserData == 1) {

		$param = array(
			'id' => $cart_id
		);

		if ($wpdb->update($tablename, $cartdata, $param) === FALSE) {
			//show failure message
			echo "<script>console.log( '<br> User_Cart_Order of User ID : " . $cart_id . "is NOT UPDATED' );</script>";
			var_dump($wpdb->print_error);
		} else {
			//show success message
			echo "<script>console.log( '<br> User_Cart_Order of User ID : " . $cart_id . "is UPDATED' );</script>";
		}

		$wpdb->flush();
	}
}



function get_users_cart_orders_details($user_id, $amount)
{
	global $wpdb;

	$arr = array();
	$usersCartOrdersName = $wpdb->prefix . 'vds_users_cart_orders';
	$sql = $wpdb->prepare("SELECT * FROM $usersCartOrdersName WHERE status = 0 AND user_id = %d", $user_id);
	
	$myObj = (object) [];
	$userCartDetails = $wpdb->get_results($sql, ARRAY_A);

	foreach ($userCartDetails as $userCartData) {
		$myObj->userCartOrder_id = $userCartData['id'];
		$myObj->userCartOrder_user_id  = $userCartData['user_id'];
		$myObj->userCartOrder_user_fullname = $userCartData['user_fullname'];
		$myObj->userCartOrder_order_id = $userCartData['order_id'];
		$myObj->userCartOrder_amount = $userCartData['total_order_amount'];
		$myObj->userCartOrder_captured = $userCartData['captured'];
		$myObj->userCartOrder_razorpay_payment_id = $userCartData['razorpay_payment_id'];
		$myObj->userCartOrder_status = $userCartData['status'];
		$myObj->userCartOrder_remarks = $userCartData['remarks'];
		$myObj->userCartOrder_created_on = $userCartData['created_on'];
	}

	$arr[] = $myObj;
	return json_encode($arr);
}


function pay_and_generate_receipt($user_id, $event_id, $sankalpa_id, $mode, $paymentDetailsJSON, $testingmode, $userDetailsJSON)
{
	global $wpdb;
	if (!defined('CONTRIBGENERATELOG')) define('CONTRIBGENERATELOG', '/var/www/www/logs/contrib.gen.log');
	error_log("\n--------1.) PAY AND GENERATE RECEIPT FUNCTION CALLED FOR USER ID: " . $user_id . " AND EVENT ID: " . $event_id . " AND SANKALPA ID: " . $sankalpa_id . " AND MODE: " . $mode . "\n", 3, CONTRIBGENERATELOG);	
	if ($mode == "Online") {
		//User login to Vaidicpujas and have used online cart
		if ($user_id != null) {
			//registered person so id will be in in cart too
			$processOnBehalf = 0;
		}
	} else {
		// OnlineDirect (Without login register for event) , Offline(Cart Payments) , BotPayment (Telegram, Elyment)
		$userDetailsData = json_decode($userDetailsJSON, true);
		$hostid = $userDetailsData[0]['hostid'];
		if ($hostid != null) {
			//registered person so id will be in in cart too
			$processOnBehalf = 0;
		} else {
			$processOnBehalf = 1;
			//cashier does on behalf of un registered user
		}
	}

	if ($processOnBehalf == 1) {
		echo ("<script>console.log('Host id is Null.Cashier does on behalf of the un-registered user. HOSTID: " . $hostid . "');</script>");
		$loginUserData = $userDetailsData;
	} else {
		//echo "<br>Registered user. So they themselves can do";
		echo ("<script>console.log('Registered user. So they themselves can do. HOST ID: " . $hostid . " USER ID:" . $user_id . "');</script>");
		if ($hostid != null) {
			echo ("<script>console.log('Fetching User Data HOST ID: " . $hostid . "');</script>");
			$userjson = get_login_user_data($hostid);
		} else {
			echo ("<script>console.log('Fetching User Data USER ID: " . $user_id . "');</script>");
			$userjson = get_login_user_data($user_id);
		}
		$loginUserData = json_decode($userjson, true);
	}

	$fullname = $loginUserData[0]['fullname'];
	$gender = $loginUserData[0]['gender'];
	$email = $loginUserData[0]['email'];
	$mobile = $loginUserData[0]['mobile'];
	$address = $loginUserData[0]['address'];
	$city = $loginUserData[0]['city'];
	$state = $loginUserData[0]['state'];
	$nakshatra = $loginUserData[0]['nakshatra'];
	$gotra = $loginUserData[0]['gotra'];
	$rashi = $loginUserData[0]['rashi'];
	$pincode = $loginUserData[0]['pincode'];
	$dateofbirth = $loginUserData[0]['dateofbirth'];
	$pannumber = $loginUserData[0]['pannumber'];
	$gstin = $loginUserData[0]['gstin'];
	//$attending = $loginUserData[0]['attending'];
	//$courierPrasadam = $loginUserData[0]['courierPrasadam'];

	$eventjson = get_event_details($event_id);
	$eventDetailsData = json_decode($eventjson, true);

	if ($testingmode == 1) {
		$usersCartatSankalpa = $wpdb->prefix . 'vds_users_cart_testing';
	} else {
		$usersCartatSankalpa = $wpdb->prefix . 'vds_users_cart';
	}

	if ($sankalpa_id != null) {
		if ($sankalpa_id == "Other Amount") {
			$sankalpaOptionID	= $sankalpa_id;
			$sankalpaOptionIDDescription = $sankalpa_id;

			//getting the other amount entered from the cart			
			$sql = $wpdb->prepare("SELECT * FROM $usersCartatSankalpa WHERE status=0 AND user_id = %d AND event_id = %s", $user_id, $event_id);
			$userCartItemsAtSankalpa = $wpdb->get_results($sql, ARRAY_A);
			$sankalpaCount = $wpdb->num_rows;
			if ($sankalpaCount > 0) {
				foreach ($userCartItemsAtSankalpa as $userCartItemAtSankalpa) {
					$cart_amount = $userCartItemAtSankalpa['sevaamt'];
				}
				$sankalpaAmount	= 100 * intval($cart_amount);
			} else {
				$paymentDetails = json_decode($paymentDetailsJSON, true);
				$amountEnteredAtField = $paymentDetails[0]['amount'];
				//Not multipled by 100 as it is already done while creating json
				$sankalpaAmount	= intval($amountEnteredAtField);
			}
		} else {
			$sankalpajson = get_additional_sankalpa_details($sankalpa_id);
			$customSankalpaData = json_decode($sankalpajson, true);

			$additionalsankalpa	= 1;
			$sankalpaOptionID	= $sankalpa_id;
			$sankalpaOptionIDDescription = $customSankalpaData[0]['sankalpa_description'];
			$sankalpaAmount	= 100 * intval($customSankalpaData[0]['sankalpa_amount']);
			
			$paymentDetails = json_decode($paymentDetailsJSON, true);
			$amountEnteredAtField = $paymentDetails[0]['amount'];
			//Not multipled by 100 as it is already done while creating json
			$amountEnteredAtFieldVal	= intval($amountEnteredAtField);
			if ($sankalpaAmount != $amountEnteredAtFieldVal) {
				//if the amount entered at field is not same as the sankalpa amount then it is a custom amount
				$sankalpaAmount = $amountEnteredAtFieldVal;
			}
			echo ("<script>console.log('Sankalpa ID : " . $sankalpa_id . " Sankalpa Amount : " . $sankalpaAmount . "');</script>");
		}
	} else {
		$additionalsankalpa	= 0;
		$sankalpaOptionID	= null;
		$sankalpaOptionIDDescription = null;
		$sankalpaAmount	= 100 * intval($eventDetailsData[0]['sevaamt']);
	}

	if ($mode == "Online") {
		//Online multi payments for registered users
		$status = 'Not initiated';
		$captured = 0; //int		
		$paymentDetails = json_decode($paymentDetailsJSON, true);
		$eventDate = $paymentDetails[0]['eventDate'];
		$attending = $paymentDetails[0]['attending'] ?? 'No';
		$pannumber = $paymentDetails[0]['pannumber'];
		$courierPrasadam = $paymentDetails[0]['courierPrasadam'] ?? 'Yes';

		if ($eventDetailsData[0]['purpose'] == "Donation") {
			//if donation then Conducted on value at receipt has to be date on which donation is paid which is today
			$eventDate = date("Y-m-d");
		} else {
			//if eventdate is not set at time of selecting the event then the startdate has to be set 
			// eventDate for recurring events has to be date that is selected.
			if (($eventDate == null) || ($eventDate == '')) {
				$eventDate = $eventDetailsData[0]['event_start_date'];
			}
		}
	} else if ($mode == "OnlineDirect") {
		//Online Single direct payments without login
		$status = 'Not initiated';
		$captured = 0;
		$paymentDetails = json_decode($paymentDetailsJSON, true);
		$eventDate = $paymentDetails[0]['eventDate'];
		$attending = $paymentDetails[0]['attending'];
		$gstin = $paymentDetails[0]['gstin'];
		$pannumber = $paymentDetails[0]['pannumber'];
		$courierPrasadam = $paymentDetails[0]['courierPrasadam'] ?? 'Yes';
	} else if ($mode == "BotPayment") {
		//Online Single direct payments via Telegram or elyments
		$status = 'Not initiated';
		$captured = 0;
		$paymentDetails = json_decode($paymentDetailsJSON, true);
		$eventDate = $paymentDetails[0]['eventDate'] ?? $eventDetailsData[0]['event_start_date'];
		$attending = $paymentDetails[0]['attending'] ?? 'No';
		$courierPrasadam = $paymentDetails[0]['courierPrasadam'] ?? 'Yes';
	} else {
		//offline multi payments
		echo ("<script>console.log('Processing Offline Payment for User ID: " . $user_id . ' event id:' . $event_id . "');</script>");
		//******* Discounts at Offline Payments STARTS ******	
		$sql = $wpdb->prepare("SELECT * FROM $usersCartatSankalpa WHERE status=0 AND user_id = %d AND event_id = %s", $user_id, $event_id);
		$userCartItemsAtSankalpa = $wpdb->get_results($sql, ARRAY_A);
		$sankalpaCount = $wpdb->num_rows;
		if ($sankalpaCount > 0) {
			foreach ($userCartItemsAtSankalpa as $userCartItemAtSankalpa) {
				$cart_amount = $userCartItemAtSankalpa['sevaamt'];
			}
			//check if the cart amount is different from the events sankalpa amount. This means discount is applied
			if ($sankalpaAmount != $cart_amount) {
				$sankalpaAmount	= 100 * intval($cart_amount);
			}
		}
		//******* Discounts at Offline Payments ENDS ******

		$paymentDetails = json_decode($paymentDetailsJSON, true);
		$paymenttype = $paymentDetails[0]['paymenttype']; //cash,card;
		$method = $paymentDetails[0]['method'];
		$pannumber = $paymentDetails[0]['pannumber'];
		$aadhar = $paymentDetails[0]['aadhar'];
		$eventDate = $paymentDetails[0]['eventDate'];
		$attending = $paymentDetails[0]['attending'];
		$courierPrasadam = $paymentDetails[0]['courierPrasadam'] ?? 'Yes';

		if ($eventDetailsData[0]['purpose'] == "Donation") {
			//if donation then Conducted on value at receipt has to be date on which donation is paid which is today
			$eventDate = date("Y-m-d");
		} else {
			//if eventdate is not set at time of selecting the event then the startdate has to be set 
			// eventDate for recurring events has to be date that is selected.
			if (($eventDate == null) || ($eventDate == '')) {
				$eventDate = $eventDetailsData[0]['event_start_date'];
			}
		}

		if ($paymenttype == "Razorpay") {

			$settlement_id = $paymentDetails[0]['settlement_id'];
			if ($settlement_id != null) {
				$status = 'settled';
				$captured = 2;
				$settled = '1'; //varchar
			} else {
				$status = 'Captured';
				$captured = 1;
			}
		} else {
			$status = 'settled';
			$captured = 2; //int
		}
	}

	$post_date = date('Y-m-d H:i:s', time());

	$knowHow = "Website";

	$data = array(
		'post_date' => $post_date,
		'fullname' => $fullname,
		'gender' => $gender,
		'email' => 	$email,
		'mobile' => $mobile,
		'address' => $address,
		'city' => $city,
		'state' => $state,
		'nakshatra' => $nakshatra,
		'gotra' => $gotra,
		'rashi' => $rashi,
		'pincode' => $pincode,
		'dateofbirth' => $dateofbirth,
		'pannumber' => $pannumber,
		'gstin' => $gstin,
		'attending' => $attending,
		'aadhar' => $aadhar,
		'courierPrasadam' => $courierPrasadam,
		'purpose' => $eventDetailsData[0]['purpose'],
		'sub_purpose' => $eventDetailsData[0]['sub_purpose'],
		'eventDate' => $eventDate,
		'eventID' => $eventDetailsData[0]['event_id'],
		'eventAt' => $eventDetailsData[0]['event_at'],
		'eventvenue' => $eventDetailsData[0]['event_venue'],
		'eventstate' => $eventDetailsData[0]['event_state'],
		'eventcity' => $eventDetailsData[0]['event_city'],
		'location' => $eventDetailsData[0]['location'],
		'gst_event' => $eventDetailsData[0]['gst_event'],
		'additionalsankalpa' => $additionalsankalpa,
		'sankalpaOptionID' => $sankalpaOptionID,
		'sankalpaOptionIDDescription' => $sankalpaOptionIDDescription,
		'amount' => $sankalpaAmount,
		'paymenttype' => $paymentDetails[0]['paymenttype'],
		'method' => $method,
		'chqddno' => $paymentDetails[0]['chqddno'],
		'chqdated' => $paymentDetails[0]['chqdated'],
		'bank' => $paymentDetails[0]['bank'],
		'totalCards' => $paymentDetails[0]['totalCards'],
		'cardAmounts' => $paymentDetails[0]['amounts'],
		'cardNumbers' => $paymentDetails[0]['cards'],
		'razorpay_payment_id' => $paymentDetails[0]['razorpay_payment_id'],
		'rp_email' => $paymentDetails[0]['rp_email'],
		'rp_phone' => $paymentDetails[0]['rp_phone'],
		'rz_amount' => $paymentDetails[0]['rz_amount'],
		'rz_fee' => $paymentDetails[0]['rz_fee'],
		'rz_taxes' => $paymentDetails[0]['rz_taxes'],
		'settlement_id' => $settlement_id,
		'cashCollectedBy' => $paymentDetails[0]['cashCollectedBy'],
		'cashCollectedOn' => $paymentDetails[0]['cashCollectedOn'],
		'cashCollecterID' => $paymentDetails[0]['cashCollecterID'],
		'cashCollecterRole' => $paymentDetails[0]['cashCollecterRole'],
		'knowHow' => $paymentDetails[0]['knowHow'],
		'status' => $status,
		'settled' => $settled,
		'captured' => $captured,
		'consentPrivacyPolicy' => 'Yes',
		'consentTermsConditions' => 'Yes',
		//'consentWeddingsTermsCondition' => $captured,
		'user_id' => $user_id,
		'champion_id' => $paymentDetails[0]['championID'],
		'championMode' => $paymentDetails[0]['championMode'],
		'pauth'     => get_current_user_id()
	);

	//print_r ($data); 
	// Insert the post into the database contrib table if its a new entry	
	if ($testingmode == 1) {
		$tablename = $wpdb->prefix . 'vds_contrib_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_contrib';
	}

	$wpdb->insert($tablename, $data);
	$savedContribID = $wpdb->insert_id;
	echo ("<script>console.log('Offline Payment : Contrib Data Inserted with ID : " . $savedContribID . "');</script>");
	error_log("2. Data for Contrib : " . json_encode($data), 3, CONTRIBGENERATELOG);
	if ($savedContribID) {
		$postid = get_next_contrib_postid($testingmode, $savedContribID);
		$vdsid =  "VDS/" . date("y/m/") . $postid;

		$update = [
			'postid' => $postid,
			'transid' => $postid,
			'vdsid' => $vdsid,
		];
		$wpdb->update($tablename, $update, ['id' => $savedContribID]);
		error_log("\n3. Updated Successfully PostId : " . $postid, 3, CONTRIBGENERATELOG);

		return 	$postid;
	} else {
		error_log("Could not generate post id properly for: " . json_encode($data), 3, CONTRIBGENERATELOG);
	}
}

function update_contrib_withpostid($id, $postid, $contribdata, $testingmode)
{
	global $wpdb;

	if ($testingmode == 1) {
		$tablename = $wpdb->prefix . 'vds_contrib_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_contrib';
	}

	if ($id != null) {
		$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $id);

		$param = array(
			'id' => $id
		);
	} else {
		$sql = $wpdb->prepare("SELECT * from $tablename where postid = %d", $postid);
		$param = array(
			'postid' => $postid
		);
	}

	$result = $wpdb->get_results($sql, ARRAY_A);
	$contribIDData = $wpdb->num_rows;

	if ($contribIDData == 1) {

		if ($wpdb->update($tablename, $contribdata, $param) === FALSE) {
			//show failure message
			echo "<script>console.log( '<br> Contrib Data of POST ID : " . $postid . "is NOT UPDATED' );</script>";
			var_dump($wpdb->print_error);
		} else {
			//show success message
			echo "<script>console.log( '<br> Contrib Data of POST ID : " . $postid . "is UPDATED' );</script>";

			// create transfer
			//createTransfer($postid);
		}

		$wpdb->flush();
	}
}

function createTransfer($postid, $testingmode = 1)
{
	error_log("\ntesting create transfer $postid\n", 3, '/tmp/makereceipt.log');
	global $wpdb;

	if (!defined('CREATETRANSFERS')) define('CREATETRANSFERS', ABSPATH . '../logs/createtransfers.log');


	if ($testingmode == 1) {
		$tablename = $wpdb->prefix . 'vds_contrib_testing';
	} else {
		$tablename = $wpdb->prefix . 'vds_contrib';
	}
	$sql = $wpdb->prepare("SELECT * from $tablename where postid = %d", $postid);
	$result = $wpdb->get_row($sql, ARRAY_A);
	$transfer_sub_purpose = $result['sub_purpose'];


	if ($result['razorpay_payment_id'] && in_array($result['sub_purpose'], ['Gaushala', 'Services', 'Vivaha', 'Wedding'])) {

		$transfer = getTransferAccount($result, $testingmode);

		$razorpay_payment_id = $result['razorpay_payment_id'];


		if ($testingmode == 1) {
			$url = "https://" . RKEY . ":" . RSECRET . "@api.razorpay.com/v1/payments/$razorpay_payment_id/transfers";
			error_log("\n 1.) Testing Mode create transfer : CALL CAPTURE API", 3, CREATETRANSFERS);
		} else {
			$url = "https://" . RKEY . ":" . RSECRET . "@api.razorpay.com/v1/payments/$razorpay_payment_id/transfers";
			error_log("\n 1.) Live Mode create transfer : CALL CAPTURE API - Sub Purpose : $transfer_sub_purpose", 3, CREATETRANSFERS);
		}

		$r = [
			"transfers" => [
				[
					"account" => $transfer['account'],
					"amount" => $transfer['amount'],
					"currency" => "INR",
					"notes" => [
						"vdsid" => $postid,
						"account" => $transfer['transfer'],
					],
				]
			]
		];


		$response = wp_remote_post_new($url, $r);

		error_log("\n 2.) Result : create transfer API: " . json_encode($response), 3, CREATETRANSFERS);
		if (array_key_exists('error', $response)) {
			$error_message = $response['error']['description'];
			return ['status' => false, 'error'    => $error_message];
		} else {
			$tran = $response['items'][0];
			$array = [
				'transfer_id'   =>  $tran['id'],
				'payment_id'   =>  $tran['source'],
				'account_id'   =>  $tran['recipient'],
				'amount'        =>  $tran['amount'],
				'created_at'    =>  $tran['created_at']
			];
			$wpdb->insert($wpdb->prefix . 'vds_rzp_transfers', $array);
			return ['status'    =>  true, 'id' => $wpdb->insert_id];
		}
	}
}

function getTransferAccount($result, $testingMode = 1)
{

	// can be Gaushala or Weddings . choose based on purpose and subpurpose
	switch ($result['sub_purpose']) {
		case 'Gaushala':
			$acc = 'Gaushala';
			break;
		case 'Services':
			$acc = 'Weddings';
			break;
		case 'Vivaha':
			$acc = 'Weddings';
			break;
		case 'Wedding':
			$acc = 'Weddings';
			break;
	}


	error_log("\n --START GetTransferAccount: $acc", 3, CREATETRANSFERS);

	$accounts = [
		'Gaushala'  => 'acc_M9jQpT87mzP7Nb',
		'Weddings'  =>  'acc_M9jM6wf7mR8z7S',
	];
	$transfer['account'] = $accounts[$acc];
	$transfer['amount'] = intval(($result['amount'] - $result['fee']) * 0.997058677);
	$transfer['transfer'] = $acc;
	return $transfer;
}

function send_receipts_from_contrib($postid, $testingmode)
{
	//send_email_receipts_from_contrib($postid);
	echo ("<script>console.log('f-standardfunctions:send_receipts_from_contrib :: Post ID : " . $postid . " Testing Mode:" . $testingmode . "');</script>");
	makereceipt_withcontrib($testingmode, $postid, 'email');
}

function send_email_receipts_from_contrib($postid, $testingmode)
{
	error_log("\n Start : " . $postid . " AND TESTING MODE: " . $testingmode . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');	
	global $wpdb;
	$GLOBALS['vds_last_contrib_email_sent'] = false;
	$mailgunApiBase = defined('MAILGUN_API_BASE') ? MAILGUN_API_BASE : 'https://api.mailgun.net';
	$mailgunApiKey = getenv('MAILGUN_API_KEY');
	if (!$mailgunApiKey && defined('MAILGUN_KEY')) {
		$mailgunApiKey = (string) MAILGUN_KEY;
	}
	if (empty($mailgunApiKey)) {
		error_log("\n Mailgun API key is missing\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		return false;
	}
	$mgClient = Mailgun::create($mailgunApiKey, $mailgunApiBase);
	$domain = "mg.vaidicpujas.org";
	$response = false;

	//$data = get_post_meta($postid);
	$data = json_decode(get_contrib_details(null, $postid, $testingmode), true);
	if (empty($data) || empty($data[0])) {
		error_log("\n No contrib data found for postid: " . $postid . " in mode: " . $testingmode . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		$GLOBALS['vds_last_contrib_email_sent'] = false;
		return false;
	}
	$subject = "Receipt from Vaidic Dharma Sansthan for your contribution";

	$name = $data[0]['fullname'] ?? '';
	$recipient = $data[0]['email'] ?? '';
	if (empty($recipient)) {
		error_log("\n Missing recipient email for postid: " . $postid . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		$GLOBALS['vds_last_contrib_email_sent'] = false;
		return false;
	}

	$receipt_no = $data[0]['receipt_no'];
	$event_id = $data[0]['eventID'];
	$eventID = $event_id;

	$eventAt = $data[0]['eventAt'] ?? '';
	$eventvenue = $data[0]['eventvenue'] ?? '';
	$eventcity = $data[0]['eventcity'] ?? '';
	$eventstate = $data[0]['eventstate'] ?? '';

	if ($eventAt != null) {
		$eventLocation = $eventAt . "/" . $eventcity . "/" . $eventstate;
	} else {
		$eventLocation = $eventvenue . "/" . $eventcity . "/" . $eventstate;
	}

	$eventDate = $data[0]['eventDate'] ?? '';
	$amount = "Rs. " . number_format(($data[0]['amount'] ?? 0) / 100, 2);

	$reason = strtoupper($data[0]['purpose']);
	$reason .= $data[0]['sub_purpose'] ? " - " . $data[0]['sub_purpose'] : "";
	$paymenttype = $data[0]['paymenttype'];

	$eventjson = get_event_details($event_id);
	$eventDetailsData = json_decode($eventjson, true);
	$eventname = $eventDetailsData[0]['event_name'] ?? '';
	$event_start_date  = $eventDetailsData[0]['event_start_date'] ?? '';
	$event_end_date = $eventDetailsData[0]['event_end_date'] ?? '';
	$event_start_time = $eventDetailsData[0]['event_start_time'] ?? '';
	$event_end_time = $eventDetailsData[0]['event_end_time'] ?? '';
	$special_note = $eventDetailsData[0]['special_note'] ?? '';
	$notes_to_email = $eventDetailsData[0]['notes_to_email'] ?? '';
	$organiser_id = $eventDetailsData[0]['organiser_id'] ?? null;
	$coordinator_id = intval($eventDetailsData[0]['coordinator_id'] ?? 0);

	$organiserjson = get_organiser_data($organiser_id);
	$organiserDetailsData = json_decode($organiserjson, true);
	$organisername = $organiserDetailsData[0]['organisername'] ?? '';
	$organiseremail  = $organiserDetailsData[0]['organiseremail'] ?? '';
	$organiserdistrict = $organiserDetailsData[0]['organiserdistrict'] ?? '';
	$organisercity = $organiserDetailsData[0]['organisercity'] ?? '';
	$organiserstate = $organiserDetailsData[0]['organiserstate'] ?? '';
	$organisermobile = $organiserDetailsData[0]['organisermobile'] ?? '';
	$organiserrole = $organiserDetailsData[0]['organiserrole'] ?? '';
	$organiserLocation = $organiserdistrict . "/" . $organisercity . "/" . $organiserstate;
	$coordinatorName = '';
	$coordinatorEmail = '';
	$coordinatorMobile = '';

	$sql = "SELECT a.ID, a.display_name  , a.user_email ,b.meta_value as mobile 
			FROM `wp_users` a
			left join `wp_usermeta` b on a.ID = b.user_id										
			WHERE a.`ID` = $coordinator_id			
			and b.`meta_key` IN ('mobile','mobile_number')
			ORDER BY a.ID DESC";
	$coordinatorDetails = $coordinator_id > 0 ? $wpdb->get_results($sql, ARRAY_A) : array();
	foreach ($coordinatorDetails as $coordinator) {
		$coordinatorName = $coordinator['display_name'];
		$coordinatorEmail  = $coordinator['user_email'];
		$coordinatorMobile = $coordinator['mobile'];
	}

	error_log("\n Receipt Dir Before  : " . PDF_DIR . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
	if (!defined('RECEIPT_DIR'))
	define('RECEIPT_DIR', PDF_DIR . '/receipts/');

	$attach_filename = (str_replace("/", "_", $postid) . ".pdf");
	$receipt = RECEIPT_DIR . $attach_filename;
	$email_txt_file = PDF_DIR . 'email.txt.php';
	$vds_branded_html = PDF_DIR . 'email_receipt_branded.html.php';
	$email_html_file = file_exists($vds_branded_html) ? $vds_branded_html : (PDF_DIR . 'email_receipt.html.php');

	ob_start();
	if (file_exists($email_txt_file)) {
		include $email_txt_file;
	} else {
		error_log("\n Missing email template file: " . $email_txt_file . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		echo "Dear " . $name . ",\n\nThank you for your contribution.\nReceipt No: " . $receipt_no;
	}
	$mail_txt = ob_get_clean();

	ob_start();
	if (file_exists($email_html_file)) {
		include $email_html_file;
	} else {
		error_log("\n Missing email template file: " . $email_html_file . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		echo nl2br($mail_txt);
	}
	$mail_html = ob_get_clean();

	//echo $mail_html;

	if (!file_exists($receipt)) {
		error_log("\n Receipt attachment missing for postid: " . $postid . " at path: " . $receipt . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
	}

	$params = array(
		'from'    => 'Vaidic Dharma Sansthan <info@vaidicpujas.org>',
		'to'      => $recipient,
		'subject' => $subject,
		'text'    => $mail_txt,
		'html'    => $mail_html,
		'v:vds' => (string)$postid,
		'o:tracking' => "yes",
		'o:tracking-clicks' => "false",
		'o:tracking-opens'	=> "yes"
	);

	if (file_exists($receipt)) {
		$params['attachment'] = array(
			array(
				'filename' => $attach_filename,
				'filePath' => $receipt
			)
		);
	}

	try {
		$response = $mgClient->messages()->send($domain, $params);
		error_log("\n" . json_encode($response) . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		$GLOBALS['vds_last_contrib_email_sent'] = true;
	} catch (\Throwable $th) {
		error_log("\n Mailgun send failed for postid: " . $postid . " Error: " . $th->getMessage() . "\n", 3, '/var/www/www/logs/mailgunnewlogs.log');
		$GLOBALS['vds_last_contrib_email_sent'] = false;
		return false;
	}
	return $response;
}


function send_email_wedding($wid, $emailPurpose, $testingMode)
{
	global $wpdb;
	$mgClient = Mailgun::create(MAILGUN_KEY, 'https://api.mailgun.net');
	$domain = "mg.vaidicpujas.org";

	if ($emailPurpose == "service_created") {
		$tablename = $wpdb->prefix . 'vds_wedding_services_by_wid';
		$sqlService = $wpdb->prepare("SELECT * from $tablename where id = %d", $wid);
		$service = $wpdb->get_results($sqlService, ARRAY_A);

		$wid = $service[0]['wid'];
		$package_id = $service[0]['package_id'];
		$package_name = $service[0]['package_name'];
		$comments = $service[0]['comments'];
		$quantity = $service[0]['quantity'];
		$servicedays = $service[0]['servicedays'];
		$status_of_order = $service[0]['status_of_order'];
		$package_cost = $service[0]['package_cost'];
		$total_package_cost = $service[0]['total_package_cost'];
	}

	if ($testingMode == 1) {
		$tablename = $wpdb->prefix . 'vds_wedding_request_test';
	} else {
		$tablename = $wpdb->prefix . 'vds_wedding_request';
	}

	$sql = $wpdb->prepare("SELECT * from $tablename where id = %d", $wid);
	$data = $wpdb->get_results($sql, ARRAY_A);

	$name = $data[0]['fullname'];
	$recipient = $data[0]['user_email'];

	$eventname = $data[0]['event_name'];
	$event_start_date = $data[0]['event_start_date'];
	$event_end_date = $data[0]['event_end_date'];
	$event_start_time = $data[0]['event_start_time'];
	$event_end_time = $data[0]['event_end_time'];
	$muhurtham_date = $data[0]['muhurtham_date'];
	$muhurtham_time = $data[0]['muhurtham_time'];
	$event_ashram = $data[0]['event_ashram'];
	$event_venue = $data[0]['event_venue'];
	$eventcity = $data[0]['eventcity'];
	$eventstate = $data[0]['eventstate'];
	$creation_date = $data[0]['creation_date'];
	$guest_stay_count = $data[0]['guest_stay_count'];
	$guest_nostay_count = $data[0]['guest_nostay_count'];
	$services_interested = $data[0]['services_interested'];
	$questions_on_event = $data[0]['questions_on_event'];

	$reason = $data[0]['purpose'] . " - " . $data[0]['sub_purpose'];
	$eventLocation = $event_ashram . "/" . $event_venue;
	$status_of_samskara = $data[0]['status_of_samskara'];

	if ($emailPurpose == "service_created") {
		$subject = "New Service Request for " . $reason . " [ Status : " . $status_of_order . " ]";
	} else {
		if ($status_of_samskara == "Requested") {
			$subject = "New Request for " . $reason . " [ Status : " . $status_of_samskara . " ]";
		} else {
			$subject = "Updates for " . $reason . " [ Status : " . $status_of_samskara . " ]";
		}
	}

	$first_name = $data[0]['first_name'];
	$last_name = $data[0]['last_name'];
	$requestorname = $first_name . " " . $last_name;
	$requestormobile = $data[0]['mobile_number'];
	$requestoremail = $data[0]['user_email'];
	$city = $data[0]['city'];
	$state = $data[0]['state'];
	$pincode = $data[0]['pincode'];
	$requestorLocation = $city . "," . $state . " " . $pincode;
	$requestor_relation = $data[0]['requestor_relation'];

	if (!defined('EMAILFORMAT_DIR'))
		define('EMAILFORMAT_DIR', PDF_DIR . '/emailformat/');

	$attach_filename = ""; //note this should have fileextension i.e TarpanVidhi.pdf
	$receipt = EMAILFORMAT_DIR . $attach_filename;

	ob_start();
	include EMAILFORMAT_DIR . 'email.wedding.txt.php';
	$mail_txt = ob_get_clean();

	ob_start();
	include EMAILFORMAT_DIR . 'email.wedding.html.php';
	$mail_html = ob_get_clean();

	//echo $mail_html;
	if ($emailPurpose == "service_created") {
		$coordinator_email = $service[0]['coordinator_email'];
		//$coordinator_email = "vkumaraguru@gmail.com";
		$recipient = $coordinator_email . "," . "vaidicvivaha@gmail.com,weddings@vaidicpujas.org,kumar.venkat.tj@gmail.com";
	} else {
		$recipient = 'vaidicvivaha@gmail.com,weddings@vaidicpujas.org,kumar.venkat.tj@gmail.com';
	}

	# Make the call to the client.
	$params = array(
		'from'    => 'Vaidic Dharma Sansthan <info@vaidicpujas.org>',
		'to'      => $recipient,
		'subject' => $subject,
		'text'    => $mail_txt,
		'html'    => $mail_html,
		'o:tracking-clicks' => "false"
	);
	$response = $mgClient->messages()->send($domain, $params);

	return $response;
}


function create_user_vds($data)
{
	if (filter_var($data['email_address'], FILTER_VALIDATE_EMAIL) !== false) {
		$user = get_user_by('email', $data['email_address']);
		if ($user) {
			return $user->id;
		} else {
			$name = $data['first_name'] . "-" . $data['last_name'];
			$name = strtolower(str_replace(" ", "_", $name));
			$check = get_user_by('login', $name);
			if ($check) $name .= '_03';
			$userdata = array(
				'user_login' => $name,
				'user_pass' => md5(rand()),
				'user_email' => $data['email_address'],
				'first_name' => $data['first_name'],
				'last_name' => $data['last_name'],
				'role' => $data['role'] ?? 'subscriber'
			);
			$user_id = wp_insert_user($userdata);
			return $user_id;
		}
	}
	return null;
}

function vds_get_organiser_wp_user($data)
{

	try {
		$user = get_user_by('email', $data['email']);
		if ($user) {
			$user_id = $user->ID;
		} else {
			$uname = $data['name'];
			list($first_name, $last_name) = explode(" ", $uname, 2) + array('', '');
			$base_login = sanitize_user(strtolower(str_replace(" ", "_", $uname)), true);
			if ($base_login === '') {
				$base_login = 'organiser';
			}
			$uname = $base_login;
			$iteration = 1;
			while (get_user_by('login', $uname)) {
				$uname = $base_login . $iteration;
				$iteration++;
			}

			$userdata = array(
				'user_login' => $uname,
				'user_pass' => md5(rand()),
				'user_email' => $data['email'],
				'first_name' => $first_name,
				'last_name' => $last_name,
				'role' => 'organiser'
			);
			$user_id = wp_insert_user($userdata);
			if (is_wp_error($user_id)) {
				$user_id = 0;
			}
		}

		$data['wp_user'] = $user_id;

		return $data;
	} catch (\Throwable $th) {
		$data['wp_user'] = 0;
		return $data;
	}
}

// Reuse an existing host/organiser row when the browser-side lookup did not fill the hidden IDs,
// so the same person is not inserted twice.
function vds_resolve_event_host_organiser_ids($hostid, $email, $organiserid, $organiseremail)
{
	global $wpdb;

	if (empty($hostid) && !empty($email)) {
		$hostid = $wpdb->get_var($wpdb->prepare(
			"SELECT id FROM {$wpdb->prefix}vds_host WHERE email = %s ORDER BY id DESC LIMIT 1",
			$email
		));
	}

	if (empty($organiserid) && !empty($organiseremail)) {
		$organiserid = $wpdb->get_var($wpdb->prepare(
			"SELECT id FROM {$wpdb->prefix}vds_organiser WHERE email = %s ORDER BY id DESC LIMIT 1",
			$organiseremail
		));
	}

	return array('host_id' => $hostid, 'organiser_id' => $organiserid);
}

// wp_vds_host.mobile and wp_vds_organiser.mobile are varchar(10); keep 10 digits only.
function vds_normalize_mobile($mobile)
{
	$mobile = preg_replace('/\D/', '', (string) $mobile);

	return (strlen($mobile) > 10) ? substr($mobile, -10) : $mobile;
}

