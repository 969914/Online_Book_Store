const baseUserUrl = "http://localhost/Online_Book_Store/backend/user";
const user = JSON.parse(localStorage.getItem("user") || "null");

if (!user || !user.id) {
  alert("Please login to view purchases.");
  window.location.href = "login.html";
}

async function loadPurchases() {
  try {
    const res = await fetch(`${baseUserUrl}/getPurchases.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ CUST_ID: user.id })
    });
    const data = await res.json();
    const container = document.getElementById("purchaseContainer");
    container.innerHTML = "";

    if (!data.success || !data.data.length) {
      container.innerHTML = "<p>You have not purchased any books yet.</p>";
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
        <p><small>Purchased on: ${new Date(item.PURCHASE_DATE).toLocaleString()}</small></p>
      `;
      container.appendChild(div);
    });
  } catch (e) {
    console.error(e);
    document.getElementById("purchaseContainer").innerHTML = "<p>Error loading purchases.</p>";
  }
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

if (document.getElementById("purchaseContainer")) {
  loadPurchases();
}
