// Mock Data Setup
const USERS = {
    "admin": { pass: "admin123", name: "Prof. System Admin", role: "teacher" },
    "student1": { pass: "pass123", name: "Tilak Tamang", role: "student", roll: "BIT-001" },
    "student2": { pass: "pass123", name: "Roshni Karki", role: "student", roll: "BIT-002" },
    "student3": { pass: "pass123", name: "Ravi Raj Ghising", role: "student", roll: "BIT-003" },
    "sita": { pass: "pass123", name: "Sita Rai", role: "student", roll: "BIT-004"},
};

// State Elements
let currentUser = null;
let selectedRole = "teacher";
let sessionActive = false;
let currentOTP = "";
let timerInterval = null;
let timeLeft = 0;
let totalTime = 300; // default 5 mins
let attendanceList = [];
let markedStudents = new Set();

// Switch Roles on Login
function setRole(r, el) {
    selectedRole = r;
    document.querySelectorAll(".role-tab").forEach(t => t.classList.remove("active"));
    el.classList.add("active");
    
    const hints = { 
        teacher: "Demo: admin / admin123", 
        student: "Demo: student1, student2 / pass123" 
    };
    document.getElementById("loginHint").textContent = hints[r];
    document.getElementById("loginError").classList.remove("show");
}

// Perform Login
function doLogin() {
    const id = document.getElementById("loginId").value.trim().toLowerCase();
    const pass = document.getElementById("loginPass").value;
    const user = USERS[id];
    const errEl = document.getElementById("loginError");

    if (!user || user.pass !== pass || user.role !== selectedRole) {
        errEl.classList.add("show");
        return;
    }
    
    errEl.classList.remove("show");
    currentUser = { id, ...user };
    showDash();
}

// Show Dashboard Interface based on Role
function showDash() {
    document.getElementById("loginPage").classList.remove("active");
    document.getElementById("dashPage").classList.add("active");
    
    document.getElementById("navbar").style.display = "flex";
    document.getElementById("roleLabel").textContent = currentUser.role === 'teacher' ? 'Admin' : 'Student';
    document.getElementById("userName").textContent = currentUser.name;
    
    document.getElementById("dashTitle").textContent = `Welcome, ${currentUser.name.split(' ')[0]}`;
    document.getElementById("dashSub").textContent = currentUser.role === "teacher" 
        ? "Generate OTP and monitor live attendance" 
        : "Enter the precise OTP to mark your presence";

    if (currentUser.role === "teacher") {
        document.getElementById("teacherView").style.display = "block";
        document.getElementById("studentView").style.display = "none";
        renderAttendance();
    } else {
        document.getElementById("teacherView").style.display = "none";
        document.getElementById("studentView").style.display = "block";
        document.getElementById("recName").textContent = currentUser.name;
        document.getElementById("recRoll").textContent = currentUser.roll;
        updateStudentRecord();
    }
    
    updateGlobalStats();
}

// Generate an OTP for a Class Session
function generateOTP() {
    const sub = document.getElementById("subjectInput").value.trim();
    if (!sub) { 
        alert("Please enter subject name to continue!"); 
        document.getElementById("subjectInput").focus();
        return; 
    }
    
    let mins = parseFloat(document.getElementById("timeInput").value);
    if(isNaN(mins) || mins <= 0) mins = 5;
    totalTime = Math.floor(mins * 60);

    // Create 6-digit OTP
    currentOTP = Math.floor(100000 + Math.random() * 900000).toString();
    sessionActive = true;
    timeLeft = totalTime;
    
    attendanceList = [];
    markedStudents = new Set();
    renderAttendance();
    
    // UI Update
    document.getElementById("otpShowBox").className = "otp-code";
    document.getElementById("otpShowBox").textContent = currentOTP.match(/.{1,3}/g).join(' '); // Add space for readability
    
    document.getElementById("timerBar").style.display = "block";
    document.getElementById("genBtn").style.display = "none";
    document.getElementById("stopBtn").style.display = "block";
    document.getElementById("subjectInput").disabled = true;
    document.getElementById("timeInput").disabled = true;

    clearInterval(timerInterval);
    timerInterval = setInterval(tickTimer, 1000);
    updateTimer();
    updateGlobalStats();
}

function tickTimer() {
    timeLeft--;
    updateTimer();
    updateGlobalStats();
    if (timeLeft <= 0) stopSession();
}

function updateTimer() {
    const m = Math.floor(timeLeft / 60).toString().padStart(2, "0");
    const s = (timeLeft % 60).toString().padStart(2, "0");
    
    document.getElementById("timerDisp").textContent = `${m}:${s}`;

    const pct = Math.max(0, (timeLeft / totalTime) * 100);
    const fill = document.getElementById("progressFill");
    fill.style.width = pct + "%";
    
    // Danger color when < 20%
    fill.className = "progress-fill" + (pct < 20 ? " warning" : "");
}

function updateGlobalStats() {
    if(sessionActive) {
        document.getElementById("statSession").textContent = "Active";
        document.getElementById("statSession").className = "stat-value green";
        
        const m = Math.floor(timeLeft / 60).toString().padStart(2, "0");
        const s = (timeLeft % 60).toString().padStart(2, "0");
        document.getElementById("statTimer").textContent = `${m}:${s}`;
    } else {
        document.getElementById("statSession").textContent = "Inactive";
        document.getElementById("statSession").className = "stat-value blue";
        document.getElementById("statTimer").textContent = "—";
    }
    
    document.getElementById("statCount").textContent = attendanceList.length;
}

function stopSession() {
    clearInterval(timerInterval);
    sessionActive = false;
    currentOTP = "";
    timeLeft = 0;
    
    document.getElementById("otpShowBox").className = "otp-placeholder";
    document.getElementById("otpShowBox").textContent = "● ● ● ● ● ●";
    document.getElementById("timerBar").style.display = "none";
    document.getElementById("genBtn").style.display = "block";
    document.getElementById("stopBtn").style.display = "none";
    document.getElementById("subjectInput").disabled = false;
    document.getElementById("timeInput").disabled = false;

    updateGlobalStats();
}

// Render Attendance Data in Teacher Table
function renderAttendance() {
    if(!document.getElementById("attendanceBody")) return;
    
    const body = document.getElementById("attendanceBody");
    document.getElementById("statCount").textContent = attendanceList.length;
    
    if (!attendanceList.length) {
        body.innerHTML = `<tr><td colspan="4" class="empty-state">No attendance recorded yet.</td></tr>`;
        return;
    }
    
    body.innerHTML = attendanceList.map(r => `
        <tr>
            <td><span style="font-family:'JetBrains Mono',monospace;font-size:0.85rem">${r.roll}</span></td>
            <td><strong>${r.name}</strong></td>
            <td style="color:var(--muted);font-size:0.85rem">${r.time}</td>
            <td><span class="status-badge status-present">Present</span></td>
        </tr>
    `).join("");
}

// Student Submits OTP
function markAttendance() {
    const otp = document.getElementById("studentOTPInput").value.trim();
    const toast = document.getElementById("studentToast");

    function showToast(type, icon, msg) {
        toast.className = `status-toast show ${type}`;
        toast.innerHTML = `<span style="font-size: 1.2rem">${icon}</span> ${msg}`;
        setTimeout(() => toast.classList.remove("show"), 4000);
    }

    if (markedStudents.has(currentUser.id)) {
        showToast("warning", "⚠️", "You have already marked your attendance!");
        return;
    }
    if (!sessionActive) {
        showToast("error", "✕", "No active session right now. Wait for teacher.");
        return;
    }
    if (otp !== currentOTP) {
        showToast("error", "✕", "Invalid OTP. Please check and try again.");
        return;
    }

    // Mark as success
    markedStudents.add(currentUser.id);
    const now = new Date().toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit'});
    
    attendanceList.push({ 
        id: currentUser.id, 
        roll: currentUser.roll, 
        name: currentUser.name, 
        time: now 
    });
    
    renderAttendance();
    updateGlobalStats();
    updateStudentRecord();

    document.getElementById("studentOTPInput").value = "";
    showToast("success", "✓", "Attendance marked successfully!");
}

function updateStudentRecord() {
    if(markedStudents.has(currentUser.id)) {
        const record = attendanceList.find(x => x.id === currentUser.id);
        document.getElementById("recStatus").innerHTML = `<span class="status-badge status-present">Present</span>`;
        if(record) document.getElementById("recTime").textContent = record.time;
    } else {
        document.getElementById("recStatus").innerHTML = `<span style="color:var(--muted)">Pending...</span>`;
        document.getElementById("recTime").textContent = "—";
    }
}

// Logout Reset
function logout() {
    if(currentUser && currentUser.role === 'teacher') stopSession();
    
    currentUser = null;
    
    document.getElementById("dashPage").classList.remove("active");
    document.getElementById("loginPage").classList.add("active");
    document.getElementById("navbar").style.display = "none";
    
    document.getElementById("loginId").value = "";
    document.getElementById("loginPass").value = "";
    
    document.getElementById("recStatus").textContent = "—";
    document.getElementById("recTime").textContent = "—";
    
    attendanceList = [];
    markedStudents = new Set();
    renderAttendance();
}
