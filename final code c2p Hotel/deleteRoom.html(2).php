<?php
include 'db.inc.php';
date_default_timezone_set('UTC');

$deleteMessage = ''; // Variable to hold the deletion message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE Rooms set DeletedFlag = 1 WHERE RoomID = '$_POST[deleteRoomID]'";

    if (!mysqli_query($con, $sql)) {
        $deleteMessage = "Error: " . mysqli_error($con);
    } else {
        if (mysqli_affected_rows($con) > 0) {
            $deleteMessage = mysqli_affected_rows($con) . " Record(s) Deleted <br>";
            $deleteMessage .= "Guest ID " . $_POST['deleteRoomID'] . " " . $_POST['deleteRoomType'] . " " . $_POST['deleteCostPerNight'] . " " . $_POST['deleteSpecialNotes'] . " " . $_POST['deleteCurrentStatus'] .  " Has been deleted";
        } else {
            $deleteMessage = "No records were changed";
        }
    }
    mysqli_close($con);
}
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
		<link rel="webiste icon" value="png" href="../../C2PLogoNew.png">
    <title>Delete Room</title>
</head>

<body>
   <!-- Burger icon that will toggle the sidebar -->
    <div class="burger-menu">&#9776;</div>
    <div class="page-header">
        <h1>Delete Room</h1>
        <a href="../../home.html"><img src="../../C2PLogoNew.png" alt="C2P Hotel Logo" class="logo"></a>
    </div>
	<!-- Sidebar navigation -->
	<?php include '../../sidebar.php'; ?>
    <div class="content">
        <script>
            // Function to handle form submission
            function confirmCheck() {
                var response = confirm('Are You sure you want to delete this Room?');
                if (response) {
                    document.getElementById("deleteRoomID").disabled = false;
                    document.getElementById("deleteRoomType").disabled = false;
                    document.getElementById("deleteCostPerNight").disabled = false;
                    document.getElementById("deleteSpecialNotes").disabled = false;
                    document.getElementById("deleteCurrentStatus").disabled = false;

                    return true;  // Validate before submitting
                } else {
                    populate();
                    toggleLock();
                    return false;
                }
            }

            // Function to toggle the lock/unlock on the form fields
            function toggleLock() {
                if (document.getElementById("amendView").value == "Delete Guest") {
                    document.getElementById("deleteRoomType").disabled = false;
                    document.getElementById("deleteCostPerNight").disabled = false;
                    document.getElementById("deleteSpecialNotes").disabled = false;
                    document.getElementById("deleteCurrentStatus").disabled = false;
                    document.getElementById("delete").value = "View Details";
                }
            }

            // Function to populate fields
            function populate() {
                var sel = document.getElementById("listbox");
                var result = sel.options[sel.selectedIndex].value;
                var personDetails = result.split(',');

                document.getElementById("deleteRoomID").value = personDetails[0];
                document.getElementById("deleteRoomType").value = personDetails[1];
                document.getElementById("deleteCostPerNight").value = personDetails[2];
                document.getElementById("deleteSpecialNotes").value = personDetails[3];
                document.getElementById("deleteCurrentStatus").value = personDetails[4];
            }
        </script>

        <form action="deleteRoom.html.php" method="POST" onsubmit="return confirmCheck()">
            <fieldset>
                <legend>Room Details</legend>
                <div class="centered-select">
                    <div class="inputbox"><?php include 'RoomListBox.php'; ?></div>
                </div>
                <!-- Grouping all input fields in one container -->
                <div class="input-fields">
                    <div class="inputbox">
                        <label for="deleteRoomID">Room ID</label>
                        <input type="text" name="deleteRoomID" id="deleteRoomID" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="deleteRoomTpe">Room Type</label>
                        <input type="text" name="deleteRoomType" id="deleteRoomType" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="deleteCostPerNight">Cost Per Night</label>
                        <input type="text" name="deleteCostPerNight" id="deleteCostPerNight" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="deleteSpecialNotes">Special Notes</label>
                        <input type="text" name="deleteSpecialNotes" id="deleteSpecialNotes" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="deleteCurrentStatus">Current Status</label>
                        <input type="text" name="deleteCurrentStatus" id="deleteCurrentStatus" disabled><br><br>
                    </div>
                </div>
                <div class="myButton">
                    <input type="submit" value="Delete Room" id="delete" onclick="toggleLock()">
					<input type="reset" value="Clear" name="reset" />
                </div>
            </fieldset>
        </form>
				  <!-- Display the deletion message above the dropdown -->
      <?php if ($deleteMessage) : ?>
        <div class="delete-message">
          <?php echo $deleteMessage; ?>
        </div>
      <?php endif; ?>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ===== SIDEBAR =====
            const burger = document.querySelector('.burger-menu');
            const sidebar = document.querySelector('.sidebar');

            // Toggle sidebar on burger click
            burger.addEventListener('click', (e) => {
                e.stopPropagation();
                sidebar.classList.toggle('open');
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', (e) => {
                if (!sidebar.contains(e.target) && !e.target.classList.contains('burger-menu')) {
                    sidebar.classList.remove('open');
                }
            });

            // ===== DROPDOWNS =====
            const dropdowns = document.querySelectorAll('.dropdown');
            let activeDropdown = null;

            dropdowns.forEach(dropdown => {
                const content = dropdown.querySelector('.dropdown-content');

                // Show dropdown on hover
                dropdown.addEventListener('mouseenter', () => {
                    if (activeDropdown) {
                        activeDropdown.classList.remove('visible');
                    }
                    content.classList.add('visible');
                    activeDropdown = content;
                });

                // Hide dropdown with delay
                dropdown.addEventListener('mouseleave', () => {
                    setTimeout(() => {
                        if (!content.matches(':hover')) {
                            content.classList.remove('visible');
                            activeDropdown = null;
                        }
                    }, 10);
                });

                // Keep dropdown open when hovering its content
                content.addEventListener('mouseenter', () => {
                    clearTimeout();
                    content.classList.add('visible');
                });

                // Hide dropdown when leaving its content
                content.addEventListener('mouseleave', () => {
                    content.classList.remove('visible');
                    activeDropdown = null;
                });
            });
        });
    </script>
</body>
</html>