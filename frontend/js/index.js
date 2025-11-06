const API_BASE = "http://localhost/Online_Book_Store/backend/books";
const user = JSON.parse(localStorage.getItem("user") || "null");

// --- AUTH NAVIGATION ---
const loginLink = document.getElementById("loginLink");
const registerLink = document.getElementById("registerLink");
const logoutBtn = document.getElementById("logoutBtn");
const addBookBtn = document.getElementById("addBookBtn");
const adminDashboardLink = document.getElementById("adminDashboardLink");

// If user not logged in
if (!user) {
  addBookBtn.style.display = "none";
  if (adminDashboardLink) adminDashboardLink.style.display = "none";
} else {
  // Show logout, hide login/register
  loginLink.style.display = "none";
  registerLink.style.display = "none";
  logoutBtn.style.display = "inline-block";

  // Admin can add/edit/delete, user can only view & add to list
  if (user.role === "admin") {
    addBookBtn.style.display = "inline-block";
    if (adminDashboardLink) adminDashboardLink.style.display = "inline-block";
  } else {
    addBookBtn.style.display = "none";
    if (adminDashboardLink) adminDashboardLink.style.display = "none";
  }

  logoutBtn.addEventListener("click", () => {
    localStorage.removeItem("user");
    window.location.href = "login.html";
  });
}

// Fetch all books
async function fetchBooks() {
  try {
    const res = await fetch(`${API_BASE}/getBooks.php`);
    const data = await res.json();
    const list = document.getElementById("book-list");
    list.innerHTML = "";

   if (data.success && data.data.length > 0) {
  data.data.forEach(book => {
    const card = document.createElement("div");
    card.className = "book-card";
    card.innerHTML = `
      ${book.COVER_URL ? `<img src="${book.COVER_URL}" alt="${book.TITLE}" style="width:100%;height:160px;object-fit:cover;border-radius:10px;margin-bottom:8px;"/>` : ""}
      <h3>${book.TITLE}</h3>
      <p><b>Author:</b> ${book.AUTHOR}</p>
      <p><b>Price:</b> ₹${book.PRICE}</p>
      <p>${book.DESCRIPTION || ""}</p>
      <div class="actions">
        ${user && user.role === "admin" ? `
          <button onclick="openEditModal(${book.BOOK_ID}, '${book.TITLE}', '${book.AUTHOR}', ${book.PRICE}, '${(book.DESCRIPTION || "").replace(/'/g, "&#39;")}', '${(book.COVER_URL || "").replace(/'/g, "&#39;")}')">✏️ Edit</button>
          <button onclick="deleteBook(${book.BOOK_ID})">🗑 Delete</button>
        ` : ""}
        ${user && user.role === "user" ? `
          <button onclick="addToMyList(${book.BOOK_ID})">Save to Your List</button>
          <button onclick="buyBook(${book.BOOK_ID})">Buy</button>
        ` : ""}
      </div>
    `;
    list.appendChild(card);
  });
} else {
  list.innerHTML = "<p>No books available</p>";
}

  } catch (error) {
    console.error("Error fetching books:", error);
  }
}

// Delete a book
async function deleteBook(id) {
  if (!confirm("Delete this book?")) return;
  try {
    const res = await fetch(`${API_BASE}/deleteBooks.php`, {
      method: "DELETE",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ BOOK_ID: id, CUST_ID: user && user.id ? user.id : null }),
    });
    const result = await res.json();
    alert(result.message);
    fetchBooks();
  } catch (error) {
    alert("Error deleting book");
  }
}

// Open modal for editing
function openEditModal(id, title, author, price, description, coverUrl) {
  document.getElementById("editModal").style.display = "flex";
  document.getElementById("editId").value = id;
  document.getElementById("editTitle").value = title;
  document.getElementById("editAuthor").value = author;
  document.getElementById("editPrice").value = price;
  document.getElementById("editDescription").value = description;
  const coverInput = document.getElementById("editCoverUrl");
  if (coverInput) coverInput.value = coverUrl || "";
}

// Close modal
function closeModal() {
  document.getElementById("editModal").style.display = "none";
}

// Save edited book
document.getElementById("editBookForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const updatedBook = {
    BOOK_ID: document.getElementById("editId").value,
    title: document.getElementById("editTitle").value,
    author: document.getElementById("editAuthor").value,
    price: document.getElementById("editPrice").value,
    description: document.getElementById("editDescription").value,
    cover_url: (document.getElementById("editCoverUrl")?.value || "").trim(),
    CUST_ID: user && user.id ? user.id : null
  };

  try {
  const res = await fetch(`${API_BASE}/updateBooks.php`, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(updatedBook),
    });
    const result = await res.json();
    alert(result.message);
    closeModal();
    fetchBooks();
  } catch (error) {
    alert("Error updating book");
  }
});

// Search books (live filter)
document.getElementById("searchBox").addEventListener("input", () => {
  const query = document.getElementById("searchBox").value.toLowerCase();
  const cards = document.querySelectorAll(".book-card");
  cards.forEach(card => {
    const title = card.querySelector("h3").textContent.toLowerCase();
    card.style.display = title.includes(query) ? "block" : "none";
  });
});

fetchBooks();

// Buy a book (user)
async function buyBook(bookId) {
  if (!user || !user.id) {
    alert("Please login to purchase.");
    window.location.href = "login.html";
    return;
  }
  try {
    const res = await fetch("http://localhost/Online_Book_Store/backend/user/buyBook.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ CUST_ID: user.id, BOOK_ID: bookId })
    });
    const data = await res.json();
    alert(data.message || (data.success ? "Purchased" : "Failed"));
  } catch (e) {
    console.error(e);
    alert("Failed to purchase.");
  }
}

window.buyBook = buyBook;
