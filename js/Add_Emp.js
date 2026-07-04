function validateForm(){
    const nameInput = document.getElementsByName('name')[0];
    const emailInput = document.getElementsByName('email')[0];
    const departmentInput = document.getElementsByName('dept')[0];
    const designationInput = document.getElementsByName('designation')[0];
    const salaryInput = document.getElementsByName('salary')[0];

    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const department = departmentInput.value.trim();
    const designation = designationInput.value.trim();
    const salary = salaryInput.value.trim();

    nameInput.value = name;
    emailInput.value = email;
    departmentInput.value = department;
    designationInput.value = designation;
    salaryInput.value = salary;

    const nameerr = document.getElementById("nameerr");
    const emailerr = document.getElementById("emailerr");
    const departmenterr = document.getElementById("departmenterr");
    const designationerr = document.getElementById("designationerr");
    const salaryerr = document.getElementById("salaryerr");

    nameerr.textContent = "";
    emailerr.textContent = "";
    departmenterr.textContent = "";
    designationerr.textContent = "";
    salaryerr.textContent = "";

    let isvalid = true;

    if(name === ""){
        nameerr.textContent = " * Enter valid Name";
        isvalid = false;
    }
    if(email === "" || !email.includes("@") || !email.includes(".")){
        emailerr.textContent = " * Enter valid Email";
        isvalid = false;
    }
    if(department === ""){
        departmenterr.textContent = " * Enter valid Department";
        isvalid = false;
    }
    if(designation === ""){
        designationerr.textContent = " * Enter valid Designation";
        isvalid = false;
    }
    if(salary === ""){
        salaryerr.textContent = " * Enter valid Salary";
        isvalid = false;
    }

    return isvalid;
}