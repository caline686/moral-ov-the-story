<?php
// Connect to database
$conn = new mysqli('localhost', 'your_username', 'your_password', 'your_dbname');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$today = date('Y-m-d');
$records_today_sql = "SELECT COUNT(*) as total FROM attendance_records WHERE date='$today' AND status='Present'";
$result_today = $conn->query($records_today_sql);
$row_today = $result_today->fetch_assoc();
$today_present_count = $row_today['total'];

$total_students = 180; // or fetch from database if needed
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Student Attendance System - All in One</title>
<!-- Your styles here -->
</head>
<body>
<header>
<h2>Student Attendance System</h2>
</header>
<nav>
  <button onclick="showSection('dashboard')">Dashboard</button>
  <button onclick="showSection('manage')">Manage Attendance</button>
  <button onclick="showSection('records')">Records</button>
</nav>

<div id="dashboard" class="section active">
<h1>Dashboard</h1>
<div class="cards">
  <div class="card">
    <h2>Total Students</h2>
    <p id="totalStudents"><?php echo $total_students; ?></p>
  </div>
  <div class="card">
    <h2>Today's Attendance</h2>
    <p id="todaysAttendance"><?php echo $today_present_count; ?></p>
  </div>
</div>
</div>

<div id="manage" class="section">
<h1>Manage Attendance</h1>
<div class="class-buttons">
  <button onclick="showClass('L3A')">L3A SWD</button>
  <button onclick="showClass('L3B')">L3B SWD</button>
  <button onclick="showClass('L4A')">L4A SWD</button>
  <button onclick="showClass('L4B')">L4B SWD</button>
  <button onclick="showClass('L5A')">L5A SWD</button>
  <button onclick="showClass('L5B')">L5B SWD</button>
</div>
<h2>Selected Class: <span id="currentClass">None</span></h2>
<div id="classTableContainer"></div>
<form method="POST" action="save_attendance.php" id="attendanceForm">
<input type="hidden" name="class" id="formClass" value="">
<div id="saveButtonDiv"></div>
</form>
<button onclick="document.getElementById('attendanceForm').submit();">Save Attendance for Current Class</button>
<button onclick="showSection('records')">View Attendance Records</button>
<div id="statusMsg"></div>
</div>

<div id="records" class="section">
<h1>Attendance Records</h1>
<table id="recordsTable">
<tr>
<th>Class</th>
<th>Student ID</th>
<th>Full Name</th>
<th>Date</th>
<th>Status</th>
</tr>
<?php
// Fetch all records for display
$records_sql = "SELECT * FROM attendance_records ORDER BY date DESC";
$result = $conn->query($records_sql);
while($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['class']}</td>
    <td>{$row['student_id']}</td>
    <td></td> <!-- You can join with students table to get name -->
    <td>{$row['date']}</td>
    <td>{$row['status']}</td>
  </tr>";
}
?>
</table>
</div>

<script>
  // JavaScript code to handle class selection and dynamic table rendering
  let currentClass = '';

  function showSection(sectionId) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
    if (sectionId==='records') {
      location.reload(); // reload page to fetch latest records
    }
  }

  function showClass(className) {
    currentClass = className;
    document.getElementById('currentClass').innerText = className;
    document.getElementById('formClass').value = className;
    renderClassTable(className);
  }

  function renderClassTable(className) {
    // Fetch students for class via PHP or embed all students and filter
    // For simplicity, let's embed student data here as JSON
    <?php
    $students_data = [];
    foreach ($conn->query("SELECT * FROM students") as $student) {
      $students_data[] = $student;
    }
    ?>
    const students = <?php echo json_encode($students_data); ?>;
    const container = document.getElementById('classTableContainer');
    container.innerHTML = '';

    const table = document.createElement('table');
    table.innerHTML = `
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Full Name</th>
          <th>Present</th>
          <th>Absent</th>
        </tr>
      </thead>
      <tbody></tbody>
    `;

    students.filter(s => s.class===className).forEach(s => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${s.id}<input type="hidden" name="student_ids[]" value="${s.id}"></td>
        <td>${s.name}</td>
        <td style="text-align:center;"><input type="checkbox" name="present[${s.id}]" value="1"></td>
        <td style="text-align:center;"><input type="checkbox" name="absent[${s.id}]" value="1"></td>
      `;
      document.querySelector('#classTableContainer tbody').appendChild(row);
    });
  }
</script>
</body>
</html>