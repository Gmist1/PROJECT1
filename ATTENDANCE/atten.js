function togglepassword(){
    const password = document.getElementById("password");
    const button = document.querySelector("button");
    if (password.type ==="password"){
        password.type ="text";
        button.textContent = "Hide";
    
    }else {
        password.type = "password";
        button.textContent = "show";
    }
}
