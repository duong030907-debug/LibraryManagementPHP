const books = document.getElementById("books");
const groups = [...books.querySelectorAll("[data-book-group]")];
const cards = [...books.querySelectorAll("[data-book]")];
const search = document.getElementById("search");
const category = document.getElementById("category");
const available = document.getElementById("available");
const gridBtn = document.getElementById("gridBtn");
const listBtn = document.getElementById("listBtn");

const normalize = text => text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d").replace(/Đ/g, "D").toLowerCase();

function filterBooks() {
  const query = normalize(search.value.trim());
  const matchingBooks = new Set();
  for (const group of groups) {
    const matchesCategory = !category.value || group.dataset.bookGroup === category.value;
    let hasMatches = false;
    for (const card of group.querySelectorAll("[data-book]")) {
      const matches = matchesCategory && normalize(card.dataset.search).includes(query)
        && (!available.checked || Number(card.dataset.available) > 0);
      card.classList.toggle("d-none", !matches);
      if (matches) {
        matchingBooks.add(card.dataset.book);
        hasMatches = true;
      }
    }
    group.classList.toggle("d-none", !hasMatches);
  }
  document.getElementById("count").textContent = matchingBooks.size + " cuốn sách";
  document.getElementById("empty").classList.toggle("d-none", matchingBooks.size !== 0);
}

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

search.addEventListener("input", filterBooks);
category.addEventListener("change", filterBooks);
available.addEventListener("change", filterBooks);
gridBtn.addEventListener("click", () => setView(false));
listBtn.addEventListener("click", () => setView(true));

filterBooks();
