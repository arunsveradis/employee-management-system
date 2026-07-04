function validateForm(){

    const idInput = document.getElementsByName("id")[0];

    const id =idInput.value.trim();

    idInput.value = id;
    
    const iderr = document.getElementById("iderr");

    iderr.textContent = "";

    let isvalid = true;

    if(id === ""){
        iderr.textContent = "* Enter Valid Id";
        isvalid = false;
    }

    return isvalid;
}