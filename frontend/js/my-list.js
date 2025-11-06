const baseUserUrl = "http://localhost/Online_Book_Store/backend/user";

function redirectToLogin() {
  window.location.href = "login.html";
}

function getUser() {
  try {
    return JSON.parse(localStorage.getItem("user") || "null");
  } catch {
    return null;
  }
}

(function initAuthControls() {
  const u = getUser();
  if (!u || !u.id) {
    // Only redirect if this page requires auth (my-list.html)
    if (document.getElementById("listContainer")) {
      alert("Please login to view your reading list.");
      redirectToLogin();
    }
    return;
  }

  const authBtn = document.getElementById("authBtn");
  if (authBtn) {
    authBtn.textContent = "Logout";
    authBtn.addEventListener("click", (e) => {
      e.preventDefault();
      localStorage.removeItem("user");
      redirectToLogin();
    });
  }
})();

/* 🟩 Add Book to My List */
async function addToMyList(bookId) {
  const user = getUser();
  if (!user) {
    alert("Please login first!");
    redirectToLogin();
    return;
  }

  try {
    const res = await fetch(`${baseUserUrl}/addToList.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ CUST_ID: user.id, BOOK_ID: bookId }),
    });

    const data = await res.json();
    alert(data.message);

    // Optional: reload list automatically if you're on the list page
    if (data.success && typeof loadList === "function") loadList();

  } catch (error) {
    console.error("Error adding to list:", error);
    alert("Something went wrong while adding to your list.");
  }
}
 
// Expose to global scope so inline `onclick="addToMyList(...)"` works from index.html
window.addToMyList = addToMyList;

/* 🟦 Load User Reading List */
async function loadList() {
  try {
    const user = getUser();
    if (!user || !user.id) return;
    const res = await fetch(`${baseUserUrl}/getList.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ CUST_ID: user.id }),
    });
    const data = await res.json();
    const container = document.getElementById("listContainer");
    container.innerHTML = "";

    if (!data.success || !data.data.length) {
      container.innerHTML = "<p>Your reading list is empty.</p>";
      return;
    }

    data.data.forEach((item) => {
      const div = document.createElement("div");
      div.className = "book-card";
      div.innerHTML = `
        <h3>${escapeHtml(item.TITLE)}</h3>
        <p><b>Author:</b> ${escapeHtml(item.AUTHOR)}</p>
        <p><b>Price:</b> ₹${item.PRICE}</p>
        <p>${escapeHtml(item.DESCRIPTION || "")}</p>
        <button onclick="removeFromList(${item.BOOK_ID})">❌ Remove</button>
      `;
      container.appendChild(div);
    });
  } catch (err) {
    console.error(err);
    document.getElementById("listContainer").innerHTML = "<p>Error loading list.</p>";
  }
}

/* 🟥 Remove from list */
async function removeFromList(bookId) {
  if (!confirm("Remove this book from your list?")) return;
  try {
    const user = getUser();
    if (!user || !user.id) return;
    const res = await fetch(`${baseUserUrl}/removeFromList.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ CUST_ID: user.id, BOOK_ID: bookId }),
    });
    const data = await res.json();
    alert(data.message);
    if (data.success) loadList();
  } catch (err) {
    console.error(err);
    alert("Failed to remove.");
  }
}

// Also expose removeFromList for inline handlers
window.removeFromList = removeFromList;

/* Escape unsafe characters */
function escapeHtml(str) {
  return str
    ? String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
    : "";
}

/* Load list on page open */
/* Load list on page open (only on pages that include a list container) */
if (document.getElementById("listContainer")) {
  loadList();
}
