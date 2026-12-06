// =====================================
// SKINCARE DIARY JAVASCRIPT
// =====================================


// 1. IMAGE LOADING EFFECT

let images = document.querySelectorAll("img");

images.forEach(function(image) {

    image.addEventListener("load", function() {

        image.style.opacity = "1";

    });

});


// 2. DELETE CONFIRMATION

let deleteButtons = document.querySelectorAll(".delete-btn");

deleteButtons.forEach(function(button) {

    button.addEventListener("click", function(event) {

        let answer = confirm("Are you sure you want to delete this diary entry?");

        if(answer == false) {

            event.preventDefault();

        }

    });

});


// 3. MOBILE NAVBAR CLOSE

let navLinks = document.querySelectorAll(".navbar-nav .nav-link");

let navbarMenu = document.querySelector("#navbarMenu");

navLinks.forEach(function(link) {

    link.addEventListener("click", function() {

        if(window.innerWidth < 992 && navbarMenu.classList.contains("show")) {

            let closeButton = document.querySelector(".navbar-toggler");

            closeButton.click();

        }

    });

});


// 4. FORM BUTTON FEEDBACK

let forms = document.querySelectorAll("form");

forms.forEach(function(form) {

    form.addEventListener("submit", function() {

        let button = form.querySelector("button[type='submit']");

        if(button) {

            button.style.opacity = "0.8";

        }

    });

});


// 5. SET TODAY'S DATE

let dateInput = document.querySelector("input[name='entry_date']");

if(dateInput && dateInput.value == "") {

    let today = new Date();

    let year = today.getFullYear();

    let month = String(today.getMonth() + 1).padStart(2, "0");

    let day = String(today.getDate()).padStart(2, "0");

    dateInput.value = year + "-" + month + "-" + day;

}