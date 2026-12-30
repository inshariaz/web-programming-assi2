<?php
$pageTitle = "Web Programming Assignment 2";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Task 2: Fixed Back to Top button -->
    <a href="#top" class="back-to-top">Back to Top ↑</a>

    <header id="top">
        <h1>Web Programming Assignment</h1>
        <p class="subtitle">HTML, CSS and JavaScript Practical Tasks</p>
    </header>

    <!-- Task 2: Navigation menu using flex display -->
    <nav class="navbar">
        <a href="#task1">Home</a>
        <a href="#task2">Gallery</a>
        <a href="#task3">Registration</a>
        <a href="#task4">To-Do List</a>
    </nav>

    <main class="main-container">
        <!-- TASK 1 -->
        <section id="task1" class="content-section">
            <h2>Task 1 — Styled Web Page</h2>
            <h3>Department of Computer Science</h3>

            <p>
                The Department of Computer Science provides students with knowledge
                about computers, programming, software and modern technologies.
                Students learn how to solve problems and develop useful applications.
            </p>
            <p>
                Web development is an important part of computer science. It includes
                creating websites using HTML, CSS and JavaScript. HTML provides the
                structure, CSS controls the design, and JavaScript adds interactivity.
            </p>
            <p>
                Students also study programming languages, databases, artificial
                intelligence and software engineering. These subjects help students
                build practical skills for their future careers.
            </p>

            <h3>Useful Learning Links</h3>
            <ul class="resource-list">
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank">Learn HTML</a></li>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank">Learn CSS</a></li>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank">Learn JavaScript</a></li>
            </ul>

            <img class="department-image"
                 src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900"
                 alt="Students working on computers">

            <p class="image-caption">Students learning computer science and technology.</p>
        </section>

        <!-- TASK 2 -->
        <section id="task2" class="content-section">
            <h2>Task 2 — Display and Positioning</h2>
            <div class="notice-box">
                <span class="badge">NEW</span>
                <strong>Image Gallery</strong>
                <p>This gallery uses rows, captions and hover effects.</p>
            </div>

            <h3 class="center-heading">Computer Science Image Gallery</h3>
            <div class="gallery">
                <figure>
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600" alt="Laptop and code">
                    <figcaption>Web Development</figcaption>
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600" alt="Computer circuit board">
                    <figcaption>Computer Hardware</figcaption>
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=600" alt="Programming code">
                    <figcaption>Programming</figcaption>
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=600" alt="Digital network">
                    <figcaption>Technology</figcaption>
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600" alt="Team working together">
                    <figcaption>Teamwork</figcaption>
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600" alt="Cyber security">
                    <figcaption>Cyber Security</figcaption>
                </figure>
            </div>
        </section>

        <!-- TASK 3 -->
        <section id="task3" class="content-section">
            <h2>Task 3 — Registration Form Validation</h2>
            <form id="registrationForm" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" placeholder="Enter your full name">
                    <small class="error" id="nameError"></small>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" placeholder="example@email.com">
                    <small class="error" id="emailError"></small>
                </div>

                <div class="form-group">
                    <label for="mobile">Mobile Number</label>
                    <input type="text" id="mobile" placeholder="03XX-XXXXXXX">
                    <small class="error" id="mobileError"></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="At least 8 characters">
                    <small class="error" id="passwordError"></small>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" placeholder="Enter password again">
                    <small class="error" id="confirmPasswordError"></small>
                </div>

                <button type="submit" class="primary-button">Register</button>
                <p id="formMessage" class="success-message" aria-live="polite"></p>
            </form>
        </section>

        <!-- TASK 4 -->
        <section id="task4" class="content-section">
            <h2>Task 4 — DOM Methods (To-Do List)</h2>
            <p>Enter a task and click Add. Click a task to mark it as completed.</p>
            <div class="todo-controls">
                <input type="text" id="taskInput" placeholder="Write a task here">
                <button type="button" id="addTaskButton" class="primary-button">Add</button>
            </div>
            <ul id="taskList" class="task-list"></ul>
        </section>
    </main>

    <footer>
        <p>Web Programming — Assignment No. 2</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
