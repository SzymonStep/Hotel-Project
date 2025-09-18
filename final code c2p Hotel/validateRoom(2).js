// Validation for room type and the price of the room
// Szymon Stepniak
// c00300283
function roomPrice() {
    let roomType = document.getElementById("roomtype").value;
    let price = document.getElementById("price").value;

    // Ensure a valid room type is selected
    if (roomType === "selectRoom") {
        alert("Please select a valid room type.");
        return false;
    }
    // Ensure price is within the range of 100 to 220
    price = parseFloat(price);
    if (isNaN(price) || price < 100 || price > 220) {
        alert("Room price must be between $100 and $220.");
        return false;
    }
	if(!confirm("Are you sure all the details are correct?")){
        return false;
    }
    return true; // Allow submission if everything is valid
}
