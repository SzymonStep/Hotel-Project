// Checks the input that is in the listbox based on the room type and validates for each type of room using switch statement
// Validates that a certain amount of persons can stay in a specific room using numberInGroup from POST
// Szymon Stepniak
// c00300283

// Function to validate the number of people based on the room type
    function checkNumOfPPL() {
        // Get the selected room details
        var sel = document.getElementById("listbox");
        var result = sel.options[sel.selectedIndex].value;
        var roomDetails = result.split(',');

        var roomType = roomDetails[1]; // Room type is at index 1
        var numberInGroup = parseInt(document.getElementById("numberInGroup").value);

        // Validation logic based on room type
        switch (roomType) {
            case "single":
                if (numberInGroup > 1) {
                    alert("Error: A Single room can only accommodate 1 person.");
                    return false; // Prevent form submission
                }
                break;

            case "double":
            case "twin":
                if (numberInGroup > 2) {
                    alert("Error: A " + roomType + " room can only accommodate 2 people.");
                    return false; // Prevent form submission
                }
                break;

            case "family":
                if (numberInGroup > 5) {
                    alert("Error: A Family room can only accommodate a maximum of 5 people.");
                    return false; // Prevent form submission
                }
                break;

            default:
                alert("Error: Invalid room type selected.");
                return false; // Prevent form submission
        }
		
	if(!confirm("Are you sure all the details are correct?")){
        return false;
    }
        return true; // Allow form submission
    }

    // Attach the validation function to the form's onsubmit event
    document.querySelector("form").onsubmit = function () {
        return checkNumOfPPL();
    };
