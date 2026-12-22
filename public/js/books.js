const books = document.getElementById("books");
const cards = [...books.querySelectorAll("[data-book]")];
const search = document.getElementById("search");
const category = document.getElementById("category");
const available = document.getElementById("available");
const gridBtn = document.getElementById("gridBtn");
const listBtn = document.getElementById("listBtn");

const normalize = text => text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d").replace(/Đ/g, "D").toLowerCase();

function filterBooks() {
  const query = normalize(search.value.trim());
  let count = 0;
  for (const card of cards) {
    const matches = normalize(card.dataset.search).includes(query)
      && (!category.value || card.dataset.categoryIds.split(" ").includes(category.value))
      && (!available.checked || Number(card.dataset.available) > 0);
    card.classList.toggle("d-none", !matches);
    if (matches) count++;
  }
  document.getElementById("count").textContent = count + " cuốn sách";
  document.getElementById("empty").classList.toggle("d-none", count !== 0);
}

function setView(list) {
  books.classList.toggle("row-cols-md-2", !list);
  books.classList.toggle("row-cols-lg-3", !list);
  books.classList.toggle("g-4", !list);
  books.classList.toggle("g-3", list);
  for (const item of cards) {
    item.querySelector("[data-card]").classList.toggle("flex-sm-row", list);
    const cover = item.querySelector("[data-cover]");
    cover.classList.toggle("col-sm-4", list);
    cover.classList.toggle("col-lg-3", list);
    cover.classList.toggle("py-5", !list);
    cover.classList.toggle("py-2", list);
    const title = cover.querySelector("[data-cover-title]");
    title.classList.toggle("fs-4", !list);
    title.classList.toggle("fs-6", list);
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
