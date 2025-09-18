<?php
// Populates a listBox from the Rooms table where the current status of the room is available
// Szymon Stepniak
// c00300283
    include "db.inc.php"; //connecting db
	date_default_timezone_set('UTC');
    $sql = "SELECT RoomID, Type, CostPerNight, TelephoneExtensionNumber, SpecialNotes FROM Rooms WHERE CurrentStatus='Available' AND DeletedFlag=0";
    if (!$result = mysqli_query($con,$sql))
        {
            die('Error in querying the database'. mysqli_error($con));

        }

    echo "<br><select name='listbox' id='listbox' onclick= 'populate()'>";
    while($row = mysqli_fetch_array($result))
    {
		$id = $row['RoomID'];
        $type = $row['Type'];
        $CostPerNight = $row['CostPerNight'];
        $TeleNum = $row['TelephoneExtensionNumber'];
        $SpecialNotes = $row['SpecialNotes'];
      
        
		$allText = "$id,$type,$CostPerNight,$TeleNum,$SpecialNotes,$Status";

		echo "<option value= '$allText'>$id,$type</option>";
    }

    echo "</select>";
    mysqli_close($con);
?>