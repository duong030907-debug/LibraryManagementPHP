const books = document.getElementById("books");
const cards = [...books.querySelectorAll("[data-book]")];
const gridBtn = document.getElementById("gridBtn");
const listBtn = document.getElementById("listBtn");

function setView(list) {
  for (const grid of books.querySelectorAll("[data-book-grid]")) {
    grid.classList.toggle("row-cols-md-2", !list);
    grid.classList.toggle("row-cols-lg-3", !list);
    grid.classList.toggle("g-4", !list);
    grid.classList.toggle("g-3", list);
  }
  for (const item of cards) {
    item.querySelector("[data-card]").classList.toggle("flex-sm-row", list);
    const cover = item.querySelector("[data-cover]");
    cover.classList.toggle("col-sm-4", list);
    cover.classList.toggle("col-lg-3", list);
    cover.classList.toggle("py-5", !list);
    cover.classList.toggle("py-2", list);
    const title = cover.querySelector("[data-cover-title]");
    title?.classList.toggle("fs-4", !list);
    title?.classList.toggle("fs-6", list);
    for (const meta of cover.querySelectorAll("[data-cover-meta]")) {
      meta.classList.toggle("d-none", list);
    }
  }
  for (const [button, active] of [[gridBtn, !list], [listBtn, list]]) {
    button.classList.toggle("active", active);
    button.setAttribute("aria-pressed", String(active));
  }
}

gridBtn.addEventListener("click", () => setView(false));
listBtn.addEventListener("click", () => setView(true));
