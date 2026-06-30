<?php

include 'db.php';

# EDIT MODE LOGIC: Fetch existing data
$p_edit = false; $p_id = ""; $p_name = ""; $p_gender = ""; $p_city = "";
$a_edit = false; $a_id = ""; $a_name = ""; $a_city = "";
$f_edit = false; $f_id = ""; $f_date = ""; $f_time = ""; $f_src = ""; $f_dest = "";

if(isset($_GET['edit_p'])) {
    $p_edit = true; $id = $_GET['edit_p'];
    $res = mysqli_query($conn, "SELECT * FROM passenger WHERE pid = '$id'");
    $row = mysqli_fetch_assoc($res);
    if($row) { $p_id = $row['pid']; $p_name = $row['pname']; $p_gender = $row['pgender']; $p_city = $row['pcity']; }
}
if(isset($_GET['edit_a'])) {
    $a_edit = true; $id = $_GET['edit_a'];
    $res = mysqli_query($conn, "SELECT * FROM agency WHERE aid = '$id'");
    $row = mysqli_fetch_assoc($res);
    if($row) { $a_id = $row['aid']; $a_name = $row['aname']; $a_city = $row['acity']; }
}
if(isset($_GET['edit_f'])) {
    $f_edit = true; $id = $_GET['edit_f'];
    $res = mysqli_query($conn, "SELECT * FROM flight WHERE fid = '$id'");
    $row = mysqli_fetch_assoc($res);
    if($row) { $f_id = $row['fid']; $f_date = $row['fdate']; $f_time = $row['departure_time']; $f_src = $row['src']; $f_dest = $row['dest']; }
}

# PASSENGER SAVE
if(isset($_POST['save_passenger'])){
    $pid = mysqli_real_escape_string($conn, $_POST['pid']); 
    $pname = mysqli_real_escape_string($conn, $_POST['pname']); 
    $pgender = $_POST['pgender']; 
    $pcity = mysqli_real_escape_string($conn, $_POST['pcity']);
    $sql = "INSERT INTO passenger (pid, pname, pgender, pcity) VALUES ('$pid', '$pname','$pgender','$pcity')";
    if(mysqli_query($conn, $sql)){
        echo "<div id='message' class='success'>Passenger Saved Successfully</div>";
    }
}
if(isset($_POST['update_passenger'])){
    $old_pid = $_POST['old_pid']; $pid = $_POST['pid']; $pname = $_POST['pname']; $pgender = $_POST['pgender']; $pcity = $_POST['pcity'];
    $sql = "UPDATE passenger SET pid='$pid', pname='$pname', pgender='$pgender', pcity='$pcity' WHERE pid='$old_pid'";
    mysqli_query($conn, $sql);
    header("Location: "); exit();
}

# AGENCY SAVE
if(isset($_POST['save_agency'])){
    $aid = $_POST['aid']; $aname = $_POST['aname']; $acity = $_POST['acity'];
    mysqli_query($conn, "INSERT INTO agency (aid, aname, acity) VALUES ('$aid', '$aname','$acity')");
    echo "<div id='message' class='success'>Agency Saved Successfully</div>";
}
if(isset($_POST['update_agency'])){
    $old_aid = $_POST['old_aid']; $aid = $_POST['aid']; $aname = $_POST['aname']; $acity = $_POST['acity'];
    mysqli_query($conn, "UPDATE agency SET aid='$aid', aname='$aname', acity='$acity' WHERE aid='$old_aid'");
    header("Location: data.php"); exit();
}

# FLIGHT SAVE
if(isset($_POST['save_flight'])){
    $fid = $_POST['fid']; $fdate = $_POST['fdate']; $time = $_POST['departure_time']; $src = $_POST['src']; $dest = $_POST['dest'];
    mysqli_query($conn, "INSERT INTO flight (fid, fdate, departure_time, src, dest) VALUES ('$fid', '$fdate','$time','$src','$dest')");
    echo "<div id='message' class='success'>Flight Saved Successfully</div>";
}
if(isset($_POST['update_flight'])){
    $old_fid = $_POST['old_fid']; $fid = $_POST['fid']; $fdate = $_POST['fdate']; $time = $_POST['departure_time']; $src = $_POST['src']; $dest = $_POST['dest'];
    mysqli_query($conn, "UPDATE flight SET fid='$fid', fdate='$fdate', departure_time='$time', src='$src', dest='$dest' WHERE fid='$old_fid'");
    header("Location: data.php"); exit();
}
# BOOKING SAVE
if(isset($_POST['save_booking'])){
    $pid = mysqli_real_escape_string($conn, $_POST['pid']); 
    $aid = mysqli_real_escape_string($conn, $_POST['aid']); 
    $fid = mysqli_real_escape_string($conn, $_POST['fid']); 
    $fdate = mysqli_real_escape_string($conn, $_POST['fdate']);
    
    $sql = "INSERT INTO booking (pid, aid, fid, fdate) VALUES ('$pid','$aid','$fid','$fdate')";
    if(mysqli_query($conn, $sql)){
        echo "<div id='message' class='success'>Booking Saved Successfully</div>";
    } else {
        echo "<div id='message' style='background: #e74c3c; color: white; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Flight Booking System</title>

 <link rel="stylesheet" href="style.css"> 

</head>

<body>

<h1>Flight Booking System</h1>

<div style="text-align: center; margin-bottom: 20px;">
    <a href="data.php" style="color: white; font-weight: bold; text-decoration: none; background: #c33764; padding: 10px 20px; border-radius: 8px; box-shadow: 2px 2px 5px rgba(0,0,0,0.3);">View Database Records</a>
</div>

<!-- PASSENGER FORM -->

<h2>Passenger Form</h2>

<form method="POST">
    <input type="hidden" name="old_pid" value="<?php echo $p_id; ?>">
    Passenger ID:
<input type="text" name="pid" value="<?php echo $p_id; ?>" required>&nbsp;&nbsp;

Name:
<input type="text" name="pname" value="<?php echo $p_name; ?>" required>

&nbsp;&nbsp;

Gender:
<select name="pgender">
    <option value="">Select</option>
    <option value="Male" <?php if($p_gender == 'Male') echo 'selected'; ?>>Male</option>
    <option value="Female" <?php if($p_gender == 'Female') echo 'selected'; ?>>Female</option>
    <option value="Other" <?php if($p_gender == 'Other') echo 'selected'; ?>>Other</option>
</select>

&nbsp;&nbsp;

City:
<input type="text" name="pcity" value="<?php echo $p_city; ?>" required>

<br><br>
<input type="submit" name="<?php echo $p_edit ? 'update_passenger' : 'save_passenger'; ?>" value="<?php echo $p_edit ? 'Update Passenger' : 'Save Passenger'; ?>">

</form>

<hr>

<!-- AGENCY FORM -->

<h2>Agency Form</h2>

<form method="POST">
    <input type="hidden" name="old_aid" value="<?php echo $a_id; ?>">
    Agency ID:
<input type="text" name="aid" value="<?php echo $a_id; ?>" required>&nbsp;&nbsp;

Agency Name:
<input type="text" name="aname" value="<?php echo $a_name; ?>" required>

&nbsp;&nbsp;

Agency City:
<input type="text" name="acity" value="<?php echo $a_city; ?>" required>

<br><br>
<input type="submit" name="<?php echo $a_edit ? 'update_agency' : 'save_agency'; ?>" value="<?php echo $a_edit ? 'Update Agency' : 'Save Agency'; ?>">

</form>

<hr>

<!-- FLIGHT FORM -->

<h2>Flight Form</h2>

<form method="POST">
    <input type="hidden" name="old_fid" value="<?php echo $f_id; ?>">
    Flight ID:
<input type="text" name="fid" value="<?php echo $f_id; ?>" required>&nbsp;&nbsp;

Flight Date:
<input type="date" name="fdate" value="<?php echo $f_date; ?>" required>

Departure Time:
<input type="time" name="departure_time" value="<?php echo $f_time; ?>" required>

&nbsp;&nbsp;

Source:
<input type="text" name="src" value="<?php echo $f_src; ?>" required>

&nbsp;&nbsp;

Destination:
<input type="text" name="dest" value="<?php echo $f_dest; ?>" required>

<br><br>
<input type="submit" name="<?php echo $f_edit ? 'update_flight' : 'save_flight'; ?>" value="<?php echo $f_edit ? 'Update Flight' : 'Save Flight'; ?>">

</form>
<hr>

<!-- BOOKING FORM -->

<h2>Booking Form</h2>

<form method="POST">

Passenger ID:

<select name="pid" required>

<option value="">Select Passenger ID</option>

<?php

$pquery = "SELECT * from passenger";

$presult = mysqli_query($conn,$pquery);

while($prow = mysqli_fetch_assoc($presult)){

?>

<option value="<?php echo $prow['pid']; ?>">

<?php echo $prow['pid']; ?>

</option>

<?php

}

?>

</select>

&nbsp;&nbsp;

Agency ID:

<select name="aid" required>

<option value="">Select Agency ID</option>

<?php

$aquery = "SELECT * FROM agency";

$aresult = mysqli_query($conn,$aquery);

while($arow = mysqli_fetch_assoc($aresult)){

?>

<option value="<?php echo $arow['aid']; ?>">

<?php echo $arow['aid']; ?>

</option>

<?php

}

?>

</select>

&nbsp;&nbsp;

Flight ID:

<select name="fid" required>

<option value="">Select Flight ID </option>

<?php

$fquery = "SELECT * FROM flight";

$fresult = mysqli_query($conn,$fquery);

while($frow = mysqli_fetch_assoc($fresult)){

?>

<option value="<?php echo $frow['fid']; ?>">

<?php echo $frow['fid']; ?>



</option>

<?php

}

?>

</select>

&nbsp;&nbsp;

Flight Date:

<select name="fdate" required>

<option value="">Select Flight date </option>

<?php

$fquery = "SELECT * FROM flight";

$fresult = mysqli_query($conn,$fquery);

while($frow = mysqli_fetch_assoc($fresult)){

?>

<option value="<?php echo $frow['fdate']; ?>">

<?php echo $frow['fdate']; ?>



</option>

<?php

}

?>

</select>

&nbsp;&nbsp;

<br><br>
<input type="submit" name="save_booking" value="Save Booking">

</form>
<hr>
<footer style="text-align: center; margin-top: 40px; text-decoration: none; color: #020202; font-size: 14px;">
    &copy; <?php echo date("Y"); ?>   Flight Booking System. All rights reserved.
</footer>




<script>

setTimeout(function(){

    let msg = document.getElementById("message");

    if(msg){

        msg.style.display = "none";

    }

},2000);

</script>

</body>

</html>