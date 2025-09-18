<!DOCTYPE html>
<!-- 
	allows for rooms and it's details to be added into the database
	Szymon Stepniak
 	C00300283
--->
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Room</title>
    <link rel="stylesheet" href="../../styles.css">
	<link rel="webiste icon" value="png" href="../../C2PLogoNew.png">
    <script src="validateRoom.js"></script>
</head>

<body>
    <!-- Burger icon that will toggle the sidebar -->
    <div class="burger-menu">&#9776;</div>
    <div class="page-header">
        <h1>Add Room</h1>
        <a href="../../home.html"><img src="../../C2PLogoNew.png" alt="C2P Hotel Logo" class="logo"></a>
    </div>
    	<!-- Sidebar navigation -->
	<?php include '../../sidebar.php'; ?>
    <div class="content">
        <form action="addRoom.php" method="post" onsubmit="return roomPrice()" onsubmit="return confirmAddRoom()">
            <fieldset>
                <legend>Add Room</legend>
                <div class="inputbox">
                    <label for="roomtype">Room Type</label>
                    <select name="roomtype" id="roomtype" value="--Select Room--" autofocus>
                        <option value="selectRoom">--Select Room--</option>
                        <option value="single">Single</option>
                        <option value="double">Double</option>
                        <option value="family">Family</option>
                        <option value="twin">Twin</option>
                    </select>
                </div>
                <div class="inputbox">
                    <label for="price">Cost Per Night</label>
                    <input type="number" name="price" id="price" min="80" required />
                </div>
                <div class="inputbox">
                    <label for="teleExtension">Telephone Extension</label>
                    <input type="text" name="teleExtension" id="teleExtension" autofocus pattern="\d{3}"
                        title="Extension can't be longer than 3 digits" required />
                </div>
                <div class="inputbox">
                    <label for="specialNotes">Special Requests </label>
                    <input type="text" name="specialNotes" id="specialNotes" pattern="A-Z,a-z" autofocus required />
                </div>
                <div class="myButton">
                    <input type="submit" value="Submit" name="submit" />
                    <input type="reset" value="Clear" name="reset" />
                </div>
            </fieldset>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // ===== SIDEBAR =====
    const burger = document.querySelector('.burger-menu'); // Selects the burger menu element
    const sidebar = document.querySelector('.sidebar'); // Selects the sidebar element

    // Toggle sidebar on burger menu click
    burger.addEventListener('click', (e) => {
        e.stopPropagation(); // Prevents click event from bubbling up
        sidebar.classList.toggle('open'); // Toggles the "open" class on the sidebar
    });

    // Close sidebar when clicking outside of it
    document.addEventListener('click', (e) => {
        // Checks if the clicked element is not inside the sidebar and is not the burger menu
        if (!sidebar.contains(e.target) && !e.target.classList.contains('burger-menu')) {
            sidebar.classList.remove('open'); // Closes the sidebar
        }
    });

    // ===== DROPDOWNS =====
    const dropdowns = document.querySelectorAll('.dropdown'); // Selects all dropdown elements
    let activeDropdown = null; // Stores currently active dropdown

    dropdowns.forEach(dropdown => {
        const content = dropdown.querySelector('.dropdown-content'); // Gets the dropdown content

        // Show dropdown content on mouse enter
        dropdown.addEventListener('mouseenter', () => {
            if (activeDropdown) {
                activeDropdown.classList.remove('visible'); // Hides the previously active dropdown
            }
            content.classList.add('visible'); // Makes the current dropdown visible
            activeDropdown = content; // Updates the active dropdown
        });

        // Hide dropdown with a slight delay when the mouse leaves
        dropdown.addEventListener('mouseleave', () => {
            setTimeout(() => {
                if (!content.matches(':hover')) { // Ensures dropdown stays open if still hovered
                    content.classList.remove('visible'); // Hides the dropdown
                    activeDropdown = null; // Clears active dropdown reference
                }
            }, 10); // Short delay for better user experience
        });

        // Prevent dropdown from closing if its content is hovered
        content.addEventListener('mouseenter', () => {
            clearTimeout(); // Clears any pending timeout that may close the dropdown
            content.classList.add('visible'); // Ensures dropdown remains visible
        });

        // Hide dropdown when leaving its content
        content.addEventListener('mouseleave', () => {
            content.classList.remove('visible'); // Hides dropdown content
            activeDropdown = null; // Clears active dropdown reference
        });
    });
});

</body>

</html>