// DARK MODE TOGGLE

const toggleBtn =
document.getElementById("theme-toggle");

toggleBtn.addEventListener("click", () => {

    document.body.classList.toggle("light-mode");

    if(document.body.classList.contains("light-mode")){
        toggleBtn.innerText = "Dark Mode";
    }else{
        toggleBtn.innerText = "Light Mode";
    }

});

// HAMBURGER MENU

const hamburger =
document.querySelector(".hamburger");

const navLinks =
document.querySelector(".nav-links");

hamburger.addEventListener("click", () => {

    navLinks.classList.toggle("active");

});

// CONTACT FORM VALIDATION

const form =
document.getElementById("contact-form");

if(form){

    form.addEventListener("submit", (e) => {

        e.preventDefault();

        const name =
        document.getElementById("name").value.trim();

        const email =
        document.getElementById("email").value.trim();

        const message =
        document.getElementById("message").value.trim();

        const formMessage =
        document.getElementById("form-message");

        if(name === "" ||
           email === "" ||
           message === ""){

            formMessage.innerText =
            "Please fill all fields.";

            formMessage.style.color = "red";

            return;
        }

        if(message.length < 10){

            formMessage.innerText =
            "Message must be at least 10 characters.";

            formMessage.style.color = "red";

            return;
        }

        formMessage.innerText =
        "Message sent successfully!";

        formMessage.style.color = "#00bfff";

        form.reset();

    });

}