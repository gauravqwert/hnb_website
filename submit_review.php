<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_name = trim($_POST['student_name']);
    $rating = (int)$_POST['rating'];
    $review_text = trim($_POST['review_text']);
    $date_posted = date('Y-m-d');
    $status = 'pending';
    
    if (!empty($student_name) && $rating > 0 && !empty($review_text)) {
        $stmt = $pdo->prepare("INSERT INTO reviews (student_name, rating, review_text, date_posted, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$student_name, $rating, $review_text, $date_posted, $status]);
        
        echo "<script>
            alert('Thank you for your review! It will be published after admin approval.');
            window.location.href = 'reviews.php';
        </script>";
    } else {
        echo "<script>
            alert('Please fill all fields correctly.');
            window.history.back();
        </script>";
    }
} else {
    header('Location: index.php');
    exit();
}
?>