// ✅ Check if user is logged in and is an admin
const user = JSON.parse(localStorage.getItem("user") || "null");
if (!user || user.role !== "admin") {
  alert("Access denied — Admins only!");
  window.location.href = "index.html";
}


document.getElementById("addBookForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const book = {
    title: document.getElementById("title").value.trim(),
    author: document.getElementById("author").value.trim(),
    price: document.getElementById("price").value.trim(),
    description: document.getElementById("description").value.trim(),
    cover_url: (document.getElementById("cover_url")?.value || "").trim(),
    CUST_ID: user && user.id ? user.id : null
  };

  try {
    
    const response = await fetch("http://localhost/Online_Book_Store/backend/books/addBook.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(book),
    });

    const result = await response.json();
    document.getElementById("message").textContent = result.message;

    if (result.success) {
      setTimeout(() => (window.location.href = "index.html"), 1500);
    }
  } catch (error) {
    console.error("Error:", error);
    document.getElementById("message").textContent = "Error adding book!";
  }
});
