<?php
require_once 'load.php';

if (isset($_POST['save_btn'])) {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['activity_type']; // tasks, exams, classes, extra
    
    // Check if we are Editing (ID exists) or Adding (ID is empty)
    $id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;

    if ($type == 'tasks') {
        $title = clean_input($_POST['title']);
        $details = clean_input($_POST['details']);
        $subject = clean_input($_POST['subject']);
        $task_type = clean_input($_POST['type']);
        $date = clean_input($_POST['due_date']);
        $time = clean_input($_POST['due_time']);

        if ($id) {
            // UPDATE
            $sql = "UPDATE tasks SET 
                    title='$title', details='$details', subject='$subject', type='$task_type', due_date='$date', due_time='$time' 
                    WHERE id='$id' AND user_id='$user_id'";
        } else {
            // INSERT
            $sql = "INSERT INTO tasks (user_id, title, details, subject, type, due_date, due_time) 
                    VALUES ('$user_id', '$title', '$details', '$subject', '$task_type', '$date', '$time')";
        }
    
    } } elseif ($type == 'classes') {
        // ... (Get Basic Data inputs subject, class_name etc...) ...
        $subject    = clean_input($_POST['subject']);
        $class_name = clean_input($_POST['class_name']);
        // ... fetch other inputs ...
        $mode       = clean_input($_POST['mode']);
        $teacher    = clean_input($_POST['teacher_name']);
        $room       = clean_input($_POST['room']);
        $building   = clean_input($_POST['building']);
        $start      = clean_input($_POST['start_time']);
        $end        = clean_input($_POST['end_time']);

        // --- NEW RECURRENCE LOGIC ---
        $start_date      = $_POST['start_date'];
        $interval        = isset($_POST['repeat_interval']) && !empty($_POST['repeat_interval']) ? intval($_POST['repeat_interval']) : 1;
        
        // Since we removed the checkboxes, we default to the Start Date's day
        // This creates an array with one day: e.g. ['Monday']
        $selected_days = [date('l', strtotime($start_date))]; 

        // 3. Determine End Condition
        $end_type        = $_POST['end_type']; 
        $limit_date      = ($end_type == 'date') ? $_POST['end_date'] : null;
        $limit_count     = ($end_type == 'count') ? intval($_POST['end_count']) : 14;

        // 4. EDIT MODE 
        if ($id) {
             // ... (Update query remains the same) ...
             $sql = "UPDATE classes SET subject='$subject' ... WHERE id='$id'"; // (Your existing update SQL)
             $con->query($sql);
        } 
        // 5. ADD MODE
        else {
            foreach ($selected_days as $target_day) {
                $dateObj = new DateTime($start_date);
                
                // (Optional safety) If start date isn't the target day, move to it
                if ($dateObj->format('l') != $target_day) {
                    $dateObj->modify("next $target_day");
                }

                $count = 0;
                while (true) {
                    $current_date_str = $dateObj->format('Y-m-d');

                    if ($end_type == 'date') {
                        if ($current_date_str > $limit_date) break;
                    } else {
                        if ($count >= $limit_count) break;
                    }

                    $sql = "INSERT INTO classes (user_id, subject, class_name, mode, teacher_name, room, building, date, start_time, end_time) 
                            VALUES ('$user_id', '$subject', '$class_name', '$mode', '$teacher', '$room', '$building', '$current_date_str', '$start', '$end')";
                    $con->query($sql);

                    $dateObj->modify("+$interval week");
                    $count++;
                }
            }
        }

    } elseif ($type == 'exams') {
        $name = clean_input($_POST['exam_name']);
        $subject = clean_input($_POST['subject']);
        $exam_type = clean_input($_POST['type']);
        $mode = clean_input($_POST['mode']);
        $date = clean_input($_POST['date']);
        $duration = clean_input($_POST['duration']);
        $place = clean_input($_POST['place']);

        if ($id) {
            // UPDATE
            $sql = "UPDATE exams SET 
                    exam_name='$name', subject='$subject', type='$exam_type', mode='$mode', 
                    date='$date', duration='$duration', place='$place' 
                    WHERE id='$id' AND user_id='$user_id'";
        } else {
            // INSERT
            $sql = "INSERT INTO exams (user_id, exam_name, subject, type, mode, date, duration, place) 
                    VALUES ('$user_id', '$name', '$subject', '$exam_type', '$mode', '$date', '$duration', '$place')";
        }

    } elseif ($type == 'extra') {
        $title = clean_input($_POST['title']);
        $cat = clean_input($_POST['category']);
        $date = clean_input($_POST['date']);
        $time = clean_input($_POST['time']);
        $details = clean_input($_POST['details']);

        if ($id) {
            // UPDATE
            $sql = "UPDATE extra_activities SET 
                    title='$title', category='$cat', date='$date', time='$time', details='$details' 
                    WHERE id='$id' AND user_id='$user_id'";
        } else {
            // INSERT
            $sql = "INSERT INTO extra_activities (user_id, title, category, date, time, details) 
                    VALUES ('$user_id', '$title', '$cat', '$date', '$time', '$details')";
        }
    }

    // Execute Query
    if ($con->query($sql)) {
        $msg = $id ? 'updated' : 'success';
        redirect('../activities.php?view=' . $type . '&msg=' . $msg);
    } else {
        die("Error: " . $con->error);
    }
}
?>