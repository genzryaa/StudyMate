<?php if(isset($view) && $view == 'tasks'): ?>
    <div class="form-group">
        <label>Title <span style="color:red">*</span></label>
        <input type="text" name="title" required class="form-control" placeholder="Enter task title">
    </div>
    
    <div class="form-row">
        <div class="form-col">
            <label>Due Date <span style="color:red">*</span></label>
            <input type="date" name="due_date" required class="form-control">
        </div>
        <div class="form-col">
            <label>Due Time <span style="color:red">*</span></label>
            <input type="time" name="due_time" required class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label>Subject <span style="color:red">*</span></label>
        <input type="text" name="subject" required class="form-control" placeholder="e.g. Mathematics">
    </div>
    <div class="form-group">
        <label>Type</label>
        <select name="type" class="form-control">
            <option>Assignment</option>
            <option>Revision</option>
            <option>Reminder</option>
            <option>Group Project</option>
        </select>
    </div>
    <div class="form-group">
        <label>Details</label>
        <textarea name="details" class="form-control" rows="3" placeholder="Additional details..."></textarea>
    </div>

<?php elseif(isset($view) && $view == 'classes'): ?>
    
    <style>
        /* Radio Group Styling - Side by Side */
        .radio-group-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 5px;
            flex-wrap: wrap;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #374151;
            white-space: nowrap;
        }
        
        .radio-option input[type="date"], 
        .radio-option input[type="number"] {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 13px;
            color: #555;
            outline: none;
            transition: border 0.2s;
        }
        
        /* Specific widths */
        .radio-option input[type="date"] { width: 130px; }
        .radio-option input[type="number"] { width: 60px; }

        .radio-option input:focus { border-color: #0D3B66; }
        .radio-option input:disabled { background-color: #f9fafb; color: #aaa; border-color: #eee; cursor: not-allowed; }
    </style>

    <div class="form-group">
        <label>Subject <span style="color:red">*</span></label>
        <input type="text" name="subject" required class="form-control">
    </div>

    <div class="form-group">
        <label>Class Name <span style="color:red">*</span></label>
        <input type="text" name="class_name" required class="form-control" placeholder="e.g. Class A">
    </div>

    <div class="form-row">
        <div class="form-col">
            <label>Start From <span style="color:red">*</span></label>
            <input type="date" name="start_date" required class="form-control">
        </div>
        <div class="form-col">
            <label>Repeats every (Weeks)</label>
            <div style="display:flex; align-items:center; gap:10px;">
                <input type="number" name="repeat_interval" class="form-control" value="1" min="1" max="52">
                <span style="font-size:13px; color:#666; white-space:nowrap;">Enter 1 if it occurs once</span>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label>Ends <span style="color:red">*</span></label>
        <div class="radio-group-row">
            <div class="radio-option">
                <input type="radio" id="end_type_date" name="end_type" value="date" checked onclick="toggleEndInputs('date')">
                <label for="end_type_date" style="cursor:pointer">On</label>
                <input type="date" name="end_date" id="input_end_date">
            </div>
            
            <div class="radio-option">
                <input type="radio" id="end_type_count" name="end_type" value="count" onclick="toggleEndInputs('count')">
                <label for="end_type_count" style="cursor:pointer">After</label>
                <input type="number" name="end_count" id="input_end_count" value="14" min="1" disabled>
                <span>times</span>
            </div>
        </div>
    </div>

    <div class="form-row">
        <div class="form-col">
            <label>Start Time <span style="color:red">*</span></label>
            <input type="time" name="start_time" required class="form-control">
        </div>
        <div class="form-col">
            <label>End Time <span style="color:red">*</span></label>
            <input type="time" name="end_time" required class="form-control">
        </div>
    </div>

    <div class="form-row">
        <div class="form-col">
            <label>Mode</label>
            <select name="mode" class="form-control">
                <option>Physical</option>
                <option>Online</option>
            </select>
        </div>
        <div class="form-col">
            <label>Teacher Name</label>
            <input type="text" name="teacher_name" class="form-control">
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-col">
            <label>Room</label>
            <input type="text" name="room" class="form-control">
        </div>
        <div class="form-col">
            <label>Building</label>
            <input type="text" name="building" class="form-control">
        </div>
    </div>

    <script>
        function toggleEndInputs(type) {
            if(type === 'date') {
                document.getElementById('input_end_date').disabled = false;
                document.getElementById('input_end_date').required = true;
                document.getElementById('input_end_count').disabled = true;
            } else {
                document.getElementById('input_end_date').disabled = true;
                document.getElementById('input_end_date').required = false;
                document.getElementById('input_end_count').disabled = false;
            }
        }
    </script>

<?php elseif(isset($view) && $view == 'exams'): ?>
    <div class="form-group">
        <label>Exam Name <span style="color:red">*</span></label>
        <input type="text" name="exam_name" required class="form-control">
    </div>
    
    <div class="form-row">
        <div class="form-col">
            <label>Date <span style="color:red">*</span></label>
            <input type="date" name="date" required class="form-control">
        </div>
        <div class="form-col">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" placeholder="e.g. 2 Hours">
        </div>
    </div>

    <div class="form-group">
        <label>Subject <span style="color:red">*</span></label>
        <input type="text" name="subject" required class="form-control">
    </div>
    
    <div class="form-row">
        <div class="form-col">
            <label>Type</label>
            <select name="type" class="form-control">
                <option>Final Exam</option>
                <option>Quiz</option>
                <option>Test</option>
            </select>
        </div>
        <div class="form-col">
            <label>Mode</label>
            <select name="mode" class="form-control">
                <option>Physical</option>
                <option>Online</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Place/Location</label>
        <input type="text" name="place" class="form-control">
    </div>

<?php elseif(isset($view) && $view == 'extra'): ?>
    <div class="form-group">
        <label>Activity Title <span style="color:red">*</span></label>
        <input type="text" name="title" required class="form-control">
    </div>
    
    <div class="form-row">
        <div class="form-col">
            <label>Date <span style="color:red">*</span></label>
            <input type="date" name="date" required class="form-control">
        </div>
        <div class="form-col">
            <label>Time <span style="color:red">*</span></label>
            <input type="time" name="time" required class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label>Category</label>
        <select name="category" class="form-control">
            <option value="Academic">Academic</option>
            <option value="Non-Academic">Non-Academic</option>
        </select>
    </div>
    <div class="form-group">
        <label>Details</label>
        <textarea name="details" class="form-control" rows="3"></textarea>
    </div>
<?php endif; ?>