<?php
// page.php

$page = $_GET['page'] ?? 'home';

if ($page === 'home') {

    echo "
    <div class='card'>
        <h2>Welcome 👋</h2>
        <p>This is a modern single-page application built from scratch.</p>
    </div>

    <div class='card'>
        <h3>What You’re Learning</h3>
        <p>SPA concepts, frontend-backend separation, and UI polish.</p>
    </div>
    ";

} elseif ($page === 'about') {

    echo "
    <div class='card'>
        <h2>About This Project</h2>
        <p>This SPA is built using HTML, CSS, JavaScript, and PHP without any frameworks.</p>
    </div>

    <div class='card'>
        <h3>Why This Matters</h3>
        <p>Understanding the basics makes advanced frameworks easier to learn.</p>
    </div>
    ";

} elseif ($page === 'contact') {

echo "
<div class='card'>
    <h2>Contact Us</h2>

    <form id='contactForm'>
        <input type='text' name='name' placeholder='Your Name' required>
        <input type='email' name='email' placeholder='Your Email' required>
        <textarea name='message' placeholder='Your Message' required></textarea>
        <button type='submit'>Send</button>
    </form>

    <p id='formStatus'></p>
</div>
";
}
 else {
    echo "
    <div class='card'>
        <h2>Page Not Found</h2>
        <p>The page you requested does not exist.</p>
    </div>
    ";
}

/*
elseif ($page === 'messages') {

    $result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");

    // 👉 PUT IT HERE
    $count = $result->num_rows;
    echo "<div class='card'><h2>Messages ($count)</h2></div>";

    if ($count === 0) {
        echo "
        <div class='card'>
            <p>No messages yet 📭</p>
        </div>
        ";
    }

    while ($row = $result->fetch_assoc()) {
        echo "
        <div class='card message-card'>
            <h3>{$row['name']}</h3>
            <p>{$row['message']}</p>
            <small>{$row['email']} • {$row['created_at']}</small>
        </div>
        ";
    }
}
*/

?>
