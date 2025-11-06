document.getElementById("loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value.trim();
  const msg = document.getElementById("message");

  if (!email || !password) {
    msg.textContent = "⚠️ Please fill all fields.";
    return;
  }

  try {
  const response = await fetch("http://localhost/Online_Book_Store/backend/login.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ email, password }),
    });

    const result = await response.json();
    msg.textContent = result.message;

    if (result.success) {
      localStorage.setItem("user", JSON.stringify(result.user));
      msg.textContent = "✅ Login successful! Redirecting...";
      setTimeout(() => (window.location.href = "index.html"), 1000);
    }
  } catch (error) {
    msg.textContent = "❌ Server error. Please try again later.";
    console.error(error);
  }
});
