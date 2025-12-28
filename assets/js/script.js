function validateForm(form) {
    const inputs = form.querySelectorAll('input, select');
    for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].value.trim() === "") {
            alert("Please fill all fields");
            return false;
        }
    }
    return true;
}
