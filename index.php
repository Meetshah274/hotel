<?php // index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Management System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --primary-light: #818cf8;
      --secondary: #14b8a6;
      --secondary-light: #5eead4;
      --bg-main: #0f172a;
      --bg-card: #1e293b;
      --bg-hover: #334155;
      --text-primary: #f1f5f9;
      --text-secondary: #cbd5e1;
      --text-muted: #94a3b8;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --border: #334155;
      --shadow: rgba(0, 0, 0, 0.3);
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      color: var(--text-primary);
      min-height: 100vh;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
        radial-gradient(circle at 20% 20%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(20, 184, 166, 0.1) 0%, transparent 50%);
      pointer-events: none;
      z-index: 0;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 2rem 1.5rem;
      position: relative;
      z-index: 1;
    }

    /* Header Styles */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 3rem;
      flex-wrap: wrap;
      gap: 1.5rem;
      animation: slideDown 0.6s ease-out;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.75rem;
      font-weight: 800;
      color: white;
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
      animation: float 3s ease-in-out infinite;
      position: relative;
      overflow: hidden;
    }

    .logo::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      animation: shimmer 3s infinite;
    }

    h1 {
      font-size: 1.875rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary-light), var(--secondary-light));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .header-stats {
      display: flex;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .stat-badge {
      background: var(--bg-card);
      padding: 0.75rem 1.25rem;
      border-radius: 12px;
      border: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.25rem;
      transition: all 0.3s ease;
      cursor: default;
    }

    .stat-badge:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px var(--shadow);
      border-color: var(--primary);
    }

    .stat-badge .label {
      font-size: 0.75rem;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-badge .value {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-light);
    }

    /* Navigation Tabs */
    nav {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 2rem;
      animation: fadeIn 0.6s ease-out 0.2s backwards;
    }

    nav button {
      padding: 1rem 1.5rem;
      background: var(--bg-card);
      border: 2px solid var(--border);
      border-radius: 14px;
      color: var(--text-secondary);
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    nav button::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(99, 102, 241, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    nav button:hover::before {
      width: 300px;
      height: 300px;
    }

    nav button:hover {
      transform: translateY(-3px);
      border-color: var(--primary);
      color: var(--text-primary);
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }

    nav button.active {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-color: var(--primary);
      color: white;
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
    }

    /* Panel Styles */
    .panel {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 2rem;
      border: 1px solid var(--border);
      box-shadow: 0 20px 60px var(--shadow);
      display: none;
      animation: slideUp 0.5s ease-out;
    }

    .panel.active {
      display: block;
    }

    .panel h3 {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .panel h3::before {
      content: '';
      width: 4px;
      height: 24px;
      background: linear-gradient(180deg, var(--primary), var(--secondary));
      border-radius: 4px;
    }

    /* Form Styles */
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.25rem;
      margin-bottom: 1.5rem;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .field label {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-secondary);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    input, select {
      padding: 0.875rem 1rem;
      background: var(--bg-main);
      border: 2px solid var(--border);
      border-radius: 12px;
      color: var(--text-primary);
      font-size: 1rem;
      font-family: inherit;
      transition: all 0.3s ease;
      outline: none;
    }

    input:focus, select:focus {
      border-color: var(--primary);
      background: var(--bg-hover);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    input::placeholder {
      color: var(--text-muted);
    }

    /* Button Styles */
    .btn {
      padding: 0.875rem 2rem;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      font-family: inherit;
    }

    .btn::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn:active::after {
      width: 300px;
      height: 300px;
      transition: 0s;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
    }

    .btn-success {
      background: linear-gradient(135deg, var(--success), #059669);
      color: white;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }

    .btn-danger {
      background: linear-gradient(135deg, var(--danger), #dc2626);
      color: white;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    /* Table Styles */
    .table-container {
      overflow-x: auto;
      margin-top: 2rem;
      border-radius: 16px;
      border: 1px solid var(--border);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      background: var(--bg-main);
      padding: 1rem;
      text-align: left;
      font-weight: 700;
      color: var(--text-secondary);
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 1px;
      border-bottom: 2px solid var(--border);
    }

    td {
      padding: 1rem;
      border-bottom: 1px solid var(--border);
      color: var(--text-secondary);
    }

    tbody tr {
      transition: all 0.2s ease;
      cursor: default;
    }

    tbody tr:hover {
      background: var(--bg-hover);
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    /* Status Badge */
    .status-badge {
      display: inline-block;
      padding: 0.375rem 0.875rem;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-pending {
      background: rgba(245, 158, 11, 0.2);
      color: var(--warning);
      border: 1px solid var(--warning);
    }

    .status-approved {
      background: rgba(16, 185, 129, 0.2);
      color: var(--success);
      border: 1px solid var(--success);
    }

    .status-rejected {
      background: rgba(239, 68, 68, 0.2);
      color: var(--danger);
      border: 1px solid var(--danger);
    }

    /* Action Buttons */
    .action-btns {
      display: flex;
      gap: 0.5rem;
    }

    .btn-action {
      padding: 0.5rem 1rem;
      font-size: 0.875rem;
      border-radius: 8px;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: var(--text-muted);
    }

    .empty-state svg {
      width: 80px;
      height: 80px;
      margin-bottom: 1rem;
      opacity: 0.3;
    }

    /* Loading Spinner */
    .spinner {
      border: 3px solid var(--border);
      border-top: 3px solid var(--primary);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
      margin: 2rem auto;
    }

    /* Footer */
    footer {
      text-align: center;
      margin-top: 4rem;
      padding: 2rem;
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    /* Animations */
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    @keyframes shimmer {
      0% {
        transform: rotate(0deg) translate(-50%, -50%);
      }
      100% {
        transform: rotate(360deg) translate(-50%, -50%);
      }
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .container {
        padding: 1rem;
      }

      h1 {
        font-size: 1.5rem;
      }

      .logo {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
      }

      .header-stats {
        width: 100%;
        justify-content: space-between;
      }

      .stat-badge {
        flex: 1;
        min-width: 100px;
      }

      nav {
        grid-template-columns: repeat(2, 1fr);
      }

      .panel {
        padding: 1.5rem;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      table {
        font-size: 0.875rem;
      }

      th, td {
        padding: 0.75rem 0.5rem;
      }
    }

    @media (max-width: 480px) {
      nav {
        grid-template-columns: 1fr;
      }

      .header-stats {
        flex-direction: column;
      }

      .stat-badge {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">
        <div class="logo">H</div>
        <h1>Hostel Management</h1>
      </div>
      <div class="header-stats">
        <div class="stat-badge">
          <span class="label">Students</span>
          <span class="value" id="totalStudents">0</span>
        </div>
        <div class="stat-badge">
          <span class="label">Rooms</span>
          <span class="value" id="totalRooms">0</span>
        </div>
        <div class="stat-badge">
          <span class="label">Requests</span>
          <span class="value" id="totalRequests">0</span>
        </div>
      </div>
    </header>

    <nav>
      <button class="active" onclick="showTab('students')" data-tab="students">
        👨‍🎓 Students
      </button>
      <button onclick="showTab('rooms')" data-tab="rooms">
        🏠 Rooms
      </button>
      <button onclick="showTab('requests')" data-tab="requests">
        📋 Requests
      </button>
      <button onclick="showTab('reports')" data-tab="reports">
        📊 Reports
      </button>
    </nav>

    <main>
      <!-- Students Panel -->
      <section id="students" class="panel active">
        <h3>Add New Student</h3>
        <form class="form-grid" onsubmit="addStudent(event)">
          <div class="field">
            <label>Full Name</label>
            <input id="sname" type="text" placeholder="John Doe" required>
          </div>
          <div class="field">
            <label>Roll Number</label>
            <input id="sroll" type="text" placeholder="CS2023001" required>
          </div>
          <div class="field">
            <label>Email Address</label>
            <input id="semail" type="email" placeholder="student@university.edu" required>
          </div>
          <div class="field">
            <label>Phone Number</label>
            <input id="sphone" type="tel" placeholder="+91 98765 43210" required>
          </div>
        </form>
        <button class="btn btn-primary" onclick="addStudent(event)">
          ✨ Add Student
        </button>

        <h3 style="margin-top: 3rem;">Student Directory</h3>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll Number</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="studentsTable">
              <tr><td colspan="6" class="empty-state">Loading students...</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Rooms Panel -->
      <section id="rooms" class="panel">
        <h3>Add New Room</h3>
        <form class="form-grid" onsubmit="addRoom(event)">
          <div class="field">
            <label>Block Name</label>
            <input id="block" type="text" placeholder="Block A" required>
          </div>
          <div class="field">
            <label>Room Number</label>
            <input id="roomno" type="text" placeholder="101" required>
          </div>
          <div class="field">
            <label>Capacity</label>
            <input id="capacity" type="number" placeholder="4" min="1" required>
          </div>
        </form>
        <button class="btn btn-primary" onclick="addRoom(event)">
          🏠 Add Room
        </button>

        <h3 style="margin-top: 3rem;">Room Inventory</h3>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Block</th>
                <th>Room Number</th>
                <th>Capacity</th>
                <th>Occupied</th>
                <th>Available</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="roomsTable">
              <tr><td colspan="7" class="empty-state">Loading rooms...</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Requests Panel -->
      <section id="requests" class="panel">
        <h3>Submit Room Change Request</h3>
        <form class="form-grid" onsubmit="addRequest(event)">
          <div class="field">
            <label>Student ID</label>
            <input id="req_student" type="number" placeholder="Enter student ID" required>
          </div>
          <div class="field">
            <label>Current Room</label>
            <input id="from_room" type="text" placeholder="A-101" required>
          </div>
          <div class="field">
            <label>Requested Room</label>
            <input id="to_room" type="text" placeholder="B-202" required>
          </div>
        </form>
        <button class="btn btn-primary" onclick="addRequest(event)">
          📨 Submit Request
        </button>

        <h3 style="margin-top: 3rem;">Change Requests</h3>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Request ID</th>
                <th>Student Name</th>
                <th>From Room</th>
                <th>To Room</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="reqTable">
              <tr><td colspan="6" class="empty-state">Loading requests...</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Reports Panel -->
      <section id="reports" class="panel">
        <h3>Occupancy Reports</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
          <div style="background: var(--bg-main); padding: 2rem; border-radius: 16px; border: 1px solid var(--border);">
            <h4 style="color: var(--text-secondary); margin-bottom: 1rem;">Total Capacity</h4>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--primary-light);" id="reportCapacity">0</p>
          </div>
          <div style="background: var(--bg-main); padding: 2rem; border-radius: 16px; border: 1px solid var(--border);">
            <h4 style="color: var(--text-secondary); margin-bottom: 1rem;">Occupied Beds</h4>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--secondary-light);" id="reportOccupied">0</p>
          </div>
          <div style="background: var(--bg-main); padding: 2rem; border-radius: 16px; border: 1px solid var(--border);">
            <h4 style="color: var(--text-secondary); margin-bottom: 1rem;">Occupancy Rate</h4>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--success);" id="reportRate">0%</p>
          </div>
        </div>
        <button class="btn btn-primary" onclick="generateReport()" style="margin-top: 2rem;">
          📊 Generate Full Report
        </button>
      </section>
    </main>

    <footer>
      © 2025 Hostel Management System • Built with ❤️ for Modern Campuses
    </footer>
  </div>

  <script>
    // Mock data storage (replace with actual API calls)
    let students = [];
    let rooms = [];
    let requests = [];

    // Tab Navigation
    function showTab(tabName) {
      document.querySelectorAll('.panel').forEach(panel => panel.classList.remove('active'));
      document.querySelectorAll('nav button').forEach(btn => btn.classList.remove('active'));
      
      document.getElementById(tabName).classList.add('active');
      document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
    }

    // Students Functions
    function loadStudents() {
      fetch('api.php?action=get_students')
        .then(r => r.json())
        .then(data => {
          students = data;
          updateStats();
          let html = '';
          if (data.length === 0) {
            html = '<tr><td colspan="6" class="empty-state">No students found. Add your first student!</td></tr>';
          } else {
            data.forEach(s => {
              html += `
                <tr>
                  <td><strong>${s.id}</strong></td>
                  <td>${s.name}</td>
                  <td>${s.roll}</td>
                  <td>${s.email}</td>
                  <td>${s.phone}</td>
                  <td>
                    <div class="action-btns">
                      <button class="btn btn-action btn-primary" onclick="editStudent(${s.id})">Edit</button>
                      <button class="btn btn-action btn-danger" onclick="deleteStudent(${s.id})">Delete</button>
                    </div>
                  </td>
                </tr>
              `;
            });
          }
          document.getElementById('studentsTable').innerHTML = html;
        })
        .catch(() => {
          document.getElementById('studentsTable').innerHTML = 
            '<tr><td colspan="6" class="empty-state">Error loading students. Check API connection.</td></tr>';
        });
    }

    function addStudent(e) {
      if (e) e.preventDefault();
      
      const fd = new FormData();
      fd.append('name', document.getElementById('sname').value);
      fd.append('roll', document.getElementById('sroll').value);
      fd.append('email', document.getElementById('semail').value);
      fd.append('phone', document.getElementById('sphone').value);
      
      fetch('api.php?action=add_student', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(() => {
          loadStudents();
          document.getElementById('sname').value = '';
          document.getElementById('sroll').value = '';
          document.getElementById('semail').value = '';
          document.getElementById('sphone').value = '';
          showNotification('Student added successfully!', 'success');
        })
        .catch(() => showNotification('Error adding student', 'error'));
    }

    // Rooms Functions
    function loadRooms() {
      fetch('api.php?action=get_rooms')
        .then(r => r.json())
        .then(data => {
          rooms = data;
          updateStats();
          let html = '';
          if (data.length === 0) {
            html = '<tr><td colspan="7" class="empty-state">No rooms found. Add your first room!</td></tr>';
          } else {
            data.forEach(rm => {
              const available = rm.capacity - rm.occupied;
              const statusClass = available > 0 ? 'status-approved' : 'status-rejected';
              const statusText = available > 0 ? 'Available' : 'Full';
              
              html += `
                <tr>
                  <td><strong>${rm.id}</strong></td>
                  <td>${rm.block}</td>
                  <td>${rm.room_no}</td>
                  <td>${rm.capacity}</td>
                  <td>${rm.occupied}</td>
                  <td><strong>${available}</strong></td>
                  <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                </tr>
              `;
            });
          }
          document.getElementById('roomsTable').innerHTML = html;
        })
        .catch(() => {
          document.getElementById('roomsTable').innerHTML = 
            '<tr><td colspan="7" class="empty-state">Error loading rooms. Check API connection.</td></tr>';
        });
    }

    function addRoom(e) {
      if (e) e.preventDefault();
      
      const fd = new FormData();
      fd.append('block', document.getElementById('block').value);
      fd.append('room_no', document.getElementById('roomno').value);
      fd.append('capacity', document.getElementById('capacity').value);
      
      fetch('api.php?action=add_room', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(() => {
          loadRooms();
          document.getElementById('block').value = '';
          document.getElementById('roomno').value = '';
          document.getElementById('capacity').value = '';
          showNotification('Room added successfully!', 'success');
        })
        .catch(() => showNotification('Error adding room', 'error'));
    }

    // Requests Functions
    function loadRequests() {
      fetch('api.php?action=get_requests')
        .then(r => r.json())
        .then(data => {
          requests = data;
          updateStats();
          let html = '';
          if (data.length === 0) {
            html = '<tr><td colspan="6" class="empty-state">No requests found.</td></tr>';
          } else {
            data.forEach(req => {
              let statusClass = 'status-pending';
              if (req.status === 'approved') statusClass = 'status-approved';
              if (req.status === 'rejected') statusClass = 'status-rejected';
              
              html += `
                <tr>
                  <td><strong>${req.id}</strong></td>
                  <td>${req.name}</td>
                  <td>${req.from_room}</td>
                  <td>${req.to_room}</td>
                  <td><span class="status-badge ${statusClass}">${req.status}</span></td>
                  <td>
                    <div class="action-btns">
                      ${req.status === 'pending' ? `
                        <button class="btn btn-action btn-success" onclick="approveRequest(${req.id})">Approve</button>
                        <button class="btn btn-action btn-danger" onclick="rejectRequest(${req.id})">Reject</button>
                      ` : '<em style="color: var(--text-muted);">Processed</em>'}
                    </div>
                  </td>
                </tr>
              `;
            });
          }
          document.getElementById('reqTable').innerHTML = html;
        })
        .catch(() => {
          document.getElementById('reqTable').innerHTML = 
            '<tr><td colspan="6" class="empty-state">Error loading requests. Check API connection.</td></tr>';
        });
    }

    function addRequest(e) {
      if (e) e.preventDefault();
      
      const fd = new FormData();
      fd.append('student_id', document.getElementById('req_student').value);
      fd.append('from_room', document.getElementById('from_room').value);
      fd.append('to_room', document.getElementById('to_room').value);
      
      fetch('api.php?action=add_request', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(() => {
          loadRequests();
          document.getElementById('req_student').value = '';
          document.getElementById('from_room').value = '';
          document.getElementById('to_room').value = '';
          showNotification('Request submitted successfully!', 'success');
        })
        .catch(() => showNotification('Error submitting request', 'error'));
    }

    function approveRequest(id) {
      const fd = new FormData();
      fd.append('request_id', id);
      fd.append('status', 'approved');
      
      fetch('api.php?action=update_request', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(() => {
          loadRequests();
          showNotification('Request approved!', 'success');
        })
        .catch(() => showNotification('Error updating request', 'error'));
    }

    function rejectRequest(id) {
      const fd = new FormData();
      fd.append('request_id', id);
      fd.append('status', 'rejected');
      
      fetch('api.php?action=update_request', {method: 'POST', body: fd})
        .then(r => r.json())
        .then(() => {
          loadRequests();
          showNotification('Request rejected', 'success');
        })
        .catch(() => showNotification('Error updating request', 'error'));
    }

    // Stats Update
    function updateStats() {
      document.getElementById('totalStudents').textContent = students.length;
      document.getElementById('totalRooms').textContent = rooms.length;
      document.getElementById('totalRequests').textContent = requests.length;
      
      // Update reports
      const totalCapacity = rooms.reduce((sum, r) => sum + parseInt(r.capacity || 0), 0);
      const totalOccupied = rooms.reduce((sum, r) => sum + parseInt(r.occupied || 0), 0);
      const occupancyRate = totalCapacity > 0 ? Math.round((totalOccupied / totalCapacity) * 100) : 0;
      
      document.getElementById('reportCapacity').textContent = totalCapacity;
      document.getElementById('reportOccupied').textContent = totalOccupied;
      document.getElementById('reportRate').textContent = occupancyRate + '%';
    }

    // Reports
    function generateReport() {
      showNotification('Generating comprehensive report...', 'success');
      // Implement full report generation logic
    }

    // Notification System
    function showNotification(message, type) {
      const notification = document.createElement('div');
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #ef4444, #dc2626)'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
        font-weight: 600;
      `;
      notification.textContent = message;
      document.body.appendChild(notification);
      
      setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    // Placeholder functions
    function editStudent(id) {
      showNotification('Edit functionality coming soon!', 'success');
    }

    function deleteStudent(id) {
      if (confirm('Are you sure you want to delete this student?')) {
        showNotification('Delete functionality coming soon!', 'success');
      }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
      loadStudents();
      loadRooms();
      loadRequests();
    });

    // Add CSS for notification animations
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideInRight {
        from {
          transform: translateX(400px);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
      
      @keyframes slideOutRight {
        from {
          transform: translateX(0);
          opacity: 1;
        }
        to {
          transform: translateX(400px);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  </script>
</body>
</html>