const API_BOOKS = "http://localhost/Online_Book_Store/backend/books";
const API_USERS = "http://localhost/Online_Book_Store/backend/users";
const user = JSON.parse(localStorage.getItem("user") || "null");

if (!user || user.role !== "admin") {
  alert("Admins only");
  window.location.href = "index.html";
}

async function fetchAllBooks() {
  const res = await fetch(`${API_BOOKS}/getAllBooks.php`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ CUST_ID: user.id })
  });
  return res.json();
}

async function toggleBook(bookId, enabled) {
  const res = await fetch(`${API_BOOKS}/toggleBook.php`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ BOOK_ID: bookId, ENABLED: enabled ? 1 : 0, CUST_ID: user.id })
  });
  return res.json();
}

async function fetchStats() {
  const res = await fetch(`${API_BOOKS}/getStats.php`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ CUST_ID: user.id })
  });
  return res.json();
}

async function fetchUsers() {
  const res = await fetch(`${API_USERS}/getUsers.php`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ CUST_ID: user.id })
  });
  return res.json();
}

function renderBooks(data) {
  const container = document.getElementById("adminBooks");
  container.innerHTML = "";
  if (!data.success || !data.data.length) {
    container.innerHTML = "<p>No books found.</p>";
    return;
  }
  data.data.forEach((b) => {
    const div = document.createElement("div");
    div.className = "book-card";
    div.innerHTML = `
      ${b.COVER_URL ? `<img src="${b.COVER_URL}" alt="${b.TITLE}" style="width:100%;height:160px;object-fit:cover;border-radius:10px;margin-bottom:8px;"/>` : ""}
      <h3>${escapeHtml(b.TITLE)}</h3>
      <p><b>Author:</b> ${escapeHtml(b.AUTHOR)}</p>
      <p><b>Price:</b> ₹${b.PRICE}</p>
      <p>${escapeHtml(b.DESCRIPTION || "")}</p>
      <div class="actions">
        <button onclick="toggleBookState(${b.BOOK_ID}, ${b.ENABLED && Number(b.ENABLED) === 1 ? 0 : 1})">${b.ENABLED && Number(b.ENABLED) === 1 ? "Disable" : "Enable"}</button>
        <a class="btn" href="add-book.html">Add New</a>
      </div>
    `;
    container.appendChild(div);
  });
}

function renderStats(data) {
  const container = document.getElementById("stats");
  container.innerHTML = "";
  if (!data.success) {
    container.innerHTML = "<p>No stats.</p>";
    return;
  }
  data.data.forEach((s) => {
    const div = document.createElement("div");
    div.className = "book-card";
    div.innerHTML = `
      <h3>Book #${s.BOOK_ID}</h3>
      <p>Wishlist: ${s.wishlist_count}</p>
      <p>Purchases: ${s.purchase_count}</p>
    `;
    container.appendChild(div);
  });
}

function renderUsers(data) {
  const container = document.getElementById("users");
  container.innerHTML = "";
  if (!data.success) {
    container.innerHTML = "<p>No users.</p>";
    return;
  }
  data.data.forEach((u) => {
    const div = document.createElement("div");
    div.className = "book-card";
    div.innerHTML = `
      <h3>${escapeHtml(u.name)}</h3>
      <p>${escapeHtml(u.email)}</p>
      <p>Role: ${escapeHtml(u.role)}</p>
    `;
    container.appendChild(div);
  });
}

function escapeHtml(str) {
  return str
    ? String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
    : "";
}

async function toggleBookState(bookId, enabled) {
  const res = await toggleBook(bookId, enabled);
  alert(res.message || (res.success ? "Updated" : "Failed"));
  await init();
}

async function init() {
  try {
    const [books, stats, users] = await Promise.all([
      fetchAllBooks(),
      fetchStats(),
      fetchUsers(),
    ]);
    renderBooks(books);
    renderStats(stats);
    renderUsers(users);
  } catch (e) {
    console.error(e);
  }
}

init();
window.toggleBookState = toggleBookState;
