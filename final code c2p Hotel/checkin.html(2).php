<!-- 
	Checkin.html.php
	This allows the user to select the name and the room they want to check into which is then stored in the GuestStays table
	Szymon Stepniak
	c00300283
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check-in Menu</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="website icon" value="png" href="../C2PLogoNew.png">
    <script src="checkinValidation.js"></script>
</head>
<body>
    <!-- Burger icon that will toggle the sidebar -->
    <div class="burger-menu">&#9776;</div>
    <div class="page-header">
        <h1>Check - In Menu</h1>
        <a href="../home.html.php"><img src="../C2PLogoNew.png" alt="C2P Hotel Logo" class="logo"></a>
    </div>
    <div class="sidebar">
        <!-- Dropdown: Main Menu -->
        <div class="dropdown" id="mainMenu">
            <a href="../home.html">
                <img src="../icons/main-menu.png" alt="Main Menu Sidebar Icon" class="icon">
                Main Menu
            </a>
            <div class="dropdown-content">
                <a href="../construction.html"><img src="../icons/checkin-out.png"
                        alt="Check In Check Out Menu Icon" class="icon">
                    Check-in/Check-out</a>
                <a href="../construction.html"><img src="../icons/extras.png" alt="Extras Menu Icon" class="icon">
                    Extras</a>
                <a href="../construction.html"><img src="../icons/stock-control.png" alt="Stock Control Menu Icon"
                        class="icon">
                    Stock Control</a>
                <a href="../construction.html"><img src="../icons/file-maintenance.png"
                        alt="File Maintenance Menu Icon" class="icon">
                    File Maintenance</a>
                <a href="../construction.html"><img src="../icons/reports.png" alt="Reports Menu Icon"
                        class="icon">
                    Reports</a>
            </div>
        </div>
        <!-- Dropdown: Staff Maintenance -->
        <div class="dropdown" id="staffMaintenance">
            <a href="../construction.html">
                <img src="../icons/staff.png" alt="Staff Maintenance Sidebar Menu Icon" class="icon">
                Staff Maintenance
            </a>
            <div class="dropdown-content">
                <a href="../construction.html"><img src="../icons/add.png" alt="Add Sidebar Icon" class="icon">Add
                    Staff</a>
                <a href="../construction.html"><img src="../icons/delete.png" alt="Delete Sidebar Icon"
                        class="icon">Delete
                    Staff</a>
                <a href="../construction.html"><img src="../icons/amend.png" alt="Amend Sidebar Icon"
                        class="icon">Amend/View
                    Staff</a>
            </div>
        </div>
        <!-- Dropdown: Stock Maintenance -->
        <div class="dropdown" id="stockMaintenance">
            <a href="../construction.html">
                <img src="../icons/stock.png" alt="Stock Maintenance Sidebar Menu Icon" class="icon">
                Stock Maintenance
            </a>
            <div class="dropdown-content">
                <a href="../construction.html"><img src="../icons/add.png" alt="Add Sidebar Icon" class="icon">Add
                    Stock</a>
                <a href="../construction.html"><img src="../icons/delete.png" alt="Delete Sidebar Icon"
                        class="icon">Delete Stock</a>
                <a href="../construction.html"><img src="../icons/amend.png" alt="Amend Sidebar Icon"
                        class="icon">Amend/View Stock</a>
            </div>
        </div>
        <!-- Dropdown: Guest Maintenance -->
        <div class="dropdown" id="guestMaintenance">
            <a href="../construction.html">
                <img src="../icons/guests.png" alt="Guest Maintenance Sidebar Menu Icon" class="icon">
                Guest Maintenance
            </a>
            <div class="dropdown-content">
                <a href="../construction.html"><img src="../icons/add.png" alt="Add Sidebar Icon" class="icon">Add
                    Guest</a>
                <a href="../construction.html"><img src="../icons/delete.png" alt="Delete Sidebar Icon"
                        class="icon">Delete
                    Guest</a>
                <a href="../construction.html"><img src="../icons/amend.png" alt="Amend Sidebar Icon"
                        class="icon">Amend/View
                    Guest</a>
            </div>
        </div>
        <!-- Dropdown: Room Maintenance -->
        <div class="dropdown" id="roomMaintenance">
            <a href="../construction.html">
                <img src="../icons/rooms.png" alt="Room Maintenance Sidebar Menu Icon" class="icon">
                Room Maintenance
            </a>
            <div class="dropdown-content">
                <a href="addroom.html"><img src="../icons/add.png" alt="Add Sidebar Icon" class="icon">Add Room</a>
                <a href="deleteRoom.html.php"><img src="../icons/delete.png" alt="Delete Sidebar Icon"
                        class="icon">Delete
                    Room</a>
                <a href="AmendViewRoom.html.php"><img src="../icons/amend.png" alt="Amend Sidebar Icon"
                        class="icon">Amend/View
                    Room</a>
            </div>
        </div>
        <a href="../login.html" class="exit-card">
            <img src="../icons/exit.png" alt="Exit System Sidebar Icon" class="icon">
            Exit System
        </a>
    </div>
    <div class="content">
        <form action="checkin.php" method="POST" onsubmit="return checkNumOfPPL();">
            <legend>Rooms Available</legend>
				<div class="columns">
                <div class="left-column">
                <div class="inputbox"><?php include 'RoomListBox.php';?></div>
                    <div class="inputbox">
                        <label for="amendRoomId">Room ID</label>
                        <input type="text" name="amendRoomId" id="amendRoomId" disabled>
                        <input type="hidden" name="amendRoomId" id="amendRoomIdHidden">
                    </div>
                    <div class="inputbox">
                        <label for="amendCostPerNight">Cost Per Night</label>
                        <input type="text" name="amendCostPerNight" id="amendCostPerNight" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="amendTeleExtension">Telephone Extension</label>
                        <input type="text" name="amendTeleExtension" id="amendTeleExtension" disabled><br><br>
                    </div>
                    <div class="inputbox">
                        <label for="amendSpecialNotes">Special Notes</label>
                        <input type="text" name="amendSpecialNotes" id="amendSpecialNotes" disabled><br><br>
                    </div>
                </div>
                <div class="right-column">
                    <legend>Guests Registered</legend>
                        <div class="inputbox"><?php include 'checkinGuestBox.php';?></div><br>
                    
                    <div class="inputbox">
                        <label for="guestID">Guest ID</label>
                        <input type="text" id="guestID" name="guestID" disabled>
                        <input type="hidden" id="guestIDHidden" name="guestID">
                    </div>
                    <div class="inputbox">
                        <label for="numberInGroup">Number of People</label>
                        <input type="number" name="numberIngroup" id="numberInGroup" min="1" max="5" value="minimum amount of people in a room is 1 and max amount of people in a room is 5" required/>
                    </div>
                </div>
            </div>
            <div class="myButton">
                <input type="submit" value="CheckIn" id="submit"/>
				<input type="reset" value="Clear" name="reset" />
            </div>
        </form>
        <script>
            // Function to populate fields
            function populate() {
                var sel = document.getElementById("listbox");
                var result = sel.options[sel.selectedIndex].value;
                var personDetails = result.split(',');
                document.getElementById("amendRoomId").value = personDetails[0];
                document.getElementById("amendRoomIdHidden").value = personDetails[0];
                document.getElementById("amendCostPerNight").value = personDetails[2];
                document.getElementById("amendTeleExtension").value = personDetails[3];
                document.getElementById("amendSpecialNotes").value = personDetails[4];
            }

            function populate1() {
                var select = document.getElementById("listbox1");
                var results = select.options[select.selectedIndex].value;
                var guestDetails = results.split(',');
                document.getElementById("guestID").value = guestDetails[0];
                document.getElementById("guestIDHidden").value = guestDetails[0];
            }
        </script>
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
    </div>
</body>
</html>