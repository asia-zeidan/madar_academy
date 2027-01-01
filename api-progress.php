<?php
header('Content-Type: application/json; charset=utf-8');
include 'db.php';

// التحقق من تسجيل دخول الطالب
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'يرجى تسجيل الدخول أولاً لحفظ تقدّمك.']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$student_name = $conn->real_escape_string($_SESSION['user_name']);
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

if ($action === 'complete_lesson') {
    $course_id = $conn->real_escape_string($data['course_id']);
    $lesson_title = $conn->real_escape_string($data['lesson_title']);
    
    $sql = "INSERT IGNORE INTO student_progress (user_id, course_id, lesson_title) 
            VALUES ($user_id, '$course_id', '$lesson_title')";
    $conn->query($sql);
    echo json_encode(['status' => 'success', 'message' => 'تم حفظ تقدّمك في قاعدة البيانات']);

} elseif ($action === 'submit_task') {
    $course_id = $conn->real_escape_string($data['course_id']);
    $lesson_title = $conn->real_escape_string($data['lesson_title']);
    $task_link = $conn->real_escape_string(trim($data['task_link']));

    $sql = "INSERT INTO submissions (user_id, student_name, course_id, lesson_title, task_link) 
            VALUES ($user_id, '$student_name', '$course_id', '$lesson_title', '$task_link')";
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success', 'message' => 'تم تسليم المهمة بنجاح وستتم مراجعتها من المدرب!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء التسليم']);
    }

} elseif ($action === 'get_progress') {
    $course_id = $conn->real_escape_string($_GET['course_id'] ?? '');
    $res = $conn->query("SELECT lesson_title FROM student_progress WHERE user_id = $user_id AND course_id = '$course_id'");
    $completed = [];
    while ($row = $res->fetch_assoc()) {
        $completed[] = $row['lesson_title'];
    }
    echo json_encode(['status' => 'success', 'completed' => $completed]);
}
?>
