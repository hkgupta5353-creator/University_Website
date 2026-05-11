<?php
// 1. Start and Maintain the PHP Session
session_start();

// Simulating an admin login to fulfill the session requirement.
// (In a real project, this is set after they type a correct password on a login page)
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_name'] = "System Administrator";

// Protect the page: Kick them out if the session is missing
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access Denied. Please log in to view student records.");
}

// 2. Connect to Database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "university_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Query: Get all students, specifically ordered by Department first
$sql = "SELECT * FROM students ORDER BY department ASC, full_name ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans p-8">

    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8 bg-slate-800 text-white p-4 rounded-lg shadow">
            <h1 class="text-2xl font-bold">Registered Students Directory</h1>
            <div class="text-sm">
                Logged in as: <span class="font-bold text-blue-300"><?php echo $_SESSION['admin_name']; ?></span>
            </div>
        </div>

        <?php
        if ($result->num_rows > 0) {
            $current_department = ""; // Tracker variable

            // Loop through every student
            while($row = $result->fetch_assoc()) {
                
                // 4. The Grouping Logic: Did the department change from the last loop?
                if ($current_department != $row["department"]) {
                    
                    // If this isn't the very first loop, close the previous department's table
                    if ($current_department != "") {
                        echo "</tbody></table></div>";
                    }
                    
                    // Update our tracker to the new department
                    $current_department = $row["department"];
                    
                    // Start a brand new table for this new department
                    echo "<div class='mb-8 bg-white rounded-lg shadow-md border-t-4 border-blue-600 overflow-hidden'>";
                    echo "<div class='bg-blue-50 px-6 py-4 border-b border-blue-100'>";
                    echo "<h2 class='text-xl font-bold text-blue-800 uppercase tracking-wide'>" . htmlspecialchars($current_department) . " Department</h2>";
                    echo "</div>";
                    
                    echo "<table class='w-full text-left border-collapse'>";
                    echo "<thead>
                            <tr class='bg-slate-100 text-slate-700 text-xs uppercase tracking-wider'>
                                <th class='p-4 border-b'>ID</th>
                                <th class='p-4 border-b'>Full Name</th>
                                <th class='p-4 border-b'>Email</th>
                                <th class='p-4 border-b'>Phone</th>
                                <th class='p-4 border-b'>Gender</th>
                                <th class='p-4 border-b'>Reg. Date</th>
                            </tr>
                          </thead>
                          <tbody class='text-slate-600 text-sm'>";
                }

                // 5. Print the student row inside the current department's table
                // htmlspecialchars() prevents Cross-Site Scripting (XSS) hacks
                echo "<tr class='hover:bg-slate-50 border-b'>";
                echo "<td class='p-4 font-mono text-xs'>" . $row["student_id"] . "</td>";
                echo "<td class='p-4 font-bold text-slate-800'>" . htmlspecialchars($row["full_name"]) . "</td>";
                echo "<td class='p-4'>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td class='p-4'>" . htmlspecialchars($row["phone"]) . "</td>";
                echo "<td class='p-4'>" . htmlspecialchars($row["gender"]) . "</td>";
                
                // Format the timestamp nicely
                $date = date("M d, Y", strtotime($row["registration_date"]));
                echo "<td class='p-4'>" . $date . "</td>";
                echo "</tr>";
            }
            
            // Close the very last table after the loop finishes
            echo "</tbody></table></div>";
            
        } else {
            echo "<div class='bg-white p-8 text-center rounded-lg shadow text-slate-500'>";
            echo "<p class='text-lg'>No students found in the database.</p>";
            echo "</div>";
        }
        
        $conn->close();
        ?>
    </div>
</body>
</html>