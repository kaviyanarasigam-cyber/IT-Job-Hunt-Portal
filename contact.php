<?php
// Contact page – AI Chat Bot version
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<style>
/* ===== CONTACT PAGE ONLY ===== */

.contact-wrapper{
    width:80%;
    margin:60px auto;
}

/* TOP INTRO */
.contact-header{
    text-align:center;
    margin-bottom:40px;
}

.contact-header h1{
    color:#ff6600;
    margin-bottom:10px;
}

.contact-header p{
    color:#555;
    font-size:16px;
}

/* MAIN SECTION */
.contact-container{
    display:flex;
    gap:40px;
}

/* LEFT INFO */
.contact-info{
    width:40%;
    background:#ff6600;
    color:#fff;
    padding:35px;
    border-radius:15px;
}

.contact-info h2{
    margin-bottom:15px;
}

.contact-info p{
    line-height:1.8;
    font-size:15px;
}

.support-list{
    margin-top:20px;
}

.support-list li{
    margin-bottom:8px;
}

/* RIGHT CHAT BOT */
.contact-form{
    width:60%;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.contact-form h2{
    color:#ff6600;
    margin-bottom:15px;
}

/* CHAT BOT */
.chat-box{
    height:260px;
    border:1px solid #ddd;
    padding:15px;
    overflow-y:auto;
    border-radius:10px;
    background:#fafafa;
    margin-bottom:15px;
}

.bot-msg{
    background:#eee;
    padding:8px 12px;
    border-radius:10px;
    margin-bottom:10px;
    width:fit-content;
}

.user-msg{
    background:#ff6600;
    color:white;
    padding:8px 12px;
    border-radius:10px;
    margin-bottom:10px;
    margin-left:auto;
    width:fit-content;
}

.chat-input{
    display:flex;
    gap:10px;
}

.chat-input input{
    flex:1;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.chat-input button{
    background:#ff6600;
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
}

#typing{
    font-style: italic;
    opacity: 0.7;
}

/* EXTRA INFO */
.extra-info{
    margin-top:40px;
    display:flex;
    gap:30px;
}

.extra-card{
    background:#fff;
    flex:1;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    text-align:center;
}

.extra-card h3{
    color:#ff6600;
    margin-bottom:10px;
}

.extra-card p{
    color:#555;
    font-size:15px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <img src="images/logo.png">
        <span>IT Job Hunt</span>
    </div>

    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="jobs.php">All Jobs</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
        <li><a href="profile.php">Profile</a></li>
    </ul>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CONTACT CONTENT -->
<div class="contact-wrapper">

    <div class="contact-header">
        <h1>Contact Us</h1>
        <p>We’re here to help job seekers and employers. Feel free to reach us anytime.</p>
    </div>

    <div class="contact-container">

        <!-- LEFT -->
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>
                📧 <b>Email:</b> itjobhunt@gmail.com<br>
                📞 <b>Phone:</b> +91 98765 43210<br>
                📍 <b>Location:</b> Chennai, Tamil Nadu, India<br><br>

                🕒 <b>Working Hours</b><br>
                Monday – Friday<br>
                9:00 AM – 6:00 PM
            </p>

            <h3 style="margin-top:25px;">Support</h3>
            <ul class="support-list">
                <li>✔ Job application issues</li>
                <li>✔ Resume upload problems</li>
                <li>✔ Employer enquiries</li>
                <li>✔ Account & login support</li>
            </ul>
        </div>

        <!-- RIGHT AI CHAT -->
        <div class="contact-form">
            <h2>AI Help Chat 🤖</h2>

            <div class="chat-box" id="chatBox">
                <div class="bot-msg">
                    Hi 👋 I'm IT Job Hunt AI Bot.<br>
                    Ask me about jobs, internships, resume or login help.
                </div>
            </div>

            <div class="chat-input">
                <input type="text" id="chatInput" placeholder="Type your message...">
                <button onclick="sendChat()">Send</button>
            </div>
        </div>

    </div>

    <div class="extra-info">
        <div class="extra-card">
            <h3>For Job Seekers</h3>
            <p>Need help applying for jobs or uploading your resume? We’re here for you.</p>
        </div>

        <div class="extra-card">
            <h3>For Employers</h3>
            <p>Contact us for job postings and recruitment support.</p>
        </div>

        <div class="extra-card">
            <h3>Quick Response</h3>
            <p>Our AI bot responds instantly to common queries.</p>
        </div>
    </div>

</div>

<!-- CHAT BOT SCRIPT -->
<script>
function sendChat(){
    let input = document.getElementById("chatInput");
    let msg = input.value.trim();
    if(msg === "") return;

    let box = document.getElementById("chatBox");

    // User message
    box.innerHTML += `<div class="user-msg">${msg}</div>`;
    input.value = "";

    // Typing indicator
    let typing = document.createElement("div");
    typing.className = "bot-msg";
    typing.id = "typing";
    typing.innerText = "Bot is typing...";
    box.appendChild(typing);
    box.scrollTop = box.scrollHeight;

    setTimeout(() => {
        typing.remove();
        let reply = botReply(msg);
        box.innerHTML += `<div class="bot-msg">${reply}</div>`;
        box.scrollTop = box.scrollHeight;
    }, 1200);
}

function botReply(msg){
    msg = msg.toLowerCase();

    if(msg.includes("job")){
        return "You can view and apply jobs from the All Jobs section.";
    }
    if(msg.includes("internship")){
        return "Internships are available under the Internships section.";
    }
    if(msg.includes("resume")){
        return "You can upload your resume from the Upload Resume page.";
    }
    if(msg.includes("login")){
        return "If you face login issues, please check your email & password.";
    }
    if(msg.includes("contact") || msg.includes("email")){
        return "You can contact us at itjobhunt@gmail.com.";
    }
    if(msg.includes("number") || msg.includes("phone")){
        return "You can call our support team at +91 98765 43210.";
    }
    if(msg.includes("thank")){
        return "You're welcome 😊 Happy to help!";
    }
    if(msg.includes("ok")){
        return "Alright 👍 Let me know if you need anything else.";
    }

    return "I'm here to help 😊 You can ask about jobs, internships, resume or contact details.";
}
</script>

</body>
</html>
