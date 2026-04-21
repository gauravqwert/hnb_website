<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../config/database.php';

if(isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($course) {
        // Decode chapters JSON
        $course['chapters'] = json_decode($course['chapters'], true);
        if(!is_array($course['chapters'])) {
            $course['chapters'] = [];
        }
        
        // Format chapters for display
        $formatted_chapters = [];
        foreach($course['chapters'] as $chapter) {
            $formatted_chapters[] = [
                'title' => $chapter['title'],
                'subparts' => isset($chapter['subparts']) ? $chapter['subparts'] : []
            ];
        }
        $course['chapters'] = $formatted_chapters;
        
        echo json_encode($course);
    } else {
        echo json_encode(['error' => 'Course not found']);
    }
} else {
    echo json_encode(['error' => 'No course ID provided']);
}
?>