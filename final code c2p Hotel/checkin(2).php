<?php
//this inserts data necessary to checkin into the GuestStays table
//checks if the data in post are empty
//updates the room status to occupied with the room thats in post
//matches the GuestID of the guest in the guest table and the GuestStays table
//Szymon Stepniak
//C00300283
include 'db.inc.php';

// Ensure POST data is set before using it, using null coalescing operator (??) to handle missing values
$amendRoomId = $_POST['amendRoomId'] ?? null; // Retrieves 'amendRoomId' from POST request, or sets it to null if not provided
$guestID = $_POST['guestID'] ?? null; // Retrieves 'guestID' from POST request, or sets it to null if not provided
$numberInGroup = $_POST['numberIngroup'] ?? null; // Retrieves 'numberIngroup' from POST request, or sets it to null if not provided

// Check if 'amendRoomId' is set, otherwise terminate script with an error message
if ($amendRoomId === null) {
    die("Error: Room ID is not set."); // Stops execution and displays error if 'amendRoomId' is missing
}

// Check if 'guestID' is set, otherwise terminate script with an error message
if ($guestID === null) {
    die("Error: Guest ID is not set."); // Stops execution and displays error if 'guestID' is missing
}

// Check if 'numberInGroup' is set, otherwise terminate script with an error message
if ($numberInGroup === null) {
    die("Error: Number of people is not set."); // Stops execution and displays error if 'numberIngroup' is missing
}

// Get the current date for CheckInDate
$checkInDate = date("Y-m-d");

// Insert the guest stay into the GuestStays table
$sqlInsertGuestStay = "INSERT INTO GuestStays (GuestID, RoomID, CheckInDate, NumberInGroup) 
                        VALUES ('$guestID', '$amendRoomId', '$checkInDate', '$numberInGroup')";

if (!mysqli_query($con, $sqlInsertGuestStay)) {
    die("Error inserting guest stay: " . mysqli_error($con));
}

// Update the room status to 'Occupied' where RoomID matches
$sqlroom = "UPDATE Rooms SET CurrentStatus='Occupied' WHERE RoomID='$amendRoomId'";

if (!mysqli_query($con, $sqlroom)) {
    die("Error updating room status: " . mysqli_error($con));
}

// Get the guestID that matches the given guest from Guests table and ensure it's linked in GuestStays
$sqlguestStay = "SELECT Guests.guestID 
                 FROM Guests 
                 INNER JOIN GuestStays ON Guests.guestID = GuestStays.guestID 
                 WHERE Guests.guestID = '$guestID'";

$result = mysqli_query($con, $sqlguestStay);
if (!$result) {
    die("Error fetching guest data: " . mysqli_error($con));
}

// Check if we got a valid guest ID
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $matchedGuestID = $row['guestID'];

    echo "<br>Guest with ID $matchedGuestID has been checked into room $amendRoomId successfully!";
} else {
    die("Error: No matching guest found in GuestStays.");
}

// Close the database connection
mysqli_close($con);
?>

<!-- Check-in confirmation form -->
<form action="checkin.html.php" method="POST">
    <input type="submit" value="Go Back">
</form>