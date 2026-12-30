// TASK 3: Registration form validation
const registrationForm = document.getElementById("registrationForm");

registrationForm.addEventListener("submit", function (event) {
    event.preventDefault();

    // Select form fields using getElementById
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const mobile = document.getElementById("mobile").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    // Clear previous error messages
    document.querySelectorAll(".error").forEach(function (error) {
        error.textContent = "";
    });

    document.getElementById("formMessage").textContent = "";
    let isValid = true;

    // Check that no field is empty
    if (name === "") {
        document.getElementById("nameError").textContent = "Name is required.";
        isValid = false;
    }

    // Validate email using a regular expression
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        document.getElementById("emailError").textContent = "Email is required.";
        isValid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").textContent = "Enter a valid email address.";
        isValid = false;
    }

    // Validate Pakistani mobile number: 03XX-XXXXXXX
    const mobilePattern = /^03\d{2}-\d{7}$/;
    if (mobile === "") {
        document.getElementById("mobileError").textContent = "Mobile number is required.";
        isValid = false;
    } else if (!mobilePattern.test(mobile)) {
        document.getElementById("mobileError").textContent = "Use format 03XX-XXXXXXX.";
        isValid = false;
    }

    // Password must contain at least 8 characters
    if (password === "") {
        document.getElementById("passwordError").textContent = "Password is required.";
        isValid = false;
    } else if (password.length < 8) {
        document.getElementById("passwordError").textContent = "Password must be at least 8 characters.";
        isValid = false;
    }

    // Confirm password must match the password
    if (confirmPassword === "") {
        document.getElementById("confirmPasswordError").textContent = "Please confirm your password.";
        isValid = false;
    } else if (password !== confirmPassword) {
        document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
        isValid = false;
    }

    if (isValid) {
        document.getElementById("formMessage").textContent =
            "Registration successful! All fields are valid.";
        registrationForm.reset();
    }
});


// TASK 4: DOM methods for the To-Do List
// Select elements using getElementById and querySelector
const taskInput = document.getElementById("taskInput");
const taskList = document.querySelector("#taskList");
const addTaskButton = document.getElementById("addTaskButton");

// addEventListener handles the Add button click
addTaskButton.addEventListener("click", addTask);

// Allow Enter key to add a task
taskInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        addTask();
    }
});

function addTask() {
    const taskText = taskInput.value.trim();

    if (taskText === "") {
        alert("Please enter a task first.");
        return;
    }

    // createElement creates a new list item
    const listItem = document.createElement("li");

    // textContent safely sets the task text
    listItem.textContent = taskText;

    // Clicking a task marks it as done and changes its style
    listItem.addEventListener("click", function () {
        listItem.classList.toggle("done");
    });

    // Create a Delete button for removing the task
    const deleteButton = document.createElement("button");
    deleteButton.textContent = "Delete";
    deleteButton.className = "delete-button";

    deleteButton.addEventListener("click", function (event) {
        // Stop the click from also marking the task as completed
        event.stopPropagation();

        // remove() deletes the selected task from the page
        listItem.remove();
    });

    // appendChild adds the new task and its Delete button to the page
    listItem.appendChild(deleteButton);
    taskList.appendChild(listItem);

    taskInput.value = "";
    taskInput.focus();
}
