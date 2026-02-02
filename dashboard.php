<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Barangay Feedback – Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{font-family:Arial;background:#f4f6f8;padding:20px}
.logout{float:right;background:#e74c3c;color:#fff;padding:8px 12px;border-radius:5px;text-decoration:none}
.stats{display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap}
.card{background:#fff;padding:20px;border-radius:10px;flex:1;text-align:center}
.pending{color:#e67e22}
.done{color:#2ecc71}
.module{background:#fff;padding:20px;border-radius:8px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left}
.badge{padding:4px 8px;border-radius:12px;color:#fff;font-size:12px}
.badge.pending{background:#e67e22}
.badge.done{background:#2ecc71}
.btn{background:#1abc9c;color:#fff;padding:6px 10px;border-radius:4px;text-decoration:none;cursor:pointer}
input{width:100%;padding:8px;margin-bottom:10px}

#modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5)}
#modalBox{background:#fff;width:50%;margin:10% auto;padding:20px;border-radius:8px}

@media(max-width:768px){
#modalBox{width:90%}
}
</style>
</head>

<body>

<a href="logout.php" class="logout">Logout</a>
<h2>Barangay Feedback – Admin</h2>

<div class="stats">
    <div class="card">Total<br><b id="total">0</b></div>
    <div class="card pending">Pending<br><b id="pending">0</b></div>
    <div class="card done">Done<br><b id="done">0</b></div>
</div>

<!-- Concerns Table -->
<div class="module">
<h3>Concerns</h3>
<input type="text" onkeyup="filter('concernBody',this.value)" placeholder="Search Concerns...">
<table>
<thead>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>View</th><th>Status</th></tr>
</thead>
<tbody id="concernBody"></tbody>
</table>
</div>

<!-- Suggestions Table -->
<div class="module">
<h3>Suggestions</h3>
<input type="text" onkeyup="filter('suggestionBody',this.value)" placeholder="Search Suggestions...">
<table>
<thead>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>View</th><th>Status</th></tr>
</thead>
<tbody id="suggestionBody"></tbody>
</table>
</div>

<!-- Modal -->
<div id="modal">
<div id="modalBox">
<h3>Feedback Message</h3>
<div id="modalContent"></div><br>
<button class="btn" onclick="closeModal()">Close</button>
</div>
</div>

<script>
const total = document.getElementById('total');
const pending = document.getElementById('pending');
const done = document.getElementById('done');
const modal = document.getElementById('modal');
const modalContent = document.getElementById('modalContent');

function resetStats(){
    total.innerText = 0;
    pending.innerText = 0;
    done.innerText = 0;
}

function fetchFeedback(type){
    fetch('fetch_feedback.php?type=' + type)
    .then(r => r.json())
    .then(data => {
        const tbody = document.getElementById(type.toLowerCase()+'Body');
        tbody.innerHTML = '';

        data.forEach(r => {
            // Increment stats
            total.innerText++;
            if(r.status === 'pending') pending.innerText++;
            if(r.status === 'done') done.innerText++;

            // Escape message to prevent breaking modal
            const safeMessage = r.message.replace(/'/g, "\\'").replace(/"/g, '\\"');

            tbody.innerHTML += `
            <tr>
                <td>${r.id}</td>
                <td>${r.name}</td>
                <td>${r.email}</td>
                <td>${r.phone}</td>
                <td><button class="btn" onclick="openModal('${safeMessage}')">View</button></td>
                <td><span class="badge ${r.status}">${r.status}</span></td>
            </tr>`;
        });
    })
    .catch(err => console.error(err));
}

function openModal(msg){
    modal.style.display='block';
    modalContent.innerText = msg;
}
function closeModal(){
    modal.style.display='none';
}

function filter(id, val){
    val = val.toLowerCase();
    document.querySelectorAll('#'+id+' tr').forEach(r=>{
        r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
}

// Initial fetch
resetStats();
fetchFeedback('concern');
fetchFeedback('suggestion');
</script>

</body>
</html>
