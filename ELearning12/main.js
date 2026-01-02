document.addEventListener("DOMContentLoaded", function () {
  const container = document.getElementById("course-content");

  if (!container || !courseData || !user) {
    console.error("Missing container, courseData, or user");
    return;
  }

  // ✅ USE ORIGINAL COURSE PRICE ONLY (NO OFFERS)
  const amount = Number(courseData.price);

  const upiId = "yourupi@bank";
  const payee = "E-Learn";
  const upiUrl =
    `upi://pay?pa=${upiId}&pn=${encodeURIComponent(payee)}` +
    `&am=${amount}&cu=INR&tn=Payment for ${courseData.title}`;

  // ================= PAYMENT UI =================
  container.innerHTML = `
    <div class="card shadow p-4">
      <h2>${courseData.title}</h2>
      <p>${courseData.description ?? ""}</p>
      <h4 class="text-success">₹${amount}</h4>

      <div class="text-center my-4">
        <div id="qr-box" style="width:200px;height:200px;margin:auto;"></div>
      </div>

      <button id="payBtn" class="btn btn-success w-100 mb-2">
        I have made the payment
      </button>

      <button id="skipBtn" class="btn btn-outline-secondary w-100">
        Skip Payment (Demo)
      </button>
    </div>
  `;

  // ================= QR CODE =================
  new QRCode(document.getElementById("qr-box"), {
    text: upiUrl,
    width: 200,
    height: 200,
  });

  // ================= PAYMENT SAVE =================
  document.getElementById("payBtn").onclick = () => {
    const fd = new FormData();
    fd.append("user_id", user.id);
    fd.append("course_id", courseData.id);
    fd.append("amount", amount);

    fetch("add_payment.php", { method: "POST", body: fd })
      .then((res) => res.json())
      .then((data) => {
        if (data.status === "success") {
          loadVideo();
        } else {
          alert("Payment failed. Please try again.");
        }
      })
      .catch(() => alert("Server error while saving payment."));
  };

  // ================= DEMO MODE =================
  document.getElementById("skipBtn").onclick = () => {
    if (confirm("Demo mode: access course without payment?")) {
      loadVideo();
    }
  };

  // ================= LOAD VIDEO =================
  function loadVideo() {
    container.innerHTML = `
    <h2>${courseData.title} - Video Lecture</h2>
    <video src="video/sample.mp4" controls width="80%"></video>

    <div class="mt-3">
      <button id="startQuizBtn" class="btn btn-primary">
        Take Quiz
      </button>
    </div>
  `;

    document.getElementById("startQuizBtn").onclick = () => {
      // ✅ MARK VIDEO AS COMPLETED (PROGRESS FIX)
      fetch("save_progress.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          course_id: courseData.id,
          module_type: "video",
          module_id: 0, // use 0 since you have a single video
        }),
      }).finally(() => {
        // ▶ then load quiz as usual
        loadQuiz();
      });
    };
  }

  // ================= LOAD QUIZ =================
  function loadQuiz() {
    if (!quizData || !quizData.length) {
      alert("No quizzes found for this course.");
      return;
    }

    let quizHtml = `<h3>Quiz</h3><form id="quizForm">`;

    quizData.forEach((q, i) => {
      quizHtml += `
        <div class="mb-3">
          <p><strong>Q${i + 1}:</strong> ${q.question}</p>

          <label><input type="radio" name="answer_${q.id}" value="1"> ${
        q.option1
      }</label><br>
          <label><input type="radio" name="answer_${q.id}" value="2"> ${
        q.option2
      }</label><br>
          <label><input type="radio" name="answer_${q.id}" value="3"> ${
        q.option3
      }</label><br>
          <label><input type="radio" name="answer_${q.id}" value="4"> ${
        q.option4
      }</label>
        </div>
      `;
    });

    quizHtml += `
      <button id ="submitQuizBtn" class="btn btn-success mt-2">
        Submit Quiz
      </button>
    </form>`;

    container.innerHTML = quizHtml;

    document.getElementById("quizForm").onsubmit = (e) => {
      e.preventDefault();
      submitQuiz();
    };
  }

  // ================= SUBMIT QUIZ =================
  function submitQuiz() {
    const answers = quizData.map((q) => ({
      qna_id: q.id,
      answer:
        document.querySelector(`[name="answer_${q.id}"]:checked`)?.value ||
        null,
    }));

    const fd = new FormData();
    fd.append("user_id", user.id);
    fd.append("course_id", courseData.id);
    fd.append("answers", JSON.stringify(answers));

    // Save progress to 100% in database
    fetch("save_progress.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        course_id: courseData.id,
        score: 100,
      }),
    })
      .then((res) => res.json())
      .catch((err) => console.error("Progress save error:", err));

    // Update progress bar to 100% immediately on UI
    const progressBar = document.getElementById("progressBar");
    if (progressBar) {
      progressBar.style.width = "100%";
      progressBar.innerText = "100%";
    }

    fetch("submit_quiz.php", { method: "POST", body: fd })
      .then((res) => res.json())
      .then((data) => {
        if (data.status === "success") {
          loadCertificate();
        } else {
          alert("Quiz submission failed.");
        }
      })
      .catch(() => alert("Server error during quiz submission."));
  }

  // ================= CERTIFICATE =================
  function loadCertificate() {
    container.innerHTML = `
      <h2>Congratulations!</h2>
      <p>You completed <strong>${courseData.title}</strong></p>

      <button id="downloadCertBtn" class="btn btn-primary mt-2">
        Download Certificate (PDF)
      </button>

      <button class="btn btn-secondary mt-2"
        onclick="window.location.reload()">
        Back to Courses
      </button>
    `;

    document.getElementById("downloadCertBtn").onclick = () => {
      const fileName = `${courseData.title}_Certificate.pdf`;

      generateCertificatePDF(user.name, courseData.title);

      const fd = new FormData();
      fd.append("user_id", user.id);
      fd.append("course_id", courseData.id);
      fd.append("certificate_name", fileName);

      fetch("add_certificate.php", { method: "POST", body: fd })
        .then((res) => res.json())
        .then((data) => {
          if (data.status === "success") {
            alert("Certificate saved successfully!");
          } else {
            alert("Failed to store certificate.");
          }
        });
    };
  }
});

// ================= PDF CERTIFICATE =================
function generateCertificatePDF(userName, courseTitle) {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: "landscape", unit: "pt", format: "a4" });

  doc.setFontSize(30);
  doc.text("Certificate of Completion", 420, 100, { align: "center" });

  doc.setFontSize(22);
  doc.text(userName, 420, 190, { align: "center" });

  doc.setFontSize(18);
  doc.text(`has successfully completed`, 420, 240, { align: "center" });

  doc.setFontSize(24);
  doc.text(courseTitle, 420, 290, { align: "center" });

  doc.setFontSize(14);
  doc.text(`Date: ${new Date().toLocaleDateString()}`, 60, 520);
  doc.text("E-Learn Platform", 720, 520);

  doc.save(`${courseTitle}_Certificate.pdf`);
}
