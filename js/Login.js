function validateForm() {

    const usernameInput = document.getElementsByName("username")[0];
    const passwordInput = document.getElementsByName("password")[0];

    const username = usernameInput.value.trim();
    const password = passwordInput.value.trim();

    usernameInput.value = username;
    passwordInput.value = password;

    const usernameerr = document.getElementById("usernameerr");
    const passworderr = document.getElementById("passworderr");

    usernameerr.textContent = "";
    passworderr.textContent = "";

    let isvalid = true;

    if (username === "") {
        usernameerr.textContent = "* Enter Valid Username";
        isvalid = false;
    }

    if (password === "") {
        passworderr.textContent = "* Enter Valid Password";
        isvalid = false;
    }

    return isvalid;
}