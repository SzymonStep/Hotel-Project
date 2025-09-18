<?php
// Populates a listBox from the Guest table to display the guestID the first and last name of the guest
// Szymon Stepniak
// c00300283
    include "db.inc.php"; //connecting db
	date_default_timezone_set('UTC');
    $sql = "SELECT GuestID, FirstName, Surname FROM Guests WHERE DeletedFlag=0";
    if (!$result = mysqli_query($con,$sql))
        {
            die('Error in querying the database'. mysqli_error($con));

        }

    echo "<br><select name='listbox1' id='listbox1' onclick= 'populate1()'>";
    while($row = mysqli_fetch_array($result))
    {	
		$id = $row['GuestID'];
        $fname = $row['FirstName'];
        $sname = $row['Surname'];
		$allText = "$id,$fname,$sname";

		echo "<option value= '$allText'>$id,$fname $sname</option>";
    }

    echo "</select>";
    mysqli_close($con);
?>