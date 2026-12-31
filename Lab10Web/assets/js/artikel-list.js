const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');
let debounceTimer = null;

async function loadArticles(page = 1) {
  statusElement.textContent = 'Memuat data...';
  const params = new URLSearchParams({ q: keywordInput.value.trim(), page: String(page) });
  try {
    const response = await fetch(`../../api/artikel-list.php?${params}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const result = await response.json();
    if (!result.success) throw new Error(result.message || 'Permintaan gagal');
    renderArticles(result.data);
    renderPagination(result.pagination);
    statusElement.textContent = `${result.pagination.total} data ditemukan.`;
  } catch (error) {
    listContainer.textContent = 'Data gagal dimuat.';
    paginationContainer.replaceChildren();
    statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function renderArticles(items) {
  listContainer.replaceChildren();
  if (items.length === 0) { listContainer.textContent = 'Data tidak ditemukan.'; return; }
  items.forEach((item) => {
    const article = document.createElement('article');
    const title = document.createElement('h3');
    const excerpt = document.createElement('p');
    title.textContent = item.judul;
    excerpt.textContent = item.isi;
    article.append(title, excerpt);
    if (listContainer.dataset.admin === '1') article.append(actions(item));
    listContainer.append(article);
  });
}

function actions(item) {
  const box = document.createElement('div');
  box.className = 'actions';
  const edit = document.createElement('a');
  edit.textContent = 'Ubah';
  edit.href = `form.php?id=${encodeURIComponent(item.id)}`;
  const form = document.createElement('form');
  form.method = 'post';
  form.action = 'delete.php';
  [['id', item.id], ['csrf', listContainer.dataset.csrf]].forEach(([name, value]) => {
    const input = document.createElement('input');
    input.type = 'hidden'; input.name = name; input.value = value;
    form.append(input);
  });
  const del = document.createElement('button');
  del.textContent = 'Hapus';
  form.append(del);
  form.addEventListener('submit', (ev) => { if (!confirm('Hapus artikel ini?')) ev.preventDefault(); });
  box.append(edit, form);
  return box;
}

function renderPagination(info) {
  paginationContainer.replaceChildren();
  if (info.total_pages <= 1) return;
  const button = (text, disabled, page) => {
    const b = document.createElement('button');
    b.textContent = text; b.disabled = disabled;
    b.addEventListener('click', () => loadArticles(page));
    return b;
  };
  const label = document.createElement('span');
  label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;
  paginationContainer.append(
    button('Sebelumnya', info.current_page <= 1, info.current_page - 1), label,
    button('Berikutnya', info.current_page >= info.total_pages, info.current_page + 1));
}

keywordInput.addEventListener('input', () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => loadArticles(1), 350);
});
loadArticles(1);
