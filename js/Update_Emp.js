function validateForm(){
    const idInput = document.getElementsByName("id")[0];
    const nameInput = document.getElementsByName("name")[0];
    const emailInput = document.getElementsByName("email")[0];
    const departmentInput = document.getElementsByName("department")[0];
    const designationInput = document.getElementsByName("designation")[0];
    const salaryInput = document.getElementsByName("salary")[0];

    const id = idInput.value.trim();
    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const department = departmentInput.value.trim();
    const designation = designationInput.value.trim();
    const salary = salaryInput.value.trim();

    idInput.value=id;
    nameInput.value=name;
    emailInput.value=email;
    departmentInput.value=department;
    designationInput.value=designation;
    salaryInput.value=salary;

    const iderr = document.getElementById("iderr");
    const nameerr = document.getElementById("nameerr");
    const emailerr = document.getElementById("emailerr");
    const departmenterr = document.getElementById("departmenterr");
    const designationerr = document.getElementById("designationerr");
    const salaryerr = document.getElementById("salaryerr");

    iderr.textContent = "";
    nameerr.textContent = "";
    emailerr.textContent = "";
    departmenterr.textContent = "";
    designationerr.textContent = "";
    salaryerr.textContent = "";

    let isvalid = true;

    if(id === ""){
        iderr.textContent = "* Enter Valid Id";
        isvalid = false;
    }
    if(name === ""){
        nameerr.textContent = "* Enter Valid Name";
        isvalid = false;
    }
    if(email === ""){
        emailerr.textContent = "* Enter Valid Email";
        isvalid = false;
    }
    if(department === ""){
        departmenterr.textContent = "* Enter Valid Department";
        isvalid = false;
    }
    if(designation === ""){
        designationerr.textContent = "* Enter Valid Designation";
        isvalid = false;
    }
    if(salary === ""){
        salaryerr.textContent = "* Enter Valid Salary";
        isvalid = false;
    }
    return isvalid;
}