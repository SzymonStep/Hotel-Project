<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
		<link rel="webiste icon" value="png" href="../../C2PLogoNew.png">
    <title>Amend/View Guest</title>
</head>

<body>
  <!-- Burger icon that will toggle the sidebar -->
    <div class="burger-menu">&#9776;</div>
    <div class="page-header">
        <h1>Amend/View Room</h1>
        <a href="../../home.html"><img src="../../C2PLogoNew.png" alt="C2P Hotel Logo" class="logo"></a>
    </div>
    	<!-- Sidebar navigation -->
	<?php include '../../sidebar.php'; ?>

    <div class="content">
        <script>

            // Function to handle form submission
            function confirmCheck() {
                var response = confirm('Are these details correct?');
                if (response) {
                    document.getElementById("amendRoomId").disabled = false;
                    document.getElementById("amendRoomType").disabled = false;
                    document.getElementById("amendCostPerNight").disabled = false;
                    document.getElementById("amendTeleExtension").disabled = false;
                    document.getElementById("amendSpecialNotes").disabled = false;
                    document.getElementById("amendCurrentStatus").disabled = false;
                    return true;  // Validate before submitting
                } else {
                    populate();
                    toggleLock()

                    return false;
                }
            }

            // Function to toggle the lock/unlock on the form fields
            function toggleLock() {
                if (document.getElementById("amendView").value == "Amend Details") {
                    document.getElementById("amendRoomType").disabled = false;
                    document.getElementById("amendCostPerNight").disabled = false;
                    document.getElementById("amendTeleExtension").disabled = false;
                    document.getElementById("amendSpecialNotes").disabled = false;
                    document.getElementById("amendCurrentStatus").disabled = true;
                    document.getElementById("amendViewbutton").value = "View Details";
                } else {

                    document.getElementById("amendRoomType").disabled = true;
                    document.getElementById("amendCostPerNight").disabled = true;
                    document.getElementById("amendTeleExtension").disabled = true;
                    document.getElementById("amendSpecialNotes").disabled = true;
                    document.getElementById("amendCurrentStatus").disabled = false;
                    document.getElementById("amendemail").disabled = true;
                    document.getElementById("amendViewbutton").value = "View Details";
                }
            }

            // Function to populate fields
            function populate() {
                var sel = document.getElementById("listbox");
                var result = sel.options[sel.selectedIndex].value;
                var personDetails = result.split(',');

                document.getElementById("amendRoomId").value = personDetails[0];
                document.getElementById("amendRoomType").value = personDetails[1];
                document.getElementById("amendCostPerNight").value = personDetails[2];
                document.getElementById("amendTeleExtension").value = personDetails[3];
                document.getElementById("amendSpecialNotes").value = personDetails[4];
                document.getElementById("amendCurrentStatus").value = personDetails[5];
            }
        </script>

        <form action="amendViewRoom.php" onsubmit="confirmCheck()" method="post">
            <fieldset>
                <legend>Room Details</legend>
                <div class="centered-select">
                    <div class="inputbox"><?php include 'RoomListBox.php'; ?></div>
                </div>
                <div class="columns">
                    <div class="inputbox">
                        <label for="amendRoomId">Room ID</label>
                        <input type="text" name="amendRoomId" id="amendRoomId" disabled><br><br>
                    </div>

                    <div class="inputbox">
                        <label for="amendRoomType">Room Type</label>
                        <input type="text" name="amendRoomType" id="amendRoomType" disabled><br><br>
                    </div>

                    <div class="inputbox">
                        <label for="amendCostPerNight">Cost Per Night</label>
                        <input type="text" name="amendCostPerNight" id="amendCostPerNight" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="amendTeleExtension">Address</label>
                        <input type="text" name="amendTeleExtension" id="amendTeleExtension" disabled><br><br>
                    </div>

                    <div class="inputbox">
                        <label for="amendCurrentStatus">Current Status</label>
                        <input type="text" name="amendCurrentStatus" id="amendCurrentStatus" disabled><br><br>
                    </div>

                    <div class="inputbox">
                        <label for="amendSpecialNotes">Special Notes</label>
                        <input type="text" name="amendSpecialNotes" id="amendSpecialNotes" disabled><br><br>
                    </div>
                </div>
                <div class="myButton">
                    <input type="submit" value="Save Changes">
                    <input type="button" value="Amend Details" id="amendView" onclick="toggleLock()">
                </div>
            </fieldset>
        </form>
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