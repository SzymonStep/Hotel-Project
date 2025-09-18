<?php
    include 'db.inc.php';
    date_default_timezone_set('UTC');
	

$sql = "UPDATE Rooms SET Type ='$_POST[amendRoomType]',CostPerNight ='$_POST[amendCostPerNight]', TelephoneExtensionNumber ='$_POST[amendTeleExtension]', SpecialNotes ='$_POST[amendSpecialNotes]',CurrentStatus ='$_POST[amendCurrentStatus]' WHERE RoomID = '$_POST[amendRoomId]'";


    if(!mysqli_query($con,$sql))
        {
            echo "Error".mysqli_error($con);
        }
    else
        {
            if(mysqli_affected_rows($con)>0)
                {
                    echo mysqli_affected_rows($con)."Record(s) updated <br>";
                    echo "Room ID ". $_POST['amendRoomId']." ".$_POST['amendRoomType']." ".$_POST['amendCostPerNight']." ". $_POST['amendTeleExtension']." ".$_POST['amendSpecialNotes']." ". $_POST['amendCurrentStatus']. " "." Has been updated";
                }
            else
                {
                    echo"No records were changed";
                }
        }
    mysqli_close($con);
?>
<form action ="AmendViewRoom.html.php" method="POST">
<input type="submit" value="Return to previous Screen">
</form>
