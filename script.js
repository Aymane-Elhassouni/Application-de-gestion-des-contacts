let nameInput = document.getElementById("nameInput");
let emailInput = document.getElementById("emailInput");
let passwordInput = document.getElementById("passwordInput");
let repeatPassword = document.getElementById("repeatPassword");

let nameValue  = nameInput.value;
let emailValue = emailInput.value;
let passwordValue = passwordInput.value;
let repeatPasswordValue = repeatPassword.value;

let spanerror = document.getElementById("Input");

nameInput.addEventListener("blur",(event)=>{
    event.preventDefault();
    if(nameValue == ""){
        spanerror.innerText="Input is empty";
        spanerror.style.color="red";
    }
    else if(/[a-zA-Z]/.test(nameInput.value) == true){
        spanerror.innerText="Input is valide";
        spanerror.style.color="green";
    }
})


