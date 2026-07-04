function validateForm() {

    const usernameInput = document.getElementsByName("username")[0];
    const passwordInput = document.getElementsByName("password")[0];
    const confirmPasswordInput = document.getElementsByName("confirm_password")[0];

    const username = usernameInput.value.trim();
    const password = passwordInput.value.trim();
    const confirm_password = confirmPasswordInput.value.trim();

    usernameInput.value = username;
    passwordInput.value = password;
    confirmPasswordInput.value = confirm_password;

    const usernameerr = document.getElementById("usernameerr");
    const passworderr = document.getElementById("passworderr");
    const confirm_passworderr = document.getElementById("confirm_passworderr");

    let isvalid = true;

    usernameerr.textContent = "";
    passworderr.textContent = "";
    confirm_passworderr.textContent = "";

    if (username === "") {
        usernameerr.textContent = "* Enter Valid Username";
        isvalid = false;
    }
    if (password === "") {
        passworderr.textContent = "* Enter Valid Password";
        isvalid = false;
    }
    if (confirm_password === "") {
        confirm_passworderr.textContent = "* Enter Valid Confirm Password";
        isvalid = false;
    }
    if (password !== "" && confirm_password !== "" && password !== confirm_password) {
        confirm_passworderr.textContent = "Password not matched";
        isvalid = false;
    }

    return isvalid;
}