<?php
    include 'db.inc.php';
    date_default_timezone_set("UTC");
    echo "The details sent down are: <br>";
    
    echo "Room Type :" . $_POST['roomtype'] . "<br>";
    echo "Price is :" . $_POST['price'] . "<br>";
    echo "Email Address is :" . $_POST['teleExtension'] . "<br>";

    $sql = "Insert into Rooms (Type,CostPerNight,TelephoneExtensionNumber,SpecialNotes) VALUES ('$_POST[roomtype]','$_POST[price]','$_POST[teleExtension]','$_POST[specialNotes]')";
    
    if (!mysqli_query($con,$sql))
    {
        die ("An error in the SQL Query: " . mysqli_error($con) );
    }
    echo "<br>A record has been added for " . $_POST['roomtype'] .".";
    
    mysqli_close($con);
    
    ?>
    <form action = "addroom.html" method = "POST">
    <br>
        <input type="submit" value="Return to Insert Page"/>
    </form>
