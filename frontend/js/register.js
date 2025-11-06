document.getElementById("registerForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value.trim();
  const role = document.getElementById("role").value;
  const msg = document.getElementById("message");

  if (!name || !email || !password) {
    msg.textContent = "⚠️ Please fill all fields.";
    return;
  }

  try {
  const response = await fetch("http://localhost/Online_Book_Store/backend/register.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name, email, password, role }),
    });

    const result = await response.json();
    msg.textContent = result.message;

    if (result.success) {
      msg.textContent = "✅ Registered successfully! Redirecting to login...";
      setTimeout(() => (window.location.href = "login.html"), 1200);
    }
  } catch (error) {
    msg.textContent = "❌ Server error. Try again.";
    console.error(error);
  }
});
